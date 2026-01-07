<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Cek Kelulusan - PPDB SMAN 1 Selong</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">
                        <h3 class="text-center fw-bold mb-4">Hasil Seleksi PPDB</h3>
                        
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Masukkan Nomor Pendaftaran</label>
                                <input type="text" name="nomor_daftar" class="form-control" placeholder="REG-2026-XXXX" required>
                            </div>
                            <button type="submit" name="cek" class="btn btn-primary w-100">Lihat Hasil</button>
                        </form>

                        <?php
                        if(isset($_POST['cek'])){
                            $nomor = mysqli_real_escape_string($conn, $_POST['nomor_daftar']);
                            $query = mysqli_query($conn, "SELECT * FROM pendaftar WHERE nomor_daftar = '$nomor'");
                            
                            if(mysqli_num_rows($query) > 0){
                                $d = mysqli_fetch_assoc($query);
                                
                                // Tentukan warna alert berdasarkan status
                                $kelas = "alert-secondary";
                                if($d['status_verifikasi'] == 'Diterima') $kelas = "alert-success";
                                if($d['status_verifikasi'] == 'Ditolak') $kelas = "alert-danger";

                                echo "<div class='alert $kelas mt-4 text-center'>";
                                echo "Nama: <b>".$d['nama_lengkap']."</b><br>";
                                echo "Status: <h4 class='fw-bold mt-2'>".strtoupper($d['status_verifikasi'])."</h4>";
                                echo "</div>";
                            } else {
                                echo "<div class='alert alert-warning mt-4 text-center small'>Nomor pendaftaran tidak ditemukan.</div>";
                            }
                        }
                        ?>
                        
                        <div class="text-center mt-3 border-top pt-3">
                            <a href="lupa_nomor.php" class="text-danger small fw-bold text-decoration-none">Lupa Nomor Pendaftaran?</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>