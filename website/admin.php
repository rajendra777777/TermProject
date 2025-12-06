<?php
session_start();
include("include/connect.php");

if (isset($_POST['submit'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username == "admin1") {

        $query = "select * from accounts where username='$username' and password='$password'";
        $result = mysqli_query($con, $query);


        if (mysqli_num_rows($result) > 0) {
            echo "<script> window.open('inventory.php', '_blank') </script>";
        } else {
            echo "<script> alert('Wrong credentials') </script>";
        }
    } else {
        echo "<script> alert('Wrong credentials') </script>";
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
      <link rel="shortcut icon"  href="img/favicon.ico" type="image/x-icon">
    <title>BuyMe</title>
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" />
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" />

    <link rel="stylesheet" href="style.css" />

</head>

<body>
    <section id="header">
        <a href="index.php"><img src="img/BigLogo.png" id="Biglogo" class="logo" alt="Logo" /></a>

        <div>
            <ul id="navbar">
                <li><a href="index.php">Home</a></li>
                <li><a href="shop.php">Shop</a></li>
                <li><a href="about.php">About</a></li>


                <?php

                if ($_SESSION['aid'] < 0) {
                    echo " <li><a href='login.php'>login</a></li> <li><a href='signup.php'>SignUp</a></li> ";
                } else {
                    echo " <li><a href='profile.php'>profile</a></li> ";
                } ?>
                
                <li><a class="active" href="admin.php">Admin</a></li>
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


    <form method="post" id="form">
        <h3 style="color: darkred; margin: auto"></h3>
        <input class="input1" id="user" name="username" type="text" placeholder="Username *">
        <input class="input1" id="pass" name="password" type="password" placeholder="Password *">
        <button type="submit" class="btn" name="submit">login</button>

    </form>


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