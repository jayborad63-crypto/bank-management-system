<?php
session_start();
include 'db.php';

$isLoggedIn = isset($_SESSION['user_id']);
$accStatusLink = 'account_status.php';
if (!empty($_SESSION['last_account_application_id'])) {
	$accStatusLink = 'account_status.php?application_id='.urlencode($_SESSION['last_account_application_id']);
}
$cardStatusLink = 'card_status.php';
if (!empty($_SESSION['last_card_application_id'])) {
	$cardStatusLink = 'card_status.php?application_id='.urlencode($_SESSION['last_card_application_id']);
}

// Function to check if user is logged in and show appropriate message
function checkLoginStatus() {
    global $isLoggedIn;
    if (!$isLoggedIn) {
        return '<div class="login-required" style="background: #fff3cd; border: 1px solid #ffeaa7; color: #856404; padding: 15px; border-radius: 8px; margin: 15px 0; text-align: center;">
            <i class="fa-solid fa-lock" style="margin-right: 8px;"></i>
            <strong>Login Required</strong><br>
            Please <a href="#" onclick="showLoginModal()" style="color: #fd7e14; text-decoration: underline;">login</a> or <a href="#" onclick="showRegisterModal()" style="color: #fd7e14; text-decoration: underline;">register</a> to access this feature.
        </div>';
    }
    return '';
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Banker Slider</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;600;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="ph.css?v=1.1">


  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Open Sans', sans-serif;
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

    /* Our Services dropdown */
    .navbar ul li.dropdown { position: relative; }
    .navbar ul li .dropdown-menu { display: none; position: absolute; top: 100%; left: 0; background: #fff; color: #000; border: 1px solid #ddd; border-radius: 8px; min-width: 240px; box-shadow: 0 4px 12px rgba(0,0,0,0.12); padding: 8px 0; z-index: 1001; }
    .navbar ul li .dropdown-menu a { display: block; padding: 8px 12px; color: #000; text-decoration: none; }
    .navbar ul li .dropdown-menu a:hover { background: #f7f7f7; }
    .navbar ul li.dropdown:hover .dropdown-menu { display: block; }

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

    .main-content.blocked {
      pointer-events: none;
      user-select: none;
    }

    .content {
      height: 200vh;
      padding: 20px;
      background: linear-gradient(#e0e0e0, #c0c0c0);
    }

    .overlay {
      position: fixed;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(0, 0, 0, 0.85);
      display: none;
      justify-content: center;
      align-items: center;
      z-index: 9999;
    }

    .modal {
      background: #fff;
      padding: 30px;
      border-radius: 10px;
      width: 300px;
      text-align: center;
    }

    #pqr {
      display: block;
      width: 90%;
      margin: 10px auto;
      padding: 8px;
    }

    #xyz {
      padding: 10px 20px;
      margin-top: 10px;
    }

    .error {
      color: red;
      font-size: 14px;
    }

/* Full-screen background */
#authModal {
    display: none;
    position: fixed;
    z-index: 9999;
    top: 0; 
    left: 0;
    width: 100%; 
    height: 100%;
    background-color: rgba(0,0,0,0.5);
}

/* Centered modal box */
#modalBox {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    
    background: #fff;
    padding: 20px;
    border-radius: 8px;
    width: 320px;
    max-width: 95%;
    text-align: center;
    box-shadow: 0 4px 15px rgba(0,0,0,0.3);
}

    
/* Close button (X) */
#closeModal {
    float: right;
    font-size: 20px;
    cursor: pointer;
}

/* Registration section inputs */
#registerUsername,
#registerEmail,
#registerPassword {
    width: 90%;
    padding: 8px;
    margin: 5px;
}

/* Registration button */
#registerBtn {
    padding: 8px 12px;
    margin-top: 10px;
}

/* Login section inputs */
#loginEmail,
#loginPassword {
    width: 90%;
    padding: 8px;
    margin: 5px;
}

/* Login button */
#loginBtn {
    padding: 8px 12px;
    margin-top: 10px;
}
.user-menu {
    position: relative;
    display: inline-block;
}
.logout-dropdown {
    display: none;
    position: absolute;
    top: 25px;
    right: 0;
    background: white;
    color: black;
    padding: 5px 10px;
    border-radius: 5px;
    box-shadow: 0px 2px 5px rgba(0,0,0,0.2);
}
.user-menu:hover .logout-dropdown {
    display: block;
}
.logout-dropdown a {
    color: black;
    text-decoration: none;
}
.logout-dropdown a:hover {
    text-decoration: underline;
}


  </style>

</head>

<body>

    <section id="home">
  <div class="hero">
    <!-- Navbar -->
    <div class="navbar" id="navbar">
      <div class="logo">Surat City Urban<span> .</span></div>
      <ul>
        <li><a href="#home">Home</a></li>
        <li><a href="#about">About Us</a></li>
        <li><a href="#how">How It Works</a></li>
        <li class="dropdown"><a href="#our">Our Services</a>
          <div class="dropdown-menu">
            <a href="learn1.php">Account Services</a>
            <a href="account_open.php">Open Account</a>
            <?php if($isLoggedIn): ?>
            <a href="<?php echo htmlspecialchars($accStatusLink); ?>">Account Status</a>
            <?php else: ?>
            <a href="account_status.php">Account Status</a>
            <?php endif; ?>
            <hr style="margin:6px 0; border:none; border-top:1px solid #eee;">
            <a href="learn3.php">Card Services</a>
            <a href="card_apply.php">Apply for Card</a>
            <?php if($isLoggedIn): ?>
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
        <li><a href="#contact">Contact</a></li>
      </ul>
      <div class="social-icons">
        <a href="#"><i class="fab fa-facebook-f"></i></a>
        <a href="#"><i class="fab fa-twitter"></i></a>
        <a href="#"><i class="fab fa-linkedin-in"></i></a>
        <div style="position: relative;">
    <?php if($isLoggedIn): ?>
        <div class="user-menu">
            <i class="fa-solid fa-user" style="cursor:pointer;"></i>
            <div class="logout-dropdown">
                <a href="logout.php">Logout</a>
            </div>
        </div>
    <?php endif; ?>
</div>
      </div>
    </div>

    <!-- Slides -->
    <div class="slides" id="slides">
      <div class="slide">
        <h1>FINANCING SOLUTIONS</h1>
        <p>We are dedicated to providing reliable and secure financial solutions to your finance !!</p>
      </div>
      <div class="slide">
        <h1>WE SUPPORT YOUR GROWTH</h1>
        <p>Unlock the potential of your business with our financial tools. Trusted by thousands to deliver results and reliability.</p>
      </div>
      <div class="slide">
        <h1>EXPERT ADVICE YOU CAN TRUST</h1>
        <p>Our advisors are here to guide your financial journey. Personalized strategies that work for your goals.</p>
      </div>
    </div>

    <!-- Dots -->
    <div class="carousel-dots">
      <div class="dot active" onclick="moveToSlide(0)"></div>
      <div class="dot" onclick="moveToSlide(1)"></div>
      <div class="dot" onclick="moveToSlide(2)"></div>
    </div>

    <!-- Scroll Icon -->
    <div class="scroll-icon"></div>
  </div>
  </section>

  <br><br><br><br>
  <div class="con">
    <div class="box">
      <img src="001-wallet.svg" alt="Wallet" class="icon">
      <h3>Money Savings</h3>
      <p>
        A savings account is a type of bank account that allows you to safely save money while earning interest.</p>
    </div>
    <div class="box">
      <img src="004-cart.svg" alt="Shopping Cart" class="icon">
      <h3>Online Shoppings</h3>
      <p>Enjoy a safe and convenient way to shop online using our secure payment gateway
        You can shop online and pay with a checking account, although it is less common than using a credit or debit card.
        </p>
    </div>
    <div class="box">
      <img src="006-credit-card.svg" alt="Credit Card" class="icon">
      <h3>Credit / Debit Cards</h3>
      
      <p>Access global and local purchases with ease through our reliable card services.</p>
    </div>
  </div>

  <br><br><br>
<section id="about"><br>
  <div class="about-wrapper">
    <div class="about-header">
      <h2>About Us</h2>
      <p>
      <p>We are committed to helping you achieve your financial goals with trust and transparency. 
        Our bank offers a range of services including savings accounts, current accounts, loans, and fixed deposits.
        With a strong focus on customer satisfaction, we aim to provide secure, convenient, and innovative banking solutions.</p>
    </div>

    <div class="about-content">
      <div class="about-image">
        <img src="hero_1.jpg.webp" alt="About Image">
      </div>
      <div class="about-text">
        <h3>We Solve Your Financial Problem</h3>
        <p>
            Surat City Urban is a financial institution committed to delivering dependable and efficient banking solutions to individuals, families,
             and businesses. We focus on maintaining high standards of transparency, compliance, and customer service while adapting to the evolving needs of the
             financial sector. <br><br>With a combination of experienced professionals and modern technology, we provide secure and accessible services designed to support effective financial management.
              Our approach emphasizes reliability, operational excellence, and long-term relationships built on trust and consistent performance.
        </p>
      </div>
    </div>
  </div></section>
  <br><br><br>

  <section class="how-it-works-section" id="how">
    <h2 class="section-title">How It Works</h2>
    <p class="section-description">A small river named Duden flows by their place and supplies it with the necessary regellalia.</p>

    <div class="split-slider-container">
      <div class="split-slider-image-display">
        <img src="001-wallet.svg" alt="Online Applications" class="active">
        <img src="004-cart.svg" alt="Get an approval">
        <img src="006-credit-card.svg" alt="Card delivery">
      </div>

      <div class="split-slider-content-wrapper">
        <div class="split-slider-content">
          <div class="content-item active">
            <span class="step-number">01.</span>
            <h3 class="step-title">Online Applications</h3>
            <p class="step-description">A small river named Duden flows by their place <br>and supplies it with the necessary regellalia. It is abstract <br> paradisematic country, in which roasted parts of <br> sentences fly into your mouth.</p>
            <button class="learn-more-btn">Learn More</button>
          </div>

          <div class="content-item">
            <span class="step-number">02.</span>
            <h3 class="step-title">Get an approval</h3>
            <p class="step-description">A small river named Duden flows by their place <br>and supplies with the necessary regellalia. It is a paradisematic <br> country, in which roasted parts of sentences <br> fly into your mouth.</p>
            <button class="learn-more-btn">Learn More</button>
          </div>

          <div class="content-item">
            <span class="step-number">03.</span>
            <h3 class="step-title">Card delivery</h3>
            <p class="step-description">A small river named Duden flows by their place and <br>supplies it with the necessary regellalia. It is a paradisematic country,<br> in which roasted parts of sentences fly <br>into your mouth.</p>
            <button class="learn-more-btn">Learn More</button>
          </div>
        </div>
      </div>

      <div class="split-slider-controls">
        <button class="arrow-btn prev-arrow">&#8592;</button>
        <button class="arrow-btn next-arrow">&#8594;</button>
      </div>
    </div>
  </section>
  <br><br><br>

  <section class="services-section" id="our">
    <h2 class="section-title">Our Services</h2>
<br><br>
    <div class="services-grid">
      <div class="service-item">
        <div class="service-icon">
          <img src="account1.avif" alt="Business Consulting Icon">
        </div>
        <h3 class="service-title">Account Services</h3>
        <p class="service-description">We offer a range of account options to meet the needs of individuals, families, and businesses</p>
        <a href="learn1.php" class="learn-more-link">Learn More</a>
      </div>

      <div class="service-item">
        <div class="service-icon">
          <img src="loan.avif" alt="Credit Card Icon">
        </div>
        <h3 class="service-title">Loan Services</h3>
        <p class="service-description">We support your dreams by offering quick, easy, and transparent loan services</p>
      <br>  <a href="learn2.php" class="learn-more-link">Learn More</a>
      </div>

      <div class="service-item">
        <div class="service-icon">
          <img src="card.avif" alt="Insurance Consulting Icon">
        </div>
        <h3 class="service-title">Card Services</h3>
        <p class="service-description">Power your payments with secure and widely accepted card services.</p>
        <br><a href="learn3.php" class="learn-more-link" >Learn More</a>
      </div>

      <div class="service-item">
        <div class="service-icon">
          <img src="check.webp" alt="Status Check Icon">
        </div>
        <h3 class="service-title">Status Check</h3>
        <p class="service-description">Quickly check your Account or Card application status in one place.</p>
        <a href="status_center.php" class="learn-more-link">Open Status Center</a>
      </div>

    </div>
  </section>

  <section class="happy-customers-section">
    <h2 class="section-title">Happy Customers</h2>
    <div class="testimonial-slider-container">
      <div class="testimonial-slider-wrapper">
        <div class="testimonial-slide">
          <p class="testimonial-quote">“Even the all-powerful Pointing has no <br>control about the blind texts ibrt <br>is an almost unorthographic life One day <br>however a small line of blind text by thebr
            <br> name of Lorem Ipsum decided to leave <br>for the far World of Grammar.”
          </p>
          <div class="customer-info">
            <span class="customer-name">Robert Spears</span>
          </div>
        </div>
        <div class="testimonial-slide">
          <p class="testimonial-quote">“Far far away, behind the word mountains, far from <br> the countries Vokalia and Consonantia, there live <br> the blind texts. Separated they live in Bookmarksgrove <br>right at the coast of the Semantics, a large language ocean.”</p>
          <div class="customer-info">
            <span class="customer-name">Jane Doe</span>
          </div>
        </div>
        <div class="testimonial-slide">
          <p class="testimonial-quote">“A wonderful serenity has taken possession of my entire soul, <br>like these sweet mornings of spring which I enjoy <br>with my whole heart. I am alone, and feel the charm <br>of existence in this spot, which was created for the blissbr
            <br> of souls like mine.”
          </p>
          <div class="customer-info">
            <span class="customer-name">Peter Jones</span>
          </div>
        </div>
      </div>
      <div class="slider-navigation">
        <span class="dot active" data-slide="0"></span>
        <span class="dot" data-slide="1"></span>
        <span class="dot" data-slide="2"></span>
      </div>
    </div>
  </section>
<br>
  <section class="contact-us-section" id="contact">
    <h2 class="section-title">Contact Us</h2>
    <br><br>
    <div class="contact-info-grid">
      <div class="contact-info-item">
        <div class="contact-icon">
          <img src="address2.jpg" alt="Location Icon">
        </div>
        <p>203 Fake St. Mountain View, San Francisco, California, USA</p>
      </div>
      <div class="contact-info-item">
        <div class="contact-icon">
          <img src="phone-number-svgrepo-com.svg" alt="Phone Icon">
        </div>
        <p>+1 232 3235 324</p>
      </div>
      <div class="contact-info-item">
        <div class="contact-icon">
          <img src="email.png" alt="Email Icon">
        </div>
        <p>youremail@domain.com</p>
      </div>
    </div>

    <h3 class="contact-form-title">Contact Form</h3>
    <div class="contact-form-container">
      <?php echo checkLoginStatus(); ?>
      <?php if ($isLoggedIn): ?>
        <form action="contact.php" method="POST" class="contact-form">
          <div class="form-row">
            <div class="form-group">
              <label for="first-name">First Name</label>
              <input type="text" id="first-name" name="first_name" placeholder="" required>
            </div>
            <div class="form-group">
              <label for="last-name">Last Name</label>
              <input type="text" id="last-name" name="last_name" placeholder="" required>
            </div>
          </div>

          <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="" required>
          </div>

          <div class="form-group">
            <label for="subject">Subject</label>
            <input type="text" id="subject" name="subject" placeholder="" required>
          </div>

          <div class="form-group">
            <label for="message">Message</label>
            <textarea id="message" name="message" rows="7" placeholder="Write your notes or questions here..." required></textarea>
          </div>

          <button type="submit" class="send-message-btn">Send Message</button>
        </form>
      <?php endif; ?>
    </div>
  </section>
<br><br>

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
            <a href="#home">Home</a></li>
            <a href="#about">About Us</a></li>
            <a href="#how">How It Works</a></li>
            <a href="#our">Our Services</a></li>
            <a href="#contact">Contact</a></li>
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
        <?php if ($isLoggedIn): ?>
          <form>
            <input type="email" placeholder="Enter Email" required />
            <button type="submit">Send</button>
          </form>
        <?php else: ?>
          <div class="login-required" style="background: #fff3cd; border: 1px solid #ffeaa7; color: #856404; padding: 10px; border-radius: 6px; text-align: center; font-size: 14px;">
            <i class="fa-solid fa-lock" style="margin-right: 5px;"></i>
            <a href="#" onclick="showLoginModal()" style="color: #fd7e14; text-decoration: underline;">Login</a> to subscribe
          </div>
        <?php endif; ?>
      </div>
    </div>

    <div class="footer-bottom">
      <p>Copyright ©2025 All rights reserved | The Surat City Urbun Co-Op  <span style="color:red;"> ❤</span><a href="#home" target="_blank"> </a></p>
      <a href="logout.php"> hey</a>

    </div>
  </footer>

<?php if (isset($_GET['error'])): ?>
    <p id="loginError" style="color:red; font-size:14px;">
        <?php echo htmlspecialchars($_GET['error']); ?>
    </p>
<?php endif; ?>


<!-- Registration/Login Modal -->
<div id="authModal">
    <div id="modalBox">
        <span id="closeModal">&times;</span>

        <div id="registerSection">
            <h2>Register</h2>
            <form method="POST" action="register.php">
                <input type="text" id="registerUsername" name="username" placeholder="Username" required><br>
                <input type="email" id="registerEmail" name="email" placeholder="Email" required><br>
                <input type="password" id="registerPassword" name="password" placeholder="Password" required><br>
                <button type="submit" id="registerBtn">Register</button>
            </form>
            <p style="margin-top: 10px; font-size: 14px;">Already have an account? <a href="#" onclick="showLoginSection()" style="color: #fd7e14;">Login here</a></p>
        </div>

<div id="loginSection" style="display:none;">
    <h2>Login</h2>

    <?php if (isset($_GET['error'])): ?>
        <p id="loginError" style="color:red; font-size:14px;">
            <?php echo htmlspecialchars($_GET['error']); ?>
        </p>
    <?php endif; ?>

    <form method="POST" action="login.php">
        <input type="email" id="loginEmail" name="email" placeholder="Email" required><br>
        <input type="password" id="loginPassword" name="password" placeholder="Password" required><br>
        <button type="submit" id="loginBtn">Login</button>
    </form>
    <p style="margin-top: 10px; font-size: 14px;">Don't have an account? <a href="#" onclick="showRegisterSection()" style="color: #fd7e14;">Register here</a></p>
</div>

    </div>
</div>

<script>
    var isLoggedIn = <?php echo $isLoggedIn ? 'true' : 'false'; ?>;
    var showLogin = <?php echo isset($_GET['showLogin']) ? 'true' : 'false'; ?>;

    // Function to show login modal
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

    // Close modal only after successful login
    document.getElementById('closeModal').addEventListener('click', function() {
        // Only allow closing if user is logged in
        if (isLoggedIn) {
            document.getElementById('authModal').style.display = 'none';
        }
    });

    // Auto-show login modal if showLogin parameter is present
    if (showLogin && !isLoggedIn) {
        document.addEventListener('DOMContentLoaded', function() {
            showLoginModal();
        });
    }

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




  <script src="jay.js"></script>

</body>

</html>