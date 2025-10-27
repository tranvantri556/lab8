<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "email_project";
$port = 3306;

// kết nối mysqli
$conn = new mysqli($host, $user, $pass, $dbname, $port);
if ($conn->connect_error) {
    die("<h3 style='color:red'>❌ Kết nối CSDL thất bại: " . $conn->connect_error . "</h3>");
}
?>
