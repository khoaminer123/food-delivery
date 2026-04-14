<?php
include "config.php";

$user_id = $_SESSION['user_id'];
$food_id = $_GET['id'];

$sql = "INSERT INTO cart(user_id,food_id,quantity)
VALUES($user_id,$food_id,1)";

$conn->query($sql);

header("Location: cart.php");