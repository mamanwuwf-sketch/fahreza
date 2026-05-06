<?php
session_start();
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Siswa Workspace | Aspirasi Sarana Sekolah</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        :root {
            --accent: #2563eb;
            /* Biru Primer */
            --accent-dark: #1e40af;
            /* Biru Gelap */
            --accent-soft: rgba(37, 99, 235, 0.1);
            --canvas: #f8fafc;
            /* Putih Kebiruan (Background) */
            --surface: #ffffff;
            /* Putih Murni (Card) */
            --line: rgba(37, 99, 235, 0.15);
            --text-main: #1e293b;
            /* Abu-abu Gelap (Teks Utama) */
            --text-dim: #64748b;
            /* Abu-abu (Teks Pendukung) */
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--canvas);
            color: var(--text-main);
            min-height: 100vh;
            background-image:
                radial-gradient(at 0% 0%, rgba(37, 99, 235, 0.1) 0, transparent 40%),
                radial-gradient(at 100% 100%, rgba(37, 99, 235, 0.05) 0, transparent 40%);
            overflow-x: hidden;
        }

        .workspace-container {
            padding: 56px 0;
        }

        .hero-shell {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 28px;
            padding: 40px;
            box-shadow: 0 20px 50px rgba(37, 99, 235, 0.08);
            margin-bottom: 30px;
        }

        .welcome-badge {
            background: var(--accent-soft);
            color: var(--accent);
            padding: 9px 18px;
            border-radius: 100px;
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            border: 1px solid rgba(37, 99, 235, 0.1);
            display: inline-block;
            margin-bottom: 20px;
        }

        .display-title {
            font-size: clamp(2.3rem, 4.8vw, 3.5rem);
            font-weight: 800;
            line-height: 1.2;
            letter-spacing: -1px;
            margin-bottom: 16px;
            color: #0f172a;
        }

        .highlight-text {
            color: var(--accent);
        }

        .hero-text {
            color: var(--text-dim);
            font-size: 1.05rem;
            line-height: 1.7;
            max-width: 620px;
        }

        .guide-box {
            background: #f1f5f9;
            border-radius: 24px;
            padding: 28px;
            height: 100%;
        }

        .feature-card {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 24px;
            padding: 32px;
            height: 100%;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03);
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            border-color: var(--accent);
            box-shadow: 0 15px 35px rgba(37, 99, 235, 0.12);
        }

        .card-icon {
            width: 58px;
            height: 58px;
            background: var(--accent);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            margin-bottom: 24px;
            color: #ffffff;
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.3);
        }

        .card-meta h3 {
            font-weight: 700;
            font-size: 1.4rem;
            margin-bottom: 12px;
            color: #0f172a;
        }

        .card-meta p {
            color: var(--text-dim);
            line-height: 1.6;
            font-size: 0.98rem;
        }

        .btn-action {
            padding: 14px 24px;
            border-radius: 14px;
            font-weight: 700;
            transition: 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            width: fit-content;
        }

        .btn-main {
            background: var(--accent);
            color: #ffffff;
            border: none;
        }

        .btn-main:hover {
            background: var(--accent-dark);
            color: #ffffff;
            transform: translateX(4px);
            text-decoration: none;
            box-shadow: 0 10px 20px rgba(37, 99, 235, 0.2);
        }

        .btn-secondary {
            background: transparent;
            color: var(--accent);
            border: 2px solid var(--accent);
        }

        .btn-secondary:hover {
            background: var(--accent-soft);
            color: var(--accent-dark);
            text-decoration: none;
        }

        .guide-title {
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 24px;
            color: #0f172a;
        }

        .step-item {
            display: flex;
            gap: 16px;
            margin-bottom: 22px;
        }

        .step-number {
            width: 32px;
            height: 32px;
            background: var(--accent);
            color: #ffffff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            flex-shrink: 0;
            font-size: 0.85rem;
        }

        .alert-custom {
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
            border-radius: 12px;
            padding: 15px;
            font-weight: 500;
        }

        .footer-note {
            color: var(--text-dim);
            margin-top: 30px;
        }

        @media (max-width: 768px) {
            .display-title {
                font-size: 2.2rem;
            }

            .hero-shell {
                padding: 25px;
            }

            .workspace-container {
                padding: 20px 0;
            }
        }
    </style>
</head>

<body>
    <div class="container workspace-container">
        <div class="hero-shell">
            <div class="row align-items-center">
                <div class="col-lg-7 mb-4 mb-lg-0">
                    <span class="welcome-badge">Portal Siswa</span>
                    <h1 class="display-title">Lapor lebih <span class="highlight-text">cepat</span>, pantau lebih jelas.</h1>
                    <p class="hero-text mb-4">
                        Tampilan dibuat lebih bersih dan profesional agar Anda dapat fokus mengirim pengaduan serta memantau progres penanganan fasilitas sekolah secara real-time.
                    </p>

                    <?php if (isset($_SESSION['status'])): ?>
                        <div class="alert alert-custom fade show mb-4">
                            <i class="fas fa-check-circle mr-2"></i> <?= $_SESSION['status'];
                                                                        unset($_SESSION['status']); ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="col-lg-5">
                    <div class="guide-box">
                        <div class="guide-title">Cara Melapor</div>
                        <div class="step-item">
                            <div class="step-number">1</div>
                            <div>
                                <p class="mb-1 font-weight-bold">Isi laporan</p>
                                <small class="text-dim">Tulis detail kerusakan atau keluhan fasilitas sekolah.</small>
                            </div>
                        </div>
                        <div class="step-item">
                            <div class="step-number">2</div>
                            <div>
                                <p class="mb-1 font-weight-bold">Kirim dan pantau</p>
                                <small class="text-dim">Cek perubahan status laporan secara berkala.</small>
                            </div>
                        </div>
                        <div class="step-item mb-0">
                            <div class="step-number">3</div>
                            <div>
                                <p class="mb-1 font-weight-bold">Hasil tindak lanjut</p>
                                <small class="text-dim">Pastikan laporan Anda sudah diproses oleh teknisi.</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="feature-card">
                    <div>
                        <div class="card-icon"><i class="fas fa-edit"></i></div>
                        <div class="card-meta">
                            <h3>Buat Pengaduan</h3>
                            <p>Laporkan kerusakan sarana kelas, kebocoran, atau fasilitas umum sekolah lainnya dalam hitungan detik.</p>
                        </div>
                    </div>
                    <a href="form.php" class="btn-action btn-main mt-4">
                        Buat Laporan Baru <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="feature-card">
                    <div>
                        <div class="card-icon"><i class="fas fa-history"></i></div>
                        <div class="card-meta">
                            <h3>Arsip Laporan</h3>
                            <p>Pantau riwayat pengaduan Anda dan lihat status terbaru penanganan dari admin sarpras sekolah.</p>
                        </div>
                    </div>
                    <a href="data-pengaduan.php" class="btn-action btn-secondary mt-4">
                        Lihat Riwayat <i class="fas fa-external-link-alt"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="text-center">
            <p class="footer-note small">© 2026 Sistem Aspirasi & Pengaduan Sarana Sekolah</p>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>