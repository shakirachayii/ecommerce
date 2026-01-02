<?php include 'header.php'; ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h2>Checkout</h2>

    <form method="post">
        <h3>Confirm your order</h3>
        <input type="submit" value="Place Order">
    </form>

    <?php


if(!isset($_SESSION['user_id'])) {
    die("Please <a href='login.php'>login</a> to checkout.");
}

$user_id = $_SESSION['user_id'];

if($_SERVER['REQUEST_METHOD']=='POST') {
    // Insert orders and order_items
    $cart = $_SESSION['cart'];
    foreach($cart as $product_id => $qty) {
        // Get product info
        $res = $conn->query("SELECT * FROM products WHERE id='$product_id'");
        $product = $res->fetch_assoc();

        // Insert into orders
        $seller_id = $product['seller_id'];
        $total_amount = $product['price'] * $qty;
        $conn->query("INSERT INTO orders (user_id,seller_id,total_amount,status,payment_status) VALUES ('$user_id','$seller_id','$total_amount','Processing','Paid')");
        $order_id = $conn->insert_id;

        // Insert into order_items
        $conn->query("INSERT INTO order_items (order_id,product_id,quantity,price) VALUES ('$order_id','$product_id','$qty','".$product['price']."')");
    }

    // Clear cart
    unset($_SESSION['cart']);
    echo "Order placed successfully!";
    exit;
}
?>


</body>

</html>