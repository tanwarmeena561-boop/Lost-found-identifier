<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "lost_found_db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ab hum Email ki jagah Username le rahe hain
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    // Database mein Username dhund rahe hain
    $sql = "SELECT * FROM users WHERE username = '$username'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        
        // Password verify kar rahe hain
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            
            echo "<script>
                    alert('Login Successful!');
                    window.location.href = 'choice.html';
                  </script>";
            exit();
        } else {
            echo "<script>alert('Invalid Password! Please try again.'); window.location.href='login.html';</script>";
        }
    } else {
        echo "<script>alert('Username nahi mila!'); window.location.href='login.html';</script>";
    }
}
?>