<?php
include("include/connect.php");

if (isset($_POST['submit'])) {
    $firstname       = $_POST['firstName'];
    $lastname        = $_POST['lastName'];
    $username        = $_POST['username'];
    $password        = $_POST['password'];
    $confirmpassowrd = $_POST['confirmPassword'];
    $dob             = $_POST['dob'];
    $contact         = $_POST['phone'];
    $gen             = $_POST['gender'];
    $email           = $_POST['email'];

    
    $query  = "SELECT * FROM accounts 
               WHERE username = '$username'
                  OR phone    = '$contact'
                  OR email    = '$email'";

    $result = mysqli_query($con, $query);
    $row    = mysqli_fetch_assoc($result);

    if (!empty($row['aid'])) {
        echo "<script> alert('Credentials already exist'); 
               setTimeout(function(){ window.location.href = 'signup.php'; }, 100); 
             </script>";
        exit();
    }

    if ($password != $confirmpassowrd) {
        echo "<script> alert('Passwords do not match'); 
               setTimeout(function(){ window.location.href = 'signup.php'; }, 100); 
             </script>";
        exit();
    }

    // Fix password length check
    if (strlen($password) < 8) {
        echo "<script> alert('Password too short (min 8 characters)'); 
               setTimeout(function(){ window.location.href = 'signup.php'; }, 100); 
             </script>";
        exit();
    }

    if (strtotime($dob) > time()) {
        echo "<script> alert('Invalid date'); 
               setTimeout(function(){ window.location.href = 'signup.php'; }, 100); 
             </script>";
        exit();
    }

    if ($gen == "S") {
        echo "<script> alert('Select gender'); 
               setTimeout(function(){ window.location.href = 'signup.php'; }, 100); 
             </script>";
        exit();
    }


if (!preg_match('/^\d{10}$/', $contact)) {
    echo "<script> alert('Invalid Canadian number (must be 10 digits)'); 
           setTimeout(function(){ window.location.href = 'signup.php'; }, 100); 
         </script>";
    exit();
}



    $query = "INSERT INTO `accounts` 
                (afname, alname, phone, email, dob, username, gender, password) 
              VALUES 
                ('$firstname', '$lastname', '$contact', '$email', '$dob', '$username', '$gen', '$password')";

    $result = mysqli_query($con, $query);

    if ($result) {
        echo "<script> alert('Successfully created account'); 
               setTimeout(function(){ window.location.href = 'login.php'; }, 100); 
             </script>";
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
    <link rel="stylesheet" href="style.css" />
</head>

<body>
    <section id="header">
        <a href="#"><img src="img/logo.png" class="logo" alt="" /></a>

        <div>
            <ul id="navbar">
                <li><a href="index.php">Home</a></li>
                <li><a href="shop.php">Shop</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="login.php">Login</a></li>
                <li><a class="active" href="signup.php">SignUp</a></li>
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


    <form method="post" id="form">
        <h3 style="color: darkred; margin: auto"></h3>

        <input class="input1" name="firstName" type="text" placeholder="First Name *" required>
        <input class="input1" name="lastName" type="text" placeholder="Last Name *" required>
        <input class="input1" name="username" type="text" placeholder="Username *" required>
        <input class="input1" name="email" type="email" placeholder="Email *" required>
        <input class="input1" name="password" type="password" placeholder="Password *" required>
        <input class="input1" name="confirmPassword" type="password" placeholder="Confirm Password *" required>
        <input class="input1" name="dob" type="date" placeholder="Date Of Birth *" required>
        <input class="input1" name="phone" type="number" placeholder="Contact *" required>

        <select class="select1" name="gender" required>
            <option value="S">Select Gender</option>
            <option value="M">Male</option>
            <option value="F">Female</option>
        </select>

        <button name="submit" type="submit" class="btn">Submit</button>
    </form>

    <div class="sign">
        <a href="login.php" class="signn">Already have an account?</a>
    </div>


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

    <script>
    window.addEventListener("unload", function () {
        var xhr = new XMLHttpRequest();
        xhr.open("GET", "logout.php", false);
        xhr.send();
    });
    </script>

</body>
</html>
