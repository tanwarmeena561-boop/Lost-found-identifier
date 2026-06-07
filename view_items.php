<?php
$conn = mysqli_connect("localhost", "root", "", "lost_found_db");
$res = mysqli_query($conn, "SELECT * FROM items_report ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <style>
        body { background-image: url('purple image.jpg'); background-size: cover; padding: 20px; font-family: Arial; }
        .table-container { background: white; padding: 20px; border-radius: 10px; box-shadow: 0px 0px 10px rgba(0,0,0,0.5); }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background: #6f42c1; color: white; }
        img { border-radius: 5px; border: 1px solid #ddd; }
    </style>
</head>
<body>
    <div class="table-container">
        <h2 style="text-align:center;">Reported Items List</h2>
        <table>
            <tr>
                <th>ID</th><th>Item Name</th><th>Location</th><th>Status</th><th>Item image</th>
            </tr>
            <?php while($row = mysqli_fetch_assoc($res)) { ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['item_name']; ?></td>
                <td><?php echo $row['location']; ?></td>
                <td><?php echo $row['status']; ?></td>
        <td>
             <?php if (!empty($row['item_image'])): ?>
        <a href="<?php echo $row['item_image']; ?>" target="_blank" style="color: #ffc107; font-weight: bold; text-decoration: underline;">
            Click Image
        </a>
    <?php else: ?>
        <span style="color: gray;">No Image</span>
    <?php endif; ?>
        </td>
            </tr>
            <?php } ?>
        </table>
        <br><center><a href="admin_options.php" style="text-decoration:none; color:#6f42c1; font-weight:bold;">Back to Options</a></center>
    </div>
</body>
</html>