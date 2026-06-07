<!DOCTYPE html>
<html>
<head>
    <title>AI Matching Engine</title>
    <style>
        body { background: #0f0f1f; color: white; font-family: sans-serif; padding: 40px; }
        .match-card { 
            background: rgba(255, 255, 255, 0.1); 
            border-left: 5px solid #00f2fe; 
            padding: 20px; 
            margin-bottom: 15px; 
            border-radius: 10px;
            animation: fadeIn 0.5s ease;
        }
        h1 { color: #00f2fe; text-shadow: 0 0 10px rgba(0,242,254,0.5); }
        .status-tag { background: #2ecc71; color: black; padding: 2px 8px; border-radius: 5px; font-size: 12px; }
    </style>
</head>
<body>
    <h1>🤖 AI Matching Engine Results</h1>
    <hr>

    <?php
    $conn = mysqli_connect("localhost", "root", "", "lost_found_db");

    // 1. Database se 'lost' items uthao
    $lost_query = "SELECT * FROM items_report WHERE status='lost'";
    $lost_result = mysqli_query($conn, $lost_query);

    if(mysqli_num_rows($lost_result) > 0) {
        while($lost = mysqli_fetch_assoc($lost_result)) {
            $lost_item = $lost['item_name'];
            
            // 2. Check karo kya wahi item 'found' status mein hai?
            // 'LIKE' use karne se agar koi 'Blue Keychain' likhega toh bhi match ho jayega
            $match_query = "SELECT * FROM items_report WHERE status='found' AND item_name LIKE '%$lost_item%'";
            $match_result = mysqli_query($conn, $match_query);

            if(mysqli_num_rows($match_result) > 0) {
                while($found = mysqli_fetch_assoc($match_result)) {
                    echo "<div class='match-card'>";
                    echo "<h3>🎉 Potential Match Found for: " . strtoupper($lost_item) . "</h3>";
                    echo "<p><strong>Location:</strong> " . $found['location'] . " (Where it was found)</p>";
                    echo "<p><strong>Contact Finder:</strong> " . ($found['contact_number'] ? $found['contact_number'] : 'Not Provided') . "</p>";
                    echo "<span class='status-tag'>Available to Claim</span>";
                    echo "</div>";
                }
            } else {
                echo "<p style='color: #888;'>Searching for matches for: $lost_item...</p>";
            }
        }
    } else {
        echo "<h3>No lost reports found yet.</h3>";
    }
    ?>
    <br>
    <a href="dashboard.html" style="color: #00f2fe;">← Back to Dashboard</a>
</body>
</html>