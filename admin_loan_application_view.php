<?php
include 'db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) { echo 'Invalid application'; exit; }

$stmt = $conn->prepare("SELECT * FROM loan_applications WHERE id = ? LIMIT 1");
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
$app = $res ? $res->fetch_assoc() : null;
$stmt->close();

if (!$app) { echo 'Application not found'; exit; }

function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title>Loan Application Detail</title>
	<link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;600;800&display=swap" rel="stylesheet">
	<style>
		body{font-family:'Open Sans',sans-serif;background:#f6f8fa;color:#111827;margin:0;padding:20px;}
		.box{max-width:980px;margin:0 auto;background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:16px;}
		h1{margin:0 0 12px 0;color:#fd7e14;}
		table{width:100%;border-collapse:separate;border-spacing:0;}
		td{padding:8px 10px;border-bottom:1px solid #e5e7eb;vertical-align:top;}
		label{color:#6b7280;display:block;font-weight:700;}
		.actions{margin-top:12px}
		.actions a, .actions form button{display:inline-block;padding:10px 14px;border-radius:8px;background:#fd7e14;color:#fff;text-decoration:none;border:0;cursor:pointer}
		select{padding:6px 8px;border-radius:6px;border:1px solid #e5e7eb}
	</style>
</head>
<body>
	<div class="box">
		<h1>Loan Application</h1>
		<table>
			<tr><td><label>Application ID</label><?php echo h($app['application_id']); ?></td><td><label>Status</label><?php echo h($app['status']); ?></td></tr>
			<tr><td><label>Name</label><?php echo h($app['full_name']); ?></td><td><label>Email</label><?php echo h($app['email']); ?></td></tr>
			<tr><td><label>Phone</label><?php echo h($app['phone']); ?></td><td><label>DOB</label><?php echo h($app['dob']); ?></td></tr>
			<tr><td><label>Address</label><?php echo h($app['address_line']).', '.h($app['city']).', '.h($app['state']).' - '.h($app['pincode']); ?></td><td><label>Employment</label><?php echo h($app['employment_type']); ?></td></tr>
			<tr><td><label>Monthly Income</label><?php echo h($app['monthly_income']); ?></td><td><label>Monthly Obligations</label><?php echo h($app['monthly_obligations']); ?></td></tr>
			<tr><td><label>Product</label><?php echo h($app['product_type']); ?></td><td><label>Tenure</label><?php echo h($app['tenure_months']); ?> months</td></tr>
			<tr><td><label>Amount Requested</label>₹<?php echo h($app['amount_requested']); ?></td><td><label>Purpose</label><?php echo nl2br(h($app['purpose'])); ?></td></tr>
			<tr><td><label>PAN</label><?php echo h($app['pan']); ?></td><td><label>Aadhaar</label><?php echo h($app['aadhaar']); ?></td></tr>
			<tr><td><label>Income Proof</label><?php echo $app['income_proof_path']?'<a href="'.h($app['income_proof_path']).'" target="_blank">Download</a>':'—'; ?></td><td><label>Bank Statement</label><?php echo $app['bank_stmt_path']?'<a href="'.h($app['bank_stmt_path']).'" target="_blank">Download</a>':'—'; ?></td></tr>
			<tr><td><label>KYC ID</label><?php echo $app['kyc_id_path']?'<a href="'.h($app['kyc_id_path']).'" target="_blank">Download</a>':'—'; ?></td><td><label>KYC Address</label><?php echo $app['kyc_address_path']?'<a href="'.h($app['kyc_address_path']).'" target="_blank">Download</a>':'—'; ?></td></tr>
			<tr><td><label>Submitted</label><?php echo h($app['created_at']); ?></td><td></td></tr>
		</table>
		<div class="actions">
			<a href="admin.php?section=loanApplications">Back</a>
			<form method="POST" action="admin_update_loan_status.php" style="display:inline-block; margin-left:8px;">
				<input type="hidden" name="id" value="<?php echo (int)$app['id']; ?>">
				<select name="status">
					<?php $st = $app['status']; ?>
					<option value="received" <?php echo $st==='received'?'selected':''; ?>>received</option>
					<option value="under_review" <?php echo $st==='under_review'?'selected':''; ?>>under_review</option>
					<option value="docs_needed" <?php echo $st==='docs_needed'?'selected':''; ?>>docs_needed</option>
					<option value="approved" <?php echo $st==='approved'?'selected':''; ?>>approved</option>
					<option value="rejected" <?php echo $st==='rejected'?'selected':''; ?>>rejected</option>
				</select>
				<button type="submit">Update Status</button>
			</form>
		</div>
	</div>
</body>
</html>

