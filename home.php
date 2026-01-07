<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPDB Online 2026 - SMAN 1 SELONG (Project UAS)</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Poppins', sans-serif; color: #333; scroll-behavior: smooth; }
        .navbar { background: #003366; border-bottom: 3px solid #ffc107; padding: 12px 0; }
        .disclaimer-nav { font-size: 0.65rem; color: #ffc107; display: block; text-transform: uppercase; letter-spacing: 1px; }
        .nav-link { font-size: 0.9rem; font-weight: 500; color: rgba(255,255,255,0.9) !important; transition: 0.3s; }
        .nav-link:hover { color: #ffc107 !important; }
        
        /* Style Tambahan untuk Tombol Admin */
        .nav-admin { 
            background: rgba(255,193,7,0.1); 
            border: 1px solid #ffc107; 
            border-radius: 8px; 
            margin-left: 10px;
            color: #ffc107 !important;
        }
        .nav-admin:hover { background: #ffc107 !important; color: #003366 !important; }

        .hero {
            background: linear-gradient(rgba(0,51,102,0.75), rgba(0,51,102,0.75)), url('foto-smansa.jpg');
            background-size: cover; background-position: center; height: 85vh;
            display: flex; align-items: center; color: white;
        }
        .kepsek-img { border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.2); border-bottom: 8px solid #ffc107; max-width: 100%; height: auto; }
        .section-padding { padding: 80px 0; }
        .section-title { font-weight: 700; color: #003366; margin-bottom: 50px; text-align: center; position: relative; }
        .section-title::after { content: ''; width: 50px; height: 3px; background: #ffc107; position: absolute; bottom: -10px; left: 50%; transform: translateX(-50%); }
        .map-container { border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1); border: 1px solid #ddd; height: 450px; }
        footer { background: #001a33; color: white; padding: 60px 0 20px; }
        .disclaimer-box { background: rgba(255,193,7,0.1); border: 1px solid #ffc107; color: #ffc107; padding: 15px; border-radius: 8px; font-size: 0.85rem; }
        .sambutan-text { font-size: 0.95rem; line-height: 1.8; color: #444; text-align: justify; }
        .timeline-container { position: relative; padding: 20px 0; }
        .timeline-line { position: absolute; left: 20px; width: 3px; background: #ffc107; height: 100%; }
        .timeline-item { position: relative; padding-left: 50px; margin-bottom: 30px; }
        .timeline-dot { width: 16px; height: 16px; background: #003366; border: 3px solid #ffc107; border-radius: 50%; position: absolute; left: 14px; top: 5px; z-index: 2; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="#">
            <img src="logo_sman1selong.png" alt="Logo" width="40" class="me-2">
            <div>
                <span class="fw-bold d-block mb-0" style="font-size: 1rem;">SMAN 1 SELONG</span>
                <span class="disclaimer-nav text-warning">Project UAS Teknik Informatika</span>
            </div>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item"><a class="nav-link px-3" href="#">Home</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="#profil">Profil</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="#sarana">Sarana</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="#jadwal">Agenda</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="cek_pengumuman.php">Hasil Seleksi</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="#kontak">Kontak</a></li>
                <li class="nav-item">
                    <a class="nav-link px-3 nav-admin" href="login.php">
                        <i class="bi bi-person-lock me-1"></i> Admin
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<section class="hero text-center text-lg-start">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <h6 class="text-warning fw-bold mb-3">PENDAFTARAN SISWA BARU 2026/2027</h6>
                <h1 class="display-3 fw-bold mb-4">Masa Depan Gemilang di SMAN 1 SELONG</h1>
                <p class="lead mb-5">Sekolah Unggulan dengan Fasilitas Lengkap dan Kurikulum Berbasis Teknologi. Segera Daftarkan Diri Anda!</p>
                <div class="d-flex flex-column flex-md-row gap-3">
                    <a href="index.php" class="btn btn-warning btn-lg px-5 py-3 shadow fw-bold rounded-pill">DAFTAR SEKARANG</a>
                    <a href="lupa_nomor.php" class="btn btn-outline-light btn-lg px-4 py-3 rounded-pill">Cek Nomor Daftar</a>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="profil" class="section-padding">
    <div class="container">
        <div class="row align-items-start">
            <div class="col-lg-4 mb-5 mb-lg-0 text-center sticky-lg-top" style="top: 100px;">
                <img src="bu-kepsek.png" alt="Kepala Sekolah" class="kepsek-img mb-4">
                <div class="p-3 bg-light border-start border-4 border-warning rounded shadow-sm text-start">
                    <p class="fw-bold mb-0 fs-5">Hj. Sri Wahyuni, S.Pd</p>
                    <p class="text-muted mb-0 small">Kepala Sekolah SMAN 1 Selong</p>
                </div>
            </div>
            <div class="col-lg-8 ps-lg-5">
                <h6 class="text-primary fw-bold mb-2">SAMBUTAN KEPALA SEKOLAH</h6>
                <h2 class="fw-bold mb-4" style="color: #003366;">Berkarakter, Cendekia, dan Berdaya Saing Global</h2>
                
                <div class="sambutan-text">
                    <p>Assalamu’alaikum Warahmatullahi Wabarakatuh,</p>
                    <p>Puji syukur senantiasa kita panjatkan ke hadirat Tuhan Yang Maha Esa atas limpahan rahmat dan karunia-Nya, sehingga kita semua dapat terus berkontribusi dalam memajukan pendidikan di Indonesia, khususnya di SMA Negeri 1 Selong. Dengan penuh rasa syukur dan bangga, saya menyambut Anda di website resmi sekolah kami.</p>
                    <p>SMA Negeri 1 Selong berkomitmen untuk terus menanamkan nilai-nilai luhur dan semangat pembelajaran kepada seluruh siswa sesuai dengan visi besar kami, yaitu: <strong>"Berkarakter, Cendekia, dan Berdaya Saing Global."</strong> Visi ini menjadi landasan utama dalam setiap langkah yang kami ambil, baik dalam proses belajar mengajar maupun dalam pengembangan pribadi setiap siswa di lingkungan sekolah.</p>
                    <p>Website ini hadir sebagai media informasi yang memudahkan akses bagi seluruh pemangku kepentingan, baik itu siswa, orang tua, guru, maupun masyarakat umum. Di sini, Anda dapat menemukan informasi mengenai program akademik, kegiatan ekstrakurikuler, dan prestasi siswa.</p>
                    <p>Melalui website ini, kami berharap dapat menjalin komunikasi yang lebih baik dengan seluruh komunitas sekolah dan masyarakat luas. Saya mengundang Anda semua untuk terus mendukung kami, karena kami percaya bahwa pendidikan yang berkualitas lahir dari kerjasama yang baik antara sekolah, siswa, orang tua, dan masyarakat.</p>
                    <p>Akhir kata, mari kita terus melangkah bersama untuk mewujudkan visi besar SMA Negeri 1 Selong. Semoga Allah SWT senantiasa memberikan bimbingan dan kekuatan kepada kita semua.</p>
                    <p>Wassalamu’alaikum Warahmatullahi Wabarakatuh,</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="sarana" class="section-padding bg-light">
    <div class="container">
        <h2 class="section-title">Sarana & Prasarana</h2>
        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-4 rounded-4 h-100">
                    <i class="bi bi-laptop-fill fs-1 text-primary mb-3"></i>
                    <h5 class="fw-bold">Lab Komputer</h5>
                    <p class="small text-muted">Fasilitas IT modern dengan spesifikasi tinggi untuk pembelajaran digital.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-4 rounded-4 h-100">
                    <i class="bi bi-book-half fs-1 text-primary mb-3"></i>
                    <h5 class="fw-bold">Perpustakaan Digital</h5>
                    <p class="small text-muted">Akses ke ribuan literatur dan jurnal pendidikan secara online dan offline.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-4 rounded-4 h-100">
                    <i class="bi bi-trophy-fill fs-1 text-primary mb-3"></i>
                    <h5 class="fw-bold">Fasilitas Olahraga</h5>
                    <p class="small text-muted">Lapangan Basket, Voli, dan Futsal yang lengkap dan terawat.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="jadwal" class="section-padding">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6" id="alur">
                <h3 class="fw-bold mb-4" style="color: #003366;"><i class="bi bi-info-circle me-2"></i>Alur Pendaftaran</h3>
                <div class="timeline-container">
                    <div class="timeline-line"></div>
                    <div class="timeline-item">
                        <div class="timeline-dot"></div>
                        <h6 class="fw-bold mb-1">1. Isi Formulir</h6>
                        <p class="small text-muted">Klik daftar dan isi data diri sesuai dokumen asli.</p>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-dot"></div>
                        <h6 class="fw-bold mb-1">2. Verifikasi Data</h6>
                        <p class="small text-muted">Panitia akan memeriksa kesesuaian dokumen yang diinput.</p>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-dot"></div>
                        <h6 class="fw-bold mb-1">3. Pengumuman</h6>
                        <p class="small text-muted">Hasil kelulusan dapat dicek pada menu Hasil Seleksi.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <h3 class="fw-bold mb-4" style="color: #003366;"><i class="bi bi-calendar-check me-2"></i>Agenda Penting</h3>
                <ul class="list-group shadow-sm rounded-4">
                    <li class="list-group-item p-4 border-0">
                        <span class="badge bg-primary px-3 py-2 mb-2">01 - 10 Juni 2026</span>
                        <h6 class="fw-bold">Pendaftaran Online</h6>
                    </li>
                    <li class="list-group-item p-4 border-0 bg-light">
                        <span class="badge bg-primary px-3 py-2 mb-2">12 - 15 Juni 2026</span>
                        <h6 class="fw-bold">Verifikasi Berkas</h6>
                    </li>
                    <li class="list-group-item p-4 border-0">
                        <span class="badge bg-danger px-3 py-2 mb-2">22 Juni 2026</span>
                        <h6 class="fw-bold text-danger text-uppercase">Pengumuman Kelulusan</h6>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section id="kontak" class="section-padding bg-light">
    <div class="container">
        <h2 class="section-title">Kontak & Lokasi</h2>
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="card border-0 p-4 shadow-sm rounded-4 h-100">
                    <div class="mb-4">
                        <i class="bi bi-geo-alt-fill text-primary fs-3"></i>
                        <h6 class="fw-bold mt-2 text-dark">Alamat Sekolah</h6>
                        <p class="small text-muted">Jl. TGH. Umar No. 17 Selong, Kabupaten Lombok Timur, NTB 83613</p>
                    </div>
                    <div class="mb-4">
                        <i class="bi bi-telephone-fill text-primary fs-3"></i>
                        <h6 class="fw-bold mt-2 text-dark">Hubungi Kami</h6>
                        <p class="small text-muted">+62 376 21507</p>
                    </div>
                    <div>
                        <i class="bi bi-envelope-at-fill text-primary fs-3"></i>
                        <h6 class="fw-bold mt-2 text-dark">Email Resmi</h6>
                        <p class="small text-muted">smansatuselong@gmail.com</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="map-container shadow-sm" style="border-radius: 20px; overflow: hidden; height: 450px; border: 1px solid #ddd;">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3944.382457948218!2d116.52837387455112!3d-8.654157187994467!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dc24ec224b59c45%3A0x449cb5847ac9cd92!2sSMA%20Negeri%201%20Selong!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid" 
                        width="100%" 
                        height="100%" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
</section>
<footer class="text-center">
    <div class="container">
        <div class="disclaimer-box d-inline-block mb-4">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <strong>PEMBERITAHUAN:</strong> WEBSITE INI BUKAN WEBSITE RESMI SMAN 1 SELONG. 
            Dibuat untuk tugas UAS Mahasiswa Teknik Informatika, Universitas Hamzanwadi.
        </div>
        <p class="mb-0 small text-white-50">© 2026 Project UAS Pemrograman Web - Universitas Hamzanwadi</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>