<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <footer>
        <p>&copy; 2025 My E-Commerce Site</p>
    </footer>

    <?php
include 'includes/db.php';
session_start();
$result = $conn->query("SELECT * FROM products");
?>

    <h2>Products</h2>
    <?php while($row = $result->fetch_assoc()): ?>
    <div style="border:1px solid #ccc; padding:10px; margin:10px;">
        <h3><?php echo $row['name']; ?></h3>
        <p><?php echo $row['description']; ?></p>
        <p>Price: ₹<?php echo $row['price']; ?></p>
        <?php if($row['image']): ?>
        <img src="images/<?php echo $row['image']; ?>" width="100">
        <?php endif; ?>
    </div>
    <a href="cart.php?add=<?php echo $row['id']; ?>">Add to Cart</a>

    <?php endwhile; ?>
    <?php include 'footer.php'; ?>



</body>

</html>