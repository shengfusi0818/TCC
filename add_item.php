<?php include 'db_config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Item - TCC Project</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="view_items.php">View Items</a></li>
                <li><a href="add_item.php">Add Item</a></li>
            </ul>
        </nav>
    </header>

    <div class="container">
        <h1>Add New Item</h1>
        
        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $name = $conn->real_escape_string($_POST['name']);
            $description = $conn->real_escape_string($_POST['description']);
            $price = $conn->real_escape_string($_POST['price']);
            $image_url = $conn->real_escape_string($_POST['image_url']);

            $sql = "INSERT INTO items (name, description, price, image_url) VALUES ('$name', '$description', '$price', '$image_url')";

            if ($conn->query($sql) === TRUE) {
                echo "<p style='color: green; text-align: center;'>New item created successfully! <a href='view_items.php'>View List</a></p>";
            } else {
                echo "<p style='color: red; text-align: center;'>Error: " . $sql . "<br>" . $conn->error . "</p>";
            }
        }
        ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="name">Item Name</label>
                <input type="text" id="name" name="name" required>
            </div>
            
            <div class="form-group">
                <label for="price">Price ($)</label>
                <input type="number" id="price" name="price" step="0.01" min="0" required>
            </div>

            <div class="form-group">
                <label for="image_url">Image URL (Optional)</label>
                <input type="text" id="image_url" name="image_url" placeholder="https://example.com/image.jpg">
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description"></textarea>
            </div>

            <button type="submit" class="btn">Add Item</button>
        </form>
    </div>
</body>
</html>
