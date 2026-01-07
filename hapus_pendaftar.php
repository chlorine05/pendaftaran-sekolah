<?php
session_start();

// 1. Keamanan: Hanya admin yang sudah login yang bisa menghapus
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include 'koneksi.php';

// 2. Ambil ID dari URL (id pendaftar yang akan dihapus)
if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);

    // 3. Jalankan perintah hapus
    $query_hapus = mysqli_query($conn, "DELETE FROM pendaftar WHERE id = '$id'");

    if ($query_hapus) {
        // Jika berhasil, munculkan pesan dan kembali ke dashboard
        echo "<script>
                alert('Data pendaftar berhasil dihapus!');
                window.location='dashboard.php';
              </script>";
    } else {
        // Jika gagal, tampilkan error
        echo "Gagal menghapus data: " . mysqli_error($conn);
    }
} else {
    // Jika mencoba akses file tanpa ID, lempar balik ke dashboard
    header("Location: dashboard.php");
    exit();
}
?>