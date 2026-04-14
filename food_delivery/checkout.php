<?php
session_start();
require_once 'connect.php';

// 1. Kiểm tra: Chưa đăng nhập thì đá về trang login
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

// 2. Kiểm tra: Giỏ hàng trống thì không cho đặt, về lại menu
if (empty($_SESSION['cart'])) {
    header("Location: menu.php");
    exit;
}

$user_id = $_SESSION['user']['id'];
$product_ids = array_keys($_SESSION['cart']);
$ids_string = implode(',', $product_ids);

// 3. Tính lại tổng tiền cho chính xác từ Database (Chống hack giá)
$total_price = 0;
$sql = "SELECT id, price_dine_in FROM products WHERE id IN ($ids_string)";
$result = $conn->query($sql);
$products_data = [];

while ($row = $result->fetch_assoc()) {
    $id = $row['id'];
    $qty = $_SESSION['cart'][$id];
    $price = $row['price_dine_in'];
    $total_price += ($qty * $price);
    $products_data[$id] = $price; // Lưu tạm giá trị để lát chèn vào chi tiết đơn
}

// 4. Bắt đầu lưu vào Database
// Insert vào bảng orders
$stmt = $conn->prepare("INSERT INTO orders (user_id, total_price) VALUES (?, ?)");
$stmt->bind_param("ii", $user_id, $total_price);

if ($stmt->execute()) {
    $order_id = $stmt->insert_id; // Lấy ID của hóa đơn vừa tạo thành công

    // Insert từng món ăn vào bảng order_details
    $stmt_details = $conn->prepare("INSERT INTO order_details (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
    
    foreach ($_SESSION['cart'] as $p_id => $qty) {
        $price = $products_data[$p_id];
        $stmt_details->bind_param("iiii", $order_id, $p_id, $qty, $price);
        $stmt_details->execute();
    }

    // 5. Xóa giỏ hàng sau khi đặt thành công
    unset($_SESSION['cart']);
    $success = true;
} else {
    $success = false;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Hoàn tất đặt hàng - Food Delivery</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body style="background-color: #f5f5f5; display: flex; justify-content: center; align-items: center; height: 100vh;">

    <div class="auth-container" style="max-width: 500px; text-align: center;">
        <?php if ($success): ?>
            <img src="https://cdn-icons-png.flaticon.com/512/190/190411.png" alt="Success" style="width: 80px; margin-bottom: 20px;">
            <h2 style="color: #28a745;">Đặt hàng thành công!</h2>
            <p style="color: #666; margin-bottom: 20px; line-height: 1.6;">Cảm ơn <strong><?php echo htmlspecialchars($_SESSION['user']['name']); ?></strong> đã đặt hàng. Đơn hàng của bạn đang được xử lý và sẽ được giao trong thời gian sớm nhất.</p>
            <p style="font-size: 18px; margin-bottom: 30px;">Tổng thanh toán: <strong style="color: #cc0000;"><?php echo number_format($total_price, 0, ',', '.'); ?>đ</strong></p>
            <a href="menu.php" class="contact-red-btn" style="text-decoration: none;">Tiếp tục mua sắm</a>
        <?php else: ?>
            <img src="https://cdn-icons-png.flaticon.com/512/190/190406.png" alt="Error" style="width: 80px; margin-bottom: 20px;">
            <h2 style="color: #dc3545;">Đặt hàng thất bại</h2>
            <p style="color: #666; margin-bottom: 30px;">Đã có lỗi xảy ra trong quá trình xử lý đơn hàng. Vui lòng thử lại sau.</p>
            <a href="cart.php" class="contact-red-btn" style="text-decoration: none; background: #555;">Quay lại giỏ hàng</a>
        <?php endif; ?>
    </div>

</body>
</html>