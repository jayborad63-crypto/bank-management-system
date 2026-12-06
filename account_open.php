<?php
session_start();
include 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    // Redirect to phph.php with login modal
    header('Location: phph.php?showLogin=1');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<title>Open Account</title>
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
		input, select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; }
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
		<h1>Open Account</h1>
		<p class="subtitle">Complete the 4 steps. Your progress fills the line in our brand color.</p>

		<form id="accountWizard" class="wizard" action="submit_account_application.php" method="POST" enctype="multipart/form-data" novalidate>
			<div class="progress">
				<div class="progress-line"><div class="progress-fill" id="accProgressFill"></div></div>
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
						<label>Address Line 1 <span class="req">*</span></label>
						<input type="text" name="address_line1" required>
					</div>
					<div>
						<label>Address Line 2</label>
						<input type="text" name="address_line2">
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

			<!-- Step 3: Account Preferences -->
			<div class="step-pane" data-pane="3">
				<div class="row">
					<div>
						<label>Account Type <span class="req">*</span></label>
						<select name="account_type" required>
							<option value="savings">Savings</option>
							<option value="current">Current</option>
							<option value="salary">Salary</option>
							<option value="student">Student</option>
						</select>
					</div>
					<div>
						<label>Preferred Branch</label>
						<input type="text" name="branch">
					</div>
					<div>
						<label>Initial Deposit (₹)</label>
						<input type="number" step="0.01" name="initial_deposit">
					</div>
					<div>
						<label><input type="checkbox" name="opt_debit_card" value="1" checked> Issue Debit Card</label>
						<label><input type="checkbox" name="opt_net_banking" value="1" checked> Enable Net Banking</label>
					</div>
				</div>
				<div class="actions">
					<button class="btn secondary" type="button" data-prev>Back</button>
					<button class="btn" type="button" data-next>Next</button>
				</div>
			</div>

			<!-- Step 4: KYC & Consent -->
			<div class="step-pane" data-pane="4">
				<h3 style="margin-bottom: 20px;">Identity Verification</h3>
				<div class="row">
					<div style="grid-column: span 2;">
						<label>Aadhaar Card (Front & Back) <span class="req">*</span></label>
						<div class="document-upload-container" style="border: 2px dashed #ddd; padding: 20px; border-radius: 8px; text-align: center; cursor: pointer;" id="aadhaarUploadContainer">
							<div id="aadhaarUploadContent">
								<i class="fas fa-cloud-upload-alt" style="font-size: 36px; color: #666; margin-bottom: 10px;"></i>
								<p style="margin: 5px 0;">Click to upload Aadhaar Card</p>
								<p class="small" style="margin: 0;">(JPG, PNG or PDF, max 5MB)</p>
							</div>
							<img id="aadhaarPreview" src="#" alt="Aadhaar Preview" style="max-width: 100%; max-height: 200px; display: none; margin-top: 10px;">
							<input type="file" id="aadhaar_card" name="aadhaar_card" accept="image/jpeg,image/png,application/pdf" style="display: none;" required>
						</div>
						<div id="aadhaarError" class="error-message" style="color: #dc3545; font-size: 0.875em; margin-top: 5px; display: none;"></div>
					</div>

					<div style="grid-column: span 2; margin-top: 20px;">
						<label>PAN Card <span class="req">*</span></label>
						<div class="document-upload-container" style="border: 2px dashed #ddd; padding: 20px; border-radius: 8px; text-align: center; cursor: pointer;" id="panUploadContainer">
							<div id="panUploadContent">
								<i class="fas fa-cloud-upload-alt" style="font-size: 36px; color: #666; margin-bottom: 10px;"></i>
								<p style="margin: 5px 0;">Click to upload PAN Card</p>
								<p class="small" style="margin: 0;">(JPG, PNG or PDF, max 5MB)</p>
							</div>
							<img id="panPreview" src="#" alt="PAN Preview" style="max-width: 100%; max-height: 200px; display: none; margin-top: 10px;">
							<input type="file" id="pan_card" name="pan_card" accept="image/jpeg,image/png,application/pdf" style="display: none;" required>
						</div>
						<div id="panError" class="error-message" style="color: #dc3545; font-size: 0.875em; margin-top: 5px; display: none;"></div>
					</div>

					<div style="grid-column: span 2; margin-top: 20px;">
						<label>PAN Number <span class="req">*</span></label>
						<input type="text" name="pan" id="pan_number" style="text-transform: uppercase;" pattern="[A-Z]{5}[0-9]{4}[A-Z]{1}" title="Please enter a valid PAN number (e.g., ABCDE1234F)" required>
					</div>
					<div>
						<label>Aadhaar</label>
						<input type="text" name="aadhaar">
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
		// Document upload functionality
		document.addEventListener('DOMContentLoaded', function() {
			// Aadhaar Card Upload
			const aadhaarContainer = document.getElementById('aadhaarUploadContainer');
			const aadhaarInput = document.getElementById('aadhaar_card');
			const aadhaarPreview = document.getElementById('aadhaarPreview');
			const aadhaarContent = document.getElementById('aadhaarUploadContent');
			const aadhaarError = document.getElementById('aadhaarError');

			setupFileUpload(aadhaarContainer, aadhaarInput, aadhaarPreview, aadhaarContent, aadhaarError, 'aadhaar');

			// PAN Card Upload
			const panContainer = document.getElementById('panUploadContainer');
			const panInput = document.getElementById('pan_card');
			const panPreview = document.getElementById('panPreview');
			const panContent = document.getElementById('panUploadContent');
			const panError = document.getElementById('panError');

			setupFileUpload(panContainer, panInput, panPreview, panContent, panError, 'pan');

			// PAN Number auto-format
			const panNumberInput = document.getElementById('pan_number');
			if (panNumberInput) {
				panNumberInput.addEventListener('input', function(e) {
					this.value = this.value.toUpperCase();
				});
			}

			// Form validation
			const form = document.getElementById('accountWizard');
			if (form) {
				form.addEventListener('submit', function(e) {
					let isValid = true;
					
					// Validate Aadhaar
					if (aadhaarInput.files.length === 0) {
						showError(aadhaarError, 'Please upload your Aadhaar card');
						isValid = false;
					}

					// Validate PAN
					if (panInput.files.length === 0) {
						showError(panError, 'Please upload your PAN card');
						isValid = false;
					}

					// Validate PAN number format
					const panNumber = document.getElementById('pan_number');
					if (panNumber && !/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/.test(panNumber.value)) {
						showError(panNumber.nextElementSibling, 'Please enter a valid PAN number');
						isValid = false;
					}

					if (!isValid) {
						e.preventDefault();
						// Scroll to first error
						const firstError = document.querySelector('.error-message:not([style*="display: none"])');
						if (firstError) {
							firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
						}
					}
				});
			}

			// File upload setup function
			function setupFileUpload(container, input, preview, content, errorElement, type) {
				// Click to select file
				container.addEventListener('click', function() {
					input.click();
				});

				// Handle file selection
				input.addEventListener('change', function(e) {
					if (this.files && this.files[0]) {
						handleFileUpload(this.files[0], preview, content, errorElement, type);
					}
				});

				// Drag and drop functionality
				['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
					container.addEventListener(eventName, preventDefaults, false);
				});

				function preventDefaults(e) {
					e.preventDefault();
					e.stopPropagation();
				}

				['dragenter', 'dragover'].forEach(eventName => {
					container.addEventListener(eventName, highlight, false);
				});

				['dragleave', 'drop'].forEach(eventName => {
					container.addEventListener(eventName, unhighlight, false);
				});

				function highlight() {
					container.classList.add('dragover');
				}

				function unhighlight() {
					container.classList.remove('dragover');
				}

				// Handle dropped files
				container.addEventListener('drop', function(e) {
					const dt = e.dataTransfer;
					const file = dt.files[0];
					if (file) {
						input.files = dt.files;
						handleFileUpload(file, preview, content, errorElement, type);
					}
				}, false);
			}

			// Handle file upload and preview
			function handleFileUpload(file, preview, content, errorElement, type) {
				// Validate file type
				const validTypes = ['image/jpeg', 'image/png', 'application/pdf'];
				if (!validTypes.includes(file.type)) {
					showError(errorElement, 'Invalid file type. Please upload JPG, PNG, or PDF files only.');
					return;
				}

				// Validate file size (5MB)
				const maxSize = 5 * 1024 * 1024; // 5MB
				if (file.size > maxSize) {
					showError(errorElement, 'File is too large. Maximum size is 5MB.');
					return;
				}

				// Clear any previous errors
				hideError(errorElement);

				// Show preview for images
				if (file.type.startsWith('image/')) {
					const reader = new FileReader();
					reader.onload = function(e) {
						preview.src = e.target.result;
						preview.style.display = 'block';
						content.style.display = 'none';
					};
					reader.readAsDataURL(file);
				} else if (file.type === 'application/pdf') {
					// Show PDF icon for PDF files
					preview.src = 'data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI0OCIgaGVpZ2h0PSI0OCIgZmlsbD0iI2YkN2UxNCIgdmlld0JveD0iMCAwIDE2IDE2Ij48cGF0aCBkPSJNMTQgNHYxMGEyIDIgMCAwIDEtMiAySDJhMiAyIDAgMCAxLTItMlY0aDJ2MTJoMTBWMTRoMlptLTItM2gtMlYzYTQgNCAwIDAgMC00LTRIMnYxYzAtLjU1LjQ1LTEgMS0xaDl2M2gydjFaIi8+PC9zdmc+';
					preview.style.display = 'block';
					content.style.display = 'none';
				}

				// Show file info
				const fileInfo = document.createElement('div');
				fileInfo.className = 'uploaded-file';
				fileInfo.innerHTML = `
					<i class="fas fa-check-circle"></i>
					<span>${file.name} (${formatFileSize(file.size)})</span>
				`;
				container.appendChild(fileInfo);
			}

			// Helper functions
			function showError(element, message) {
				if (element) {
					element.textContent = message;
					element.style.display = 'block';
				}
			}

			function hideError(element) {
				if (element) {
					element.style.display = 'none';
				}
			}

			function formatFileSize(bytes) {
				if (bytes === 0) return '0 Bytes';
				const k = 1024;
				const sizes = ['Bytes', 'KB', 'MB', 'GB'];
				const i = Math.floor(Math.log(bytes) / Math.log(k));
				return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
			}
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