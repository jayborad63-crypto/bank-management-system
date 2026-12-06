<?php
session_start();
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
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;600;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <title>Document</title>
    <style>

    * {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

html, body {
  width: 100%;
  overflow-x: hidden;
}


.navbar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 25px 60px;
  position: fixed;
  width: 100%;
  height: 80px;
  top: 0;
  left: 0;
  z-index: 1000;
  background-color: rgba(255, 255, 255, 0.98);
  transition: background-color 0.3s, box-shadow 0.3s;
}


.navbar .logo {
  font-size: 28px;
  color: rgb(0, 0, 0);
  font-weight: bold;
}

.navbar .logo span {
  color: #f4511e;
}

.navbar ul {
  display: flex;
  list-style: none;
}

.navbar ul li {
  margin-left: 25px;
}

.navbar ul li a {
  color: rgb(0, 0, 0);
  text-decoration: none;
  font-size: 16px;
  transition: color 0.3s;
}
.navbar ul li a:hover{
  color: #fd7e14;
  border-bottom: #fd7e14 1px solid;
}

/* Our Services dropdown */
.navbar ul li.dropdown { position: relative; }
.navbar ul li .dropdown-menu { display:none; position:absolute; top:100%; left:0; background:#fff; color:#000; border:1px solid #ddd; border-radius:8px; min-width:220px; box-shadow:0 4px 12px rgba(0,0,0,0.12); padding:8px 0; z-index:1001; }
.navbar ul li .dropdown-menu a { display:block; padding:8px 12px; color:#000; text-decoration:none; }
.navbar ul li .dropdown-menu a:hover { background:#f7f7f7; }
.navbar ul li.dropdown:hover .dropdown-menu { display:block; }

.social-icons {
  display: flex;
  gap: 15px;
}

.social-icons a {
  color: transparent;
  font-size: 18px;
}
.social-icons a {
  color: #fd7e14;
  font-size: 18px;
}
#tra{
  text-align: center;
  font-size: 18px;
  font-weight: 600;
}
#tra a{
  color: black  ;
  

}
#tra a:hover{
  color: #fd7e14;
  

}

    .footer {
      background-color: #2e3338;
      color: #ccc;
      padding: 40px 60px;
    }

    .footer-container {
      display: flex;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 40px;
    }

    .footer-section {
      flex: 1;
      min-width: 200px;
    }

    .footer-section h3 {
      margin-bottom: 20px;
      color: white;
    }

    .footer-section p,
    .footer-section a {
      font-size: 14px;
      line-height: 1.6;
      color: #ccc;
      text-decoration: none;
      display: block;
      margin-bottom: 10px;
      transition: color 0.3s ease;
    }

    .footer-section a:hover {
      color: white;
    }

    .social-icons i {
      font-size: 18px;
      margin-right: 15px;
      color: #ccc;
      cursor: pointer;
      transition: color 0.3s ease;
    }

    .social-icons i:hover {
      color: white;
    }

    .newsletter form {
      display: flex;
      align-items: center;
      background: #2e3338;
      border: 1px solid white;
      border-radius: 30px;
      overflow: hidden;
      max-width: 260px;
    }

    .newsletter input {
      flex: 1;
      padding: 10px 15px;
      border: none;
      outline: none;
      background: transparent;
      color: white;
    }

    .newsletter input::placeholder {
      color: #aaa;
    }

    .newsletter button {
      background-color: white;
      color: black;
      border: none;
      padding: 10px 20px;
      cursor: pointer;
    }

    .footer-bottom {
      border-top: 1px solid #444;
      text-align: center;
      padding: 20px 0;
      margin-top: 40px;
      font-size: 13px;
    }

    .footer-bottom a {
      color: #89d2f0;
      text-decoration: none;
    }
    body, html {
  height: 100%;
  font-family: 'Open Sans', sans-serif;

}
.con1{
  text-align: start;
  text-align: center;
  
}
.con2{
  display: flex;
  justify-content: space-evenly;
}
.con2 img{
  margin-left: 50px;
}
.mcon p{
  text-align: justify;
  margin-right: 50px;
}
.mcon h2{
  color: #fd7e14;
}
body  html {
  scroll-behavior: smooth;
}
#l{
  background-color: #fd7e14;
    color: #ffffff;
    padding: 08px 20px;
    border: none;
    border-radius: 5px;
    font-size: 1.05em;
    font-weight: 600;
    cursor: pointer;
    transition: background-color 0.3s ease, transform 0.2s ease;
    display: inline-block;
    text-decoration: none;
    box-shadow: 0 5px 15px rgba(253, 126, 20, 0.2);
    width: 220px;
}
.mmcon{
  display: flex;
  text-align: justify;
flex-direction: column-reverse;
  margin-left: 70px;
  margin-bottom: 120px;
  margin-right: -55px;

}
.mmcon h2{
  color: #fd7e14;
}
.mcom img{
  margin-left: 30px;
}
.profile-menu {
    position: relative;
    display: inline-block;
    cursor: pointer;
}

.profile-menu i {
    font-size: 20px;
    padding: 8px;
}

.profile-menu .dropdown {
    display: none;
    position: absolute;
    top: 100%; /* below the icon */
    right: 0;
    background: white;
    border: 1px solid #ccc;
    min-width: 100px;
    z-index: 999;
}

.profile-menu .dropdown a {
    display: block;
    padding: 8px 12px;
    color: black;
    text-decoration: none;
}

.profile-menu .dropdown a:hover {
    background-color: #f0f0f0;
}

/* Show dropdown when hovering over profile-menu */
.profile-menu:hover .dropdown {
    display: block;
}
.social-icons {
    display: flex;
    align-items: center;
    gap: 15px;
}

.social-icons i {
    font-size: 18px;
    color: white;
    cursor: pointer;
}

.profile-dropdown {
    position: relative;
    display: inline-block;
}

.dropdown-content {
    display: none;
    position: absolute;
    top: 25px; /* adjust so it’s right under the icon */
    right: 0;
    background-color: #fff;
    min-width: 100px;
    box-shadow: 0px 4px 8px rgba(0,0,0,0.2);
    z-index: 1;
}

.dropdown-content a {
    color: black;
    padding: 8px 12px;
    text-decoration: none;
    display: block;
}

.dropdown-content a:hover {
    background-color: #ddd;
}

.profile-dropdown:hover .dropdown-content {
    display: block;
}


    </style>
</head>
<body>
    
    <div class="navbar" id="navbar">
      <div class="logo">Surat City Urban<span> .</span></div>
      <ul>
        <li><a href="phph.php #home">Home</a></li>
        <li><a href="phph.php #about">About Us</a></li>
        <li><a href="phph.php #how">How It Works</a></li>
        <li class="dropdown"><a href="phph.php #our">Our Services</a>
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
            <a href="learn2.php">Loan Services</a>
            <a href="loan_apply.php">Apply for Loan</a>
            <a href="loan_status.php">Loan Status</a>
            <hr style="margin:6px 0; border:none; border-top:1px solid #eee;">
            <a href="status_center.php">Status Center</a>
          </div>
        </li>
        <li><a href="phph.php #contact">Contact</a></li>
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

    <br><br><br><br><br><br>
    <div id="tra">
    <p><a href="#">Account Services</a> / <a href="phph.php #home">Home</a></p>
    </div>
    <br><br>
    <div class="content">
      <div class="con1">At Surat City Urban, our account services are designed to provide you with complete control and convenience over your banking needs. 
                        <br>From real-time balance updates and transaction tracking to secure fund transfers and instant alerts,we ensure your account is always within reach.
                        <br> You can easily update personal details, request cheque books, download statements, and manage service requests—all without visiting a branch. 
                        <br> Our platform is built for speed, security, and simplicity, backed by a dedicated support team ready to assist you at every step.
      </div>
      <br><br><br>
      <div class="con2">
        <img src="j.webp" alt="" srcset="">
        <div class="mcon">
        <h2>Saving Bank Account</h2>
        <br>
        <p>A Savings Account at [Your Bank Name] offers a safe and convenient way to grow your money while giving you easy access to your funds. Earn attractive interest rates, enjoy zero or low minimum balance options, and get real-time updates on your account activity. With secure online and mobile banking, fund transfers, and automatic bill payments, managing your savings has never been easier. Whether you're planning for future goals or building a financial cushion, our savings account helps you stay on track with ease and flexibility. We prioritize your financial well-being with services designed to match your lifestyle and needs. Instant alerts, easy statement access, and round-the-clock support ensure you’re always in control of your savings. Experience a seamless and secure way to save, backed by the trust and reliability of [Your Bank Name].
</p>
<br>
        <?php if ($isLoggedIn): ?>
            <a href="account_open.php" id="l">Open Saving Account</a>
        <?php else: ?>
            <a href="#" onclick="showLoginModal()" id="l">Open Saving Account</a>
        <?php endif; ?>
</div>
      </div>
    </div>
     <br><br><br><br><br>
     <div class="g">
      <div class="con2" id="j">
        <div class="mmcon">
          
        <?php if ($isLoggedIn): ?>
            <a href="account_open.php" id="l">Open Current Account</a>
        <?php else: ?>
            <a href="#" onclick="showLoginModal()" id="l">Open Current Account</a>
        <?php endif; ?>
        <br>
        <p>A Current Account at [Your Bank Name] is ideal for businesses and individuals who require frequent and flexible transactions. It offers unlimited withdrawals, quick fund transfers, and real-time balance updates to keep your operations smooth and efficient. With cheque book facility, overdraft options, and seamless integration with online banking, our current account is designed to support your daily financial needs. Get 24/7 access to your funds and manage transactions with complete control and confidence.
Stay informed with instant transaction alerts and downloadable statements.
Enjoy priority service and dedicated relationship management for business clients.
Open your current account easily with minimal documentation and fast processing.
Experience secure banking built around the speed your business demands.
        </p> <br>
        <h2>Current Bank Account</h2>
        
       </div>
        <div class="mcon">
        <img src="m.jpg" alt="" srcset="">
<br>
</div></div>
      </div>
    </div>
         <div class="con2">
        <img src="j(1).jpg" alt="" srcset="">
        <div class="mcon">
        <h2>Fix Deposite Account</h2>   
        <br>
        <p>A Fixed Deposit Account at [Your Bank Name] helps you grow your savings securely with guaranteed returns. Lock in your funds for a chosen tenure and earn higher interest rates than a regular savings account. With flexible deposit options, premature withdrawal facility, and auto-renewal services, your investment stays both safe and convenient. Ideal for financial planning, our fixed deposit account gives you stability, peace of mind, and better returns over time.
Choose from short-term or long-term deposit plans tailored to your goals.
Enjoy additional interest benefits for senior citizens and loyal customers.
Track your deposits and maturity dates easily through our digital platforms.
Invest confidently with the backing of a trusted and reliable banking partner
</p>
<br>
        <?php if ($isLoggedIn): ?>
            <a href="account_open.php" id="l">Open Saving Account</a>
        <?php else: ?>
            <a href="#" onclick="showLoginModal()" id="l">Open Saving Account</a>
        <?php endif; ?>
</div>
      </div>
    </div>
    <br><br><br><br>
  <footer class="footer">
    <div class="footer-container">
      <div class="footer-section about">
        <h3>About Us</h3>
        <p>We are dedicated to providing reliable and secure financial services.
With years of experience, we support individuals, families, and businesses.
Our focus is on simplicity, trust, and long-term value.
We continue to grow with technology and customer needs.</p>
      </div>

      <div class="footer-section links">
        <h3>Quick Links</h3>
            <a href="phpp.php #home">Home</a></li>
            <a href="phph.php #about">About Us</a></li>
            <a href="phph.php #how">How It Works</a></li>
            <a href="phph.php #our">Our Services</a></li>
            <a href="phph.php #contact">Contact</a></li>
      </div>

      <div class="footer-section social">
        <h3>Follow Us</h3>
        <div class="social-icons">
          <i class="fab fa-facebook-f"></i>
          <i class="fab fa-twitter"></i>
          <i class="fab fa-instagram"></i>
          <i class="fab fa-linkedin-in"></i>
        </div>
      </div>

      <div class="footer-section newsletter">
        <h3>Subscribe Newsletter</h3>
        <form>
          <input type="email" placeholder="Enter Email" required />
          <button type="submit">Send</button>
        </form>
      </div>
    </div>

    <div class="footer-bottom">
      <p>Copyright ©2025 All rights reserved | This template is made with <span style="color:red;">❤</span> by <a href="https://colorlib.com" target="_blank">Colorlib</a></p>
    </div>
  </footer>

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
  </script>

</body>
</html>