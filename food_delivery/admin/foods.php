<?php
include "../config.php";

$result = $conn->query("SELECT * FROM foods");
?>

<h2>Food Management</h2>

<a href="add_food.php">Add Food</a>

<table border="1">

    <tr>
        <th>Name</th>
        <th>Price</th>
        <th>Edit</th>
    </tr>

    <?php while ($row = $result->fetch_assoc()) { ?>

        <tr>

            <td><?php echo $row['name'] ?></td>

            <td><?php echo $row['price'] ?></td>

            <td>
                <a href="edit_food.php?id=<?php echo $row['id'] ?>">Edit</a>
            </td>

        </tr>

    <?php } ?>

</table>