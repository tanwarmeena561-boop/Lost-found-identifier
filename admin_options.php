<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>AI System Dashboard | Lost & Found</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', sans-serif;
            background-image: url('purple image.jpg'); 
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative; /* Arrow ki position ke liye */
        }

        /* Top Left Back Arrow Styling */
        .back-arrow {
            position: absolute;
            top: 20px;
            left: 20px;
            background: rgba(255, 255, 255, 0.9);
            color: #6f42c1;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            text-decoration: none;
            font-size: 24px;
            font-weight: bold;
            box-shadow: 0 4px 10px rgba(0,0,0,0.3);
            transition: 0.3s;
        }

        .back-arrow:hover {
            background: #6f42c1;
            color: white;
            transform: scale(1.1);
        }

        .box {
            background: rgba(255, 255, 255, 0.95);
            padding: 40px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 15px 35px rgba(0,0,0,0.4);
            width: 380px;
            border-top: 5px solid #6f42c1;
        }

        h2 { color: #2c3e50; margin-bottom: 10px; font-size: 22px; }

        .ai-status {
            color: #6f42c1;
            font-size: 14px;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 30px;
            display: block;
        }

        .btn-container { display: flex; flex-direction: column; gap: 15px; }

        .btn {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 25px;
            text-decoration: none;
            color: white;
            font-weight: 600;
            border-radius: 10px;
            transition: 0.4s;
        }

        .btn-items { background: linear-gradient(45deg, #6f42c1, #4b0082); }
        .btn-users { background: linear-gradient(45deg, #007bff, #0056b3); }

        .btn:hover { transform: translateX(10px); filter: brightness(1.2); }
    </style>
</head>
<body>

    <a href="lost_item.html" class="back-arrow" title="Go Back">←</a>

    <div class="box">
        <h2>Object Detection Complete</h2>
        
        <div class="btn-container">
            <a href="view_items.php" class="btn btn-items">
                <span>🔍 Analyze Reported Items</span>
                <span>→</span>
            </a>
            
            <a href="view_users.php" class="btn btn-users">
                <span>👤 Verified User Database</span>
                <span>→</span>
            </a>
        </div>

        <p style="margin-top: 25px; font-size: 11px; color: #888;">
            AI Lost and Found Identifier 
        </p>
    </div>

</body>
</html>