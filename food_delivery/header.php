<?php
// Kiểm tra xem session đã được bật chưa (tránh lỗi bật 2 lần)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Đếm số lượng món trong giỏ hàng tự động
$cart_count = empty($_SESSION['cart']) ? 0 : array_sum($_SESSION['cart']);
?>

<div class="navbar">
    <div class="logo">
        <a href="index.php"><img src="https://placehold.co/150x50/e60000/white?text=M" alt="logo" class="logo-image"></a>
    </div>
    <div class="nav-menu">
        <a href="index.php">Trang chủ</a>
        <a href="#">Tìm hiểu</a>
        <a href="menu.php">Thực đơn</a>
        <a href="#">Khuyến mãi</a>
        <a href="#">Tin tức</a>
        <a href="contact.php" class="contact">Liên hệ</a>
    </div>
    <div class="nav-right">
        <?php if (isset($_SESSION['user'])): ?>
            <a href="cart.php" class="cart-link">
                <span class="cart-link-label">Giỏ hàng</span>
                <span class="cart-badge"><?php echo $cart_count; ?></span>
            </a>
            <span class="nav-user"><?php echo htmlspecialchars($_SESSION['user']['name']); ?></span>
            <a href="logout.php" class="nav-btn nav-btn-secondary">Đăng xuất</a>
        <?php else: ?>
            <a href="cart.php" class="cart-link">
                <span class="cart-link-label">Giỏ hàng</span>
                <span class="cart-badge"><?php echo $cart_count; ?></span>
            </a>
            <a href="login.php" class="nav-btn">Đăng nhập</a>
        <?php endif; ?>
    </div>
</div>
