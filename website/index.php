<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="shortcut icon" href="img/favicon.ico" type="image/x-icon">
    <title>BuyMe</title>

    <!-- Swiper CSS -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" />

    <!-- Main CSS -->
    <link rel="stylesheet" href="style.css" />
</head>

<body>

    <!-- Header -->
    <section id="header">
        <a href="index.php"><img src="img/BigLogo.png" id="Biglogo" class="logo" alt="Logo" /></a>

        <div>
            <ul id="navbar">
                <li><a class="active" href="index.php">Home</a></li>
                <li><a href="shop.php">Shop</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="profile.php">Profile</a></li>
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

    <!-- Hero Section -->
    <section id="hero">
        <h4>Trade-in-offer</h4>
        <h2>Super value deals</h2>
        <h1>On all products</h1>
        <p>Save more with coupons & up to 70% off!</p>
        <a href="shop.php"><button>Shop Now</button></a>
    </section>

    <!-- Features -->
    <section id="feature" class="section-p1">
        <div class="fe-box"><img src="img/features/f1.png" alt="">
            <h6>Free Shipping</h6>
        </div>
        <div class="fe-box"><img src="img/features/f2.png" alt="">
            <h6>Online Order</h6>
        </div>
        <div class="fe-box"><img src="img/features/f3.png" alt="">
            <h6>Save Money</h6>
        </div>
        <div class="fe-box"><img src="img/features/f4.png" alt="">
            <h6>Promotions</h6>
        </div>
        <div class="fe-box"><img src="img/features/f5.png" alt="">
            <h6>Happy Sell</h6>
        </div>
        <div class="fe-box"><img src="img/features/f6.png" alt="">
            <h6>24/7 Support</h6>
        </div>
    </section>

    <!-- Banner -->
    <section id="banner" class="section-m1">
        <a href="shop.php"><button class="normal">Explore More</button></a>
    </section>

    <!-- Small banners -->
    <section id="sm-banner" class="section-p1">
        <div class="banner-box">
            <h4>Crazy Deals</h4>
            <h2>Buy a combo, get one accessory free</h2>
            <span>The best classic is on sale at BuyMe</span>
            <a href="shop.php"><button class="white">Learn More</button></a>
        </div>

        <div class="banner-box banner-box2">
            <h4>Coming This Week</h4>
            <h2>Ragnar Sale</h2>
            <span>The best classic coming on sale at BuyMe</span>
            <a href="shop.php"><button class="white">Collection</button></a>
        </div>
    </section>

    <!-- Banner 3 (Swiper) -->
    <section id="banner3" class="section-p1">
        <div class="swiper bannerSwiper">
            <div class="swiper-wrapper">

                <!-- 1 -->
                <div class="swiper-slide banner-box">
                    <h2>Excalibur Pack</h2>
                    <h3>25% OFF</h3>
                </div>

                <!-- 2 -->
                <div class="swiper-slide banner-box banner-box2">
                    <h2>Raptor Pack</h2>
                    <h3>30% OFF</h3>
                </div>

                <!-- 3 -->
                <div class="swiper-slide banner-box banner-box3">
                    <h2>Magneto Pack</h2>
                    <h3>50% OFF</h3>
                </div>

                <!-- 4 -->
                <div class="swiper-slide banner-box">
                    <h2>Excalibur Pack</h2>
                    <h3>25% OFF</h3>
                </div>

                <!-- 5 -->
                <div class="swiper-slide banner-box banner-box2">
                    <h2>Raptor Pack</h2>
                    <h3>30% OFF</h3>
                </div>

                <!-- 6 -->
                <div class="swiper-slide banner-box banner-box3">
                    <h2>Magneto Pack</h2>
                    <h3>50% OFF</h3>
                </div>

            </div>
        </div>
    </section>

    <!-- Footer -->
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

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="script.js"></script>

    <script>
        const bannerSwiper = new Swiper('.bannerSwiper', {
            loop: true,
            slidesPerView: 3,
            spaceBetween: 20,

            autoplay: {
                delay: 0,
                disableOnInteraction: false,
            },
            speed: 6000,
            allowTouchMove: true,

            breakpoints: {
                0: {
                    slidesPerView: 1
                },
                768: {
                    slidesPerView: 2
                },
                1024: {
                    slidesPerView: 3
                }
            }
        });
    </script>



</body>

</html>
