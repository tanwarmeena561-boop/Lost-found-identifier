<?php
$conn = mysqli_connect("localhost", "root", "", "lost_found_db");
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $item_name = $_POST['item_name'];
    $location = $_POST['location'];
    $contact = $_POST['contact_number'];
    $status = "lost"; 

    $sql = "INSERT INTO items_report (item_name, location, status, contact_number) 
            VALUES ('$item_name', '$location', '$status', '$contact')";
    
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Success! Lost report registered.'); window.location.href='admin_options.php';</script>";
    }
}
?>