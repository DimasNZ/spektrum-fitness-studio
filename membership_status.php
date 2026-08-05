<?php
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['username'])) {
    header("Location: sign.html");
    exit();
}

$username = $_SESSION['username'];
$remaining_days = $_SESSION['remaining_days'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Membership</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; margin-top: 50px; }
        .status-box { border: 2px solid #4CAF50; padding: 20px; display: inline-block; border-radius: 10px; }
        h1 { color: #4CAF50; }
        p { font-size: 1.2em; }
    </style>
</head>
<body>
    <div class="status-box">
        <h1>Halo, <?php echo htmlspecialchars($username); ?>!</h1>
        <p>Sisa hari membership Anda adalah:</p>
        <h2><?php echo $remaining_days; ?> hari</h2>
    </div>
</body>
</html>
