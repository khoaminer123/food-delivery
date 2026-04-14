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
                <td>Username</td>
                <td><input type="text" name="username"></td>
            </tr>
            <tr>
                <td>Password</td>
                <td><input type="password" name="password"></td>
            </tr>

            <tr>
                <td><input type="submit" name="login" value="Login"></td>
            </tr>
        </table>

    </form>
    <div>
        <?php
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "SE08102_SDLC";
        $conn = mysqli_connect($servername, $username, $password, $dbname);

        if (!$conn) {
            echo "Kết nối thất bại";
        }

        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            $username = $_POST["username"];
            $password = $_POST["password"];

            //Xây dựng câu truy vấn
            $sql = "SELECT * FROM users WHERE username ='$username' AND password ='$password'";
            $result = mysqli_query($conn, $sql);
            //Đếm số lượng hàng trong kết quả truy vấn
            $check_login = mysqli_num_rows($result);
            if ($check_login > 0) {
                echo "Đăng nhập thành công";
            } else {
                echo "Đăng nhập thất bại";
            }
        }
        ?>
    </div>
</body>

</html>