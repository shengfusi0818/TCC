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
            
            // Handle File Upload
            $image_url = "";
            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $target_dir = "uploads/";
                // Create uploads directory if it doesn't exist (just in case)
                if (!file_exists($target_dir)) {
                    mkdir($target_dir, 0777, true);
                }

                $file_extension = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
                $new_filename = uniqid() . "." . $file_extension;
                $target_file = $target_dir . $new_filename;
                
                // Allow certain file formats
                $allowed_types = array('jpg', 'jpeg', 'png', 'gif');
                if (in_array(strtolower($file_extension), $allowed_types)) {
                    if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                        $image_url = $target_file;
                    } else {
                        echo "<p style='color: red; text-align: center;'>Sorry, there was an error uploading your file.</p>";
                    }
                } else {
                    echo "<p style='color: red; text-align: center;'>Sorry, only JPG, JPEG, PNG & GIF files are allowed.</p>";
                }
            } else {
                // If the user provided a URL optionally fallback or just leave empty? 
                // The previous code had image_url input. Let's checking if they entered a manual URL?
                // For now, let's assume valid file upload or empty.
                if (isset($_POST['image_url']) && !empty($_POST['image_url'])) {
                    $image_url = $conn->real_escape_string($_POST['image_url']);
                }
            }

            $sql = "INSERT INTO items (name, description, price, image_url) VALUES ('$name', '$description', '$price', '$image_url')";

            if ($conn->query($sql) === TRUE) {
                echo "<p style='color: green; text-align: center;'>New item created successfully! <a href='view_items.php'>View List</a></p>";
            } else {
                echo "<p style='color: red; text-align: center;'>Error: " . $sql . "<br>" . $conn->error . "</p>";
            }
        }
        ?>

        <form method="POST" action="" enctype="multipart/form-data">
            <div class="form-group">
                <label for="name">Item Name</label>
                <input type="text" id="name" name="name" required>
            </div>
            
            <div class="form-group">
                <label for="price">Price ($)</label>
                <input type="number" id="price" name="price" step="0.01" min="0" required>
            </div>

            <div class="form-group">
                <label for="image">Item Image</label>
                <input type="file" id="image" name="image" accept="image/*">
                <!-- Keep the URL input as an alternative or fallback if you want?
                     For simplicity, let's just replace it or offer both. 
                     The prompt asked 'do the image i need to upload', implying upload is the goal.
                     I'll comment out the URL input or just leave it as an alternative if the file is empty?
                     Let's purely switch to upload to be clean, but maybe keep the simple text input hidden or removed. -->
                <p style="margin-top: 5px; font-size: 0.9em; color: #666;">Or paste a URL:</p>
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
