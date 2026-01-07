<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPDB Online 2026 - SMAN 1 SELONG</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f7f6; font-family: 'Poppins', sans-serif; }
        .navbar { background-color: #003366; border-bottom: 3px solid #ffc107; }
        .hero-banner {
            background: linear-gradient(rgba(0,51,102,0.8), rgba(0,51,102,0.8)), url('foto_sekolah.jpg');
            background-size: cover; background-position: center; height: 250px;
            color: white; display: flex; align-items: center; justify-content: center; text-align: center;
        }
        .card-pendaftaran { border: none; border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.1); margin-top: -80px; background: white; }
        .section-title { color: #003366; border-left: 5px solid #ffc107; padding-left: 15px; margin-top: 35px; margin-bottom: 20px; font-weight: 700; text-transform: uppercase; font-size: 0.9rem; }
        .btn-primary { background-color: #003366; border: none; padding: 15px; font-weight: 600; }
        .btn-primary:hover { background-color: #002244; transform: translateY(-2px); transition: 0.3s; }
        .form-label { font-weight: 600; color: #444; font-size: 0.9rem; }
        .required::after { content: " *"; color: red; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="#">
            <img src="logo_sman1selong.png" alt="Logo" width="40" class="me-2">
            <span class="fw-bold">PPDB SMAN 1 SELONG</span>
        </a>
    </div>
</nav>

<section class="hero-banner">
    <div class="container">
        <h2 class="fw-bold">Formulir Pendaftaran Siswa Baru</h2>
        <p class="lead">Tahun Pelajaran 2026/2027</p>
    </div>
</section>

<div class="container mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card card-pendaftaran p-4 p-md-5">
                
                <div class="alert alert-warning mb-4 shadow-sm" role="alert">
                    <strong>PENTING:</strong> Siapkan scan berkas (JPG/PDF) maksimal <strong>500 KB</strong>. Jalur Zonasi & Afirmasi wajib berjarak maksimal <strong>1.5 KM</strong> dari sekolah.
                </div>

                <form action="proses_daftar.php" method="POST" enctype="multipart/form-data">
                    
                    <h5 class="section-title">I. Identitas Siswa & Kontak</h5>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label required">NISN</label>
                            <input type="text" name="nisn" class="form-control" placeholder="10 Digit NISN" maxlength="10" required>
                        </div>
                        <div class="col-md-8 mb-3">
                            <label class="form-label required">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" placeholder="Sesuai Ijazah" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Asal Sekolah</label>
                            <input type="text" name="asal_sekolah" class="form-control" placeholder="Nama SMP/MTs Asal" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label required">Email</label>
                            <input type="email" name="email" class="form-control" placeholder="alamat@gmail.com" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label required">No. WhatsApp</label>
                            <input type="text" name="no_hp" class="form-control" placeholder="Contoh: 0812345..." required>
                        </div>
                    </div>

                    <h5 class="section-title">II. Data Orang Tua</h5>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Nama Ayah Kandung</label>
                            <input type="text" name="nama_ayah" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Nama Ibu Kandung</label>
                            <input type="text" name="nama_ibu" class="form-control" required>
                        </div>
                    </div>

                    <h5 class="section-title">III. Alamat Domisili & Estimasi Jarak</h5>
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label required">Alamat Lengkap (Dusun/Jalan/No. Rumah)</label>
                            <textarea name="alamat_lengkap" class="form-control" rows="2" placeholder="Contoh: Jl. Diponegoro No. 12, Karang Baru" required></textarea>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label required">Provinsi</label>
                            <input type="text" name="provinsi" class="form-control" placeholder="Contoh: NTB" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label required">Kabupaten/Kota</label>
                            <input type="text" name="kabupaten" class="form-control" placeholder="Contoh: Lombok Timur" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label required">Desa/Kelurahan</label>
                            <input type="text" name="desa" class="form-control" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label required">RT/RW</label>
                            <input type="text" name="rt_rw" class="form-control" placeholder="00/00" required>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label required">Jarak Rumah ke Sekolah (KM)</label>
                            <div class="input-group">
                                <input type="number" step="0.01" name="jarak_km" class="form-control" placeholder="Contoh: 0.75" required>
                                <span class="input-group-text">Kilometer (KM)</span>
                            </div>
                            <small class="text-muted">* Gunakan Google Maps untuk mengukur jarak ke SMAN 1 Selong. Gunakan titik (.) untuk desimal.</small>
                        </div>
                    </div>

                    <h5 class="section-title">IV. Unggah Berkas (Maks 500 KB)</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label required">Scan SKL/Ijazah</label>
                            <input type="file" name="file_skl" class="form-control" accept=".jpg,.jpeg,.pdf" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required">Scan Raport (PDF)</label>
                            <input type="file" name="file_raport" class="form-control" accept=".pdf" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required">Kartu Keluarga (KK)</label>
                            <input type="file" name="file_kk" class="form-control" accept=".jpg,.jpeg,.pdf" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required">Akta Kelahiran</label>
                            <input type="file" name="file_akta" class="form-control" accept=".jpg,.jpeg,.pdf" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required">Surat Bebas Narkoba</label>
                            <input type="file" name="file_narkoba" class="form-control" accept=".jpg,.jpeg,.pdf" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required">Pas Foto 3x4</label>
                            <input type="file" name="file_foto" class="form-control" accept=".jpg,.jpeg" required>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">KIP / PKH / KKS (Opsional)</label>
                            <input type="file" name="file_kip" class="form-control" accept=".jpg,.jpeg,.pdf">
                        </div>
                    </div>

                    <h5 class="section-title">V. Jalur Pendaftaran</h5>
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label required">Pilih Jalur</label>
                            <select name="jalur" class="form-select" required>
                                <option value="">-- Pilih Jalur --</option>
                                <option value="Zonasi">Zonasi (Max 1.5 KM)</option>
                                <option value="Prestasi">Prestasi (Bebas Jarak)</option>
                                <option value="Afirmasi">Afirmasi (Max 1.5 KM)</option>
                                <option value="Perpindahan Orang Tua">Perpindahan Orang Tua (Bebas Jarak)</option>
                            </select>
                        </div>
                        <div class="col-md-12 mb-4">
                            <label class="form-label required">Motivasi/Alasan Masuk</label>
                            <textarea name="alasan_masuk" class="form-control" rows="3" placeholder="Apa motivasi anda memilih sekolah ini?" required></textarea>
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" name="submit" class="btn btn-primary btn-lg shadow">
                            KIRIM PENDAFTARAN SEKARANG
                        </button>
                        <div class="row g-2">
                            <div class="col-md-6">
                                <a href="cek_pengumuman.php" class="btn btn-outline-info w-100">🔍 Cek Kelulusan</a>
                            </div>
                            <div class="col-md-6">
                                <a href="lupa_nomor.php" class="btn btn-outline-warning w-100 text-dark">📑 Lupa Nomor?</a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Validasi Ukuran File secara Realtime
    document.querySelectorAll('input[type="file"]').forEach(input => {
        input.addEventListener('change', function() {
            if (this.files[0] && this.files[0].size > 512000) {
                alert("File '" + this.files[0].name + "' terlalu besar! Maksimal 500 KB.");
                this.value = ""; 
            }
        });
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>