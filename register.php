<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <form action="" method="POST">
        <table>
            <tr>
                <td>ID</td>
                <td><input type="text" name="id"></td>
            </tr>
            <tr>
                <td>Username</td>
                <td><input type="text" name="username"></td>
            </tr>
            <tr>
                <td>Password</td>
                <td><input type="password" name="password"></td>
            </tr>
            <tr>
                <td>Email</td>
                <td><input type="text" name="email"></td>
            </tr>
            <tr>

                <td><input type="submit" name="register" value="Register"></td>
            </tr>
        </table>
    </form>
    <?php
    //B1:Kết nối
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "SE08102_SDLC";
    $conn = mysqli_connect($servername, $username, $password, $dbname);

    if ($conn) {
        echo "Kết nối thành công";
    } else {
        echo "Kết nối thất bại";
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $id = $_POST["id"];
        $username = $_POST["username"];
        $password = $_POST["password"];
        $email = $_POST["email"];
        //B2:Xây dựng câu truy vấn
        $sql = "INSERT INTO users VALUES('$id','$username','$password','$email')";
        //B3: Thực thi truy vấn và trả về kết quả
        $result = mysqli_query($conn, $sql);
        //B4: Xử lý kết quả
        if ($result) {
            echo "Đăng ký thành công";
        } else {
            echo "Đăng ký thất bại";
        }
    }
    ?>
</body>

</html>