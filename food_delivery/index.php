<?php
session_start();
$cart_count = empty($_SESSION['cart']) ? 0 : array_sum($_SESSION['cart']);
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang chủ - Food Delivery</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,600&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
</head>

<body class="home-new-theme">

    <?php include 'header.php'; ?>

    <div class="hero-slider-container new-hero">
        <div class="hero-slide active">
            <div class="hero-text">
                <h2>MEALS</h2>
                <h1>Combo</h1>
                <p>New Version - Add more sausage</p>
                <a href="menu.php" class="hero-btn">Order Now</a>
            </div>
            <img src="https://images.unsplash.com/photo-1550547660-d9450f859349?auto=format&fit=crop&w=600&q=80" alt="Hero Burger" class="hero-img-new">
        </div>

        <div class="hero-slide">
            <div class="hero-text">
                <h2>PIZZA</h2>
                <h1>Seafood</h1>
                <p>Extra Mozzarella Cheese</p>
                <a href="menu.php" class="hero-btn">Order Now</a>
            </div>
            <img src="https://images.unsplash.com/photo-1513104890138-7c749659a591?auto=format&fit=crop&w=600&q=80" alt="Hero Pizza" class="hero-img-new">
        </div>

        <a class="prev-btn" onclick="changeSlide(-1)">&#10094;</a>
        <a class="next-btn" onclick="changeSlide(1)">&#10095;</a>

        <div class="dots-container">
            <span class="dot active" onclick="currentSlide(1)"></span>
            <span class="dot" onclick="currentSlide(2)"></span>
        </div>
    </div>

    <div class="section new-grid-container">

        <div class="card big-card-new">
            <img src="https://wewin.com.vn/wp-content/uploads/2022/11/swot-cua-McDonalds-3.jpg" alt="McDonald's APP" class="bg-img">
            <div class="card-overlay">
                <h3>McDonald's<br>APP</h3>
            </div>
        </div>

        <div class="right-grid new-small-grid">

            <a href="category.php?id=burger" class="card small-card-new type-orange">
                <div class="content-text">
                    <h4>Meals</h4>
                    <p>Sandwich and fries</p>
                </div>
                <img src="https://cdn-icons-png.flaticon.com/512/3075/3075977.png" alt="Meals">
            </a>

            <a href="category.php?id=ga-ran" class="card small-card-new type-red">
                <div class="content-text">
                    <h4>Chicken</h4>
                    <p>Chicken nuggets</p>
                </div>
                <img src="https://cdn-icons-png.flaticon.com/512/1046/1046786.png" alt="Chicken">
            </a>

            <a href="category.php?id=combo" class="card small-card-new type-yellow">
                <div class="content-text" style="color: #333;">
                    <h4>Combo</h4>
                    <p style="color:#555">New Version</p>
                </div>
                <img src="https://cdn-icons-png.flaticon.com/512/7594/7594220.png" alt="Combo">
            </a>

            <a href="category.php?id=thuc-uong" class="card small-card-new type-dark-red">
                <div class="content-text">
                    <h4>Beverage</h4>
                    <p>Coca-Cola</p>
                </div>
                <img src="https://cdn-icons-png.flaticon.com/512/2405/2405597.png" alt="Beverage">
            </a>

        </div>
    </div>

    <div class="lower-banner-container">
        <div class="card small-banner">
            <img src="https://images.unsplash.com/photo-1559925393-8be0ec4767c8?auto=format&fit=crop&w=500&q=80" alt="McCafe Barista" class="bg-img">
            <div class="card-overlay-small">
                <img src="https://placehold.co/100x40/transparent/white?text=McCafe" alt="logo" class="overlay-logo">
            </div>
        </div>

        <div class="card small-banner type-brown">
            <div class="text-center-box">
                <h4>Story of<br>McCafé</h4>
            </div>
            <img src="https://images.unsplash.com/photo-1493770348161-369560ae357d?auto=format&fit=crop&w=500&q=80" alt="Coffee beans" class="bottom-img">
        </div>

        <div class="card small-banner">
            <img src="https://images.unsplash.com/photo-1512428559087-560fa5ceab42?auto=format&fit=crop&w=500&q=80" alt="App usage" class="bg-img">
            <div class="card-overlay-small top-text">
                <h4>McDonald's<br>APP</h4>
            </div>
        </div>
    </div>

    <section class="delivery new-delivery">
        <div class="delivery-content">
            <h2>McDELIVERY™</h2>
            <p>Quick & Convenient Delivery</p>
            <a href="menu.php" class="delivery-btn">ORDER NOW</a>
        </div>
        <img src="https://i.ibb.co/351CLht3/vecteezy-delivery-and-courier-motorbike-logo-12665408-removebg-preview.png" alt="Delivery Scooter" class="delivery-scooter">
    </section>

    <div class="footer new-footer">
        <div class="footer-grid">
            <div>
                <h4>Explore</h4>
                <p>Home</p>
                <p>About</p>
                <p>Resources</p>
                <p>Careers</p>
            </div>
            <div>
                <h4>Career</h4>
                <p>Opportunities</p>
                <p>Company Policy</p>
            </div>
            <div>
                <h4>Policy</h4>
                <p>FAQs</p>
                <p>Accessibility</p>
                <p>Privacy Policy</p>
            </div>
            <div>
                <h4>Contact</h4>
                <p>Contact us</p>
                <p>Store location</p>
            </div>
        </div>
        <div class="footer-bottom">
            <span>© 2026 McDonald's</span>
            <div class="social-icons">
                <span>[Ig]</span> <span>[Fb]</span> <span>[Yt]</span>
            </div>
        </div>
    </div>

    <script>
        let slideIndex = 1;
        let autoSlideInterval;

        showSlides(slideIndex);
        startAutoSlide();

        function changeSlide(n) {
            showSlides(slideIndex += n);
            resetAutoSlide();
        }

        function currentSlide(n) {
            showSlides(slideIndex = n);
            resetAutoSlide();
        }

        function showSlides(n) {
            let i;
            let slides = document.getElementsByClassName("hero-slide");
            let dots = document.getElementsByClassName("dot");

            if (n > slides.length) {
                slideIndex = 1
            }
            if (n < 1) {
                slideIndex = slides.length
            }
            for (i = 0; i < slides.length; i++) {
                slides[i].style.display = "none";
            }
            for (i = 0; i < dots.length; i++) {
                dots[i].className = dots[i].className.replace(" active", "");
            }
            slides[slideIndex - 1].style.display = "flex";
            dots[slideIndex - 1].className += " active";
        }

        function startAutoSlide() {
            autoSlideInterval = setInterval(function() {
                changeSlide(1);
            }, 5000); // Đổi thành 5s để dễ nhìn thiết kế mới
        }

        function resetAutoSlide() {
            clearInterval(autoSlideInterval);
            startAutoSlide();
        }
    </script>

</body>

</html>