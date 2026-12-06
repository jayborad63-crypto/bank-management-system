<?php
session_start();
include 'db.php';

$isLoggedIn = isset($_SESSION['user_id']);
$accId = isset($_SESSION['last_account_application_id']) ? $_SESSION['last_account_application_id'] : '';
$cardId = isset($_SESSION['last_card_application_id']) ? $_SESSION['last_card_application_id'] : '';
$loanId = isset($_SESSION['last_loan_application_id']) ? $_SESSION['last_loan_application_id'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Status Center</title>
	<link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;600;800&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
	<style>
		:root{ --brand:#fd7e14; --bg:#f6f8fa; --text:#111827; --border:#e5e7eb; }
		body{ background:var(--bg); font-family:'Open Sans',sans-serif; color:var(--text); margin:0; }
		.page { max-width: 960px; margin: 0 auto; padding: 110px 20px 56px; }
		h1 { color: var(--brand); margin: 0 0 10px 0; font-weight:800; }
		.subtitle{ color:#6b7280; margin:0 0 18px 0; }
		.grid{ display:grid; grid-template-columns:1fr 1fr; gap:16px; }
		.card{ background:#fff; border:1px solid var(--border); border-radius:12px; padding:16px; box-shadow:0 6px 24px rgba(17,24,39,.06); }
		label{ font-weight:700; display:block; margin-bottom:6px; }
		input[type=text]{ width:100%; padding:12px 14px; border:1px solid var(--border); border-radius:10px; }
		.btn { background: var(--brand); color: #fff; border: 0; padding: 10px 16px; border-radius: 8px; cursor: pointer; font-weight:700; }
		.row{ display:grid; grid-template-columns: 1fr auto; gap:10px; align-items:end; }
		@media(max-width:768px){ .grid{ grid-template-columns:1fr; } }
	</style>
</head>
<body>
	<?php include 'navbar.php'; ?>
	<div class="page">
		<h1>Status Center</h1>
		<p class="subtitle">Check the status of any service application.</p>
		<div class="grid">
			<div class="card">
				<h3>Account Application</h3>
				<form class="row" method="GET" action="account_status.php">
					<div>
						<label for="acc_app">Application ID</label>
						<input type="text" id="acc_app" name="application_id" value="<?php echo htmlspecialchars($accId); ?>" placeholder="ACXXXXXXXXXX">
					</div>
					<button class="btn" type="submit">Check</button>
				</form>
			</div>
			<div class="card">
				<h3>Card Application</h3>
				<form class="row" method="GET" action="card_status.php">
					<div>
						<label for="card_app">Application ID</label>
						<input type="text" id="card_app" name="application_id" value="<?php echo htmlspecialchars($cardId); ?>" placeholder="XXXXXXXXXXXXXX">
					</div>
					<button class="btn" type="submit">Check</button>
				</form>
			</div>
			<div class="card">
				<h3>Loan Application</h3>
				<form class="row" method="GET" action="loan_status.php">
					<div>
						<label for="loan_app">Application ID</label>
						<input type="text" id="loan_app" name="application_id" value="<?php echo htmlspecialchars($loanId); ?>" placeholder="LNXXXXXXXXXXXX">
					</div>
					<button class="btn" type="submit">Check</button>
				</form>
			</div>
		</div>
	</div>
	<?php include 'footer.php'; ?>
</body>
</html>

