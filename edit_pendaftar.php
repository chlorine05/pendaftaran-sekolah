<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
include 'koneksi.php';

// 1. Ambil ID dari URL
$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM pendaftar WHERE id = '$id'");
$d = mysqli_fetch_assoc($query);

// 2. Proses jika tombol simpan diklik
if (isset($_POST['update'])) {
    $nama = $_POST['nama_lengkap'];
    $nisn = $_POST['nisn'];
    $sekolah = $_POST['asal_sekolah'];
    $jalur = $_POST['jalur_pendaftaran'];
    $jarak = $_POST['jarak_km'];

    $update = mysqli_query($conn, "UPDATE pendaftar SET 
                nama_lengkap = '$nama', 
                nisn = '$nisn', 
                asal_sekolah = '$sekolah', 
                jalur_pendaftaran = '$jalur', 
                jarak_km = '$jarak' 
                WHERE id = '$id'");

    if ($update) {
        echo "<script>alert('Data Berhasil Diperbarui!'); window.location='dashboard.php';</script>";
    } else {
        echo "Gagal memperbarui data: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Pendaftar - SMAN 1 Selong</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f7f6; padding-top: 50px; }
        .card { border-radius: 15px; border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.1); }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-primary text-white p-3">
                    <h5 class="mb-0 text-center">EDIT DATA PENDAFTAR</h5>
                </div>
                <div class="card-body p-4">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nomor Pendaftaran</label>
                            <input type="text" class="form-control bg-light" value="<?php echo $d['nomor_daftar']; ?>" readonly>
                            <small class="text-muted text-danger">*Nomor daftar tidak dapat diubah</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" class="form-control" value="<?php echo $d['nama_lengkap']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">NISN</label>
                            <input type="number" name="nisn" class="form-control" value="<?php echo $d['nisn']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Asal Sekolah</label>
                            <input type="text" name="asal_sekolah" class="form-control" value="<?php echo $d['asal_sekolah']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Jalur Pendaftaran</label>
                            <select name="jalur_pendaftaran" class="form-select" required>
                                <option value="Zonasi" <?php if($d['jalur_pendaftaran'] == 'Zonasi') echo 'selected'; ?>>Zonasi</option>
                                <option value="Prestasi" <?php if($d['jalur_pendaftaran'] == 'Prestasi') echo 'selected'; ?>>Prestasi</option>
                                <option value="Afirmasi" <?php if($d['jalur_pendaftaran'] == 'Afirmasi') echo 'selected'; ?>>Afirmasi</option>
                                <option value="Perpindahan Tugas" <?php if($d['jalur_pendaftaran'] == 'Perpindahan Tugas') echo 'selected'; ?>>Perpindahan Tugas</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold">Jarak (KM)</label>
                            <input type="number" step="0.01" name="jarak_km" class="form-control" value="<?php echo $d['jarak_km']; ?>" required>
                        </div>
                        
                        <div class="d-flex justify-content-between">
                            <a href="dashboard.php" class="btn btn-secondary px-4">Batal</a>
                            <button type="submit" name="update" class="btn btn-success px-5 shadow">SIMPAN PERUBAHAN</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>