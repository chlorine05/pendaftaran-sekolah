<?php 
include 'koneksi.php'; 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Pengumuman PPDB - SMAN 1 SELONG</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { background-color: #f0f2f5; font-family: 'Poppins', sans-serif; }
        .card-cek { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); overflow: hidden; }
        .card-header-custom { background: #003366; color: white; padding: 30px; border: none; }
        .status-box { border-radius: 15px; padding: 25px; margin-top: 20px; border: 2px dashed #ddd; }
        .btn-cek { background: #003366; border: none; padding: 12px; font-weight: 600; transition: 0.3s; }
        .btn-cek:hover { background: #002244; transform: translateY(-2px); }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="card card-cek">
                <div class="card-header-custom text-center">
                    <img src="logo_sman1selong.png" width="70" class="mb-3">
                    <h4 class="fw-bold mb-0">HASIL SELEKSI PPDB</h4>
                    <p class="small mb-0 opacity-75">SMAN 1 SELONG TA 2026/2027</p>
                </div>
                
                <div class="card-body p-4 p-md-5 bg-white">
                    <p class="text-center text-muted mb-4">Silakan masukkan Nomor Registrasi Anda untuk melihat hasil verifikasi pendaftaran.</p>
                    
                    <form method="POST" class="mb-2">
                        <div class="mb-3">
                            <input type="text" name="nomor" class="form-control form-control-lg text-center fw-bold text-uppercase" 
                                   placeholder="CONTOH: REG-2026-XXXX" required autocomplete="off"
                                   style="letter-spacing: 1px; border: 2px solid #eee;">
                        </div>
                        <button type="submit" name="cek" class="btn btn-cek btn-lg w-100 text-white shadow-sm">
                            LIHAT HASIL SEKARANG
                        </button>
                    </form>

                    <?php
                    if(isset($_POST['cek'])){
                        $nomor = mysqli_real_escape_string($conn, $_POST['nomor']);
                        $q = mysqli_query($conn, "SELECT * FROM pendaftar WHERE nomor_daftar = '$nomor'");
                        
                        if(mysqli_num_rows($q) > 0){
                            $d = mysqli_fetch_assoc($q);
                            $status = $d['status_verifikasi'];
                            
                            echo "<div class='status-box text-center bg-light'>";
                            echo "<p class='mb-1 text-muted small'>Nama Pendaftar:</p>";
                            echo "<h5 class='fw-bold mb-3'>".$d['nama_lengkap']."</h5>";
                            echo "<hr>";

                            if($status == 'Diterima'){
                                echo "<div class='alert alert-success border-0 py-3 shadow-sm'>";
                                echo "<h3 class='fw-bold mb-1 text-success'>LULUS / DITERIMA</h3>";
                                echo "<p class='small mb-0 text-dark'>Selamat! Anda dinyatakan lolos seleksi. Segera lakukan daftar ulang di sekolah.</p>";
                                echo "</div>";
                                echo "<a href='cetak_kartu.php?nomor=".$d['nomor_daftar']."' class='btn btn-outline-dark btn-sm mt-3 w-100'>Cetak Ulang Bukti Pendaftaran</a>";
                            } elseif($status == 'Ditolak'){
                                echo "<div class='alert alert-danger border-0 py-3 shadow-sm'>";
                                echo "<h3 class='fw-bold mb-1 text-danger'>TIDAK LULUS</h3>";
                                echo "<p class='small mb-0 text-dark'>Mohon maaf, Anda belum dapat diterima di SMAN 1 Selong pada tahun ini.</p>";
                                echo "</div>";
                            } else {
                                echo "<div class='alert alert-warning border-0 py-3 shadow-sm'>";
                                echo "<h3 class='fw-bold mb-1 text-warning'>SEDANG DIPROSES</h3>";
                                echo "<p class='small mb-0 text-dark text-start'>Panitia sedang memverifikasi berkas Anda. Mohon cek halaman ini secara berkala dalam 1x24 jam.</p>";
                                echo "</div>";
                            }
                            echo "</div>";
                        } else {
                            echo "<div class='alert alert-danger mt-4 text-center'>Nomor Registrasi <b>$nomor</b> tidak ditemukan. Pastikan penulisan benar.</div>";
                        }
                    }
                    ?>

                    <div class="mt-5 text-center">
                        <a href="index.php" class="text-secondary text-decoration-none small">
                            <i class="bi bi-arrow-left"></i> Kembali ke Beranda
                        </a>
                    </div>
                </div>
            </div>
            
            <p class="text-center mt-4 text-muted small">&copy; 2026 PPDB Digital SMAN 1 Selong</p>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>