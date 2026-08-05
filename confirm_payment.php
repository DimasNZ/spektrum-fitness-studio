<?php
// Koneksi ke database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "dbgym";

$conn = new mysqli($servername, $username, $password, $dbname);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Update status pengguna menjadi 'active'
if (isset($_GET['email'])) {
    $email = $_GET['email'];

    // Gunakan prepared statement untuk mencegah SQL Injection
    $stmt = $conn->prepare("UPDATE tbmembergym SET status = 'active' WHERE Email = ?");
    if ($stmt === false) {
        die("Error preparing statement: " . $conn->error);
    }
    $stmt->bind_param("s", $email);

    if ($stmt->execute()) {
        echo "<script>
                alert('Pembayaran berhasil! Status akun Anda sekarang aktif.');
                window.location.href = 'sukses.html'; // Redirect ke halaman sukses
              </script>";
    } else {
        echo "<script>
                alert('Pembayaran gagal: " . $stmt->error . "');
                window.history.back(); // Kembali ke halaman sebelumnya
              </script>";
    }

    $stmt->close();
} else {
    echo "Error: Data tidak lengkap.";
}

$conn->close();
?>
