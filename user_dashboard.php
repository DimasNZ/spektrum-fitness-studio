<?php
session_start();

// Cek apakah pengguna sudah login
if (!isset($_SESSION['username'])) {
    header("Location: user_login.html");
    exit();
}

// Ambil tanggal pendaftaran dari session
$signup_date = $_SESSION['signup_date'];

if (empty($signup_date)) {
    echo "Tanggal pendaftaran tidak tersedia.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pengguna - Spektrum Fitness</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Navbar -->
    <div class="navbar">
        <div class="logo">Spektrum Fitness</div>
        <nav>
            <ul>
                <li><a href="index1.html">Home</a></li>
                <li><a href="benefit.html">Benefit</a></li>
                <li><a href="user_dashboard.php" class="active">Dashboard</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </div>

    <!-- Konten Dashboard -->
    <section class="dashboard-section">
        <div class="dashboard-content">
            <h1>Selamat datang di Dashboard Pengguna!</h1>
            <p>Berikut adalah informasi tentang keanggotaan Anda:</p>

            <!-- Menampilkan Sisa Hari Keanggotaan -->
            <div class="membership-info">
                <h2>Keanggotaan Anda</h2>
                <p>Tanggal Pendaftaran: <span id="signup-date"><?php echo $signup_date; ?></span></p>
                
                <!-- Tempat untuk menampilkan sisa hari -->
                <div id="remaining-days"></div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <p>&copy; 2024 Spektrum Fitness Studio. All rights reserved.</p>
    </footer>

    <!-- JavaScript untuk menghitung dan menampilkan sisa hari -->
    <script>
        // Ambil tanggal pendaftaran dari PHP
        const signupDate = "<?php echo $signup_date; ?>"; // Diperoleh dari session PHP
        
        // Fungsi untuk menghitung selisih hari
        function calculateRemainingDays(signupDate) {
            const today = new Date();
            const signup = new Date(signupDate);
            const timeDiff = today - signup;
            const daysDiff = timeDiff / (1000 * 3600 * 24); // Konversi ke hari
            const remainingDays = 30 - Math.floor(daysDiff); // Hitung sisa hari keanggotaan

            return remainingDays;
        }

        // Tampilkan tanggal pendaftaran dan sisa hari di halaman
        document.getElementById('signup-date').textContent = signupDate;
        
        const remainingDays = calculateRemainingDays(signupDate);
        const remainingDaysElement = document.getElementById('remaining-days');
        
        if (remainingDays > 0) {
            remainingDaysElement.innerHTML = "<p>Sisa hari keanggotaan Anda: " + remainingDays + " hari.</p>";
        } else {
            remainingDaysElement.innerHTML = "<p>Waktu keanggotaan Anda sudah habis.</p>";
        }
    </script>
</body>
</html>
