<?php include('db.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Details</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>Product Details</h1>
        <nav>
            <a href="index.php">Home</a>
        </nav>
    </header>
    <main>
        <?php
        if (isset($_GET['id'])) {
            $id = intval($_GET['id']); // Get the product ID from the URL
            $query = $conn->prepare("SELECT * FROM products WHERE id = ?");
            $query->bind_param("i", $id);
            $query->execute();
            $result = $query->get_result();

            if ($result->num_rows > 0) {
                $product = $result->fetch_assoc();
                echo "<div class='product-details'>
                    <img src='images/" . htmlspecialchars($product['image']) . "' alt='" . htmlspecialchars($product['name']) . "'>
                    <h2>" . htmlspecialchars($product['name']) . "</h2>
                    <p>" . htmlspecialchars($product['description']) . "</p>
                    <p>Price: $" . htmlspecialchars($product['price']) . "</p>
                </div>";
            } else {
                echo "<p>Product not found!</p>";
            }
        } else {
            echo "<p>No product ID provided!</p>";
        }
        ?>
    </main>
</body>
</html>
