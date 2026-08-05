<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.html");
    exit();
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "dbgym";

// Koneksi ke database
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$result = $conn->query("SELECT id, Nama, Email, Start_date FROM tbmembergym");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin View Database</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Navbar -->
    <div class="navbar">
        <div class="logo">Spektrum Fitness Purwakarta</div>
        <nav>
            <ul>
                <li><a href="index1.html">Home</a></li>
                <li><a href="benefit.html">Benefit</a></li>
                <li><a href="sign.html">Sign Up</a></li>
                <li><a href="admin_logout.php">Logout</a></li>
            </ul>
        </nav>
    </div>

    <!-- Admin Database View -->
    <section class="admin-database">
        <h1>Database View</h1>
        <table border="1" class="database-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Tanggal Pendaftaran</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $row['id'] . "</td>";
                        echo "<td>" . $row['Nama'] . "</td>";
                        echo "<td>" . $row['Email'] . "</td>";
                        echo "<td>" . $row['Start_date'] . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='4'>Tidak ada data tersedia</td></tr>";
                }
                $conn->close();
                ?>
            </tbody>
        </table>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <p>&copy; 2024 Spektrum Fitness Studio Purwakarta. All rights reserved.</p>
    </footer>
</body>
</html>
