<?php

$conn = mysqli_connect("localhost", "root", "", "lost_found_db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $item_name = mysqli_real_escape_string($conn, $_POST['item_name']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $status = "found";
    $db_file_path = ""; 

    
    if (isset($_POST['captured_image']) && !empty($_POST['captured_image'])) {
        $img = $_POST['captured_image'];
        $folderPath = "uploads/";

        
        if (!is_dir($folderPath)) {
            mkdir($folderPath, 0777, true);
        }

        
        $image_parts = explode(";base64,", $img);
        
        if (count($image_parts) == 2) {
            $image_base64 = base64_decode($image_parts[1]);
            
        
            $fileName = "found_" . time() . '_' . uniqid() . '.png';
            $file = $folderPath . $fileName;
            
            
            if (file_put_contents($file, $image_base64)) {
                $db_file_path = $file; // Sahi upload hone par path variable update hoga
            }
        }
    }

    $sql = "INSERT INTO items_report (item_name, location, status, item_image) 
            VALUES ('$item_name', '$location', '$status', '$db_file_path')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
                alert('Success! Found report registered with AI photo database.'); 
                window.location.href='view_items.php';
              </script>";
    } else {
        echo "Database Error: " . mysqli_error($conn);
    }
}

mysqli_close($conn);
?>