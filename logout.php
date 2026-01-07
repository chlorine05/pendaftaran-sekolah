<?php
// 1. Jalankan session untuk mengenali siapa yang akan logout
session_start();

// 2. Hapus semua data session yang tersimpan di browser
session_unset();
session_destroy();

// 3. Alihkan kembali ke halaman login
header("Location: login.php");

// 4. Pastikan script berhenti di sini
exit();
?>