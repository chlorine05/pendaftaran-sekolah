<?php 
include 'koneksi.php'; 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Nomor Daftar - SMAN 1 SELONG</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { background-color: #f4f7f6; font-family: 'Poppins', sans-serif; }
        .card-lupa { border: none; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .btn-navy { background-color: #003366; color: white; }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="card col-md-5 mx-auto p-4 shadow-sm card-lupa">
            <div class="text-center mb-4">
                <h5 class="fw-bold">Lupa Nomor Pendaftaran?</h5>
                <p class="text-muted small">Masukkan NISN untuk mencari data Anda.</p>
            </div>
            
            <form method="POST" action="">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Nomor NISN</label>
                    <input type="number" name="nisn" class="form-control" placeholder="10 Digit NISN" required>
                </div>
                <button type="submit" name="cari" class="btn btn-navy w-100">Cari Nomor Saya</button>
            </form>

            <?php
            if(isset($_POST['cari'])){
                $nisn = mysqli_real_escape_string($conn, $_POST['nisn']);
                $q = mysqli_query($conn, "SELECT * FROM pendaftar WHERE nisn='$nisn'");
                
                if(mysqli_num_rows($q) > 0){
                    $data = mysqli_fetch_assoc($q);
                    ?>
                    <div class='alert alert-success mt-4'>
                        <small>Data Ditemukan:</small>
                        <h6 class="fw-bold mb-1"><?php echo $data['nama_lengkap']; ?></h6>
                        <h4 class="fw-bold text-primary mb-3"><?php echo $data['nomor_daftar']; ?></h4>
                        <div class="d-grid">
                             <a href="cetak_kartu.php?nomor=<?php echo $data['nomor_daftar']; ?>" target="_blank" class="btn btn-outline-dark btn-sm">Cetak Kartu</a>
                        </div>
                    </div>
                    <?php
                } else {
                    echo "<div class='alert alert-danger mt-4 small text-center'>NISN tidak terdaftar!</div>";
                }
            }
            ?>
            <hr>
            <div class="text-center">
                <a href="index.php" class="text-decoration-none small text-muted">Kembali</a>
            </div>
        </div>
    </div>
</body>
</html>