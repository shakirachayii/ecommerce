<?php include 'header.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h2>Add Product</h2>
    <form method="post" enctype="multipart/form-data">
        Name: <input type="text" name="name" required><br>
        Description: <textarea name="description"></textarea><br>
        Price: <input type="number" step="0.01" name="price" required><br>
        Image: <input type="file" name="image"><br>
        <input type="submit" value="Add Product">
    </form>
    <?php
    

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'seller') {
    die("Access denied");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    
    // Handle image upload
    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];
    move_uploaded_file($tmp, "images/".$image);

    $seller_id = $_SESSION['user_id'];
    $conn->query("INSERT INTO products (seller_id,name,description,price,image) VALUES ('$seller_id','$name','$description','$price','$image')");
    echo "Product added successfully!";
}
?>
</body>

</html>