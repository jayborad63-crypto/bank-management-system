<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loan Services</title>
    <link rel="stylesheet" href="style.css"> <!-- your learn1 styles -->
    <style>
        /* Loan page extra styles */
        .loan-container {
            padding: 30px;
            max-width: 1450px;
            margin: auto;
              font-size: 18px;
  font-weight: 600;
        }

        .breadcrumb {
            text-align: center;
            font-size: 14px;
            padding: 70px 0px;
        }

        .breadcrumb a {
            color: orange;
            text-decoration: none;
        }

        .loan-title {
            text-align: center;
            color: orange;
            margin-bottom: 10px;
        }

        .loan-intro {
            text-align: center;
            max-width: 700px;
            margin: 0 auto 40px;
            font-size: 16px;
            line-height: 1.6;
        }

        .loan-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .loan-card {
            background: #fff;
            border-radius: 8px;
            padding: 15px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.3s ease;
        }

        .loan-card:hover {
            transform: translateY(-5px);
        }

        .loan-card img {
            width: 100%;
            height: 160px;
            object-fit: cover;
            border-radius: 5px;
        }

        .loan-card h2 {
            margin: 15px 0 10px;
            color: orange;
        }

        .loan-card p {
            font-size: 14px;
            line-height: 1.5;
        }

        .loan-cta {
            background: #f5f5f5;
            padding: 30px;
            margin-top: 40px;
            text-align: center;
            border-radius: 8px;
        }

        .loan-cta h2 {
            color: orange;
            margin-bottom: 10px;
        }

        .loan-btn {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 20px;
            background: orange;
            color: white;
            border-radius: 5px;
            text-decoration: none;
        }

        .loan-btn:hover {
            background: darkorange;
        }
 #tra{
  text-align: center;
  font-size: 18px;
  font-weight: 600;
  padding-top: 110px;
  padding-bottom: 60px;
}
#tra a{
  color: black  ;
  

}
#tra a:hover{
  color: #fd7e14;
  

}
.loan-card p{
    font-size: 16px;         /* Adjust size as you like */
  color: #000000ff;          /* Dark gray for good readability */
  font-family: 'Open Sans', sans-serif; 
  font-weight: 500;
}
.loan-intro{
        font-size: 16px;         /* Adjust size as you like */
  color: #000000ff;          /* Dark gray for good readability */
  font-family: 'Open Sans', sans-serif; 
  font-weight: lighter;
}
    </style>
</head>
<body>

    <!-- Header/Navbar from learn1 -->
    <?php include 'navbar.php'; ?>
    <!-- Loan Services Content -->
    <div class="loan-container">

    <div id="tra">
    <p><a href="#">loan Services</a> / <a href="phph.php #home">Home</a></p>
    </div>

        <h1 class="loan-title">Flexible Loan Solutions for Every Need</h1>
        <p class="loan-intro">
            Whether you’re looking to buy a home, grow your business, or invest in education,
            we offer loans that are transparent, affordable, and tailored to your goals.
            Explore our range of loan products below.
        </p>

        <div class="loan-grid">
            <div class="loan-card">
                <h2>Personal Loan</h2>
                <p>Quick and easy financing for your personal needs—be it travel, weddings, or emergencies.
                   Minimal paperwork, fast disbursal, and flexible repayment plans.</p>
            </div>

            <div class="loan-card">
                <h2>Home Loan</h2>
                <p>Turn your dream home into reality with our low-interest, high-value home loans.
                   Enjoy long tenures and tax benefits.</p>
            </div>

            <div class="loan-card">
                <h2>Business Loan</h2>
                <p>Boost your business growth with easy access to capital for expansion,
                   equipment purchase, or working capital requirements.</p>
            </div>

            <div class="loan-card">
                <h2>Education Loan</h2>
                <p>Invest in your future with our education loans—covering tuition fees,
                   living expenses, and more for studies in India or abroad.</p>
            </div>
        </div>

        <div class="loan-cta">
            <h2>Ready to Apply?</h2>
            <p>Complete a simple online application and track your loan status instantly.</p>
            <?php if (isset($isLoggedIn) && $isLoggedIn): ?>
                <a href="loan_apply.php" class="loan-btn">Apply Now</a>
            <?php else: ?>
                <a href="phph.php?showLogin=1" class="loan-btn">Login to Apply</a>
            <?php endif; ?>
        </div>

    </div>

    <!-- Footer from learn1 -->
    <?php include 'footer.php'; ?>

</body>
</html>
