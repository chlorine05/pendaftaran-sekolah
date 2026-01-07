<?php
include 'koneksi.php';

if (isset($_POST['submit'])) {
    // 1. Tangkap Data Teks dari Form
    $nisn           = mysqli_real_escape_string($conn, $_POST['nisn']);
    $nama           = mysqli_real_escape_string($conn, $_POST['nama']);
    $asal_sekolah   = mysqli_real_escape_string($conn, $_POST['asal_sekolah']);
    $email          = mysqli_real_escape_string($conn, $_POST['email']);
    $no_hp          = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $provinsi       = mysqli_real_escape_string($conn, $_POST['provinsi']);
    $kabupaten      = mysqli_real_escape_string($conn, $_POST['kabupaten']);
    $desa           = mysqli_real_escape_string($conn, $_POST['desa']);
    $rt_rw          = mysqli_real_escape_string($conn, $_POST['rt_rw']);
    $alamat_lengkap = mysqli_real_escape_string($conn, $_POST['alamat_lengkap']);
    $jarak_km       = $_POST['jarak_km'];
    $jalur          = $_POST['jalur'];
    $nama_ayah      = mysqli_real_escape_string($conn, $_POST['nama_ayah']);
    $nama_ibu       = mysqli_real_escape_string($conn, $_POST['nama_ibu']);
    $alasan         = mysqli_real_escape_string($conn, $_POST['alasan_masuk']);

    // 2. Logika Validasi Jarak (Aturan 1.5 KM)
    // Berlaku khusus untuk jalur Zonasi dan Afirmasi
    if (($jalur == "Zonasi" || $jalur == "Afirmasi") && $jarak_km > 1.5) {
        echo "<script>
                alert('Pendaftaran Gagal! Untuk Jalur $jalur, jarak rumah ke sekolah maksimal adalah 1.5 KM. Jarak Anda saat ini: $jarak_km KM.');
                window.history.back();
              </script>";
        exit;
    }

    // 3. Fungsi Helper untuk Upload Berkas
    function prosesUpload($inputName, $nisn) {
        if (!isset($_FILES[$inputName]) || $_FILES[$inputName]['error'] === 4) {
            return ""; // Kembalikan string kosong jika file tidak wajib (seperti KIP)
        }

        $namaFile   = $_FILES[$inputName]['name'];
        $ukuranFile = $_FILES[$inputName]['size'];
        $tmpName    = $_FILES[$inputName]['tmp_name'];
        $error      = $_FILES[$inputName]['error'];

        // Cek Ukuran (Maks 500KB)
        if ($ukuranFile > 512000) {
            echo "<script>alert('Gagal! Ukuran file $inputName melebihi 500KB'); window.history.back();</script>";
            exit;
        }

        // Generate Nama Baru (Agar tidak bentrok)
        $ekstensi = pathinfo($namaFile, PATHINFO_EXTENSION);
        $namaBaru = $nisn . "_" . $inputName . "_" . time() . "." . $ekstensi;

        // Pindahkan ke folder uploads
        move_uploaded_file($tmpName, 'uploads/' . $namaBaru);
        return $namaBaru;
    }

    // 4. Eksekusi Upload untuk semua file
    $f_skl     = prosesUpload('file_skl', $nisn);
    $f_raport  = prosesUpload('file_raport', $nisn);
    $f_kk      = prosesUpload('file_kk', $nisn);
    $f_akta    = prosesUpload('file_akta', $nisn);
    $f_narkoba = prosesUpload('file_narkoba', $nisn);
    $f_foto    = prosesUpload('file_foto', $nisn);
    $f_kip     = prosesUpload('file_kip', $nisn);

    // 5. Cek apakah NISN sudah terdaftar sebelumnya
    $cek_nisn = mysqli_query($conn, "SELECT * FROM pendaftar WHERE nisn = '$nisn'");
    if (mysqli_num_rows($cek_nisn) > 0) {
        echo "<script>alert('Maaf, NISN ini sudah terdaftar!'); window.history.back();</script>";
        exit;
    }

    // 6. Generate Nomor Registrasi Otomatis
    $nomor_daftar = "REG-" . date('Y') . "-" . rand(1000, 9999);

    // 7. Simpan ke Database
    $query = "INSERT INTO pendaftar (
                nomor_daftar, nisn, nama_lengkap, asal_sekolah, email, no_hp, 
                provinsi, kabupaten, desa, rt_rw, alamat_lengkap, jarak_km, 
                jalur_pendaftaran, nama_ayah, nama_ibu, alasan_masuk, 
                file_skl, file_raport, file_kk, file_akta, file_narkoba, file_foto, file_kip,
                status_verifikasi
              ) VALUES (
                '$nomor_daftar', '$nisn', '$nama', '$asal_sekolah', '$email', '$no_hp',
                '$provinsi', '$kabupaten', '$desa', '$rt_rw', '$alamat_lengkap', '$jarak_km',
                '$jalur', '$nama_ayah', '$nama_ibu', '$alasan',
                '$f_skl', '$f_raport', '$f_kk', '$f_akta', '$f_narkoba', '$f_foto', '$f_kip',
                'Sedang Diproses'
              )";

    if (mysqli_query($conn, $query)) {
        echo "<script>
                alert('Pendaftaran Berhasil! Simpan Nomor Registrasi Anda: $nomor_daftar');
                window.location.href='cetak_kartu.php?nomor=$nomor_daftar';
              </script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>