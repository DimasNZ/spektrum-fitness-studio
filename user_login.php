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

    $stmt = $conn->prepare("SELECT * FROM tbmembergym WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        // Verifikasi password
        if ($password === $user['password']) {
            // Set session dengan username dan tanggal pendaftaran
            $_SESSION['username'] = $user['username'];
            $_SESSION['signup_date'] = $user['signup_date']; // Ambil tanggal pendaftaran

            // Arahkan ke dashboard pengguna
            header("Location: user_dashboard.php");
        } else {
            echo "<script>alert('Login gagal! Username atau Password salah.'); window.location.href='user_login.html';</script>";
        }
    } else {
        echo "<script>alert('Login gagal! Username atau Password salah.'); window.location.href='user_login.html';</script>";
    }

    $stmt->close();
}
$conn->close();
?>
