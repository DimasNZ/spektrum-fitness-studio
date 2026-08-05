<?php
session_start(); // Memulai session

// Koneksi ke database
$mysqli = new mysqli("localhost", "root", "", "dbgym");

// Periksa koneksi
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// Tangkap data dari form
$username = $_POST['username'];
$password = $_POST['password'];

// Query untuk memeriksa username dan password
$sql = "SELECT * FROM tbmembergym WHERE nama = ? AND sandi = ?";
$stmt = $mysqli->prepare($sql);
$stmt->bind_param("ss", $username, $password);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    
    // Hitung sisa hari membership (30 hari - selisih hari sejak start_date)
    $start_date = new DateTime($user['start_date']);
    $today = new DateTime();
    $interval = $start_date->diff($today);
    $remaining_days = max(0, 30 - $interval->days); // Maksimal 30 hari, tidak boleh negatif

    // Simpan data user dan sisa hari di session
    $_SESSION['username'] = $username;
    $_SESSION['remaining_days'] = $remaining_days;

    // Redirect ke halaman hasil
    header("Location: membership_status.php");
    exit();
} else {
    echo "<script>alert('Username atau password salah!'); window.location.href = 'sign.html';</script>";
}

$stmt->close();
$mysqli->close();
?>
