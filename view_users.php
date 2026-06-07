<?php
$conn = mysqli_connect("localhost", "root", "", "lost_found_db");
$res = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <style>
        body { background-image: url('purple image.jpg'); background-size: cover; padding: 20px; font-family: sans-serif; }
        .table-container { background: white; padding: 20px; border-radius: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #007bff; color: white; }
    </style>
</head>
<body>
    <div class="table-container">
        <h2>Registered Users</h2>
        <table>
            <tr><th>ID</th><th>Full Name</th><th>Username</th><th>Email</th></tr>
            <?php while($row = mysqli_fetch_assoc($res)) { ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['fullname']; ?></td>
                    <td><?php echo $row['username']; ?></td>
                    <td><?php echo $row['email']; ?></td>
                </tr>
            <?php } ?>
        </table>
        <br>
        <a href="admin_options.php">Back to Options</a>
    </div>
</body>
</html>