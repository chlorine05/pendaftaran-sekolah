<?php
include 'koneksi.php';

if (!isset($_GET['nomor'])) {
    header("Location: index.php");
    exit;
}

$nomor = mysqli_real_escape_string($conn, $_GET['nomor']);
$query = mysqli_query($conn, "SELECT * FROM pendaftar WHERE nomor_daftar = '$nomor'");
$d = mysqli_fetch_assoc($query);

if (!$d) {
    exit("Data tidak ditemukan!");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kartu PPDB - <?php echo $d['nama_lengkap']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f0f0f0; padding: 20px; font-family: Arial, Helvetica, sans-serif; }
        .kartu {
            width: 210mm;
            margin: auto;
            padding: 15mm;
            background: white;
            border: 1px solid #000;
            position: relative;
        }
        .header {
            display: flex;
            align-items: center;
            border-bottom: 4px double #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .logo-img { width: 95px; height: auto; object-fit: contain; }
        .judul { text-align: center; flex-grow: 1; padding: 0 10px; }
        .judul h5, .judul h4 { margin: 0; padding: 0; font-weight: bold; }
        .judul p { margin: 0; font-size: 10.5px; line-height: 1.3; }
        
        .foto-box {
            width: 3cm; height: 4cm;
            border: 1px solid #000;
            display: flex; align-items: center; justify-content: center;
            background: #f9f9f9;
            margin-bottom: 10px;
        }
        .info-box {
            background: #fdfdfd;
            border: 1px solid #999;
            padding: 12px;
            font-size: 13px;
            border-left: 5px solid #000;
        }
        @media print {
            .no-print { display: none; }
            body { background: none; padding: 0; }
            .kartu { border: none; width: 100%; margin: 0; }
            * { -webkit-print-color-adjust: exact; }
        }
    </style>
</head>
<body>

<div class="no-print text-center mb-4">
    <button onclick="window.print()" class="btn btn-dark btn-lg px-5 shadow">CETAK KARTU BUKTI PENDAFTARAN</button>
    <a href="index.php" class="btn btn-outline-secondary btn-lg ms-2">Kembali</a>
</div>

<div class="kartu">
    <div class="header">
        <img src="logo_sman1selong.png" class="logo-img" onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/thumb/9/9c/Logo_Tut_Wuri_Handayani.png/600px-Logo_Tut_Wuri_Handayani.png'">
        
        <div class="judul">
            <h5>PEMERINTAH PROVINSI NUSA TENGGARA BARAT</h5>
            <h5>DINAS PENDIDIKAN DAN KEBUDAYAAN</h5>
            <h4 class="my-1">SMAN 1 SELONG</h4>
            <p>Jl. TGH. Umar No. 17 Selong, Kelayu Selatan, Khusus Kota Selong, Lombok Timur,</p>
            <p>Kabupaten Lombok Timur, Nusa Tenggara Barat. 83613</p>
            <p><b>Laman: sman1selong.sch.id | Pos-el: info@sman1selong.sch.id</b></p>
        </div>

        <img src="logo_ntb.png" class="logo-img" onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/thumb/d/d3/Logo_Provinsi_Nusa_Tenggara_Barat.png/411px-Logo_Provinsi_Nusa_Tenggara_Barat.png'">
    </div>

    <h4 class="text-center fw-bold mb-4" style="text-decoration: underline; letter-spacing: 1px;">BUKTI PENDAFTARAN PPDB TAHUN 2026</h4>

    <div class="row">
        <div class="col-8">
            <table class="table table-sm table-borderless mt-2" style="font-size: 16px;">
                <tr><td width="40%">NOMOR PENDAFTARAN</td><td width="5%">:</td><th class="text-primary"><?php echo $d['nomor_daftar']; ?></th></tr>
                <tr><td>NAMA LENGKAP</td><td>:</td><td><?php echo strtoupper($d['nama_lengkap']); ?></td></tr>
                <tr><td>NISN</td><td>:</td><td><?php echo $d['nisn']; ?></td></tr>
                <tr><td>ASAL SEKOLAH</td><td>:</td><td><?php echo strtoupper($d['asal_sekolah']); ?></td></tr>
                <tr><td>JALUR PENDAFTARAN</td><td>:</td><td><b><?php echo strtoupper($d['jalur_pendaftaran']); ?></b></td></tr>
                <tr><td>JARAK KE SEKOLAH</td><td>:</td><td><?php echo $d['jarak_km']; ?> KM</td></tr>
                <tr><td>WAKTU PENDAFTARAN</td><td>:</td><td><?php echo date('d-m-Y H:i'); ?> WITA</td></tr>
            </table>
        </div>
        
        <div class="col-4 d-flex flex-column align-items-center">
            <div class="foto-box shadow-sm">
                <?php if(!empty($d['file_foto'])): ?>
                    <img src="uploads/<?php echo $d['file_foto']; ?>" style="width:100%; height:100%; object-fit:cover;">
                <?php else: ?>
                    <span class="text-muted" style="font-size: 10px;">PAS FOTO 3x4</span>
                <?php endif; ?>
            </div>

            <div style="border: 2px solid #000; padding: 5px; background: #fff; display: inline-block;">
                <?php
                $qr_data = "VERIFIKASI-PPDB-SMANSES-" . $d['nomor_daftar'];
                $qr_url = "https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=" . urlencode($qr_data);
                ?>
                <img src="<?php echo $qr_url; ?>" width="115" height="115" style="display: block;" alt="QR Code">
            </div>
            <p style="font-size: 9px; font-weight: bold;" class="mt-1">SCAN VERIFIKASI</p>
        </div>
    </div>

    <div class="info-box mt-4">
        <strong>PENTING UNTUK DIPERHATIKAN:</strong>
        <ol class="mb-0">
            <li>Kartu ini adalah bukti pendaftaran online yang sah di SMAN 1 Selong.</li>
            <li>Jika Anda dinyatakan <strong>DITERIMA</strong>, kartu ini <strong>WAJIB</strong> dibawa beserta berkas asli (Ijazah/SKL, KK, Akta Kelahiran) untuk proses daftar ulang fisik.</li>
            <li>Silakan pantau pengumuman seleksi secara berkala pada sistem PPDB Online.</li>
            <li>Kekeliruan data yang sengaja dilakukan dapat membatalkan status pendaftaran.</li>
        </ol>
    </div>

    <div class="row mt-5">
        <div class="col-7"></div>
        <div class="col-5 text-center">
            <p class="mb-0">Selong, <?php echo date('d F Y'); ?></p>
            <p>Calon Siswa,</p>
            <div style="height: 75px;"></div>
            <p class="fw-bold text-decoration-underline mb-0"><?php echo strtoupper($d['nama_lengkap']); ?></p>
            <p class="small">Tanda Tangan & Nama Terang</p>
        </div>
    </div>

    <div style="position: absolute; bottom: 5mm; left: 10mm; font-size: 9px; color: #777;">
        Dokumen ini diterbitkan secara otomatis oleh Sistem PPDB SMAN 1 Selong 2026.
    </div>
</div>

</body>
</html>