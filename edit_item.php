<?php include 'db_config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Item - TCC Project</title>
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
        <h1>Edit Item</h1>

        <?php
        $id = $_GET['id'];
        
        // Handle Form Submission
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $name = $conn->real_escape_string($_POST['name']);
            $description = $conn->real_escape_string($_POST['description']);
            $price = $conn->real_escape_string($_POST['price']);
            $image_url = $conn->real_escape_string($_POST['image_url']);
            $id_update = $conn->real_escape_string($_POST['id']);

            $sql = "UPDATE items SET name='$name', description='$description', price='$price', image_url='$image_url' WHERE id=$id_update";

            if ($conn->query($sql) === TRUE) {
                echo "<p style='color: green; text-align: center;'>Item updated successfully! <a href='view_items.php'>View List</a></p>";
                // Refresh data
                $id = $id_update; 
            } else {
                echo "<p style='color: red; text-align: center;'>Error updating record: " . $conn->error . "</p>";
            }
        }

        // Fetch existing data
        $sql_select = "SELECT * FROM items WHERE id=$id";
        $result = $conn->query($sql_select);
        
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
        ?>

        <form method="POST" action="">
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
            
            <div class="form-group">
                <label for="name">Item Name</label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($row['name']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="price">Price ($)</label>
                <input type="number" id="price" name="price" step="0.01" value="<?php echo $row['price']; ?>" required>
            </div>

            <div class="form-group">
                <label for="image_url">Image URL (Optional)</label>
                <input type="text" id="image_url" name="image_url" value="<?php echo htmlspecialchars($row['image_url']); ?>">
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description"><?php echo htmlspecialchars($row['description']); ?></textarea>
            </div>

            <button type="submit" class="btn">Update Item</button>
            <a href="view_items.php" class="btn btn-danger" style="margin-left: 10px; background-color: #95a5a6;">Cancel</a>
        </form>

        <?php
        } else {
            echo "<p style='text-align:center'>Item not found.</p>";
        }
        $conn->close();
        ?>
    </div>
</body>
</html>
