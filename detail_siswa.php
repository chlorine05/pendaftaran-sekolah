<?php
include 'koneksi.php';

// Proteksi: Pastikan ada ID yang dikirim
if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit;
}

$id = mysqli_real_escape_string($conn, $_GET['id']);
$query = mysqli_query($conn, "SELECT * FROM pendaftar WHERE id = '$id'");
$d = mysqli_fetch_assoc($query);

if (!$d) {
    echo "Data siswa tidak ditemukan!";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Siswa - <?php echo $d['nama_lengkap']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f0f2f5; font-family: 'Segoe UI', sans-serif; }
        .card-detail { border: none; border-radius: 15px; }
        .section-header { 
            border-bottom: 2px solid #003366; 
            padding-bottom: 5px; 
            color: #003366; 
            font-weight: bold; 
            margin-top: 25px; 
            margin-bottom: 15px;
            text-transform: uppercase;
            font-size: 0.9rem;
        }
        .label-text { font-weight: 600; color: #555; width: 30%; }
        .foto-siswa { width: 100%; max-width: 180px; border-radius: 10px; border: 4px solid #fff; shadow: 0 4px 8px rgba(0,0,0,0.1); }
        .badge-jarak { font-size: 1.1rem; padding: 10px 20px; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="fw-bold text-primary mb-0">Profil Lengkap Pendaftar</h3>
                    <p class="text-muted">Nomor Registrasi: <span class="fw-bold"><?php echo $d['nomor_daftar']; ?></span></p>
                </div>
                <a href="dashboard.php" class="btn btn-secondary shadow-sm">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>

            <div class="card card-detail shadow-sm p-4 p-md-5 bg-white">
                <div class="row">
                    
                    <div class="col-md-12 mb-4">
                        <?php 
                            // Logika warna alert berdasarkan jarak untuk Jalur Zonasi/Afirmasi
                            $is_zonasi = ($d['jalur_pendaftaran'] == 'Zonasi' || $d['jalur_pendaftaran'] == 'Afirmasi');
                            $jarak_aman = ($d['jarak_km'] <= 1.5);
                            $alert_class = ($is_zonasi && !$jarak_aman) ? 'alert-danger' : 'alert-info';
                        ?>
                        <div class="alert <?php echo $alert_class; ?> d-flex justify-content-between align-items-center shadow-sm">
                            <div>
                                <i class="bi bi-info-circle-fill me-2"></i>
                                <strong>Jalur: <?php echo strtoupper($d['jalur_pendaftaran']); ?></strong> | 
                                Status Verifikasi: <span class="badge bg-primary"><?php echo $d['status_verifikasi']; ?></span>
                            </div>
                            <div class="text-end">
                                <small class="d-block">Jarak Rumah ke Sekolah:</small>
                                <span class="badge bg-dark badge-jarak"><?php echo $d['jarak_km']; ?> KM</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-8">
                        <h6 class="section-header">I. DATA PRIBADI & KONTAK</h6>
                        <table class="table table-sm table-borderless">
                            <tr><td class="label-text">Nama Lengkap</td><td>: <?php echo $d['nama_lengkap']; ?></td></tr>
                            <tr><td class="label-text">NISN</td><td>: <?php echo $d['nisn']; ?></td></tr>
                            <tr><td class="label-text">Asal Sekolah</td><td>: <?php echo $d['asal_sekolah']; ?></td></tr>
                            <tr><td class="label-text">Email</td><td>: <?php echo $d['email']; ?></td></tr>
                            <tr>
                                <td class="label-text">WhatsApp</td>
                                <td>: 
                                    <a href="https://wa.me/<?php echo str_replace(['+', ' ', '-'], '', $d['no_hp']); ?>" target="_blank" class="btn btn-sm btn-success px-3 shadow-sm">
                                        <i class="bi bi-whatsapp"></i> <?php echo $d['no_hp']; ?> (Klik untuk Chat)
                                    </a>
                                </td>
                            </tr>
                        </table>

                        <h6 class="section-header">II. DATA ORANG TUA</h6>
                        <table class="table table-sm table-borderless">
                            <tr><td class="label-text">Nama Ayah</td><td>: <?php echo $d['nama_ayah']; ?></td></tr>
                            <tr><td class="label-text">Nama Ibu</td><td>: <?php echo $d['nama_ibu']; ?></td></tr>
                        </table>

                        <h6 class="section-header">III. ALAMAT DOMISILI</h6>
                        <div class="p-3 bg-light border rounded">
                            <p class="mb-1 fw-bold"><?php echo $d['alamat_lengkap']; ?></p>
                            <p class="small text-muted mb-0">
                                Desa: <?php echo $d['desa']; ?> | RT/RW: <?php echo $d['rt_rw']; ?> | 
                                Kab: <?php echo $d['kabupaten']; ?> | Prov: <?php echo $d['provinsi']; ?>
                            </p>
                        </div>
                    </div>

                    <div class="col-md-4 text-center mt-4 mt-md-0 border-start">
                        <h6 class="section-header">Pas Foto</h6>
                        <?php if(!empty($d['file_foto'])): ?>
                            <img src="uploads/<?php echo $d['file_foto']; ?>" class="foto-siswa mb-3 shadow">
                            <br>
                            <a href="uploads/<?php echo $d['file_foto']; ?>" target="_blank" class="btn btn-outline-primary btn-sm">Lihat Foto Jelas</a>
                        <?php else: ?>
                            <div class="alert alert-secondary">Foto tidak tersedia</div>
                        <?php endif; ?>
                    </div>

                    <div class="col-md-12 mt-4">
                        <h6 class="section-header">IV. BERKAS PENDAFTARAN (DOKUMEN ASLI)</h6>
                        <div class="row g-2">
                            <?php
                            $files = [
                                'file_skl' => 'SKL/Ijazah',
                                'file_raport' => 'Buku Raport',
                                'file_kk' => 'Kartu Keluarga',
                                'file_akta' => 'Akta Kelahiran',
                                'file_narkoba' => 'Ket. Bebas Narkoba',
                                'file_kip' => 'KIP/PKH/KKS'
                            ];

                            foreach ($files as $kolom => $label) {
                                if (!empty($d[$kolom])) {
                                    echo "
                                    <div class='col-md-4'>
                                        <a href='uploads/{$d[$kolom]}' target='_blank' class='btn btn-outline-dark w-100 text-start d-flex justify-content-between align-items-center'>
                                            <span><i class='bi bi-file-earmark-pdf me-2'></i> $label</span>
                                            <i class='bi bi-eye'></i>
                                        </a>
                                    </div>";
                                }
                            }
                            ?>
                        </div>
                    </div>

                    <div class="col-md-12 mt-4">
                        <div class="p-3 border-start border-4 border-warning bg-light italic">
                            <span class="fw-bold d-block mb-1 text-muted small">Motivasi Siswa:</span>
                            "<?php echo $d['alasan_masuk']; ?>"
                        </div>
                    </div>

                    <div class="col-md-12 mt-5 text-center border-top pt-4">
                        <h5 class="fw-bold mb-3">Tentukan Hasil Seleksi:</h5>
                        <div class="d-flex justify-content-center gap-3">
                            <a href="update_status.php?id=<?php echo $d['id']; ?>&status=Diterima" 
                               class="btn btn-success btn-lg px-5 shadow" 
                               onclick="return confirm('Apakah Anda yakin data sudah VALID dan menerima siswa ini?')">
                               <i class="bi bi-check-circle me-2"></i> Terima Siswa
                            </a>
                            <a href="update_status.php?id=<?php echo $d['id']; ?>&status=Ditolak" 
                               class="btn btn-danger btn-lg px-5 shadow" 
                               onclick="return confirm('Apakah Anda yakin ingin menolak pendaftaran ini?')">
                               <i class="bi bi-x-circle me-2"></i> Tolak Siswa
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>