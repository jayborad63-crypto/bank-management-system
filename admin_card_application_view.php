<?php
include 'db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
	echo "Invalid application";
	exit;
}

$stmt = $conn->prepare("SELECT * FROM card_applications WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$app = $result->fetch_assoc();
$stmt->close();

if (!$app) {
	echo "Application not found";
	exit;
}

function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title>Card Application Detail</title>
	<style>
		.container { max-width: 900px; margin: 20px auto; font-family: Arial, sans-serif; }
		h1 { margin-bottom: 10px; }
		table { width: 100%; border-collapse: collapse; }
		th, td { text-align: left; padding: 8px; border: 1px solid #ddd; vertical-align: top; }
		.actions { margin: 15px 0; }
		.back { text-decoration: none; padding: 8px 12px; background: #eee; border: 1px solid #ccc; }
		label { font-weight: bold; }
	</style>
</head>
<body>
	<div class="container">
		<h1>Card Application: <?php echo h($app['application_id']); ?></h1>
		<div class="actions">
			<a class="back" href="admin.php#cardApplications">Back</a>
		</div>
		<table>
			<tr><th>Full Name</th><td><?php echo h($app['full_name']); ?></td></tr>
			<tr><th>Email</th><td><?php echo h($app['email']); ?></td></tr>
			<tr><th>Phone</th><td><?php echo h($app['phone']); ?></td></tr>
			<tr><th>Address</th><td><?php echo h($app['address_line']); ?>, <?php echo h($app['city']); ?>, <?php echo h($app['state']); ?> - <?php echo h($app['pincode']); ?></td></tr>
			<tr><th>DOB</th><td><?php echo h($app['dob']); ?></td></tr>
			<tr><th>PAN</th><td><?php echo h($app['pan']); ?></td></tr>
			<tr><th>Aadhar</th><td><?php echo h($app['aadhar']); ?></td></tr>
			<tr><th>Employment</th><td><?php echo h($app['employment_type']); ?></td></tr>
			<tr><th>Monthly Income</th><td><?php echo h($app['monthly_income']); ?></td></tr>
			<tr><th>Existing Account</th><td><?php echo $app['existing_account'] ? 'Yes' : 'No'; ?></td></tr>
			<tr><th>Account Number</th><td><?php echo h($app['account_number']); ?></td></tr>
			<tr><th>Preferred Card</th><td><?php echo h($app['preferred_card']); ?></td></tr>
			<tr><th>International Enabled</th><td><?php echo $app['international_enabled'] ? 'Yes' : 'No'; ?></td></tr>
			<tr><th>Contactless Enabled</th><td><?php echo $app['contactless_enabled'] ? 'Yes' : 'No'; ?></td></tr>
			<tr><th>SMS Alerts</th><td><?php echo $app['sms_alerts_enabled'] ? 'Yes' : 'No'; ?></td></tr>
			<tr><th>KYC - ID Proof</th><td><?php echo $app['kyc_id_path'] ? '<a href="'.h($app['kyc_id_path']).'" target="_blank">Download</a>' : '—'; ?></td></tr>
			<tr><th>KYC - Address Proof</th><td><?php echo $app['kyc_address_path'] ? '<a href="'.h($app['kyc_address_path']).'" target="_blank">Download</a>' : '—'; ?></td></tr>
			<tr><th>Status</th><td><?php echo h($app['status']); ?></td></tr>
			<tr><th>Admin Notes</th><td><?php echo nl2br(h($app['admin_notes'])); ?></td></tr>
			<tr><th>Created</th><td><?php echo h($app['created_at']); ?></td></tr>
		</table>
	</div>
</body>
</html> 