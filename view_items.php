<?php include 'db_config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Items - TCC Project</title>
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
        <h1>Items List</h1>
        
        <?php
        $sql = "SELECT * FROM items ORDER BY created_at DESC";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            echo "<table>
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Price</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>";
            while($row = $result->fetch_assoc()) {
                $img = $row["image_url"] ? $row["image_url"] : "https://via.placeholder.com/50";
                echo "<tr>
                        <td><img src='" . htmlspecialchars($img) . "' class='item-img' alt='Item'></td>
                        <td>" . htmlspecialchars($row["name"]) . "</td>
                        <td>" . htmlspecialchars($row["description"]) . "</td>
                        <td>$" . number_format($row["price"], 2) . "</td>
                        <td class='actions'>
                            <a href='edit_item.php?id=" . $row["id"] . "' class='btn'>Edit</a>
                            <a href='delete_item.php?id=" . $row["id"] . "' class='btn btn-danger' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                        </td>
                      </tr>";
            }
            echo "</tbody></table>";
        } else {
            echo "<p style='text-align:center'>No items found. <a href='add_item.php'>Add one now</a>.</p>";
        }
        $conn->close();
        ?>
    </div>
</body>
</html>
