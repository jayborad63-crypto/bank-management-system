<?php
session_start();
include 'db.php';

function random_id($len = 12) {
	$chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
	$out = '';
	for ($i=0; $i<$len; $i++) { $out .= $chars[random_int(0, strlen($chars)-1)]; }
	return $out;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
	header('Location: card_apply.php');
	exit;
}

$required = ['full_name','email','phone','dob','address_line','city','state','pincode','employment_type','preferred_card'];
foreach ($required as $f) {
	if (empty($_POST[$f])) { die('Missing required field: '.htmlspecialchars($f)); }
}
if (empty($_POST['consent'])) { die('Consent is required'); }

$full_name = trim($_POST['full_name']);
$email = trim($_POST['email']);
$phone = trim($_POST['phone']);
$dob = $_POST['dob'];
$address_line = trim($_POST['address_line']);
$city = trim($_POST['city']);
$state = trim($_POST['state']);
$pincode = trim($_POST['pincode']);
$pan = isset($_POST['pan']) ? trim($_POST['pan']) : null;
$aadhar = isset($_POST['aadhar']) ? trim($_POST['aadhar']) : null;
$employment_type = $_POST['employment_type'];
$monthly_income = isset($_POST['monthly_income']) && $_POST['monthly_income'] !== '' ? (float)$_POST['monthly_income'] : null;
$existing_account = isset($_POST['existing_account']) ? (int)$_POST['existing_account'] : 0;
$account_number = isset($_POST['account_number']) ? trim($_POST['account_number']) : null;
$preferred_card = $_POST['preferred_card'];
$international_enabled = isset($_POST['international_enabled']) ? (int)$_POST['international_enabled'] : 0;
$contactless_enabled = isset($_POST['contactless_enabled']) ? (int)$_POST['contactless_enabled'] : 1;
$sms_alerts_enabled = isset($_POST['sms_alerts_enabled']) ? (int)$_POST['sms_alerts_enabled'] : 1;

// Newly added optional fields
$father_name = isset($_POST['father_name']) ? trim($_POST['father_name']) : '';
$gender = isset($_POST['gender']) ? trim($_POST['gender']) : '';
$marital_status = isset($_POST['marital_status']) ? trim($_POST['marital_status']) : '';
$alt_phone = isset($_POST['alt_phone']) ? trim($_POST['alt_phone']) : '';
$nationality = isset($_POST['nationality']) ? trim($_POST['nationality']) : '';
$credit_limit_expected = isset($_POST['credit_limit_expected']) ? trim($_POST['credit_limit_expected']) : '';
$billing_day = isset($_POST['billing_day']) ? trim($_POST['billing_day']) : '';
$statement_delivery = isset($_POST['statement_delivery']) ? trim($_POST['statement_delivery']) : '';
$preferred_contact_method = isset($_POST['preferred_contact_method']) ? trim($_POST['preferred_contact_method']) : '';
$add_on_cardholder_name = isset($_POST['add_on_cardholder_name']) ? trim($_POST['add_on_cardholder_name']) : '';
$delivery_address_same = isset($_POST['delivery_address_same']) ? trim($_POST['delivery_address_same']) : '';

$employer_name = isset($_POST['employer_name']) ? trim($_POST['employer_name']) : '';
$job_title = isset($_POST['job_title']) ? trim($_POST['job_title']) : '';
$extras = [];
foreach ([
	'Father/Guardian'=>$father_name,
	'Gender'=>$gender,
	'Marital Status'=>$marital_status,
	'Alternate Phone'=>$alt_phone,
	'Nationality'=>$nationality,
	'Desired Credit Limit'=>$credit_limit_expected,
	'Billing Day'=>$billing_day,
	'Statement Delivery'=>$statement_delivery,
	'Preferred Contact Method'=>$preferred_contact_method,
	'Add-on Cardholder'=>$add_on_cardholder_name,
	'Delivery Address Same'=>$delivery_address_same,
	'Employer'=>$employer_name,
	'Job Title'=>$job_title,
] as $label=>$value){ if ($value!=='') $extras[] = $label.': '.$value; }
$admin_notes = count($extras) ? ("Extras\n".implode("\n", $extras)) : '';

$allowedMime = [
	'application/pdf' => 'pdf',
	'image/jpeg' => 'jpg',
	'image/jpg' => 'jpg',
	'image/png' => 'png'
];

function handle_upload($key, $baseDir, $allowedMime) {
	if (!isset($_FILES[$key]) || $_FILES[$key]['error'] !== UPLOAD_ERR_OK) return [null, 'Upload failed'];
	$size = $_FILES[$key]['size'];
	if ($size > 2 * 1024 * 1024) return [null, 'File too large'];
	$finfo = finfo_open(FILEINFO_MIME_TYPE);
	$mime = finfo_file($finfo, $_FILES[$key]['tmp_name']);
	finfo_close($finfo);
	if (!isset($allowedMime[$mime])) return [null, 'Invalid file type'];
	$ext = $allowedMime[$mime];
	if (!is_dir($baseDir)) mkdir($baseDir, 0775, true);
	$fname = bin2hex(random_bytes(8)).'.'.$ext;
	$path = rtrim($baseDir,'/').'/'.$fname;
	if (!move_uploaded_file($_FILES[$key]['tmp_name'], $path)) return [null, 'Save failed'];
	return [$path, null];
}

// Prevent duplicate card applications per user per preferred card type
$user_id = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 0;
if ($user_id > 0) {
	$dup = $conn->prepare("SELECT 1 FROM card_applications WHERE user_id = ? AND preferred_card = ? LIMIT 1");
	$dup->bind_param('is', $user_id, $preferred_card);
	$dup->execute();
	$dup->store_result();
	if ($dup->num_rows > 0) {
		$dup->close();
		die('You have already applied for this card type. Duplicate applications are not allowed.');
	}
	$dup->close();
}

$appId = random_id(14);
$uploadDir = __DIR__ . '/uploads/card_applications/'.$appId;
$publicBase = 'uploads/card_applications/'.$appId;

list($kycIdPathAbs, $e1) = handle_upload('kyc_id', $uploadDir, $allowedMime);
list($kycAddrPathAbs, $e2) = handle_upload('kyc_address', $uploadDir, $allowedMime);
if ($e1 || $e2) { die('File upload error'); }

$kyc_id_path = $kycIdPathAbs ? $publicBase.'/'.basename($kycIdPathAbs) : null;
$kyc_address_path = $kycAddrPathAbs ? $publicBase.'/'.basename($kycAddrPathAbs) : null;

$stmt = $conn->prepare("INSERT INTO card_applications (
	application_id, user_id, full_name, email, phone, address_line, city, state, pincode, dob, pan, aadhar,
	employment_type, monthly_income, existing_account, account_number, preferred_card,
	international_enabled, contactless_enabled, sms_alerts_enabled, kyc_id_path, kyc_address_path
) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
$user_id = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;
$monthly_income_param = ($monthly_income === null) ? null : (string)$monthly_income;
// Correct types: s i s s s s s s s s s s s s i s s i i i s s
$stmt->bind_param(
	'sissssssssssssissiiiss',
	$appId, $user_id, $full_name, $email, $phone, $address_line, $city, $state, $pincode, $dob, $pan, $aadhar,
	$employment_type, $monthly_income_param, $existing_account, $account_number, $preferred_card,
	$international_enabled, $contactless_enabled, $sms_alerts_enabled, $kyc_id_path, $kyc_address_path
);
$ok = $stmt->execute();
$stmt->close();

if (!$ok) { die('Failed to save application'); }

if ($admin_notes !== '') {
	$u = $conn->prepare("UPDATE card_applications SET admin_notes = ? WHERE application_id = ?");
	$u->bind_param('ss', $admin_notes, $appId);
	$u->execute();
	$u->close();
}

// Remember last card application id in session for quick status access
$_SESSION['last_card_application_id'] = $appId;

header('Location: card_status.php?application_id=' . urlencode($appId));
exit; 