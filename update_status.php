<?php
session_start();

// 1. KEAMANAN: Pakai $_SESSION['admin'] sesuai file login terbaru
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

if (isset($_GET['id']) && isset($_GET['status'])) {
    
    $id     = mysqli_real_escape_string($conn, $_GET['id']);
    $status = mysqli_real_escape_string($conn, $_GET['status']);

    // Sesuaikan dengan pilihan status yang ingin kamu gunakan
    $status_valid = ['DITERIMA', 'TIDAK DITERIMA', 'PROSES'];

    if (in_array($status, $status_valid)) {
        
        // Update ke kolom status_verifikasi
        $sql = "UPDATE pendaftar SET status_verifikasi = '$status' WHERE id = '$id'";
        
        if (mysqli_query($conn, $sql)) {
            // Berhasil: Lempar balik ke dashboard agar lebih praktis
            header("Location: dashboard.php?msg=updated");
            exit;
        } else {
            echo "Error: " . mysqli_error($conn);
        }
        
    } else {
        echo "Status tidak valid!";
    }

} else {
    header("Location: dashboard.php");
    exit;
}
?>