<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
$isLoggedIn = isset($_SESSION['user_id']);
$accStatusLink = 'account_status.php';
if (!empty($_SESSION['last_account_application_id'])) {
	$accStatusLink = 'account_status.php?application_id='.urlencode($_SESSION['last_account_application_id']);
}
$cardStatusLink = 'card_status.php';
if (!empty($_SESSION['last_card_application_id'])) {
	$cardStatusLink = 'card_status.php?application_id='.urlencode($_SESSION['last_card_application_id']);
}
?>
<!-- Navbar Partial -->
<style>
	/* Reset and base */
	* { margin: 0; padding: 0; box-sizing: border-box; }
	html, body { width: 100%; overflow-x: hidden; font-family: "Open Sans", sans-serif; }
	/* Navbar container */
	.navbar { display: flex; justify-content: space-between; align-items: center; padding: 25px 60px; position: fixed; width: 100%; height: 80px; top: 0; left: 0; z-index: 1000; background-color: rgba(255, 255, 255, 0.98); transition: background-color 0.3s, box-shadow 0.3s; }
	/* Logo styling */
	.navbar .logo { font-size: 28px; color: rgb(0, 0, 0); font-weight: bold; }
	.navbar .logo span { color: #f4511e; }
	/* Navbar menu */
	.navbar ul { display: flex; list-style: none; }
	.navbar ul li { margin-left: 25px; }
	.navbar ul li a { color: rgb(0, 0, 0); text-decoration: none; font-size: 16px; transition: color 0.3s; }
	.navbar ul li a:hover { color: #fd7e14; border-bottom: #fd7e14 1px solid; }
	/* Social icons */
	.social-icons { display: flex; align-items: center; gap: 15px; }
	.social-icons a { color: #fd7e14; font-size: 18px; text-decoration: none; }
	.social-icons i { color: #fff; font-size: 18px; cursor: pointer; }
	/* Our Services dropdown */
	.navbar ul li.dropdown { position: relative; }
	.navbar ul li .dropdown-menu { display:none; position:absolute; top:100%; left:0; background:#fff; border:1px solid #ccc; border-radius:8px; min-width:220px; box-shadow:0 4px 12px rgba(0,0,0,0.12); padding:8px 0; }
	.navbar ul li .dropdown-menu a { display:block; padding:8px 12px; color:#000; text-decoration:none; }
	.navbar ul li .dropdown-menu a:hover { background:#f7f7f7; }
	.navbar ul li:hover .dropdown-menu { display:block; }
	/* Profile menu dropdown */
	.profile-menu { position: relative; display: inline-block; cursor: pointer; }
	.profile-menu i { font-size: 20px; padding: 8px; color: #fff; }
	.profile-menu .dropdown { display: none; position: absolute; top: 100%; right: 0; background: white; border: 1px solid #ccc; min-width: 100px; z-index: 999; }
	.profile-menu .dropdown a { display: block; padding: 8px 12px; color: black; text-decoration: none; }
	.profile-menu .dropdown a:hover { background-color: #f0f0f0; }
	.profile-menu:hover .dropdown { display: block; }
</style>
<div class="navbar" id="navbar">
	<div class="logo">Surat City Urban<span> .</span></div>
	<ul>
		<li><a href="phph.php#home">Home</a></li>
		<li><a href="phph.php#about">About Us</a></li>
		<li><a href="phph.php#how">How It Works</a></li>
		<li class="dropdown"><a href="phph.php#our">Our Services</a>
			<div class="dropdown-menu">
				<a href="learn1.php">Account Services</a>
				<a href="account_open.php">Open Account</a>
				<?php if ($isLoggedIn): ?>
				<a href="<?php echo htmlspecialchars($accStatusLink); ?>">Account Status</a>
				<?php else: ?>
				<a href="account_status.php">Account Status</a>
				<?php endif; ?>
				<hr style="margin:6px 0; border:none; border-top:1px solid #eee;">
				<a href="learn3.php">Card Services</a>
				<a href="card_apply.php">Apply for Card</a>
				<?php if ($isLoggedIn): ?>
				<a href="<?php echo htmlspecialchars($cardStatusLink); ?>">Card Status</a>
				<?php else: ?>
				<a href="card_status.php">Card Status</a>
				<?php endif; ?>
				<hr style="margin:6px 0; border:none; border-top:1px solid #eee;">
				<a href="status_center.php">Status Center</a>
				<hr style="margin:6px 0; border:none; border-top:1px solid #eee;">
				<a href="learn2.php">Loan Services</a>
				<a href="loan_apply.php">Apply for Loan</a>
				<a href="loan_status.php">Loan Status</a>
			</div>
		</li>
		<li><a href="phph.php#contact">Contact</a></li>
	</ul>
	<div class="social-icons">
		<a href="#"><i class="fab fa-facebook-f"></i></a>
		<a href="#"><i class="fab fa-twitter"></i></a>
		<a href="#"><i class="fab fa-linkedin-in"></i></a>
		<?php if ($isLoggedIn): ?>
		<div class="profile-menu">
			<i class="fa-solid fa-user"></i>
			<div class="dropdown">
				<a href="logout.php">Logout</a>
			</div>
		</div>
		<?php endif; ?>
	</div>
</div>
