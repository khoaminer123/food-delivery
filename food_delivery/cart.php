<?php
session_start();
require_once 'connect.php';

// Khởi tạo giỏ hàng nếu chưa có
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// 1. XỬ LÝ: THÊM VÀO GIỎ HÀNG (Nhận dữ liệu từ trang category.php)
if (isset($_GET['action']) && $_GET['action'] == 'add') {
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['product_id'])) {
        $product_id = (int)$_POST['product_id'];

        // Nếu món này đã có trong giỏ, tăng số lượng lên 1. Nếu chưa có, set bằng 1.
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id]++;
        } else {
            $_SESSION['cart'][$product_id] = 1;
        }

        // Trở lại trang trước đó (người dùng bấm thêm xong vẫn ở lại trang cũ để chọn tiếp)
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit;
    }
}

// 2. XỬ LÝ: XÓA MÓN KHỎI GIỎ HÀNG
if (isset($_GET['action']) && $_GET['action'] == 'remove' && isset($_GET['id'])) {
    $product_id = (int)$_GET['id'];
    unset($_SESSION['cart'][$product_id]);
    header("Location: cart.php");
    exit;
}

// 3. XỬ LÝ: CẬP NHẬT SỐ LƯỢNG MÓN ĂN
if (isset($_GET['action']) && $_GET['action'] == 'update' && isset($_POST['quantities'])) {
    foreach ($_POST['quantities'] as $id => $qty) {
        if ($qty <= 0) {
            unset($_SESSION['cart'][$id]); // Xóa nếu số lượng = 0
        } else {
            $_SESSION['cart'][$id] = $qty; // Cập nhật số lượng mới
        }
    }
    header("Location: cart.php");
    exit;
}

// Tính tổng số món trong giỏ để hiện lên Navbar
$cart_count = empty($_SESSION['cart']) ? 0 : array_sum($_SESSION['cart']);

?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giỏ hàng - Food Delivery</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body style="background-color: #f5f5f5;">

<?php include 'header.php'; ?>

    <div class="cart-container">
        <h2 style="margin-bottom: 20px; border-bottom: 2px solid #eee; padding-bottom: 10px;">Giỏ hàng của bạn</h2>

        <?php if (empty($_SESSION['cart'])): ?>

            <div style="text-align: center; padding: 50px 0;">
                <p style="color: #777; margin-bottom: 20px; font-size: 18px;">Giỏ hàng của bạn đang trống.</p>
                <a href="menu.php" class="contact-red-btn" style="text-decoration: none;">Tiếp tục mua sắm</a>
            </div>

        <?php else: ?>

            <form action="cart.php?action=update" method="POST">
                <table class="cart-table">
                    <thead>
                        <tr>
                            <th>Hình ảnh</th>
                            <th>Tên món ăn</th>
                            <th>Đơn giá</th>
                            <th>Số lượng</th>
                            <th>Thành tiền</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $total_price = 0;
                        // Lấy tất cả ID món ăn trong giỏ
                        $product_ids = array_keys($_SESSION['cart']);

                        // Nối các ID thành chuỗi (ví dụ: 1, 4, 7) để lấy dữ liệu 1 lần bằng SQL IN()
                        $ids_string = implode(',', $product_ids);
                        $sql = "SELECT id, name, image_url, price_dine_in FROM products WHERE id IN ($ids_string)";
                        $result = $conn->query($sql);

                        while ($row = $result->fetch_assoc()) {
                            $id = $row['id'];
                            $qty = $_SESSION['cart'][$id];
                            $subtotal = $qty * $row['price_dine_in'];
                            $total_price += $subtotal;
                        ?>
                            <tr>
                                <td style="width: 100px;"><img src="<?php echo htmlspecialchars($row['image_url']); ?>" alt="" style="width: 80px; border-radius: 10px;"></td>
                                <td style="font-weight: bold; color: #333;"><?php echo htmlspecialchars($row['name']); ?></td>
                                <td style="color: #666;"><?php echo number_format($row['price_dine_in'], 0, ',', '.'); ?>đ</td>
                                <td style="width: 120px;">
                                    <input type="number" name="quantities[<?php echo $id; ?>]" value="<?php echo $qty; ?>" min="0" class="cart-qty-input">
                                </td>
                                <td style="color: #cc0000; font-weight: bold;"><?php echo number_format($subtotal, 0, ',', '.'); ?>đ</td>
                                <td style="width: 80px;">
                                    <a href="cart.php?action=remove&id=<?php echo $id; ?>" class="cart-remove-btn">Xóa</a>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>

                <div class="cart-footer">
                    <div class="cart-footer-left">
                        <button type="submit" class="contact-red-btn" style="background: #555;">Cập nhật giỏ hàng</button>
                        <a href="menu.php" style="margin-left: 15px; color: #cc0000; text-decoration: underline;">Tiếp tục mua món khác</a>
                    </div>
                    <div class="cart-footer-right">
                        <h3>Tổng thanh toán: <span style="color: #cc0000; font-size: 28px;"><?php echo number_format($total_price, 0, ',', '.'); ?>đ</span></h3>
                        <?php if (isset($_SESSION['user'])): ?>
                            <a href="checkout.php" class="contact-red-btn" style="padding: 15px 30px; font-size: 18px; margin-top: 15px; display: inline-block; text-decoration: none;">TIẾN HÀNH ĐẶT HÀNG</a>
                        <?php else: ?>
                            <p style="margin-top: 10px; color: #888;">Bạn cần <a href="login.php" style="color: #cc0000;">Đăng nhập</a> để đặt hàng.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </form>

        <?php endif; ?>
    </div>

    <div class="footer" style="background: #fff; border-top: 1px solid #ddd; margin-top: 50px;">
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

</body>

</html>