<?php
session_start();
$isLoggedIn = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Card Services</title>
	<link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;600;800&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
	<style>
		/* Container */
		.card-container {
			padding: 30px;
			max-width: 1200px;
			margin: auto;
			font-family: 'Open Sans', sans-serif;
		}

		/* Breadcrumb */
		#tra {
			text-align: center;
			font-size: 18px;
			font-weight: 600;
			padding-top: 110px;
			padding-bottom: 60px;
		}
		#tra a { color: black; text-decoration: none; }
		#tra a:hover { color: #fd7e14; }

		/* Headings */
		.card-title { text-align: center; color: #fd7e14; margin-bottom: 10px; }
		.card-intro {
			text-align: center;
			max-width: 780px;
			margin: 0 auto 40px;
			font-size: 16px;
			line-height: 1.6;
			color: #000000ff;
			font-weight: 400;
		}

		/* Grid */
		.card-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
			gap: 20px;
		}
		.card-item {
			background: #fff;
			border-radius: 8px;
			padding: 18px;
			box-shadow: 0 2px 8px rgba(0,0,0,0.08);
			transition: transform 0.3s ease;
			text-align: left;
		}
		.card-item:hover { transform: translateY(-4px); }
		.card-item i { color: #fd7e14; font-size: 28px; }
		.card-item h3 { margin: 12px 0 8px; color: #fd7e14; }
		.card-item p { font-size: 15px; line-height: 1.6; color: #000; }
		.card-item ul { padding-left: 18px; color: #000; }
		.card-item li { margin: 6px 0; }

		/* CTA */
		.card-cta {
			background: #f8f8f8;
			padding: 30px;
			margin-top: 40px;
			text-align: center;
			border-radius: 8px;
		}
		.card-cta h2 { color: #fd7e14; margin-bottom: 10px; }
		.cta-btn {
			display: inline-block;
			margin-top: 12px;
			padding: 10px 22px;
			background: #fd7e14;
			color: #fff;
			border-radius: 6px;
			text-decoration: none;
			font-weight: 600;
			transition: background 0.3s ease, transform 0.2s ease;
			box-shadow: 0 5px 15px rgba(253, 126, 20, 0.2);
		}
		.cta-btn:hover { background: #e86a0b; transform: translateY(-2px); }
	</style>
</head>
<body>

	<?php include 'navbar.php'; ?>

	<div class="card-container">
		<div id="tra">
			<p><a href="#">Card Services</a> / <a href="phph.php#home">Home</a></p>
		</div>

		<h1 class="card-title">Smart, Secure, and Convenient Card Services</h1>
		<p class="card-intro">
			Access seamless payments and secure spending with our range of Debit, Credit, and Prepaid cards. Enjoy contactless payments,
			international acceptance, real-time alerts, and powerful controls to manage your cards effortlessly.
		</p>

		<div class="card-grid">
			<div class="card-item">
				<i class="fa-solid fa-credit-card"></i>
				<h3>Debit Card</h3>
				<p>Linked directly to your account for everyday spending, ATM cash withdrawals, and online payments with instant alerts.</p>
				<ul>
					<li>Contactless (Tap & Pay) enabled</li>
					<li>ATM withdrawals nationwide</li>
					<li>Instant SMS/e-mail notifications</li>
				</ul>
			</div>

			<div class="card-item">
				<i class="fa-regular fa-credit-card"></i>
				<h3>Credit Card</h3>
				<p>Flexible credit for shopping, travel, and utilities with rewards, EMIs, and easy bill payments.</p>
				<ul>
					<li>Reward points and cashbacks</li>
					<li>EMI conversion for large purchases</li>
					<li>Fuel, dining, and travel benefits</li>
				</ul>
			</div>

			<div class="card-item">
				<i class="fa-solid fa-id-card"></i>
				<h3>Prepaid Card</h3>
				<p>Load, spend, and control with ease—perfect for gifting, travel budgets, and corporate payouts.</p>
				<ul>
					<li>Set spending limits</li>
					<li>Easy top-up options</li>
					<li>Safe for online usage</li>
				</ul>
			</div>

			<div class="card-item">
				<i class="fa-solid fa-shield-halved"></i>
				<h3>Security & Controls</h3>
				<p>Advanced security with 24/7 card controls.</p>
				<ul>
					<li>Instant lock/unlock</li>
					<li>Set domestic/international usage</li>
					<li>Limit per-transaction spend</li>
				</ul>
			</div>
		</div>

		<div class="card-cta">
			<h2>Need a New Card or an Upgrade?</h2>
			<p>Apply online in minutes. Our team will assist you with documentation and activation.</p>
			<?php if ($isLoggedIn): ?>
				<a href="card_apply.php" class="cta-btn">Apply Now</a>
			<?php else: ?>
				<a href="#" onclick="showLoginModal()" class="cta-btn">Apply Now</a>
			<?php endif; ?>
		</div>
	</div>

	<?php include 'footer.php'; ?>

	<!-- Login/Registration Modal -->
	<div id="authModal" style="display: none; position: fixed; z-index: 9999; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5);">
		<div id="modalBox" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: #fff; padding: 20px; border-radius: 8px; width: 320px; max-width: 95%; text-align: center; box-shadow: 0 4px 15px rgba(0,0,0,0.3);">
			<span id="closeModal" style="float: right; font-size: 20px; cursor: pointer;">&times;</span>

			<div id="registerSection">
				<h2>Register</h2>
				<form method="POST" action="register.php">
					<input type="text" id="registerUsername" name="username" placeholder="Username" required style="width: 90%; padding: 8px; margin: 5px;"><br>
					<input type="email" id="registerEmail" name="email" placeholder="Email" required style="width: 90%; padding: 8px; margin: 5px;"><br>
					<input type="password" id="registerPassword" name="password" placeholder="Password" required style="width: 90%; padding: 8px; margin: 5px;"><br>
					<button type="submit" id="registerBtn" style="padding: 8px 12px; margin-top: 10px;">Register</button>
				</form>
				<p style="margin-top: 10px; font-size: 14px;">Already have an account? <a href="#" onclick="showLoginSection()" style="color: #fd7e14;">Login here</a></p>
			</div>

			<div id="loginSection" style="display:none;">
				<h2>Login</h2>
				<form method="POST" action="login.php">
					<input type="email" id="loginEmail" name="email" placeholder="Email" required style="width: 90%; padding: 8px; margin: 5px;"><br>
					<input type="password" id="loginPassword" name="password" placeholder="Password" required style="width: 90%; padding: 8px; margin: 5px;"><br>
					<button type="submit" id="loginBtn" style="padding: 8px 12px; margin-top: 10px;">Login</button>
				</form>
				<p style="margin-top: 10px; font-size: 14px;">Don't have an account? <a href="#" onclick="showRegisterSection()" style="color: #fd7e14;">Register here</a></p>
			</div>
		</div>
	</div>

	<script>
		// Prevent modal from being closed by clicking outside
		document.getElementById('authModal').addEventListener('click', function(e) {
			if (e.target === this) {
				e.preventDefault();
				e.stopPropagation();
				return false;
			}
		});

		// Prevent modal from being closed by escape key
		document.addEventListener('keydown', function(e) {
			if (e.key === 'Escape') {
				e.preventDefault();
				return false;
			}
		});

		function showLoginModal() {
			document.getElementById('authModal').style.display = 'block';
			showLoginSection();
		}

		function showLoginSection() {
			document.getElementById('registerSection').style.display = 'none';
			document.getElementById('loginSection').style.display = 'block';
		}

		function showRegisterSection() {
			document.getElementById('loginSection').style.display = 'none';
			document.getElementById('registerSection').style.display = 'block';
		}

		// Close modal only after successful login
		document.getElementById('closeModal').addEventListener('click', function() {
			// Only allow closing if user is logged in
			if (<?php echo $isLoggedIn ? 'true' : 'false'; ?>) {
				document.getElementById('authModal').style.display = 'none';
			}
		});

		// Handle form submissions
		document.getElementById('loginBtn').addEventListener('click', function(e) {
			e.preventDefault();
			const form = this.closest('form');
			const formData = new FormData(form);
			
			fetch('login.php', {
				method: 'POST',
				body: formData
			})
			.then(response => response.text())
			.then(data => {
				if (data.includes('success') || data.includes('dashboard')) {
					window.location.reload();
				} else {
					alert('Login failed. Please check your credentials.');
				}
			})
			.catch(error => {
				console.error('Error:', error);
				alert('An error occurred. Please try again.');
			});
		});

		document.getElementById('registerBtn').addEventListener('click', function(e) {
			e.preventDefault();
			const form = this.closest('form');
			const formData = new FormData(form);
			
			fetch('register.php', {
				method: 'POST',
				body: formData
			})
			.then(response => response.text())
			.then(data => {
				if (data.includes('success') || data.includes('dashboard')) {
					window.location.reload();
				} else {
					alert('Registration failed. Please try again.');
				}
			})
			.catch(error => {
				console.error('Error:', error);
				alert('An error occurred. Please try again.');
			});
			});
		});
	</script>

</body>
</html> 