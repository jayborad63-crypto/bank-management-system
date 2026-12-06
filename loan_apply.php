<?php
session_start();
include 'db.php';

// Require login
if (!isset($_SESSION['user_id'])) {
	header('Location: phph.php?showLogin=1');
	exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Apply for Loan</title>
	<link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;600;800&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
	<style>
		:root { --brand:#fd7e14; --muted:#eaeaea; --text:#333; }
		.page { max-width: 900px; margin: 0 auto; padding: 120px 20px 50px; font-family: 'Open Sans', sans-serif; }
		h1 { color: var(--brand); margin-bottom: 6px; }
		.subtitle { color: #000; margin-bottom: 22px; }
		.wizard { background: #fff; border: 1px solid #eee; border-radius: 10px; padding: 22px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
		.progress { margin-bottom: 24px; position: relative; }
		.progress-line { position: absolute; top: 20px; left: 0; right: 0; height: 4px; background: var(--muted); border-radius: 2px; overflow: hidden; }
		.progress-fill { height: 100%; width: 0%; background: var(--brand); transition: width 400ms ease; }
		.progress-steps { display: flex; justify-content: space-between; position: relative; z-index: 1; }
		.step { width: 40px; height: 40px; background: #fff; border: 2px solid var(--muted); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--text); font-weight: 700; }
		.step.active { border-color: var(--brand); box-shadow: 0 0 0 4px rgba(253,126,20,0.15); }
		.step.done { background: var(--brand); border-color: var(--brand); color: #fff; }
		.row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
		@media (max-width: 700px){ .row { grid-template-columns: 1fr; } }
		label { display: block; font-weight: 600; margin-bottom: 6px; color: var(--text); }
		input, select, textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; }
		.small { font-size: 12px; color: #555; }
		.actions { margin-top: 18px; display:flex; gap:10px; justify-content: space-between; }
		.btn { background: var(--brand); color: #fff; border: 0; padding: 10px 18px; border-radius: 6px; cursor: pointer; box-shadow: 0 5px 15px rgba(253,126,20,0.2); }
		.btn:hover { background: #e86a0b; }
		.btn.secondary { background: #888; box-shadow:none; }
		.btn.secondary:hover { background:#666; }
		.req { color: var(--brand); }
		.step-pane { display: none; }
		.step-pane.active { display: block; }
	</style>
</head>
<body>
	<?php include 'navbar.php'; ?>
	<div class="page">
		<h1>Apply for a Loan</h1>
		<p class="subtitle">Complete the 4 steps. Your progress fills the line in our brand color.</p>

		<form id="loanWizard" class="wizard" action="submit_loan_application.php" method="POST" enctype="multipart/form-data" novalidate>
			<div class="progress">
				<div class="progress-line"><div class="progress-fill" id="loanProgressFill"></div></div>
				<div class="progress-steps">
					<div class="step active" data-step="1">1</div>
					<div class="step" data-step="2">2</div>
					<div class="step" data-step="3">3</div>
					<div class="step" data-step="4">4</div>
				</div>
			</div>

			<!-- Step 1: Personal Details -->
			<div class="step-pane active" data-pane="1">
				<div class="row">
					<div>
						<label>Full Name <span class="req">*</span></label>
						<input type="text" name="full_name" required>
					</div>
					<div>
						<label>Email <span class="req">*</span></label>
						<input type="email" name="email" required>
					</div>
					<div>
						<label>Phone <span class="req">*</span></label>
						<input type="text" name="phone" required>
					</div>
					<div>
						<label>Date of Birth <span class="req">*</span></label>
						<input type="date" name="dob" required>
					</div>
				</div>
				<div class="actions">
					<span></span>
					<button class="btn" type="button" data-next>Next</button>
				</div>
			</div>

			<!-- Step 2: Address & Employment -->
			<div class="step-pane" data-pane="2">
				<div class="row">
					<div>
						<label>Address Line <span class="req">*</span></label>
						<input type="text" name="address_line" required>
					</div>
					<div>
						<label>City <span class="req">*</span></label>
						<input type="text" name="city" required>
					</div>
					<div>
						<label>State <span class="req">*</span></label>
						<input type="text" name="state" required>
					</div>
					<div>
						<label>Pincode <span class="req">*</span></label>
						<input type="text" name="pincode" required>
					</div>
					<div>
						<label>Employment Type <span class="req">*</span></label>
						<select name="employment_type" required>
							<option value="salaried">Salaried</option>
							<option value="self_employed">Self-employed</option>
							<option value="student">Student</option>
							<option value="retired">Retired</option>
							<option value="unemployed">Unemployed</option>
						</select>
					</div>
					<div>
						<label>Monthly Income (₹)</label>
						<input type="number" step="0.01" name="monthly_income">
					</div>
					<div>
						<label>Existing Monthly Obligations (₹)</label>
						<input type="number" step="0.01" name="monthly_obligations">
					</div>
				</div>
				<div class="actions">
					<button class="btn secondary" type="button" data-prev>Back</button>
					<button class="btn" type="button" data-next>Next</button>
				</div>
			</div>

			<!-- Step 3: Loan Details -->
			<div class="step-pane" data-pane="3">
				<div class="row">
					<div>
						<label>Loan Product <span class="req">*</span></label>
						<select name="product_type" required>
							<option value="personal">Personal Loan</option>
							<option value="home">Home Loan</option>
							<option value="auto">Auto Loan</option>
							<option value="business">Business/MSME Loan</option>
							<option value="education">Education Loan</option>
						</select>
					</div>
					<div>
						<label>Amount Requested (₹) <span class="req">*</span></label>
						<input type="number" step="1" name="amount_requested" required>
					</div>
					<div>
						<label>Tenure (months) <span class="req">*</span></label>
						<input type="number" step="1" name="tenure_months" required>
					</div>
					<div>
						<label>Purpose</label>
						<textarea name="purpose" rows="3" placeholder="Describe your need"></textarea>
					</div>
				</div>
				<div class="actions">
					<button class="btn secondary" type="button" data-prev>Back</button>
					<button class="btn" type="button" data-next>Next</button>
				</div>
			</div>

			<!-- Step 4: KYC & Documents -->
			<div class="step-pane" data-pane="4">
				<div class="row">
					<div>
						<label>PAN</label>
						<input type="text" name="pan">
					</div>
					<div>
						<label>Aadhaar</label>
						<input type="text" name="aadhaar">
					</div>
					<div>
						<label>Income Proof (PDF/JPG, max 2MB) <span class="req">*</span></label>
						<input type="file" name="income_proof" accept="application/pdf,image/jpeg,image/jpg,image/png" required>
					</div>
					<div>
						<label>Bank Statement (PDF/JPG, max 2MB) <span class="req">*</span></label>
						<input type="file" name="bank_stmt" accept="application/pdf,image/jpeg,image/jpg,image/png" required>
					</div>
					<div>
						<label>KYC: ID Proof (PDF/JPG, max 2MB) <span class="req">*</span></label>
						<input type="file" name="kyc_id" accept="application/pdf,image/jpeg,image/jpg,image/png" required>
					</div>
					<div>
						<label>KYC: Address Proof (PDF/JPG, max 2MB) <span class="req">*</span></label>
						<input type="file" name="kyc_address" accept="application/pdf,image/jpeg,image/jpg,image/png" required>
					</div>
				</div>
				<div class="actions" style="justify-content:flex-start; flex-direction:column; gap:14px;">
					<label class="small"><input type="checkbox" name="consent" required> I confirm the details are correct and I agree to be contacted.</label>
					<div>
						<button class="btn secondary" type="button" data-prev>Back</button>
						<button class="btn" type="submit">Submit Application</button>
					</div>
				</div>
			</div>
		</form>
	</div>
	<?php include 'footer.php'; ?>

	<script>
	(function(){
		const form = document.getElementById('loanWizard');
		const panes = Array.from(form.querySelectorAll('.step-pane'));
		const steps = Array.from(form.querySelectorAll('.step'));
		const fill = document.getElementById('loanProgressFill');
		let current = 0;
		function updateProgress(animated = true){
			const percent = (current/(panes.length-1))*100;
			if (!animated) fill.style.transition = 'none';
			fill.style.width = percent + '%';
			if (!animated) requestAnimationFrame(()=> fill.style.transition = 'width 400ms ease');
			steps.forEach((s, i)=>{
				s.classList.toggle('active', i === current);
				s.classList.toggle('done', i < current);
			});
			panes.forEach((p, i)=> p.classList.toggle('active', i === current));
		}
		function validatePane(index){
			const required = Array.from(panes[index].querySelectorAll('[required]'));
			for (const el of required){ if (!el.checkValidity()) { el.reportValidity(); return false; } }
			return true;
		}
		form.addEventListener('click', (e)=>{
			const nextBtn = e.target.closest('[data-next]');
			const prevBtn = e.target.closest('[data-prev]');
			if (nextBtn){ if (!validatePane(current)) return; if (current < panes.length-1){ current++; updateProgress(); } }
			if (prevBtn){ if (current > 0){ current--; updateProgress(); } }
		});
		updateProgress(false);
	})();
	</script>
</body>
</html>

