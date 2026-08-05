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

// Ambil data dari form
$nama = $_POST['nama'];
$email = $_POST['email'];
$sandi = $_POST['sandi'];
$start_date = $_POST['start_date'];
$packet = $_POST['packet'];

// Query untuk menyimpan data
$sql = "INSERT INTO tbmembergym (Nama, Email, Sandi, Start_date, Packet) VALUES (?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sssss", $nama, $email, $sandi, $start_date, $packet);

if ($stmt->execute()) {
    echo "<script>
            alert('Pendaftaran berhasil!');
            window.location.href = 'qr.html?email=" . $email . "'; // Redirect ke halaman Pembayaran dengan email sebagai parameter
          </script>";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
