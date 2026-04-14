<?php
session_start();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liên hệ - Food Delivery</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body style="background-color: #fff;">

<?php include 'header.php'; ?>

<div class="contact-map-wrapper">
    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3919.296576822557!2d106.69670081533421!3d10.78858209231362!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31752f4a86b13993%3A0x33469038d1d81db2!2sMcDonald&#39;s%20%C4%90i%E1%BB%87n%20Bi%C3%AAn%20Ph%E1%BB%A7!5e0!3m2!1svi!2s!4v1680000000000!5m2!1svi!2s" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    
    <div class="map-info-box">
        <h3>Trụ sở McDonalds Việt Nam</h3>
        <p>Địa chỉ: 2-6 Bis Điện Biên Phủ, P. Đa Kao, Quận 1, Tp Hồ Chí Minh</p>
        <p>Điện thoại: (028) 38 203040</p>
        <p>Tổng đài Chăm sóc khách hàng: <strong>1900 9001</strong></p>
        <p>Liên hệ đặt tiệc sinh nhật: <strong>1900 9001</strong></p>
        <p>Email: feedback@vn.mcd.com</p>
    </div>
</div>

<div class="contact-action-bar">
    <div class="action-item">
        <p>Nhấp vào đây để phản hồi, đánh<br>giá dịch vụ và nhận 1 phần quà từ<br>McDonald's</p>
        <button class="contact-red-btn">Chúng tôi lắng nghe bạn</button>
    </div>
    
    <div class="action-item">
        <p>Nhập email<br>để nhận thông tin khuyến mãi</p>
        <form class="subscribe-form" action="#" method="POST">
            <input type="email" placeholder="Nhập email..." required>
            <button type="submit" class="contact-red-btn">GỬI</button>
        </form>
        <small>Bằng việc nhấn gửi, bạn đã đồng ý với các Điều kiện & Điều khoản của chúng tôi.</small>
    </div>
</div>

<div class="contact-main-container">
    
    <div class="contact-form-left">
        <h2>Liên hệ với chúng tôi</h2>
        <form action="#" method="POST">
            <div class="input-group">
                <label>Họ và tên</label>
                <input type="text" placeholder="Họ và tên" required>
            </div>
            
            <div class="input-group">
                <label>Email</label>
                <input type="email" placeholder="email@domain.com" required>
            </div>
            
            <div class="input-group">
                <label>Phone</label>
                <input type="text" placeholder="0904422xxx" required>
            </div>
            
            <div class="input-group">
                <label>Tiêu đề liên hệ</label>
                <input type="text" placeholder="Liên hệ về dịch vụ">
            </div>
            
            <div class="input-group">
                <label>Nội dung liên hệ</label>
                <textarea rows="5" placeholder="Nội dung chi tiết..." required></textarea>
            </div>
            
            <button type="submit" class="contact-red-btn">Gửi thông tin</button>
        </form>
    </div>

    <div class="contact-form-right">
        <img src="https://images.unsplash.com/photo-1528698827591-e19ccd7bc23d?auto=format&fit=crop&w=800&q=80" alt="Contact McDonald's">
    </div>

</div>

<div class="footer" style="background: #fff; border-top: 1px solid #ddd; margin-top: 50px;">
    <div class="footer-grid">
        <div><h4>Tìm hiểu</h4><p>Lịch sử</p><p>Giới thiệu</p><p>Xuất xứ</p></div>
        <div><h4>Nghề nghiệp</h4><p>Tuyển dụng</p><p>Cơ hội</p></div>
        <div><h4>Chính sách</h4><p>FAQ</p><p>Điều khoản</p></div>
        <div><h4>Liên hệ</h4><p>Email</p><p>Facebook</p></div>
    </div>
    <div class="footer-bottom">© 2026 Food Delivery</div>
</div>

</body>
</html>