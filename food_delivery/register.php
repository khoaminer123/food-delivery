<?php
session_start();
require_once 'connect.php';

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        $error = "Mật khẩu xác nhận không khớp!";
    } else {
        // Kiểm tra xem email đã tồn tại chưa
        $stmt_check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt_check->bind_param("s", $email);
        $stmt_check->execute();
        if ($stmt_check->get_result()->num_rows > 0) {
            $error = "Email này đã được đăng ký!";
        } else {
            // Mã hóa mật khẩu và lưu vào DB
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $name, $email, $hashed_password);
            
            if ($stmt->execute()) {
                $success = "Đăng ký thành công! Đang chuyển hướng đến đăng nhập...";
                header("refresh:2;url=login.php"); // Tự động chuyển trang sau 2 giây
            } else {
                $error = "Có lỗi xảy ra, vui lòng thử lại!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng ký - Food Delivery</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body style="background: #f5f5f5; display: flex; justify-content: center; align-items: center; height: 100vh;">

    <div class="auth-container">
        <div class="auth-logo">
            <img src="https://placehold.co/150x50/e60000/white?text=M" alt="logo">
        </div>
        <h2>Tạo tài khoản</h2>
        
        <?php if($error): ?> <div class="alert alert-error"><?php echo $error; ?></div> <?php endif; ?>
        <?php if($success): ?> <div class="alert alert-success"><?php echo $success; ?></div> <?php endif; ?>

        <form method="POST" action="">
            <div class="input-group">
                <label>Họ và Tên</label>
                <input type="text" name="name" required placeholder="Nhập họ tên của bạn">
            </div>
            <div class="input-group">
                <label>Email</label>
                <input type="email" name="email" required placeholder="Nhập email">
            </div>
            <div class="input-group">
                <label>Mật khẩu</label>
                <input type="password" name="password" required placeholder="Nhập mật khẩu">
            </div>
            <div class="input-group">
                <label>Xác nhận mật khẩu</label>
                <input type="password" name="confirm_password" required placeholder="Nhập lại mật khẩu">
            </div>
            <button type="submit" class="contact-red-btn" style="width: 100%; margin-top: 10px;">Đăng ký</button>
        </form>
        <p class="auth-link">Đã có tài khoản? <a href="login.php">Đăng nhập ngay</a></p>
        <p class="auth-link" style="margin-top: 10px;"><a href="index.php" style="color: #666;">← Quay lại Trang chủ</a></p>
    </div>

</body>
</html>