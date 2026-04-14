<?php
include "../config.php";

if (isset($_POST['add'])) {

    $name = $_POST['name'];
    $price = $_POST['price'];
    $image = $_POST['image'];

    $conn->query("
INSERT INTO foods(name,price,image)
VALUES('$name','$price','$image')
");

    header("Location: foods.php");
}
?>

<form method="POST">

    <input name="name" placeholder="Food Name">

    <input name="price" placeholder="Price">

    <input name="image" placeholder="Image file">

    <button name="add">Add</button>

</form>