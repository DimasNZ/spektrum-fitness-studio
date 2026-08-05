<?php
session_start();

// Hapus semua data sesi
session_unset(); 

// Hancurkan sesi
session_destroy();

// Arahkan pengguna kembali ke halaman login
header("Location: user_login.html");
exit();
?>
