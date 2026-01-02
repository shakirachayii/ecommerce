<?php include 'footer.php'; ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
session_start();
include 'includes/db.php';

// Add product to cart
if(isset($_GET['add'])) {
    $product_id = $_GET['add'];
    
    // Initialize cart if not set
    if(!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // If product already in cart, increase quantity
    if(isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]++;
    } else {
        $_SESSION['cart'][$product_id] = 1;
    }

    header("Location: cart.php");
}

// Remove product from cart
if(isset($_GET['remove'])) {
    $product_id = $_GET['remove'];
    if(isset($_SESSION['cart'][$product_id])) {
        unset($_SESSION['cart'][$product_id]);
    }
    header("Location: cart.php");
}
?>

    <h2>Your Cart</h2>

    <?php
if(isset($_SESSION['cart']) && count($_SESSION['cart'])>0) {
    $total = 0;
    foreach($_SESSION['cart'] as $id => $qty) {
        $res = $conn->query("SELECT * FROM products WHERE id='$id'");
        $row = $res->fetch_assoc();
        $subtotal = $row['price'] * $qty;
        $total += $subtotal;
        echo "<div>";
        echo $row['name']." - Qty: $qty - ₹".$subtotal;
        echo " <a href='cart.php?remove=$id'>Remove</a>";
        echo "</div>";
    }
    echo "<h3>Total: ₹$total</h3>";
    echo "<a href='checkout.php'>Proceed to Checkout</a>";
} else {
    echo "Your cart is empty!";
}
?>

</body>

</html>