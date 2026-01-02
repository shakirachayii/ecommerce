<?php
session_start();
?>

<!DOCTYPE html>
<html>

<head>
    <title>My E-Commerce Site</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <header>
        <h1><a href="index.php">My E-Commerce</a></h1>
        <nav>
            <a href="index.php">Home</a>
            <?php if(isset($_SESSION['user_id'])): ?>
            <?php if($_SESSION['role'] == 'seller'): ?>
            <a href="add_product.php">Add Product</a>
            <?php endif; ?>
            <a href="cart.php">Cart</a>
            <span>Welcome, <?php echo $_SESSION['name']; ?></span>
            <a href="logout.php">Logout</a>
            <?php else: ?>
            <a href="register.php">Register</a>
            <a href="login.php">Login</a>
            <?php endif; ?>
        </nav>
    </header>
    <main>