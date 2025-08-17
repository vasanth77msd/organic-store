<?php include('db.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Organic Store</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>Welcome to Organic Store</h1>
        <nav>
            <a href="index.php">Home</a>
            <a href="contact.php">Contact</a>
        </nav>
    </header>
    <main>
        <h2>Our Products</h2>
        <div class="products">
        <?php
$result = $conn->query("SELECT * FROM products");
while ($row = $result->fetch_assoc()) {
    echo "<div class='product'>
        <img src='images/" . htmlspecialchars($row['image']) . "' alt='" . htmlspecialchars($row['name']) . "'>
        <h3><a href='product.php?id=" . htmlspecialchars($row['id']) . "'>" . htmlspecialchars($row['name']) . "</a></h3>
        <p>" . htmlspecialchars($row['description']) . "</p>
        <p>Price: $" . htmlspecialchars($row['price']) . "</p>
    </div>";
}
?>

        </div>
    </main>
</body>
</html>
