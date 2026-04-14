<?php
$servername = "localhost";
$username = "root";
$p = "";
$dbname = "SE08102_SDLC";
$connect = mysqli_connect($servername, $username, $p, $dbname);
if (!$connect) {
    die("Connection failed: " . mysqli_connect_error());
}
else {
    echo "kết nối thành công";
}
?> 