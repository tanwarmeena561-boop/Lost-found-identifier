<?php
// Errors dekhne ke liye ye lines zaroori hain
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Form se data lena (bina kisi extra space ke)
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $role = mysqli_real_escape_string($conn, $_POST['role']);
    $password = $_POST['password'];

    // Password ko secure banana
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Database mein data dalna
    $sql = "INSERT INTO users (fullname, username, email, role, password) 
            VALUES ('$fullname', '$username', '$email', '$role', '$hashed_password')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
                alert('Registration Successful!');
                window.location.href='login.html';
              </script>";
        exit();
    } else {
        echo "Galti: " . mysqli_error($conn);
    }
}
?>