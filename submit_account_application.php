<?php
session_start();
include 'db.php';

// Lightweight file logger for troubleshooting
function log_app($message){
	$logFile = __DIR__.DIRECTORY_SEPARATOR.'app_account_submit.log';
	@file_put_contents($logFile, '['.date('c').'] '.$message.PHP_EOL, FILE_APPEND);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
	header('Location: account_open.php');
	exit;
}

function v($key, $default = '') { return isset($_POST[$key]) ? trim($_POST[$key]) : $default; }

$full_name = v('full_name');
$email = v('email');
$phone = v('phone');
$dob = v('dob');
$father_name = v('father_name');
$gender = v('gender');
$marital_status = v('marital_status');
$alt_phone = v('alt_phone');
$nationality = v('nationality','India');

$address_line1 = v('address_line1');
$address_line2 = v('address_line2');
$city = v('city');
$state = v('state');
$pincode = v('pincode');
$employment_type = v('employment_type');
$monthly_income = v('monthly_income');
$employer_name = v('employer_name');
$job_title = v('job_title');

$account_type = v('account_type');
$branch = v('branch');
$initial_deposit = v('initial_deposit');
$opt_debit_card = isset($_POST['opt_debit_card']) ? '1' : '0';
$opt_net_banking = isset($_POST['opt_net_banking']) ? '1' : '0';

$pan = v('pan');
$aadhaar = v('aadhaar', v('aadhar'));
$consent = isset($_POST['consent']);

// Basic required validation
if (!$full_name || !$email || !$phone || !$dob || !$address_line1 || !$city || !$state || !$pincode || !$employment_type || !$account_type || !$consent) {
	die('Missing required fields.');
}

function generateApplicationId(): string {
	try {
		$bytes = random_bytes(5);
		return 'AC'.strtoupper(bin2hex($bytes));
	} catch (\Throwable $e) {
		$bytes = function_exists('openssl_random_pseudo_bytes') ? openssl_random_pseudo_bytes(5) : false;
		if ($bytes !== false) return 'AC'.strtoupper(bin2hex($bytes));
		$seed = uniqid('', true);
		return 'AC'.strtoupper(substr(md5($seed), 0, 10));
	}
}
$application_id = generateApplicationId();

// Uploads
$uploadBase = __DIR__.DIRECTORY_SEPARATOR.'uploads'.DIRECTORY_SEPARATOR.'account_applications'.DIRECTORY_SEPARATOR.$application_id.DIRECTORY_SEPARATOR;
if (!is_dir($uploadBase)) { @mkdir($uploadBase, 0777, true); }

function save_upload(string $field, string $destDir, string $appId): string {
	if (!isset($_FILES[$field]) || $_FILES[$field]['error'] !== UPLOAD_ERR_OK) return '';
	$allowed = [
		'application/pdf' => '.pdf',
		'image/jpeg' => '.jpg',
		'image/jpg' => '.jpg',
		'image/png' => '.png',
	];
	$tmp = $_FILES[$field]['tmp_name'];
	$size = (int)$_FILES[$field]['size'];
	$type = function_exists('mime_content_type') ? mime_content_type($tmp) : $_FILES[$field]['type'];
	if (!isset($allowed[$type]) || $size > 2*1024*1024) return '';
	$ext = $allowed[$type];
	$basename = $field.'_'.$appId.$ext;
	$dest = $destDir.$basename;
	if (move_uploaded_file($tmp, $dest)) {
		return 'uploads/account_applications/'.$appId.'/'.$basename;
	}
	return '';
}

$kyc_id_path = save_upload('kyc_id', $uploadBase, $application_id);
$kyc_address_path = save_upload('kyc_address', $uploadBase, $application_id);

$status = 'received';
log_app('Attempt insert for '.$application_id.' name='.$full_name.' email='.$email);

// Ensure table exists with expected columns to prevent insert failures
$conn->query(
	"CREATE TABLE IF NOT EXISTS account_applications (
		id INT AUTO_INCREMENT PRIMARY KEY,
		application_id VARCHAR(20) NOT NULL UNIQUE,
		full_name VARCHAR(255) NOT NULL,
		email VARCHAR(255) NOT NULL,
		phone VARCHAR(30) NOT NULL,
		dob DATE NOT NULL,
		father_name VARCHAR(255) NULL,
		gender VARCHAR(20) NOT NULL,
		marital_status VARCHAR(20) NULL,
		alt_phone VARCHAR(30) NULL,
		nationality VARCHAR(100) NULL,
		address_line1 VARCHAR(255) NOT NULL,
		address_line2 VARCHAR(255) NULL,
		city VARCHAR(100) NOT NULL,
		state VARCHAR(100) NOT NULL,
		pincode VARCHAR(20) NOT NULL,
		employment_type VARCHAR(50) NOT NULL,
		monthly_income DECIMAL(12,2) NULL,
		employer_name VARCHAR(255) NULL,
		job_title VARCHAR(255) NULL,
		account_type VARCHAR(50) NOT NULL,
		branch VARCHAR(100) NULL,
		initial_deposit DECIMAL(12,2) NULL,
		opt_debit_card CHAR(1) NOT NULL DEFAULT '0',
		opt_net_banking CHAR(1) NOT NULL DEFAULT '0',
		pan VARCHAR(20) NULL,
		aadhaar VARCHAR(30) NULL,
		kyc_id_path VARCHAR(255) NULL,
		kyc_address_path VARCHAR(255) NULL,
		status VARCHAR(30) NOT NULL,
		created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
	) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;"
);

// Detect whether table has column name 'aadhaar' or legacy 'aadhar'; add if neither exists
$aadhaarCol = null;
$chk = $conn->query("SHOW COLUMNS FROM account_applications LIKE 'aadhaar'");
if ($chk && $chk->num_rows > 0) {
	$aadhaarCol = 'aadhaar';
} else {
	$chk2 = $conn->query("SHOW COLUMNS FROM account_applications LIKE 'aadhar'");
	if ($chk2 && $chk2->num_rows > 0) {
		$aadhaarCol = 'aadhar';
	} else {
		$conn->query("ALTER TABLE account_applications ADD COLUMN aadhaar VARCHAR(30) NULL");
		$aadhaarCol = 'aadhaar';
	}
}

// Ensure user_id column exists for duplicate checks
$chkUser = $conn->query("SHOW COLUMNS FROM account_applications LIKE 'user_id'");
if (!$chkUser || $chkUser->num_rows === 0) {
	$conn->query("ALTER TABLE account_applications ADD COLUMN user_id INT NULL");
}

// Prevent duplicate applications per user per account type
$userId = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 0;
if ($userId > 0) {
	$dup = $conn->prepare("SELECT 1 FROM account_applications WHERE user_id = ? AND account_type = ? LIMIT 1");
	if ($dup) {
		$dup->bind_param('is', $userId, $account_type);
		$dup->execute();
		$dup->store_result();
		if ($dup->num_rows > 0) {
			$dup->close();
			die('You have already applied for this account type. Duplicate applications are not allowed.');
		}
		$dup->close();
	}
}

// Build SQL with detected Aadhaar column and user_id
$sql = "INSERT INTO account_applications (
	application_id, full_name, email, phone, dob, father_name, gender, marital_status, alt_phone, nationality,
	address_line1, address_line2, city, state, pincode, employment_type, monthly_income, employer_name, job_title,
	account_type, branch, initial_deposit, opt_debit_card, opt_net_banking, pan, $aadhaarCol, kyc_id_path, kyc_address_path, status, user_id
	) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";

$stmt = $conn->prepare($sql);
if (!$stmt) { die('Failed to prepare: '.$conn->error); }

// Prepare variables for by-reference binding
$monthly_income_s = ($monthly_income !== '') ? $monthly_income : null;
$initial_deposit_s = ($initial_deposit !== '') ? $initial_deposit : null;

// Bind all as strings (including user_id for simplicity)
$typeStr = str_repeat('s', 30);

$stmt->bind_param(
    $typeStr,
    $application_id, $full_name, $email, $phone, $dob, $father_name, $gender, $marital_status, $alt_phone, $nationality,
    $address_line1, $address_line2, $city, $state, $pincode, $employment_type, $monthly_income_s, $employer_name, $job_title,
    $account_type, $branch, $initial_deposit_s, $opt_debit_card, $opt_net_banking, $pan, $aadhaar, $kyc_id_path, $kyc_address_path, $status, $userId
);


if (!$stmt->execute()) {
	log_app('Execute failed: '.$stmt->error);
	die('Failed to save application.');
}
$insRows = $stmt->affected_rows;
$stmt->close();
if ($insRows <= 0) {
	log_app('Insert affected 0 rows for '.$application_id);
	die('Failed to save application.');
}
log_app('Insert OK for '.$application_id);

// Store last application id in session for quick status access from navbar
$_SESSION['last_account_application_id'] = $application_id;

// Redirect user to their status page with Application ID
header('Location: account_status.php?application_id='.urlencode($application_id));
exit; 