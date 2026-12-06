<?php
session_start();
include 'db.php';

$appId = isset($_GET['application_id']) ? trim($_GET['application_id']) : (isset($_SESSION['last_loan_application_id']) ? trim($_SESSION['last_loan_application_id']) : '');
$app = null;
if ($appId !== '') {
	$stmt = $conn->prepare("SELECT application_id, full_name, product_type, amount_requested, tenure_months, status, created_at FROM loan_applications WHERE application_id = ?");
	$stmt->bind_param('s', $appId);
	$stmt->execute();
	$res = $stmt->get_result();
	$app = $res->fetch_assoc();
	$stmt->close();
}
$statusClass = '';
if ($app) { $statusClass = 'status-'.preg_replace('/[^a-z_]/','', strtolower($app['status'])); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Loan Application Status</title>
	<link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;600;800&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
	<style>
		:root{ --brand:#fd7e14; --bg:#f6f8fa; --text:#111827; --border:#e5e7eb; }
		body{ background:var(--bg); font-family:'Open Sans',sans-serif; color:var(--text); margin:0; }
		.page { max-width: 960px; margin: 0 auto; padding: 110px 20px 56px; }
		h1 { color: var(--brand); margin: 0 0 10px 0; font-weight:800; }
		.subtitle{ color:#6b7280; margin:0 0 18px 0; }
		.box { background: #fff; border: 1px solid var(--border); padding: 20px; border-radius: 12px; box-shadow: 0 6px 24px rgba(17,24,39,.06); }
		.form-row{ display:grid; grid-template-columns: minmax(420px, 1fr) auto; gap:12px; align-items:center; }
		label { font-weight: 700; display:block; margin-bottom:6px; }
		input[type="text"] { width: 100%; padding: 12px 14px; border: 1px solid var(--border); border-radius: 10px; outline:none; background:#fff; font: inherit; }
		input[type="text"]:focus{ border-color: var(--brand); box-shadow: 0 0 0 3px rgba(253,126,20,.18); }
		.btn { background: var(--brand); color: #fff; border: 0; padding: 12px 18px; border-radius: 10px; cursor: pointer; font-weight:700; box-shadow: 0 2px 8px rgba(253,126,20,.18); }
		.btn:hover { background: #e86a0b; }
		.status-card{ margin-top:18px; border:1px solid var(--border); border-radius:12px; padding:16px; background:#fff; display:grid; grid-template-columns:1fr 1fr; gap:12px; }
		.status-card .row{ display:flex; gap:8px; }
		.badge{ display:inline-block; padding:6px 10px; border-radius:999px; font-size:12px; font-weight:800; text-transform:uppercase; letter-spacing:.02em; }
		.status-received{ background:#fff7ed; color:#9a3412; }
		.status-under_review{ background:#eff6ff; color:#1e40af; }
		.status-docs_needed{ background:#fefce8; color:#854d0e; }
		.status-approved{ background:#ecfdf5; color:#065f46; }
		.status-rejected{ background:#fef2f2; color:#991b1b; }
		@media (max-width:768px){ .form-row{ grid-template-columns:1fr; } .status-card{ grid-template-columns:1fr; } }
	</style>
</head>
<body>
	<?php include 'navbar.php'; ?>
	<div class="page">
		<h1>Loan Application Status</h1>
		<p class="subtitle">Track your loan application with your Application ID.</p>
		<div class="box">
			<form class="form-row" method="GET" action="loan_status.php">
				<div>
					<label for="application_id">Application ID</label>
					<input type="text" id="application_id" name="application_id" value="<?php echo htmlspecialchars($appId); ?>" placeholder="Enter your Application ID" required>
				</div>
				<div>
					<label style="opacity:0;">&nbsp;</label>
					<button class="btn" type="submit"><i class="fa-solid fa-magnifying-glass"></i> Check Status</button>
				</div>
			</form>
			<?php if ($appId !== ''): ?>
				<div class="status-card">
					<?php if ($app): ?>
						<div class="row"><strong>Application ID:</strong> <span><?php echo htmlspecialchars($app['application_id']); ?></span></div>
						<div class="row"><strong>Name:</strong> <span><?php echo htmlspecialchars($app['full_name']); ?></span></div>
						<div class="row"><strong>Loan Product:</strong> <span><?php echo htmlspecialchars($app['product_type']); ?></span></div>
						<div class="row"><strong>Amount:</strong> <span>₹<?php echo htmlspecialchars($app['amount_requested']); ?></span></div>
						<div class="row"><strong>Tenure:</strong> <span><?php echo htmlspecialchars($app['tenure_months']); ?> months</span></div>
						<div class="row"><strong>Status:</strong> <span class="badge <?php echo $statusClass; ?>"><?php echo htmlspecialchars($app['status']); ?></span></div>
						<div class="row"><strong>Submitted:</strong> <span><?php echo htmlspecialchars($app['created_at']); ?></span></div>
					<?php else: ?>
						<div class="row"><strong>Result:</strong> <span>No application found for this ID.</span></div>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
	<?php include 'footer.php'; ?>
</body>
</html>

