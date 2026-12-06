<?php
include 'db.php';

// Single application view by id
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$app = null;
if ($id > 0) {
	$stmt = $conn->prepare("SELECT * FROM account_applications WHERE id = ? LIMIT 1");
	if ($stmt) {
		$stmt->bind_param('i', $id);
		$stmt->execute();
		$res = $stmt->get_result();
		if ($res) { $app = $res->fetch_assoc(); }
		$stmt->close();
	}
}
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title>Account Application View</title>
	<link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;600;800&display=swap" rel="stylesheet">
	<style>
		body{font-family:'Open Sans',sans-serif;background:#f6f8fa;color:#111827;margin:0;padding:20px;}
		.box{max-width:960px;margin:0 auto;background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:16px;}
		h1{margin:0 0 12px 0;color:#fd7e14;}
		table{width:100%;border-collapse:separate;border-spacing:0;}
		td{padding:8px 10px;border-bottom:1px solid #e5e7eb;vertical-align:top;}
		label{color:#6b7280;display:block;font-weight:700;}
		.actions{margin-top:12px}
		.actions a{display:inline-block;padding:10px 14px;border-radius:8px;background:#fd7e14;color:#fff;text-decoration:none}
	</style>
</head>
<body>
	<div class="box">
        <h1>Account Application</h1>
        <?php if(!$app){ echo '<p>No application found.</p>'; } else { ?>
		<table>
			<tr><td><label>Application ID</label><?php echo htmlspecialchars($app['application_id']); ?></td><td><label>Status</label><?php echo htmlspecialchars($app['status']); ?></td></tr>
			<tr><td><label>Name</label><?php echo htmlspecialchars($app['full_name']); ?></td><td><label>Email</label><?php echo htmlspecialchars($app['email']); ?></td></tr>
			<tr><td><label>Phone</label><?php echo htmlspecialchars($app['phone']); ?></td><td><label>DOB</label><?php echo htmlspecialchars($app['dob']); ?></td></tr>
			<tr><td><label>Gender</label><?php echo htmlspecialchars($app['gender']); ?></td><td><label>Marital Status</label><?php echo htmlspecialchars($app['marital_status']); ?></td></tr>
			<tr><td><label>Address</label><?php echo htmlspecialchars(($app['address_line1']??'').', '.($app['address_line2']??'').', '.($app['city']??'').', '.($app['state']??'').' - '.($app['pincode']??'')); ?></td><td><label>Employment</label><?php echo htmlspecialchars($app['employment_type']); ?></td></tr>
			<tr><td><label>Account Type</label><?php echo htmlspecialchars($app['account_type']); ?></td><td><label>Branch</label><?php echo htmlspecialchars($app['branch']); ?></td></tr>
			<tr><td><label>Initial Deposit</label><?php echo htmlspecialchars($app['initial_deposit']); ?></td><td><label>Options</label>Debit Card: <?php echo ($app['opt_debit_card']??'')=='1'?'Yes':'No'; ?>, Net Banking: <?php echo ($app['opt_net_banking']??'')=='1'?'Yes':'No'; ?></td></tr>
			<tr><td><label>PAN</label><?php echo htmlspecialchars($app['pan']); ?></td><td><label>Aadhaar</label><?php echo htmlspecialchars($app['aadhaar'] ?? $app['aadhar'] ?? ''); ?></td></tr>
			<tr><td><label>KYC ID</label><?php if(!empty($app['kyc_id_path'])) echo '<a href="'.htmlspecialchars($app['kyc_id_path']).'" target="_blank">View</a>'; ?></td><td><label>KYC Address</label><?php if(!empty($app['kyc_address_path'])) echo '<a href="'.htmlspecialchars($app['kyc_address_path']).'" target="_blank">View</a>'; ?></td></tr>
			<tr><td><label>Submitted</label><?php echo htmlspecialchars($app['created_at']); ?></td><td></td></tr>
		</table>
		<div class="actions"><a href="admin.php?section=accountApplications">Back to Admin</a></div>
		<?php } ?>
	</div>
</body>
</html> 