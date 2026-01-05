<?php
// api/announcements.php
header('Content-Type: application/json');

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "pihole_dashboard";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["error" => "Connection failed: " . $conn->connect_error]);
    exit();
}

// Query to get announcements (sorted by date, newest first)
$sql = "SELECT title, content, date, important, important_note 
        FROM announcements 
        WHERE active = 1 
        ORDER BY date DESC, important DESC";
$result = $conn->query($sql);

$announcements = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $announcements[] = $row;
    }
}

$conn->close();
echo json_encode($announcements);
?>