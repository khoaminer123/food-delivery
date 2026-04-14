<?php
// Thông tin cấu hình Database
$host = "localhost";        // Tên server (thường là localhost)
$username = "root";         // Tên đăng nhập mặc định của XAMPP/WAMP
$password = "";             // Mật khẩu mặc định thường để trống
$dbname = "food_delivery";  // Tên database bạn vừa tạo ở bước trước

// Tạo kết nối
$conn = new mysqli($host, $username, $password, $dbname);

// Kiểm tra xem kết nối có thành công không
if ($conn->connect_error) {
    die("Kết nối Database thất bại: " . $conn->connect_error);
}

// Thiết lập font chữ UTF-8 để hiển thị tiếng Việt không bị lỗi (quan trọng)
$conn->set_charset("utf8mb4");

// LƯU Ý: Nếu bạn muốn test xem đã kết nối được chưa, hãy bỏ dấu // ở dòng bên dưới:
// echo "Kết nối Database thành công!";
?>