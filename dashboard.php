<?php
// 1. WAJIB: Baris paling pertama untuk memulai session
session_start();

// 2. CEK LOGIN: Jika tidak ada session 'admin', langsung tendang ke login.php
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit(); 
}

// 3. KONEKSI: Panggil file koneksi database
include 'koneksi.php';

// 4. STATISTIK: Ambil data ringkasan
$total_query = mysqli_query($conn, "SELECT COUNT(*) as jml FROM pendaftar");
$total = mysqli_fetch_assoc($total_query)['jml'];

$zonasi_query = mysqli_query($conn, "SELECT COUNT(*) as jml FROM pendaftar WHERE jalur_pendaftaran = 'Zonasi'");
$zonasi = mysqli_fetch_assoc($zonasi_query)['jml'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - PPDB SMAN 1 Selong</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f4f7f9; }
        .navbar { background: #003366; border-bottom: 3px solid #ffc107; }
        .card-stat { border: none; border-radius: 15px; color: white; transition: transform 0.3s; }
        .card-stat:hover { transform: translateY(-5px); }
        .bg-gradient-primary { background: linear-gradient(45deg, #003366, #0056b3); }
        .bg-gradient-success { background: linear-gradient(45deg, #198754, #2fb380); }
        .table-container { background: white; border-radius: 15px; border: none; }
        .navbar-brand img { max-height: 45px; margin-right: 12px; }
        .btn-view-site { background: rgba(255,255,255,0.1); color: white; border: 1px solid rgba(255,255,255,0.3); }
        .btn-view-site:hover { background: #ffc107; color: #003366; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark sticky-top shadow-sm py-2">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center" href="#">
            <img src="logo_sman1selong.png" alt="Logo">
            <div class="d-none d-md-block">
                <span style="font-size: 1rem; display: block; line-height: 1;">PANEL ADMIN</span>
                <small style="font-size: 0.7rem; color: #ffc107;">PPDB SMAN 1 SELONG 2026</small>
            </div>
        </a>
        
        <div class="d-flex align-items-center gap-2">
            <a href="home.php" class="btn btn-view-site btn-sm d-none d-sm-block me-2">
                <i class="bi bi-globe"></i> Website Utama
            </a>
            <div class="vr text-white opacity-25 me-2 d-none d-sm-block"></div>
            <span class="text-white me-3 d-none d-md-inline">Halo, <b><?php echo $_SESSION['admin']; ?></b></span>
            <a href="logout.php" class="btn btn-danger btn-sm px-3 fw-bold" onclick="return confirm('Yakin ingin keluar dari sistem?')">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <div class="row mb-4">
        <div class="col-md-6 mb-3">
            <div class="card card-stat bg-gradient-primary shadow p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-uppercase mb-1 opacity-75">Total Pendaftar</h6>
                        <h2 class="fw-bold mb-0"><?php echo $total; ?> Siswa</h2>
                    </div>
                    <i class="bi bi-people fs-1 opacity-25"></i>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-3">
            <div class="card card-stat bg-gradient-success shadow p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-uppercase mb-1 opacity-75">Jalur Zonasi</h6>
                        <h2 class="fw-bold mb-0"><?php echo $zonasi; ?> Siswa</h2>
                    </div>
                    <i class="bi bi-geo-alt fs-1 opacity-25"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="card table-container shadow-sm p-2">
        <div class="card-body p-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4">
                <h4 class="fw-bold text-dark mb-3 mb-md-0"><i class="bi bi-table me-2 text-primary"></i>Data Calon Siswa Baru</h4>
                <a href="export_excel.php" class="btn btn-success shadow-sm">
                    <i class="bi bi-file-earmark-excel me-1"></i> Unduh Laporan (Excel)
                </a>
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead style="background-color: #f8f9fa;">
                        <tr>
                            <th class="py-3">No</th>
                            <th class="py-3">No. Daftar</th>
                            <th class="py-3">Nama Lengkap</th>
                            <th class="py-3">Asal Sekolah</th>
                            <th class="py-3">Jalur</th>
                            <th class="py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $query_pendaftar = mysqli_query($conn, "SELECT * FROM pendaftar ORDER BY id DESC");
                        if(mysqli_num_rows($query_pendaftar) > 0):
                            while($row = mysqli_fetch_assoc($query_pendaftar)):
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td class="text-primary fw-bold"><?php echo $row['nomor_daftar']; ?></td>
                            <td class="text-uppercase fw-semibold"><?php echo $row['nama_lengkap']; ?></td>
                            <td><?php echo $row['asal_sekolah']; ?></td>
                            <td>
                                <?php 
                                    $jalur = $row['jalur_pendaftaran'];
                                    $bg = ($jalur == 'Zonasi') ? 'bg-primary' : 'bg-info text-dark';
                                ?>
                                <span class="badge <?php echo $bg; ?> rounded-pill px-3"><?php echo $jalur; ?></span>
                            </td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <a href="edit_pendaftar.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-warning btn-sm" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <a href="hapus_pendaftar.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Yakin hapus data ini?')" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                    <a href="cetak_kartu.php?nomor=<?php echo $row['nomor_daftar']; ?>" target="_blank" class="btn btn-outline-dark btn-sm" title="Cetak Kartu">
                                        <i class="bi bi-printer"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php 
                            endwhile; 
                        else:
                        ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">Belum ada data pendaftar.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<footer class="mt-5 py-4 text-center text-muted border-top bg-white">
    <small>© 2026 Admin Panel SMAN 1 Selong - Project UAS Teknik Informatika</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>