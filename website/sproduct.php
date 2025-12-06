<?php
session_start();


if (!isset($_SESSION['aid'])) {
    $_SESSION['aid'] = -1;
}

include("include/connect.php");

// ---------- ADD TO CART ----------
if (isset($_POST['submit']) && isset($_GET['pid'])) {
    $pid = (int)$_GET['pid'];
    $aid = (int)$_SESSION['aid'];
    $qty = (int)$_POST['qty'];

    if ($aid < 0) {
        header("Location: login.php");
        exit();
    }

    // check if item already in cart
    $query  = "SELECT * FROM `cart` WHERE aid = $aid AND pid = $pid";
    $result = mysqli_query($con, $query);
    $row    = mysqli_fetch_assoc($result);

    if ($row) {
        echo "<script>alert('Item already added to cart');</script>";
        header("Location: cart.php");
        exit();
    } else {
        $query  = "INSERT INTO `cart` (aid, pid, cqty) VALUES ($aid, $pid, $qty)";
        $result = mysqli_query($con, $query);
        header("Location: shop.php");
        exit();
    }
}

// ---------- LOAD PRODUCT ----------
if (!isset($_GET['pid'])) {
    // no product id -> send back to shop
    header("Location: shop.php");
    exit();
}

$pid   = (int)$_GET['pid'];
$query = "SELECT * FROM products WHERE pid = $pid";
$result = mysqli_query($con, $query);
$row    = mysqli_fetch_assoc($result);

if (!$row) {
    header("Location: shop.php");
    exit();
}

$pname = $row['pname'];
$desc  = $row['description'];
$qty   = $row['qtyavail'];
$price = $row['price'];
$cat   = $row['category'];
$img   = $row['img'];
$brand = $row['brand'];

?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="shortcut icon" href="img/favicon.ico" type="image/x-icon">
  <title>BuyMe</title>
  <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" />
  <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" />

  <link rel="stylesheet" href="style.css" />

  <style>
    .star i {
      font-size: 12px;
      color: rgb(243, 181, 25);
    }

    .tb {
      max-height: 400px;
      overflow-x: auto;
      overflow-y: auto;
    }

    .tb tr {
      height: 60px;
      margin: 10px;
    }

    .tb td {
      text-align: center;
      margin: 10px;
      padding-left: 40px;
      padding-right: 40px;
    }

    .rev {
      margin: 70px;
    }
  </style>

</head>

<body>
  <!-- HEADER -->
  <section id="header">
    <a href="index.php"><img src="img/logo.png" class="logo" alt="" /></a>

    <div>
      <ul id="navbar">
        <li><a href="index.php">Home</a></li>
        <li><a class="active" href="shop.php">Shop</a></li>
        <li><a href="about.php">About</a></li>

        <?php
        if (!isset($_SESSION['aid']) || $_SESSION['aid'] < 0) {
          echo "
            <li><a href='login.php'>login</a></li>
            <li><a href='signup.php'>SignUp</a></li>
          ";
        } else {
          echo "
            <li><a href='profile.php'>profile</a></li>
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

  <!-- PRODUCT DETAILS -->
  <section id="prodetails" class="section-p1">
    <div class="single-pro-image">
     
      <img src="product_images/<?php echo $img; ?>" width="100%" id="MainImg" alt="" />
    </div>

    <div class="single-pro-details">
      <h2><?php echo $pname; ?></h2>
      <h4><?php echo $cat . " - " . $brand; ?></h4>
      <h4>$<?php echo $price; ?></h4>

      <form method="post">
        <input type="number" name="qty" value="1" min="1" max="<?php echo $qty; ?>" />
        <button class="normal" name="submit">Add to Cart</button>
      </form>

      <h4>Product Details</h4>
      <span><?php echo $desc; ?></span>
    </div>
  </section>

  <!-- REVIEWS -->
  <?php
  $query = "SELECT * FROM reviews 
            JOIN orders ON reviews.oid = orders.oid 
            JOIN accounts ON orders.aid = accounts.aid 
            WHERE reviews.pid = $pid";
  $result = mysqli_query($con, $query);
  $row = mysqli_fetch_assoc($result);

  if (!empty($row)) {
    
    $result = mysqli_query($con, $query);

    echo "
    <div class='rev'>
      <h2>Reviews</h2>
      <div class='tb'>
        <table>
          <thead>
            <tr>
              <th>username</th>
              <th style='min-width: 100px;'>rating</th>
              <th>text</th>
            </tr>
          </thead>
          <tbody>";
    while ($row = mysqli_fetch_assoc($result)) {
      $user  = $row['username'];
      $rtext = $row['rtext'];
      $stars = (int)$row['rating'];
      $empty = 5 - $stars;

      echo "<tr>
              <td>$user</td>
              <td style='min-width: 200px;'>
                <div class='star'>";
      for ($i = 1; $i <= $stars; $i++) {
        echo "<i class='fas fa-star'></i>";
      }
      for ($i = 1; $i <= $empty; $i++) {
        echo "<i class='far fa-star'></i>";
      }
      echo "    </div>
              </td>
              <td><span>$rtext</span></td>
            </tr>";
    }

    echo "    </tbody>
        </table>
      </div>
    </div>";
  }
  ?>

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

  <script>
    var MainImg = document.getElementById("MainImg");
    var smallimg = document.getElementsByClassName("small-img");

    if (smallimg.length > 0) {
      smallimg[0].onclick = function () { MainImg.src = smallimg[0].src; };
    }
    if (smallimg.length > 1) {
      smallimg[1].onclick = function () { MainImg.src = smallimg[1].src; };
    }
    if (smallimg.length > 2) {
      smallimg[2].onclick = function () { MainImg.src = smallimg[2].src; };
    }
    if (smallimg.length > 3) {
      smallimg[3].onclick = function () { MainImg.src = smallimg[3].src; };
    }
  </script>
  <script src="script.js"></script>
</body>

</html>

<script>
  window.addEventListener("unload", function () {
    var xhr = new XMLHttpRequest();
    xhr.open("GET", "logout.php", false);
    xhr.send();
  });
</script>
