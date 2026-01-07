<?php
// 1. Inisialisasi session di baris paling atas
session_start();
include 'koneksi.php';

// 2. Jika sudah login, langsung lempar ke dashboard
if (isset($_SESSION['admin'])) {
    header("Location: dashboard.php");
    exit();
}

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // 3. Query ke tabel 'users'
    $query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' AND password='$password'");
    
    if (mysqli_num_rows($query) > 0) {
        $data = mysqli_fetch_assoc($query);
        
        // 4. Set Session
        $_SESSION['admin'] = $data['username']; 
        
        // 5. Alihkan ke dashboard
        header("Location: dashboard.php");
        exit(); 
    } else {
        // PERBAIKAN: Pesan error dibuat umum tanpa membocorkan kredensial
        $error = "Akses ditolak! Username atau Password salah.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Panitia PPDB - SMAN 1 SELONG</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { 
            font-family: 'Poppins', sans-serif; 
            background-color: #f0f2f5; 
            height: 100vh; 
            display: flex; 
            align-items: center; 
        }
        .login-card { 
            border-radius: 20px; 
            border: none; 
            box-shadow: 0 15px 35px rgba(0,0,0,0.1); 
            overflow: hidden;
        }
        .login-header {
            background: #003366;
            color: white;
            padding: 30px;
            text-align: center;
            border-bottom: 4px solid #ffc107;
        }
        .btn-primary { 
            background: #003366; 
            border: none; 
            padding: 12px;
            border-radius: 10px;
            transition: 0.3s;
        }
        .btn-primary:hover { background: #002244; transform: translateY(-2px); }
        .form-control { border-radius: 10px; padding: 12px; border: 1px solid #ddd; }
        .form-control:focus { border-color: #003366; box-shadow: 0 0 0 0.25 margin-left: rgba(0,51,102,0.1); }
        .logo-img { width: 60px; margin-bottom: 10px; filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2)); }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4 col-sm-8">
            <div class="card login-card">
                <div class="login-header">
                    <img src="logo_sman1selong.png" alt="Logo" class="logo-img">
                    <h5 class="fw-bold mb-0">PANEL ADMIN</h5>
                    <small class="opacity-75">PPDB SMAN 1 SELONG 2026</small>
                </div>

                <div class="card-body p-4">
                    <?php if(isset($error)): ?>
                        <div class="alert alert-danger py-2 small text-center border-0" style="border-radius: 10px;">
                            <i class="bi bi-shield-lock-fill me-2"></i> <?php echo $error; ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">Username</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-person text-muted"></i></span>
                                <input type="text" name="username" class="form-control border-start-0" placeholder="Masukkan username" required autocomplete="off">
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-bold text-secondary">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock text-muted"></i></span>
                                <input type="password" name="password" class="form-control border-start-0" placeholder="Masukkan password" required>
                            </div>
                        </div>
                        <button type="submit" name="login" class="btn btn-primary w-100 fw-bold shadow-sm">
                            <i class="bi bi-box-arrow-in-right me-2"></i> MASUK SISTEM
                        </button>
                    </form>
                    
                    <hr class="my-4 opacity-25">
                    
                    <div class="text-center">
                        <a href="home.php" class="text-decoration-none small text-muted hover-primary">
                            <i class="bi bi-house-door me-1"></i> Kembali ke Beranda Utama
                        </a>
                    </div>
                </div>
            </div>
            <p class="text-center mt-4 text-muted small">
                Project UAS Teknik Informatika &copy; 2026
            </p>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>