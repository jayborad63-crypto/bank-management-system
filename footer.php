<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Footer Example</title>
  <!-- Font Awesome for social icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <style>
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
  </style>
</head>
<body>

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
        <a href="phpp.php#home">Home</a>
        <a href="phph.php#about">About Us</a>
        <a href="phph.php#how">How It Works</a>
        <a href="phph.php#our">Our Services</a>
        <a href="phph.php#contact">Contact</a>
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
      <p>
        Copyright ©2025 All rights reserved | This template is made with 
        <span style="color:red;">❤</span> by 
        <a href="https://colorlib.com" target="_blank">Colorlib</a>
      </p>
    </div>
  </footer>

</body>
</html>
