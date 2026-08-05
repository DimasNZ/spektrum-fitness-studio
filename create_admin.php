<?php
// Hash the password
$hashed_password = password_hash("admin_password", PASSWORD_DEFAULT);

// Database connection details
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "dbgym";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Insert the hashed password into the admin table
$sql = "INSERT INTO admin (username, password) VALUES ('admin', ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $hashed_password);

if ($stmt->execute()) {
    echo "Admin account created successfully!";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
