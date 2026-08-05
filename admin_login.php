<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "dbgym";

// Koneksi ke database
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

if (isset($_POST['username']) && isset($_POST['password'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM admin WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $admin = $result->fetch_assoc();
        if ($password === $admin['password']) {  // Perbandingan password langsung
            $_SESSION['admin_logged_in'] = true;
            header("Location: admin_dashboard.php");
        } else {
            echo "<script>alert('Login gagal! Username atau Password salah.'); window.location.href='admin_login.html';</script>";
        }
    } else {
        echo "<script>alert('Login gagal! Username atau Password salah.'); window.location.href='admin_login.html';</script>";
    }

    $stmt->close();
}
$conn->close();
?>
