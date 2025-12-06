<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>BuyMe</title>
    <link rel="shortcut icon" href="img/favicon.ico" type="image/x-icon">

    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" />
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" />

    <link rel="stylesheet" href="style.css" />

    <style>
        .paragraph {
            line-height: 1.5;
        }
    </style>


</head>

<body>
    <section id="header">
        <a href="index.php"><img src="img/BigLogo.png" id="Biglogo" class="logo" alt="Logo" /></a>

        <div>
            <ul id="navbar">
                <li><a href="index.php">Home</a></li>
                <li><a href="shop.php">Shop</a></li>
                <li><a class="active" href="about.php">About</a></li>


                <?php

                if ($_SESSION['aid'] < 0) {
                    echo "   <li><a href='login.php'>login</a></li>
            <li><a href='signup.php'>SignUp</a></li>
            ";
                } else {
                    echo "   <li><a href='profile.php'>profile</a></li>
          ";
                }
                ?>
                <li><a href="admin.php">Admin</a></li>
                <li id="lg-bag">
                    <a href="cart.php"><i class="far fa-shopping-bag"></i></a>
                </li>
                <a href="#" id="close"><i class="far fa-times"></i></a>
            </ul>
        </div>
        <div id="mobile">
            <a href="cart.php"><i class="far fa-shopping-bag"></i></a>
            <i id="bar" class="fas fa-outdent"></i>
        </div>
    </section>

    <section id="page-header" class="about-header">
        <h2>#GameTillTheEnd</h2>

        <p>Providing Premium Gaming Peripherals</p>
    </section>

    <section id="about-head" class="section-p1">
        <img src="img/about/x2.jpg" alt="" />
        <div>
            <h2>About Us?</h2>
            <p class="paragraph">
                Welcome to BuyMe, your trusted destination for premium computer hardware and technology essentials. Since our journey began in 2025, we have been dedicated to delivering high-quality products, competitive prices, and a seamless shopping experience for tech enthusiasts, gamers, students, and professionals.

                <p>At BuyMe, we offer a wide selection of the latest computer components, peripherals, gadgets, and accessories sourced from the world’s most reliable and innovative brands. Our mission is simple — to make technology accessible, affordable, and enjoyable for everyone.
</p>
               <p> With a user-friendly website, secure checkout, and responsive customer support, we ensure that our customers get not just great products, but a great experience too. Whether you're building a PC, upgrading your setup, or looking for the perfect accessory, BuyMe is here to power your tech journey.</p>
            </p>
            <br /><br />
            <marquee bgcolor="#ccc" loop="-1" scrollamount="5">Game till you win</marquee>
        </div>
    </section>

    <section id="feature" class="section-p1">
        <div class="fe-box">
            <img src="img/features/f1.png" alt="" />
            <h6>Free Shipping</h6>
        </div>
        <div class="fe-box">
            <img src="img/features/f2.png" alt="" />
            <h6>Online Order</h6>
        </div>
        <div class="fe-box">
            <img src="img/features/f3.png" alt="" />
            <h6>Save Money</h6>
        </div>
        <div class="fe-box">
            <img src="img/features/f4.png" alt="" />
            <h6>Promotions</h6>
        </div>
        <div class="fe-box">
            <img src="img/features/f5.png" alt="" />
            <h6>Happy Sell</h6>
        </div>
        <div class="fe-box">
            <img src="img/features/f6.png" alt="" />
            <h6>24/7 Support</h6>
        </div>
    </section>


    <footer class="section-p1">
        <div class="col">
            <img class="logo" src="img/BigLogo.png" />
            <h4>Contact</h4>
            <p><strong>Address: </strong> 24 Queen St E Suite 102/103, Brampton, ON L6V 1A3</p>
            <p><strong>Phone: </strong> 437-557-9752</p>
            <p><strong>Hours: </strong> 8:30-5:00</p>
        </div>

        <div class="col install">
            <p>Secured Payment Gateways</p>
            <img src="img/pay/pay.png" />
        </div>

        <div class="copyright">
            <p>2025 © BuyMe</p>
        </div>
    </footer>

    <script src="script.js"></script>
</body>

</html>

<script>
    window.addEventListener("unload", function() {
        // Call a PHP script to log out the user
        var xhr = new XMLHttpRequest();
        xhr.open("GET", "logout.php", false);
        xhr.send();
    });
</script>