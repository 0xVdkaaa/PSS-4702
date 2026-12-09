<?php
$servername = "mysql"; // gunakan nama service dari docker-compose.yml
$username = "wpuser"; // local dev only - change via env for real use
$password = "wppass"; // local dev only - change via env for real use
$dbname = "wordpress_dp";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

echo "✅ Connected successfully to MySQL!<br>";

$redis = new Redis();
$redis->connect('redis', 6379);
echo "✅ Connected successfully to Redis!";
?>
