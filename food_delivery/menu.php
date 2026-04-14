<?php
session_start();
$cart_count = empty($_SESSION['cart']) ? 0 : array_sum($_SESSION['cart']);
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thực đơn - Food Delivery</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body style="background-color: #fdfdfd;">

<?php include 'header.php'; ?>

    <div class="menu-hero">
        <img src="https://images.unsplash.com/photo-1555939594-58d7cb561ad1?auto=format&fit=crop&w=1920&q=80" alt="Menu Banner" style="width: 100%; height: 350px; object-fit: cover;">
    </div>

    <div class="sub-nav">
        <div class="sub-nav-item active" onclick="openTab('menu-chinh', this)">Menu Chính</div>
        <div class="sub-nav-item" onclick="openTab('menu-diem-tam', this)">Menu Điểm Tâm</div>
        <div class="sub-nav-item" onclick="openTab('mccafe', this)">McCafe</div>
    </div>

    <div id="menu-chinh" class="menu-container" style="display: grid;">
        <div class="menu-item">
            <div class="menu-info">
                <h3>Gà Rán</h3>
                <p>Gà rán, Gà viên vui vẻ và McWings.</p>
                <a href="category.php?id=ga-ran" class="explore-btn">KHÁM PHÁ</a>
            </div>
            <div class="menu-image-box"><img src="https://cdn-icons-png.flaticon.com/512/1046/1046786.png" alt="Gà Rán"></div>
        </div>
        <div class="menu-item">
            <div class="menu-info">
                <h3>Combo từ 39K</h3>
                <p>Các combo cơm gà rán, burger kèm khoai và nước.</p>
                <a href="category.php?id=combo-39k" class="explore-btn">KHÁM PHÁ</a>
            </div>
            <div class="menu-image-box"><img src="https://cdn-icons-png.flaticon.com/512/3014/3014502.png" alt="Combo 39K"></div>
        </div>
        <div class="menu-item">
            <div class="menu-info">
                <h3>Combo</h3>
                <p>Tiết kiệm đến 25% so với mua lẻ.</p>
                <a href="category.php?id=combo" class="explore-btn">KHÁM PHÁ</a>
            </div>
            <div class="menu-image-box"><img src="https://cdn-icons-png.flaticon.com/512/7594/7594220.png" alt="Combo"></div>
        </div>
        <div class="menu-item">
            <div class="menu-info">
                <h3>Bánh Burger</h3>
                <p>Đa dạng lựa chọn với burger bò, burger gà và burger cá.</p>
                <a href="category.php?id=burger" class="explore-btn">KHÁM PHÁ</a>
            </div>
            <div class="menu-image-box"><img src="https://cdn-icons-png.flaticon.com/512/3075/3075977.png" alt="Burger"></div>
        </div>
        <div class="menu-item">
            <div class="menu-info">
                <h3>Thức Uống</h3>
                <p>Nước ngọt, sữa và nước suối.</p>
                <a href="category.php?id=thuc-uong" class="explore-btn">KHÁM PHÁ</a>
            </div>
            <div class="menu-image-box"><img src="https://cdn-icons-png.flaticon.com/512/2405/2405597.png" alt="Nước ngọt"></div>
        </div>
        <div class="menu-item">
            <div class="menu-info">
                <h3>Tráng Miệng</h3>
                <p>Kem cone, Sundae, McFlurry.</p>
                <a href="category.php?id=trang-mieng" class="explore-btn">KHÁM PHÁ</a>
            </div>
            <div class="menu-image-box"><img src="https://static.vecteezy.com/system/resources/previews/013/478/593/non_2x/piece-of-vanilla-cube-cake-with-cherry-and-colorful-sugar-sprinkles-on-plate-or-dish-delicious-sweet-dessert-concept-isometric-food-icon-cute-cartoon-illustration-yummy-cafe-sweets-menu-vector.jpg" alt="Tráng miệng"></div>
        </div>
    </div>

    <div id="menu-diem-tam" class="menu-container" style="display: none;">
        <div class="menu-item">
            <div class="menu-info">
                <h3>Phần Ăn EVM</h3>
                <p>Bánh Muffin + Kem Hashbrown và Nước</p>
                <a href="category.php?id=evm" class="explore-btn">KHÁM PHÁ</a>
            </div>
            <div class="menu-image-box"><img src="https://cdn-icons-png.flaticon.com/512/3075/3075977.png" alt="EVM"></div>
        </div>
        <div class="menu-item">
            <div class="menu-info">
                <h3>Bánh Muffin</h3>
                <p>English muffin trứ danh McDonald's</p>
                <a href="category.php?id=muffin" class="explore-btn">KHÁM PHÁ</a>
            </div>
            <div class="menu-image-box"><img src="https://cdn-icons-png.flaticon.com/512/2674/2674066.png" alt="Muffin"></div>
        </div>
        <div class="menu-item">
            <div class="menu-info">
                <h3>Nước Uống</h3>
                <p>Nước uống đóng chai</p>
                <a href="category.php?id=thuc-uong-diem-tam" class="explore-btn">KHÁM PHÁ</a>
            </div>
            <div class="menu-image-box"><img src="https://cdn-icons-png.flaticon.com/512/2405/2405597.png" alt="Water"></div>
        </div>
        <div class="menu-item">
            <div class="menu-info">
                <h3>Tráng Miệng</h3>
                <p>Kem cone, Sundae, McFlurry</p>
                <a href="category.php?id=trang-mieng" class="explore-btn">KHÁM PHÁ</a>
            </div>
            <div class="menu-image-box"><img src="https://cdn-icons-png.flaticon.com/512/933/933104.png" alt="Ice Cream"></div>
        </div>
        <div class="menu-item">
            <div class="menu-info">
                <h3>Phần Ăn Trẻ Em</h3>
                <p>Phần ăn gồm Món chính + Khoai + Nước uống và đồ chơi</p>
                <a href="category.php?id=tre-em" class="explore-btn">KHÁM PHÁ</a>
            </div>
            <div class="menu-image-box"><img src="https://cdn-icons-png.flaticon.com/512/7594/7594220.png" alt="Happy Meal"></div>
        </div>
        <div class="menu-item">
            <div class="menu-info">
                <h3>Món Ăn Nhẹ</h3>
                <p>Bánh hashbrown</p>
                <a href="category.php?id=an-nhe" class="explore-btn">KHÁM PHÁ</a>
            </div>
            <div class="menu-image-box"><img src="https://cdn-icons-png.flaticon.com/512/1046/1046786.png" alt="Snack"></div>
        </div>
    </div>

    <div id="mccafe" class="menu-container" style="display: none;">
        <div class="menu-item">
            <div class="menu-info">
                <h3>Thức Uống Nóng</h3>
                <p>Cafe, Matcha, Socola</p>
                <a href="category.php?id=cafe-nong" class="explore-btn">KHÁM PHÁ</a>
            </div>
            <div class="menu-image-box"><img src="https://cdn-icons-png.flaticon.com/512/2935/2935313.png" alt="Hot Drink"></div>
        </div>
        <div class="menu-item">
            <div class="menu-info">
                <h3>Thức Uống Đá</h3>
                <p>Cafe Ý, Cafe Việt Nam và Trà</p>
                <a href="category.php?id=cafe-da" class="explore-btn">KHÁM PHÁ</a>
            </div>
            <div class="menu-image-box"><img src="https://cdn-icons-png.flaticon.com/512/2935/2935338.png" alt="Iced Drink"></div>
        </div>
        <div class="menu-item">
            <div class="menu-info">
                <h3>Sữa Chua Trái Cây</h3>
                <p>Sữa chua tăng đề kháng, sáng làn da</p>
                <a href="category.php?id=sua-chua" class="explore-btn">KHÁM PHÁ</a>
            </div>
            <div class="menu-image-box"><img src="https://cdn-icons-png.flaticon.com/512/2935/2935350.png" alt="Yogurt"></div>
        </div>
        <div class="menu-item">
            <div class="menu-info">
                <h3>Bánh Tráng Miệng</h3>
                <p>Thơm ngon đậm vị</p>
                <a href="category.php?id=banh-ngot" class="explore-btn">KHÁM PHÁ</a>
            </div>
            <div class="menu-image-box"><img src="https://cdn-icons-png.flaticon.com/512/2674/2674066.png" alt="Dessert Cake"></div>
        </div>
        <div class="menu-item">
            <div class="menu-info">
                <h3>Thức Uống Trà</h3>
                <p>Matcha, trà vải, trà đào, trà tắc hạt chia</p>
                <a href="category.php?id=tra" class="explore-btn">KHÁM PHÁ</a>
            </div>
            <div class="menu-image-box"><img src="https://cdn-icons-png.flaticon.com/512/2935/2935338.png" alt="Tea"></div>
        </div>
        <div class="menu-item">
            <div class="menu-info">
                <h3>Thức Uống Đá Xay</h3>
                <p>Matcha, Caramel, Cafe đá xay</p>
                <a href="category.php?id=da-xay" class="explore-btn">KHÁM PHÁ</a>
            </div>
            <div class="menu-image-box"><img src="https://cdn-icons-png.flaticon.com/512/933/933104.png" alt="Frappe"></div>
        </div>
    </div>

    <div class="footer" style="background: #fff; border-top: 1px solid #ddd;">
        <div class="footer-grid">
            <div>
                <h4>Tìm hiểu</h4>
                <p>Lịch sử</p>
                <p>Giới thiệu</p>
                <p>Xuất xứ</p>
            </div>
            <div>
                <h4>Nghề nghiệp</h4>
                <p>Tuyển dụng</p>
                <p>Cơ hội</p>
            </div>
            <div>
                <h4>Chính sách</h4>
                <p>FAQ</p>
                <p>Điều khoản</p>
            </div>
            <div>
                <h4>Liên hệ</h4>
                <p>Email</p>
                <p>Facebook</p>
            </div>
        </div>
        <div class="footer-bottom">© 2026 Food Delivery</div>
    </div>

    <script>
        function openTab(tabId, element) {
            var menus = document.getElementsByClassName("menu-container");
            for (var i = 0; i < menus.length; i++) {
                menus[i].style.display = "none";
            }
            var tabs = document.getElementsByClassName("sub-nav-item");
            for (var i = 0; i < tabs.length; i++) {
                tabs[i].classList.remove("active");
            }
            document.getElementById(tabId).style.display = "grid";
            element.classList.add("active");
        }
    </script>

</body>

</html>