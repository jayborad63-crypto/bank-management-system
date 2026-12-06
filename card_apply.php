<?php
session_start();
include 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    // Redirect to phph.php with login modal
    header('Location: phph.php?showLogin=1');
    exit();
}

$isLoggedIn = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Apply for Card</title>
	<link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;600;800&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
	<style>
		:root { --brand:#fd7e14; --muted:#eaeaea; --text:#333; }
		.page { max-width: 900px; margin: 0 auto; padding: 120px 20px 50px; font-family: 'Open Sans', sans-serif; }
		h1 { color: var(--brand); margin-bottom: 6px; }
		.subtitle { color: #000; margin-bottom: 22px; }
		.wizard { background: #fff; border: 1px solid #eee; border-radius: 10px; padding: 22px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
		/***** Progress Bar *****/
		.progress { margin-bottom: 24px; position: relative; }
		.progress-line { position: absolute; top: 20px; left: 0; right: 0; height: 4px; background: var(--muted); border-radius: 2px; overflow: hidden; }
		.progress-fill { height: 100%; width: 0%; background: var(--brand); transition: width 400ms ease; }
		.progress-steps { display: flex; justify-content: space-between; position: relative; z-index: 1; }
		.step { width: 40px; height: 40px; background: #fff; border: 2px solid var(--muted); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--text); font-weight: 700; }
		.step.active { border-color: var(--brand); box-shadow: 0 0 0 4px rgba(253,126,20,0.15); }
		.step.done { background: var(--brand); border-color: var(--brand); color: #fff; }
		/***** Form grid *****/
		.row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
		@media (max-width: 700px){ .row { grid-template-columns: 1fr; } }
		label { display: block; font-weight: 600; margin-bottom: 6px; color: var(--text); }
		input, select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; }
		.small { font-size: 12px; color: #555; }
		.actions { margin-top: 18px; display:flex; gap:10px; justify-content: space-between; }
		.btn { background: var(--brand); color: #fff; border: 0; padding: 10px 18px; border-radius: 6px; cursor: pointer; box-shadow: 0 5px 15px rgba(253,126,20,0.2); }
		.btn:hover { background: #e86a0b; }
		.btn.secondary { background: #888; box-shadow:none; }
		.btn.secondary:hover { background:#666; }
		.req { color: var(--brand); }
		#tra { text-align: center; font-size: 18px; font-weight: 600; padding: 0 0 18px; }
		#tra a { color: black; text-decoration: none; }
		#tra a:hover { color: var(--brand); }
		.step-pane { display: none; }
		.step-pane.active { display: block; }
	</style>
</head>
<body>
	<?php include 'navbar.php'; ?>
	<div class="page">
		<div id="tra"><a href="phph.php#home">Home</a> / Apply for Card</div>
		<h1>Apply for a Card</h1>
		<p class="subtitle">Complete the 4 steps. Your progress fills the line in our brand color.</p>

		<form id="cardWizard" class="wizard" action="submit_card_application.php" method="POST" enctype="multipart/form-data" novalidate>
			<div class="progress">
				<div class="progress-line"><div class="progress-fill" id="progressFill"></div></div>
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
					<div>
						<label>Father/Guardian Name</label>
						<input type="text" name="father_name">
					</div>
					<div>
						<label>Gender <span class="req">*</span></label>
						<select name="gender" required>
							<option value="">Select</option>
							<option value="male">Male</option>
							<option value="female">Female</option>
							<option value="other">Other</option>
						</select>
					</div>
					<div>
						<label>Marital Status</label>
						<select name="marital_status">
							<option value="single">Single</option>
							<option value="married">Married</option>
							<option value="widowed">Widowed</option>
							<option value="divorced">Divorced</option>
						</select>
					</div>
					<div>
						<label>Alternate Phone</label>
						<input type="text" name="alt_phone">
					</div>
					<div>
						<label>Nationality</label>
						<input type="text" name="nationality" value="India">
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
						<label>Employer Name (optional)</label>
						<input type="text" name="employer_name">
					</div>
					<div>
						<label>Job Title (optional)</label>
						<input type="text" name="job_title">
					</div>
				</div>
				<div class="actions">
					<button class="btn secondary" type="button" data-prev>Back</button>
					<button class="btn" type="button" data-next>Next</button>
				</div>
			</div>

			<!-- Step 3: Card Preferences -->
			<div class="step-pane" data-pane="3">
				<div class="row">
					<div>
						<label>Existing Account?</label>
						<select name="existing_account">
							<option value="0">No</option>
							<option value="1">Yes</option>
						</select>
					</div>
					<div>
						<label>Account Number</label>
						<input type="text" name="account_number">
					</div>
					<div>
						<label>Preferred Card <span class="req">*</span></label>
						<select name="preferred_card" required>
							<option value="debit">Debit</option>
							<option value="credit">Credit</option>
							<option value="prepaid">Prepaid</option>
						</select>
					</div>
					<div>
						<label>Desired Credit Limit (₹)</label>
						<input type="number" step="1" name="credit_limit_expected">
					</div>
					<div>
						<label>Billing Day</label>
						<select name="billing_day">
							<option value="">Select</option>
							<option value="1">1</option>
							<option value="5">5</option>
							<option value="10">10</option>
							<option value="15">15</option>
							<option value="20">20</option>
							<option value="25">25</option>
							<option value="28">28</option>
						</select>
					</div>
					<div>
						<label>Statement Delivery</label>
						<select name="statement_delivery">
							<option value="email">Email</option>
							<option value="paper">Paper</option>
							<option value="both">Both</option>
						</select>
					</div>
					<div>
						<label>Preferred Contact Method</label>
						<select name="preferred_contact_method">
							<option value="email">Email</option>
							<option value="sms">SMS</option>
							<option value="call">Phone Call</option>
						</select>
					</div>
					<div>
						<label>Add-on Cardholder Name (optional)</label>
						<input type="text" name="add_on_cardholder_name">
					</div>
					<div>
						<label>Delivery Address Same as Residence?</label>
						<select name="delivery_address_same">
							<option value="yes">Yes</option>
							<option value="no">No</option>
						</select>
					</div>
				</div>
				<div class="actions">
					<button class="btn secondary" type="button" data-prev>Back</button>
					<button class="btn" type="button" data-next>Next</button>
				</div>
			</div>

			<!-- Step 4: KYC & Consent -->
			<div class="step-pane" data-pane="4">
				<div class="row">
					<div>
						<label>PAN</label>
						<input type="text" name="pan">
					</div>
					<div>
						<label>Aadhar</label>
						<input type="text" name="aadhar">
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
		const form = document.getElementById('cardWizard');
		const panes = Array.from(form.querySelectorAll('.step-pane'));
		const steps = Array.from(form.querySelectorAll('.step'));
		const fill = document.getElementById('progressFill');
		let current = 0; // 0..3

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
			const active = panes[index];
			const required = Array.from(active.querySelectorAll('[required]'));
			for (const el of required){
				if (!el.checkValidity()) { el.reportValidity(); return false; }
			}
			return true;
		}

		form.addEventListener('click', (e)=>{
			const nextBtn = e.target.closest('[data-next]');
			const prevBtn = e.target.closest('[data-prev]');
			if (nextBtn){
				if (!validatePane(current)) return;
				if (current < panes.length-1){ current++; updateProgress(); }
			}
			if (prevBtn){
				if (current > 0){ current--; updateProgress(); }
			}
		});

		// Initialize with no animation jump to 0
		updateProgress(false);
	})();
	</script>
</body>
</html> 