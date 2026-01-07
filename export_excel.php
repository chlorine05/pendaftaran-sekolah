<?php
// 1. Inisialisasi Session & Koneksi
session_start();

// Proteksi: Hanya admin yang bisa akses
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include 'koneksi.php';

// 2. Membersihkan Output Buffer (Penting agar file tidak rusak/corrupt)
ob_end_clean();

// 3. Header untuk mendownload file Excel
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Data_Pendaftar_PPDB_2026.xls");
header("Pragma: no-cache");
header("Expires: 0");

?>

<table border="1">
    <thead>
        <tr>
            <th colspan="9" style="font-size: 16px; font-weight: bold; text-align: center;">
                DATA PENDAFTAR PPDB SMAN 1 SELONG 2026
            </th>
        </tr>
        <tr style="background-color: #f2f2f2; font-weight: bold;">
            <th>No</th>
            <th>Nomor Daftar</th>
            <th>Nama Lengkap</th>
            <th>NISN</th>
            <th>Asal Sekolah</th>
            <th>Jalur</th>
            <th>Jarak (KM)</th>
            <th>Alamat Lengkap</th> <th>No. HP</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $no = 1;
        // Ambil data dari tabel pendaftar
        $query = mysqli_query($conn, "SELECT * FROM pendaftar ORDER BY id DESC");
        
        while($row = mysqli_fetch_assoc($query)) {
        ?>
        <tr>
            <td style="text-align: center;"><?php echo $no++; ?></td>
            <td><?php echo $row['nomor_daftar']; ?></td>
            <td><?php echo strtoupper($row['nama_lengkap']); ?></td>
            <td>'<?php echo $row['nisn']; ?></td>
            <td><?php echo $row['asal_sekolah']; ?></td>
            <td><?php echo $row['jalur_pendaftaran']; ?></td>
            <td style="text-align: center;"><?php echo $row['jarak_km']; ?></td>
            
            <td><?php echo $row['alamat_lengkap']; ?></td>
            
            <td>'<?php echo $row['no_hp']; ?></td>
        </tr>
        <?php } ?>
    </tbody>
</table>