<?php
session_start();
$cart_count = empty($_SESSION['cart']) ? 0 : array_sum($_SESSION['cart']);

// 1. Nhúng file kết nối Database vào đây
require_once 'connect.php';

// 2. Lấy tham số slug (chính là chữ 'ga-ran', 'burger' trên URL)
$slug = isset($_GET['id']) ? $_GET['id'] : '';
$pageTitle = 'Danh mục sản phẩm';
$categoryId = -1; // Biến lưu ID của danh mục

// 3. Truy vấn Database để tìm Tên danh mục và ID của nó dựa vào slug
// Dùng hàm chuẩn bị (prepare) để chống hack (SQL Injection)
$stmt = $conn->prepare("SELECT id, name FROM categories WHERE slug = ?");
$stmt->bind_param("s", $slug);
$stmt->execute();
$result_category = $stmt->get_result();

if ($result_category->num_rows > 0) {
    $row_cat = $result_category->fetch_assoc();
    $categoryId = $row_cat['id'];     // Lấy số ID (ví dụ: 1 là Gà Rán)
    $pageTitle = $row_cat['name'];    // Lấy tên (ví dụ: 'Gà Rán')
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?> - Food Delivery</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body style="background-color: #fff;">

<?php include 'header.php'; ?>

    <div class="menu-hero">
        <img src="https://images.unsplash.com/photo-1555939594-58d7cb561ad1?auto=format&fit=crop&w=1920&q=80" alt="Banner" style="width: 100%; height: 250px; object-fit: cover;">
    </div>

    <div class="category-page-container">

        <h1 class="category-page-title"><?php echo htmlspecialchars($pageTitle); ?></h1>

        <div class="product-grid">
            <?php
            // 4. Kiểm tra xem có tìm thấy danh mục không
            if ($categoryId != -1) {

                // Truy vấn lấy tất cả món ăn có category_id trùng khớp
                $sql_products = "SELECT * FROM products WHERE category_id = $categoryId";
                $result_products = $conn->query($sql_products);

                // Kiểm tra xem danh mục này có món ăn nào không
                if ($result_products->num_rows > 0) {

                    // 5. VÒNG LẶP WHILE: Chạy qua từng dòng dữ liệu lấy được và in HTML ra
                    while ($row = $result_products->fetch_assoc()) {
            ?>
                        <div class="product-card">
                            <img src="<?php echo htmlspecialchars($row['image_url']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
                            <h4 class="product-name"><?php echo htmlspecialchars($row['name']); ?></h4>
                            <div class="product-prices">
                                <p>Giá: <strong><?php echo number_format($row['price_dine_in'], 0, ',', '.'); ?> VNĐ</strong></p>
                            </div>

                            <form action="cart.php?action=add" method="POST" style="margin-top: 15px;">
                                <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                                <button type="submit" class="contact-red-btn" style="width: 100%; padding: 8px; font-size: 13px;">Thêm vào giỏ hàng</button>
                            </form>
                        </div>
            <?php
                    } // Kết thúc vòng lặp while

                } else {
                    // Hiển thị nếu danh mục chưa có món nào trong database
                    echo "<p style='grid-column: 1 / -1; text-align: center; color: #777;'>Hiện chưa có món ăn nào trong mục này đang được bán.</p>";
                }
            } else {
                // Hiển thị nếu người dùng nhập sai link hoặc danh mục không tồn tại
                echo "<p style='grid-column: 1 / -1; text-align: center; color: red;'>Danh mục không tồn tại hoặc đã bị xóa!</p>";
            }
            ?>
        </div>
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