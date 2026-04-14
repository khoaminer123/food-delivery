<?php
session_start();
require_once 'connect.php';

// Nếu đã đăng nhập rồi thì đá về trang chủ, không cho vào lại trang login
if (isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, name, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        // Kiểm tra mật khẩu đã mã hóa
        if (password_verify($password, $user['password'])) {
            // Lưu thông tin vào Session
            $_SESSION['user'] = [
                'id' => $user['id'],
                'name' => $user['name']
            ];
            header("Location: index.php"); // Đăng nhập thành công, về trang chủ
            exit;
        } else {
            $error = "Sai mật khẩu!";
        }
    } else {
        $error = "Email chưa được đăng ký!";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập - Food Delivery</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body style="background: #f5f5f5; display: flex; justify-content: center; align-items: center; height: 100vh;">

    <div class="auth-container">
        <div class="auth-logo">
            <img src="https://placehold.co/150x50/e60000/white?text=M" alt="logo">
        </div>
        <h2>Đăng nhập</h2>
        
        <?php if($error): ?> <div class="alert alert-error"><?php echo $error; ?></div> <?php endif; ?>

        <form method="POST" action="">
            <div class="input-group">
                <label>Email</label>
                <input type="email" name="email" required placeholder="Nhập email của bạn">
            </div>
            <div class="input-group">
                <label>Mật khẩu</label>
                <input type="password" name="password" required placeholder="Nhập mật khẩu">
            </div>
            <button type="submit" class="contact-red-btn" style="width: 100%; margin-top: 10px;">Đăng nhập</button>
        </form>
        <p class="auth-link">Chưa có tài khoản? <a href="register.php">Đăng ký ngay</a></p>
        <p class="auth-link" style="margin-top: 10px;"><a href="index.php" style="color: #666;">← Quay lại Trang chủ</a></p>
    </div>

</body>
</html>