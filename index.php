<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>User Register Form</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; }
        .container { width: 500px; margin: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        table, th, td { border: 1px solid black; }
        td { padding: 8px; }
        .success-msg { color: red; font-weight: bold; margin-bottom: 10px; }
        .form-group { margin-bottom: 10px; }
        label { display: inline-block; width: 150px; }
    </style>
</head>
<body>

<div class="container">
    <h1>User Register Form</h1>
    
    <form method="POST" action="">
        <div class="form-group">
            <label>Username:</label>
            <input type="text" name="username" placeholder="Username">
        </div>
        <div class="form-group">
            <label>Password:</label>
            <input type="password" name="password" placeholder="Password">
        </div>
        <div class="form-group">
            <label>Re-type password:</label>
            <input type="password" name="repassword" placeholder="Re-type Password">
        </div>
        <div class="form-group">
            <label>Email:</label>
            <input type="email" name="email" placeholder="example@gmail.com">
        </div>
        <div class="form-group">
            <label>Gender:</label>
            Male <input type="radio" name="gender" value="Male">
            Female <input type="radio" name="gender" value="Female">
        </div>
        <div class="form-group">
            <label>University:</label>
            <select name="university">
                <option value="BTEC">BTEC</option>
                <option value="Đại học Bách Khoa Hà Nội">Đại học Bách Khoa Hà Nội</option>
                <option value="Đại học FPT">Đại học FPT</option>
            </select>
        </div>
        <div class="form-group">
            <label>Course:</label>
            <input type="checkbox" name="course[]" value="PHP"> PHP
            <input type="checkbox" name="course[]" value="JS"> JS
            <input type="checkbox" name="course[]" value="CSS"> CSS
            <input type="checkbox" name="course[]" value="MySQL"> MySQL
        </div>
        <button type="submit" name="register">Đăng Ký</button>
    </form>

    <hr>

    <?php
    if (isset($_POST['register'])) {
        // Lấy dữ liệu từ form
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';
        $email = $_POST['email'] ?? '';
        $gender = $_POST['gender'] ?? '';
        $university = $_POST['university'] ?? '';
        $selected_courses = $_POST['course'] ?? [];

        echo "<p class='success-msg'>Chúc mừng bạn đã đăng ký thành công</p>";
        ?>
        
        <table>
            <tr>
                <td>Username:</td>
                <td><?php echo htmlspecialchars($username); ?></td>
            </tr>
            <tr>
                <td>Password:</td>
                <td><?php echo htmlspecialchars($password); ?></td>
            </tr>
            <tr>
                <td>Email:</td>
                <td><?php echo htmlspecialchars($email); ?></td>
            </tr>
            <tr>
                <td>Gender:</td>
                <td><?php echo htmlspecialchars($gender); ?></td>
            </tr>
            <tr>
                <td>University:</td>
                <td><?php echo htmlspecialchars($university); ?></td>
            </tr>
            <tr>
                <td>Course:</td>
                <td>
                    <input type="checkbox" disabled <?php echo in_array('PHP', $selected_courses) ? 'checked' : ''; ?>> PHP
                    <input type="checkbox" disabled <?php echo in_array('JS', $selected_courses) ? 'checked' : ''; ?>> JS
                    <input type="checkbox" disabled <?php echo in_array('CSS', $selected_courses) ? 'checked' : ''; ?>> CSS
                    <input type="checkbox" disabled <?php echo in_array('MySQL', $selected_courses) ? 'checked' : ''; ?>> MySQL
                </td>
            </tr>
        </table>
    <?php } ?>
</div>

</body>
</html>