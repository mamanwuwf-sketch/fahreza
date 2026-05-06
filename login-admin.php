<?php
session_start();
include 'koneksi.php';

if (isset($_POST['tombol'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);

    $sql = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
    $data = mysqli_query($koneksi, $sql);

    if (mysqli_num_rows($data) > 0) {
        $_SESSION['login'] = true;
        header("location:admin/dashboard.php");
        exit;
    } else {
        $_SESSION['error'] = "Akses ditolak! Kredensial tidak valid.";
        header("Location: login-admin.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Control Room Login | Admin</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            /* Palette Dashboard Crimson & Dark */
            --bg-body: #0a0a0a;
            --card-dark: #121212;
            --accent-red: #cc2b2b;
            --accent-red-hover: #a52222;
            --surface-light: rgba(255, 255, 255, 0.05);
            --text-main: #ffffff;
            --text-muted: #a0a0a0;
            --border-color: rgba(255, 255, 255, 0.1);
        }

        body {
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-body);
            background-image:
                radial-gradient(circle at 10% 20%, rgba(204, 43, 43, 0.15) 0%, transparent 40%),
                radial-gradient(circle at 90% 80%, rgba(204, 43, 43, 0.1) 0%, transparent 40%);
            color: var(--text-main);
        }

        .login-wrapper {
            width: 100%;
            max-width: 1050px;
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            min-height: 600px;
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid var(--border-color);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        /* Sisi Kiri - Showcase (Gelap dengan aksen Merah) */
        .login-showcase {
            background: linear-gradient(135deg, #121212 0%, #000000 100%);
            padding: 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
        }

        .brand-badge {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: var(--accent-red);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-size: 0.8rem;
            margin-bottom: 30px;
        }

        .showcase-title {
            font-size: 3rem;
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 20px;
            background: linear-gradient(to bottom, #fff, #888);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .showcase-text {
            color: var(--text-muted);
            font-size: 1.1rem;
            line-height: 1.6;
            margin-bottom: 40px;
        }

        .feature-card {
            background: var(--surface-light);
            border: 1px solid var(--border-color);
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 15px;
            transition: 0.3s;
        }

        .feature-card:hover {
            border-color: var(--accent-red);
            transform: translateX(10px);
        }

        .feature-card i {
            color: var(--accent-red);
            font-size: 1.5rem;
            margin-bottom: 10px;
        }

        /* Sisi Kanan - Form Login */
        .login-panel {
            background: #161616;
            padding: 60px;
            display: flex;
            align-items: center;
            border-left: 1px solid var(--border-color);
        }

        .login-card {
            width: 100%;
        }

        .login-eyebrow {
            color: var(--accent-red);
            background: rgba(204, 43, 43, 0.1);
            padding: 6px 15px;
            border-radius: 5px;
            font-size: 0.75rem;
            font-weight: 800;
            display: inline-block;
            margin-bottom: 15px;
        }

        .login-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 30px;
        }

        .input-group {
            background: #1e1e1e;
            border: 1px solid var(--border-color);
            border-radius: 12px;
            margin-bottom: 20px;
            transition: 0.3s;
        }

        .input-group:focus-within {
            border-color: var(--accent-red);
            box-shadow: 0 0 0 3px rgba(204, 43, 43, 0.2);
        }

        .input-group-text {
            background: transparent;
            border: none;
            color: var(--accent-red);
            padding-left: 20px;
        }

        .form-control {
            background: transparent !important;
            border: none !important;
            color: white !important;
            padding: 15px;
        }

        .form-control::placeholder {
            color: #555;
        }

        .btn-login {
            background: var(--accent-red);
            border: none;
            padding: 15px;
            border-radius: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 20px;
            transition: 0.3s;
        }

        .btn-login:hover {
            background: var(--accent-red-hover);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(204, 43, 43, 0.3);
        }

        .alert {
            background: rgba(204, 43, 43, 0.1);
            border: 1px solid var(--accent-red);
            color: white;
            border-radius: 12px;
        }

        @media (max-width: 992px) {
            .login-wrapper {
                grid-template-columns: 1fr;
                max-width: 500px;
            }

            .login-showcase {
                display: none;
            }
        }
    </style>
</head>

<body>

    <div class="login-wrapper">
        <!-- SISI KIRI: TEMA DASHBOARD OPERASIONAL -->
        <section class="login-showcase">
            <div class="brand-badge">
                <i class="fas fa-shield-alt"></i> Control Room System
            </div>
            <h1 class="showcase-title">Dashboard Operasional.</h1>
            <p class="showcase-text">
                Pantau performa pengaduan, tindak lanjut admin, dan kondisi layanan dalam satu layar kerja yang terintegrasi.
            </p>

            <div class="feature-card">
                <i class="fas fa-bolt"></i>
                <div>
                    <h6 class="mb-1">Respons Cepat</h6>
                    <small class="text-muted">Sistem prioritas untuk laporan yang mendesak.</small>
                </div>
            </div>

            <div class="feature-card">
                <i class="fas fa-database"></i>
                <div>
                    <h6 class="mb-1">Data Terpusat</h6>
                    <small class="text-muted">Seluruh inventaris dalam satu manajemen kontrol.</small>
                </div>
            </div>
        </section>

        <!-- SISI KANAN: FORM LOGIN -->
        <section class="login-panel">
            <form action="" method="post" class="login-card">

                <div class="login-eyebrow">ADMIN WORKSPACE</div>
                <h2 class="login-title">Akses Panel Utama</h2>

                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert d-flex align-items-center">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <small><?php echo $_SESSION['error'];
                                unset($_SESSION['error']); ?></small>
                    </div>
                <?php endif; ?>

                <div class="mb-3">
                    <label class="small text-muted mb-2">IDENTITAS ADMIN</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-user-shield"></i></span>
                        <input type="text" name="username" class="form-control" required placeholder="Username">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="small text-muted mb-2">KUNCI AKSES</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        <input type="password" name="password" class="form-control" required placeholder="••••••••">
                    </div>
                </div>

                <button type="submit" name="tombol" class="btn btn-login text-white w-100">
                    Otorisasi Masuk <i class="fas fa-sign-in-alt ms-2"></i>
                </button>

                <p class="text-center mt-5 mb-0" style="font-size: 0.75rem; color: #444;">
                    &copy; 2026 INTERNAL SYSTEM | SECURE ENCRYPTED
                </p>
            </form>
        </section>
    </div>

</body>

</html>