<?php
session_start();
include 'db.php';

function random_id($len = 12) {
	$chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
	$out = '';
	for ($i=0; $i<$len; $i++) { $out .= $chars[random_int(0, strlen($chars)-1)]; }
	return 'LN'.$out;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
	header('Location: loan_apply.php');
	exit;
}

// Required
$required = ['full_name','email','phone','dob','address_line','city','state','pincode','employment_type','product_type','amount_requested','tenure_months','consent'];
foreach ($required as $f) { if (!isset($_POST[$f]) || $_POST[$f]==='') { die('Missing required field: '.htmlspecialchars($f)); } }

$user_id = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 0;
$full_name = trim($_POST['full_name']);
$email = trim($_POST['email']);
$phone = trim($_POST['phone']);
$dob = $_POST['dob'];
$address_line = trim($_POST['address_line']);
$city = trim($_POST['city']);
$state = trim($_POST['state']);
$pincode = trim($_POST['pincode']);
$employment_type = $_POST['employment_type'];
$monthly_income = isset($_POST['monthly_income']) && $_POST['monthly_income']!=='' ? (string)$_POST['monthly_income'] : null;
$monthly_obligations = isset($_POST['monthly_obligations']) && $_POST['monthly_obligations']!=='' ? (string)$_POST['monthly_obligations'] : null;
$product_type = $_POST['product_type'];
$amount_requested = (string)$_POST['amount_requested'];
$tenure_months = (string)$_POST['tenure_months'];
$purpose = isset($_POST['purpose']) ? trim($_POST['purpose']) : '';
$pan = isset($_POST['pan']) ? trim($_POST['pan']) : null;
$aadhaar = isset($_POST['aadhaar']) ? trim($_POST['aadhaar']) : null;

// Ensure table exists
$conn->query(
	"CREATE TABLE IF NOT EXISTS loan_applications (
		id INT AUTO_INCREMENT PRIMARY KEY,
		application_id VARCHAR(24) NOT NULL UNIQUE,
		user_id INT NULL,
		full_name VARCHAR(255) NOT NULL,
		email VARCHAR(255) NOT NULL,
		phone VARCHAR(30) NOT NULL,
		dob DATE NOT NULL,
		address_line VARCHAR(255) NOT NULL,
		city VARCHAR(100) NOT NULL,
		state VARCHAR(100) NOT NULL,
		pincode VARCHAR(20) NOT NULL,
		employment_type VARCHAR(50) NOT NULL,
		monthly_income DECIMAL(12,2) NULL,
		monthly_obligations DECIMAL(12,2) NULL,
		product_type VARCHAR(40) NOT NULL,
		amount_requested DECIMAL(14,2) NOT NULL,
		tenure_months INT NOT NULL,
		purpose TEXT NULL,
		pan VARCHAR(20) NULL,
		aadhaar VARCHAR(30) NULL,
		income_proof_path VARCHAR(255) NULL,
		bank_stmt_path VARCHAR(255) NULL,
		kyc_id_path VARCHAR(255) NULL,
		kyc_address_path VARCHAR(255) NULL,
		status VARCHAR(30) NOT NULL,
		admin_notes TEXT NULL,
		created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
	) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;"
);

// Duplicate prevention per user per product_type (active statuses)
if ($user_id > 0) {
	$dup = $conn->prepare("SELECT 1 FROM loan_applications WHERE user_id = ? AND product_type = ? AND status IN ('received','under_review','docs_needed','approved') LIMIT 1");
	$pt = $product_type;
	$dup->bind_param('is', $user_id, $pt);
	$dup->execute();
	$dup->store_result();
	if ($dup->num_rows > 0) { $dup->close(); die('You already have an active application for this loan product.'); }
	$dup->close();
}

// Uploads
$allowedMime = [ 'application/pdf'=>'pdf', 'image/jpeg'=>'jpg', 'image/jpg'=>'jpg', 'image/png'=>'png' ];
function up($key, $dir, $allowed){
	if (!isset($_FILES[$key]) || $_FILES[$key]['error'] !== UPLOAD_ERR_OK) return [null,'Upload failed'];
	$size = (int)$_FILES[$key]['size']; if ($size > 2*1024*1024) return [null,'File too large'];
	$finfo = finfo_open(FILEINFO_MIME_TYPE); $mime = finfo_file($finfo, $_FILES[$key]['tmp_name']); finfo_close($finfo);
	if (!isset($allowed[$mime])) return [null,'Invalid file'];
	if (!is_dir($dir)) mkdir($dir, 0775, true);
	$fname = bin2hex(random_bytes(8)).'.'.$allowed[$mime]; $dest = rtrim($dir,'/').'/'.$fname;
	if (!move_uploaded_file($_FILES[$key]['tmp_name'], $dest)) return [null,'Save failed'];
	return [$dest,null];
}

$appId = random_id(12);
$baseDir = __DIR__.'/uploads/loan_applications/'.$appId;
$publicBase = 'uploads/loan_applications/'.$appId;

list($incAbs,) = up('income_proof', $baseDir, $allowedMime);
list($stmtAbs,) = up('bank_stmt', $baseDir, $allowedMime);
list($kycIdAbs,) = up('kyc_id', $baseDir, $allowedMime);
list($kycAddrAbs,) = up('kyc_address', $baseDir, $allowedMime);

$income_proof_path = $incAbs ? $publicBase.'/'.basename($incAbs) : null;
$bank_stmt_path = $stmtAbs ? $publicBase.'/'.basename($stmtAbs) : null;
$kyc_id_path = $kycIdAbs ? $publicBase.'/'.basename($kycIdAbs) : null;
$kyc_address_path = $kycAddrAbs ? $publicBase.'/'.basename($kycAddrAbs) : null;

$status = 'received';

$stmt = $conn->prepare("INSERT INTO loan_applications (
	application_id, user_id, full_name, email, phone, dob, address_line, city, state, pincode, employment_type, monthly_income, monthly_obligations, product_type, amount_requested, tenure_months, purpose, pan, aadhaar, income_proof_path, bank_stmt_path, kyc_id_path, kyc_address_path, status
) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");

$typeStr = str_repeat('s', 24);

// convert user_id into string variable (bind_param needs variables, not casts)
$user_id_str = (string)$user_id;

$stmt->bind_param(
    $typeStr,
    $appId,
    $user_id_str,
    $full_name,
    $email,
    $phone,
    $dob,
    $address_line,
    $city,
    $state,
    $pincode,
    $employment_type,
    $monthly_income,
    $monthly_obligations,
    $product_type,
    $amount_requested,
    $tenure_months,
    $purpose,
    $pan,
    $aadhaar,
    $income_proof_path,
    $bank_stmt_path,
    $kyc_id_path,
    $kyc_address_path,
    $status
);


$ok = $stmt->execute();
$stmt->close();
if (!$ok) { die('Failed to save loan application.'); }

$_SESSION['last_loan_application_id'] = $appId;

header('Location: loan_status.php?application_id='.urlencode($appId));
exit;

