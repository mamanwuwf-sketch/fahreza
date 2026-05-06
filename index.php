<?php
ob_start();
session_start();
include __DIR__ . '/admin/auth.php';
include __DIR__ . '/koneksi.php';

header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: Sat, 01 Jan 2000 00:00:00 GMT');

if (empty($_SESSION['login'])) {
    $_SESSION['error'] = "Maaf Anda harus login dulu";
    header('location:../login-admin.php');
    exit;
}

$stats = [
    'total' => mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as j FROM input_aspirasi"))['j'],
    'menunggu' => mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as j FROM aspirasi WHERE status='Menunggu'"))['j'],
    'proses' => mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as j FROM aspirasi WHERE status='Proses'"))['j'],
    'selesai' => mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as j FROM aspirasi WHERE status='Selesai'"))['j'],
    'kategori' => mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as j FROM kategori"))['j']
];

$page = $_GET['page'] ?? '';

$meta = [
    '' => ['title' => 'Dashboard Operasional', 'desc' => 'Pantau performa pengaduan, tindak lanjut admin, dan kondisi layanan dalam satu layar kerja.'],
    'kategori' => ['title' => 'Manajemen Kategori', 'desc' => 'Kelola struktur kategori agar klasifikasi laporan tetap rapi dan konsisten.'],
    'pengaduan' => ['title' => 'Inbox Pengaduan', 'desc' => 'Tinjau laporan masuk, ubah status, dan beri tanggapan dengan alur kerja yang cepat.'],
];

$current = $meta[$page] ?? ['title' => 'Admin Panel', 'desc' => 'Pusat kendali aplikasi pengaduan sarana.'];
$totalLaporan = max(1, (int) $stats['total']);
$completionRate = (int) round(($stats['selesai'] / $totalLaporan) * 100);
$openCases = (int) $stats['menunggu'] + (int) $stats['proses'];
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        :root {
            --bg: #050505;
            --bg-soft: #101010;
            --surface: rgba(18, 18, 20, 0.88);
            --surface-strong: #18181b;
            --surface-dark: #070707;
            --surface-dark-soft: #14090b;
            --line: rgba(248, 113, 113, 0.12);
            --line-strong: rgba(248, 113, 113, 0.26);
            --text: #f5f5f5;
            --muted: #b0b0b8;
            --accent: #ef4444;
            --accent-deep: #b91c1c;
            --accent-soft: rgba(239, 68, 68, 0.14);
            --warning: #fb7185;
            --warning-soft: rgba(251, 113, 133, 0.14);
            --danger: #dc2626;
            --danger-soft: rgba(220, 38, 38, 0.16);
            --info: #f87171;
            --info-soft: rgba(248, 113, 113, 0.16);
            --shadow: 0 24px 80px rgba(0, 0, 0, 0.42);
            --radius-xl: 32px;
            --radius-lg: 24px;
            --radius-md: 18px;
            --radius-sm: 14px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--text);
            background:
                radial-gradient(circle at top left, rgba(220, 38, 38, 0.24), transparent 28%),
                radial-gradient(circle at top right, rgba(127, 29, 29, 0.2), transparent 24%),
                linear-gradient(180deg, #090909 0%, #111111 46%, #050505 100%);
            min-height: 100vh;
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
        }

        .admin-shell {
            display: flex;
            min-height: 100vh;
            position: relative;
        }

        .admin-shell::before {
            content: "";
            position: fixed;
            inset: auto -120px -120px auto;
            width: 320px;
            height: 320px;
            border-radius: 50%;
            background: rgba(220, 38, 38, 0.15);
            filter: blur(20px);
            pointer-events: none;
        }

        .sidebar {
            width: 300px;
            padding: 28px 22px;
            background: linear-gradient(180deg, rgba(8, 8, 8, 0.98), rgba(24, 10, 12, 0.98));
            color: #f1f5f9;
            display: flex;
            flex-direction: column;
            gap: 22px;
            position: sticky;
            top: 0;
            min-height: 100vh;
            box-shadow: 18px 0 50px rgba(0, 0, 0, 0.4);
            z-index: 10;
        }

        .brand-block {
            padding: 22px;
            border-radius: 26px;
            background: linear-gradient(145deg, rgba(220, 38, 38, 0.2), rgba(17, 17, 17, 0.78));
            border: 1px solid rgba(248, 113, 113, 0.14);
        }

        .brand-mark {
            width: 54px;
            height: 54px;
            border-radius: 18px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 16px;
            background: linear-gradient(135deg, #ef4444, #7f1d1d);
            color: #fff;
            font-size: 1.25rem;
            box-shadow: 0 18px 36px rgba(220, 38, 38, 0.24);
        }

        .brand-title {
            margin: 0;
            font-size: 1.4rem;
            font-weight: 800;
            line-height: 1.3;
            color: #f8fafc;
        }

        .brand-text,
        .sidebar-label,
        .sidebar-footnote {
            color: #a1a1aa;
        }

        .brand-text {
            margin: 8px 0 0;
            line-height: 1.7;
            font-size: 0.93rem;
        }

        .sidebar-label {
            margin: 0 0 10px;
            font-size: 0.76rem;
            font-weight: 700;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            padding: 0 8px;
        }

        .sidebar-nav {
            display: grid;
            gap: 10px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 16px;
            border-radius: 18px;
            color: #d4d4d8;
            transition: 0.25s ease;
            border: 1px solid transparent;
        }

        .nav-item i {
            width: 20px;
            text-align: center;
            font-size: 1rem;
        }

        .nav-item:hover {
            color: #ffffff;
            background: rgba(239, 68, 68, 0.08);
            border-color: rgba(248, 113, 113, 0.16);
        }

        .nav-item.active {
            color: #ffffff;
            background: linear-gradient(135deg, rgba(220, 38, 38, 0.28), rgba(127, 29, 29, 0.3));
            border-color: rgba(248, 113, 113, 0.24);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.05);
        }

        .sidebar-panel {
            margin-top: auto;
            padding: 18px;
            border-radius: 22px;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(248, 113, 113, 0.12);
        }

        .sidebar-panel h6 {
            margin: 0 0 6px;
            color: #f8fafc;
            font-weight: 700;
        }

        .sidebar-footnote {
            margin: 0;
            font-size: 0.9rem;
            line-height: 1.7;
        }

        .btn-logout {
            margin-top: 14px;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            justify-content: center;
            width: 100%;
            min-height: 48px;
            border-radius: 16px;
            background: linear-gradient(135deg, rgba(220, 38, 38, 0.18), rgba(127, 29, 29, 0.24));
            color: #ffe4e6;
            border: 1px solid rgba(248, 113, 113, 0.24);
            font-weight: 700;
        }

        .btn-logout:hover {
            color: #fff;
            background: linear-gradient(135deg, rgba(220, 38, 38, 0.28), rgba(127, 29, 29, 0.34));
        }

        .logout-modal .modal-content {
            border: none;
            border-radius: 30px;
            overflow: hidden;
            background: linear-gradient(180deg, #141414, #090909);
            box-shadow: 0 30px 80px rgba(0, 0, 0, 0.48);
        }

        .logout-modal .modal-body {
            padding: 32px 30px 24px;
            text-align: center;
            background:
                radial-gradient(circle at top, rgba(220, 38, 38, 0.16), transparent 42%),
                linear-gradient(180deg, #18181b, #090909);
        }

        .logout-modal-icon {
            width: 84px;
            height: 84px;
            margin: 0 auto 18px;
            border-radius: 26px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, rgba(248, 113, 113, 0.18), rgba(127, 29, 29, 0.42));
            color: #f87171;
            font-size: 2rem;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.08);
        }

        .logout-modal-title {
            margin: 0 0 10px;
            font-size: 1.45rem;
            font-weight: 800;
            letter-spacing: -0.03em;
            color: #fafafa;
        }

        .logout-modal-text {
            margin: 0;
            color: #a1a1aa;
            line-height: 1.75;
            font-size: 0.96rem;
        }

        .logout-modal .modal-footer {
            justify-content: center;
            gap: 12px;
            padding: 0 30px 30px;
            border-top: none;
            background: transparent;
        }

        .logout-btn-cancel,
        .logout-btn-confirm {
            min-width: 160px;
            min-height: 50px;
            border-radius: 16px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .logout-btn-cancel {
            border: 1px solid rgba(248, 113, 113, 0.18);
            background: #18181b;
            color: #f5f5f5;
        }

        .logout-btn-confirm {
            border: none;
            background: linear-gradient(135deg, #ef4444, #7f1d1d);
            color: #ffffff;
            box-shadow: 0 16px 28px rgba(220, 38, 38, 0.22);
        }

        .main-area {
            flex: 1;
            padding: 28px;
        }

        .mobile-bar {
            display: none;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 18px 20px;
            margin-bottom: 18px;
            border-radius: 22px;
            background: linear-gradient(135deg, rgba(20, 20, 20, 0.98), rgba(80, 7, 18, 0.96));
            color: #f8fafc;
            box-shadow: var(--shadow);
        }

        .mobile-bar h2 {
            margin: 0;
            font-size: 1rem;
            font-weight: 800;
        }

        .mobile-bar p {
            margin: 4px 0 0;
            color: #d4d4d8;
            font-size: 0.84rem;
        }

        .mobile-actions {
            display: flex;
            gap: 10px;
        }

        .mobile-chip {
            width: 42px;
            height: 42px;
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(239, 68, 68, 0.14);
            color: #fff;
        }

        .topbar {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 24px;
            margin-bottom: 24px;
        }

        .page-kicker {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 8px 14px;
            border-radius: 999px;
            background: rgba(20, 20, 20, 0.88);
            border: 1px solid rgba(248, 113, 113, 0.16);
            color: var(--accent-deep);
            font-weight: 700;
            font-size: 0.82rem;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            margin-bottom: 14px;
        }

        .page-title {
            margin: 0;
            font-size: clamp(2rem, 3vw, 3rem);
            line-height: 1.08;
            letter-spacing: -0.04em;
            font-weight: 800;
        }

        .page-desc {
            margin: 14px 0 0;
            max-width: 780px;
            color: var(--muted);
            line-height: 1.8;
            font-size: 1rem;
        }

        .status-rail {
            min-width: 300px;
            padding: 22px;
            border-radius: 24px;
            background: linear-gradient(180deg, rgba(18, 18, 20, 0.94), rgba(12, 12, 13, 0.9));
            border: 1px solid rgba(248, 113, 113, 0.16);
            backdrop-filter: blur(14px);
            box-shadow: var(--shadow);
        }

        .status-rail-label {
            color: var(--muted);
            font-size: 0.82rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .status-rail strong {
            display: block;
            font-size: 2rem;
            line-height: 1;
            margin-bottom: 12px;
        }

        .status-rail p {
            margin: 0;
            color: var(--muted);
            line-height: 1.7;
        }

        .hero-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.7fr) minmax(280px, 0.9fr);
            gap: 22px;
            margin-bottom: 24px;
        }

        .hero-card,
        .insight-card,
        .content-shell,
        .metric-card {
            border: 1px solid rgba(248, 113, 113, 0.14);
            background: linear-gradient(180deg, rgba(20, 20, 20, 0.88), rgba(10, 10, 10, 0.82));
            backdrop-filter: blur(14px);
            box-shadow: var(--shadow);
        }

        .hero-card {
            position: relative;
            overflow: hidden;
            padding: 28px;
            border-radius: var(--radius-xl);
            background:
                linear-gradient(135deg, rgba(10, 10, 10, 0.98), rgba(127, 29, 29, 0.94)),
                linear-gradient(180deg, #090909, #450a0a);
            color: #f8fafc;
        }

        .hero-card::after {
            content: "";
            position: absolute;
            right: -50px;
            top: -30px;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: rgba(248, 113, 113, 0.1);
        }

        .hero-card h2 {
            position: relative;
            margin: 0;
            max-width: 620px;
            font-size: clamp(1.8rem, 2.8vw, 2.8rem);
            line-height: 1.15;
            letter-spacing: -0.04em;
            font-weight: 800;
        }

        .hero-card p {
            position: relative;
            margin: 14px 0 24px;
            max-width: 680px;
            color: rgba(226, 232, 240, 0.92);
            line-height: 1.8;
        }

        .hero-actions {
            position: relative;
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .btn-hero-main,
        .btn-hero-soft {
            min-height: 50px;
            padding: 0 18px;
            border-radius: 16px;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-weight: 700;
            border: 1px solid transparent;
        }

        .btn-hero-main {
            background: linear-gradient(135deg, #ef4444, #b91c1c);
            color: #ffffff;
        }

        .btn-hero-soft {
            background: rgba(255, 255, 255, 0.04);
            color: #f8fafc;
            border-color: rgba(248, 113, 113, 0.16);
        }

        .insight-card {
            padding: 24px;
            border-radius: var(--radius-xl);
        }

        .insight-title {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 18px;
        }

        .insight-title h5 {
            margin: 0;
            font-size: 1.05rem;
            font-weight: 800;
        }

        .insight-chip {
            padding: 8px 12px;
            border-radius: 999px;
            background: var(--accent-soft);
            color: #fecaca;
            font-size: 0.8rem;
            font-weight: 700;
        }

        .insight-list {
            display: grid;
            gap: 14px;
        }

        .insight-item {
            display: flex;
            gap: 14px;
            align-items: flex-start;
            padding: 14px;
            border-radius: 18px;
            background: rgba(24, 24, 27, 0.92);
            border: 1px solid rgba(248, 113, 113, 0.1);
        }

        .insight-icon {
            width: 42px;
            height: 42px;
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 1rem;
        }

        .insight-item h6 {
            margin: 0 0 4px;
            font-weight: 800;
            color: #fafafa;
        }

        .insight-item p {
            margin: 0;
            color: var(--muted);
            font-size: 0.92rem;
            line-height: 1.65;
        }

        .metrics-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 24px;
        }

        .metric-card {
            position: relative;
            overflow: hidden;
            padding: 22px;
            border-radius: 26px;
        }

        .metric-card::after {
            content: "";
            position: absolute;
            right: -18px;
            bottom: -18px;
            width: 96px;
            height: 96px;
            border-radius: 28px;
            background: rgba(239, 68, 68, 0.08);
            transform: rotate(22deg);
        }

        .metric-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 18px;
        }

        .metric-icon {
            width: 52px;
            height: 52px;
            border-radius: 18px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
        }

        .metric-tag {
            padding: 7px 10px;
            border-radius: 999px;
            font-size: 0.74rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .metric-label {
            margin: 0;
            color: var(--muted);
            font-size: 0.85rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .metric-value {
            margin: 10px 0 8px;
            font-size: 2rem;
            line-height: 1;
            font-weight: 800;
            letter-spacing: -0.04em;
        }

        .metric-note {
            margin: 0;
            color: var(--muted);
            line-height: 1.65;
            font-size: 0.92rem;
        }

        .content-shell {
            border-radius: 32px;
            padding: 26px;
        }

        .content-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 22px;
        }

        .content-head h3 {
            margin: 0;
            font-size: 1.3rem;
            font-weight: 800;
            letter-spacing: -0.03em;
        }

        .content-head p {
            margin: 8px 0 0;
            color: var(--muted);
            line-height: 1.7;
        }

        .content-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 14px;
            border-radius: 999px;
            background: rgba(24, 24, 27, 0.9);
            border: 1px solid rgba(248, 113, 113, 0.16);
            color: var(--text);
            font-weight: 700;
            white-space: nowrap;
        }

        .overview-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.3fr) minmax(280px, 0.8fr);
            gap: 18px;
        }

        .overview-panel {
            padding: 22px;
            border-radius: 24px;
            background: rgba(18, 18, 20, 0.92);
            border: 1px solid rgba(248, 113, 113, 0.12);
        }

        .overview-panel h4 {
            margin: 0 0 16px;
            font-size: 1.1rem;
            font-weight: 800;
        }

        .flow-list,
        .priority-list {
            display: grid;
            gap: 14px;
        }

        .flow-item,
        .priority-item {
            display: flex;
            gap: 14px;
            align-items: flex-start;
            padding: 14px;
            border-radius: 18px;
            background: #141414;
            border: 1px solid rgba(248, 113, 113, 0.12);
        }

        .flow-step,
        .priority-mark {
            width: 38px;
            height: 38px;
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-weight: 800;
        }

        .flow-item h6,
        .priority-item h6 {
            margin: 0 0 4px;
            font-weight: 800;
        }

        .flow-item p,
        .priority-item p {
            margin: 0;
            color: var(--muted);
            line-height: 1.65;
            font-size: 0.92rem;
        }

        .quick-link-group {
            display: grid;
            gap: 12px;
            margin-top: 16px;
        }

        .quick-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            padding: 14px 16px;
            border-radius: 18px;
            background: #141414;
            border: 1px solid rgba(248, 113, 113, 0.12);
            color: var(--text);
            transition: 0.2s ease;
        }

        .quick-link:hover {
            transform: translateY(-2px);
            border-color: rgba(248, 113, 113, 0.3);
            box-shadow: 0 14px 34px rgba(0, 0, 0, 0.28);
            color: var(--accent-deep);
        }

        .quick-link strong {
            display: block;
            font-size: 0.96rem;
        }

        .quick-link span {
            color: var(--muted);
            font-size: 0.88rem;
        }

        .hero-card p,
        .metric-note,
        .content-head p,
        .overview-panel h4,
        .flow-item h6,
        .priority-item h6,
        .content-head h3,
        .status-rail strong,
        .page-title,
        .metric-value,
        .metric-label,
        .quick-link strong,
        .insight-title h5 {
            color: #fafafa;
        }

        .status-rail p,
        .status-rail-label,
        .page-desc,
        .content-head p,
        .metric-note,
        .flow-item p,
        .priority-item p,
        .quick-link span {
            color: #b0b0b8;
        }

        @media (max-width: 1199.98px) {
            .metrics-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .hero-grid,
            .overview-grid,
            .topbar {
                grid-template-columns: 1fr;
                flex-direction: column;
            }

            .status-rail {
                min-width: 0;
                width: 100%;
            }
        }

        @media (max-width: 991.98px) {
            .sidebar {
                display: none;
            }

            .main-area {
                padding: 18px;
            }

            .mobile-bar {
                display: flex;
            }

            .content-shell {
                padding: 20px;
                border-radius: 26px;
            }

            .hero-card,
            .insight-card,
            .status-rail {
                border-radius: 24px;
            }
        }

        @media (max-width: 767.98px) {

            .metrics-grid,
            .hero-grid,
            .overview-grid {
                grid-template-columns: 1fr;
            }

            .topbar,
            .content-head {
                margin-bottom: 18px;
            }

            .page-title {
                font-size: 1.9rem;
            }

            .hero-card,
            .insight-card,
            .metric-card,
            .overview-panel,
            .content-shell,
            .status-rail {
                padding: 18px;
            }

            .hero-actions {
                flex-direction: column;
            }

            .btn-hero-main,
            .btn-hero-soft {
                justify-content: center;
                width: 100%;
            }
        }
    </style>
</head>

<body>
    <div class="admin-shell">
        <aside class="sidebar">
            <div class="brand-block">
                <div class="brand-mark">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <h1 class="brand-title">Control Room Pengaduan</h1>
                <p class="brand-text">Panel admin untuk memantau laporan sarana, menjaga tindak lanjut, dan memastikan setiap aduan tertangani dengan tertib.</p>
            </div>

            <div>
                <p class="sidebar-label">Navigasi</p>
                <nav class="sidebar-nav">
                    <a href="dashboard.php" class="nav-item <?= $page === '' ? 'active' : '' ?>">
                        <i class="fa-solid fa-table-columns"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="dashboard.php?page=kategori" class="nav-item <?= strpos($page, 'kategori') !== false ? 'active' : '' ?>">
                        <i class="fa-solid fa-layer-group"></i>
                        <span>Kategori</span>
                    </a>
                    <a href="dashboard.php?page=pengaduan" class="nav-item <?= $page === 'pengaduan' ? 'active' : '' ?>">
                        <i class="fa-solid fa-inbox"></i>
                        <span>Inbox Pengaduan</span>
                    </a>
                </nav>
            </div>

            <div class="sidebar-panel">
                <h6>Status Hari Ini</h6>
                <p class="sidebar-footnote">Ada <?= $openCases ?> laporan yang masih aktif diproses. Fokus utama ada pada laporan berstatus menunggu agar SLA tetap terjaga.</p>
                <a href="logout.php" class="btn-logout js-logout-trigger">
                    <i class="fa-solid fa-power-off"></i>
                    <span>Keluar Sesi</span>
                </a>
            </div>
        </aside>

        <main class="main-area">
            <div class="mobile-bar">
                <div>
                    <h2>Control Room Admin</h2>
                    <p><?= date('d F Y') ?></p>
                </div>
                <div class="mobile-actions">
                    <a href="dashboard.php?page=pengaduan" class="mobile-chip" aria-label="Inbox Pengaduan">
                        <i class="fa-solid fa-inbox"></i>
                    </a>
                    <a href="logout.php" class="mobile-chip js-logout-trigger" aria-label="Logout">
                        <i class="fa-solid fa-power-off"></i>
                    </a>
                </div>
            </div>

            <section class="topbar">
                <div>
                    <div class="page-kicker">
                        <i class="fa-solid fa-sparkles"></i>
                        <span>Admin Workspace</span>
                    </div>
                    <h2 class="page-title"><?= $current['title'] ?></h2>
                    <p class="page-desc"><?= $current['desc'] ?></p>
                </div>

                <div class="status-rail">
                    <div class="status-rail-label">Ringkasan Cepat</div>
                    <strong><?= $completionRate ?>%</strong>
                    <p>Penyelesaian laporan saat ini. Total <?= $stats['selesai'] ?> laporan selesai dari <?= $stats['total'] ?> laporan yang tercatat di sistem.</p>
                </div>
            </section>

            <section class="hero-grid">
                <div class="hero-card">
                    <h2>Dashboard yang fokus pada keputusan cepat, pemantauan rapi, dan tindak lanjut yang mudah diawasi.</h2>
                    <p>Halaman ini dirancang sebagai pusat operasional admin. Statistik utama, akses inbox, dan arah kerja harian ditampilkan lebih jelas agar pengelolaan pengaduan terasa profesional dan efisien.</p>
                    <div class="hero-actions">
                        <a href="dashboard.php?page=pengaduan" class="btn-hero-main">
                            <i class="fa-solid fa-arrow-up-right-from-square"></i>
                            <span>Buka Inbox Pengaduan</span>
                        </a>
                        <a href="dashboard.php?page=kategori" class="btn-hero-soft">
                            <i class="fa-solid fa-sliders"></i>
                            <span>Kelola Kategori</span>
                        </a>
                    </div>
                </div>

                <div class="insight-card">
                    <div class="insight-title">
                        <h5>Prioritas Admin</h5>
                        <span class="insight-chip">Live</span>
                    </div>
                    <div class="insight-list">
                        <div class="insight-item">
                            <div class="insight-icon" style="background: var(--warning-soft); color: var(--warning);">
                                <i class="fa-solid fa-hourglass-half"></i>
                            </div>
                            <div>
                                <h6><?= $stats['menunggu'] ?> laporan menunggu</h6>
                                <p>Perlu respons awal agar antrean tidak menumpuk dan siswa mendapat kepastian tindak lanjut.</p>
                            </div>
                        </div>
                        <div class="insight-item">
                            <div class="insight-icon" style="background: var(--info-soft); color: var(--info);">
                                <i class="fa-solid fa-gear"></i>
                            </div>
                            <div>
                                <h6><?= $stats['proses'] ?> laporan diproses</h6>
                                <p>Pantau konsistensi update status agar pekerjaan lapangan dan verifikasi tetap sinkron.</p>
                            </div>
                        </div>
                        <div class="insight-item">
                            <div class="insight-icon" style="background: var(--accent-soft); color: var(--accent);">
                                <i class="fa-solid fa-circle-check"></i>
                            </div>
                            <div>
                                <h6><?= $stats['selesai'] ?> laporan selesai</h6>
                                <p>Menunjukkan progres penyelesaian dan kualitas tindak lanjut yang sudah dicatat oleh admin.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="metrics-grid">
                <article class="metric-card">
                    <div class="metric-top">
                        <div class="metric-icon" style="background: var(--info-soft); color: var(--info);">
                            <i class="fa-solid fa-database"></i>
                        </div>
                        <span class="metric-tag" style="background: rgba(37, 99, 235, 0.10); color: var(--info);">Total</span>
                    </div>
                    <p class="metric-label">Jumlah Laporan</p>
                    <div class="metric-value"><?= $stats['total'] ?></div>
                    <p class="metric-note">Seluruh data pengaduan yang sudah masuk ke sistem sekolah.</p>
                </article>

                <article class="metric-card">
                    <div class="metric-top">
                        <div class="metric-icon" style="background: var(--warning-soft); color: var(--warning);">
                            <i class="fa-solid fa-bell"></i>
                        </div>
                        <span class="metric-tag" style="background: rgba(217, 119, 6, 0.10); color: var(--warning);">Urgent</span>
                    </div>
                    <p class="metric-label">Butuh Respons</p>
                    <div class="metric-value"><?= $stats['menunggu'] ?></div>
                    <p class="metric-note">Laporan yang belum disentuh dan perlu respons pertama dari admin.</p>
                </article>

                <article class="metric-card">
                    <div class="metric-top">
                        <div class="metric-icon" style="background: var(--accent-soft); color: var(--accent);">
                            <i class="fa-solid fa-arrows-rotate"></i>
                        </div>
                        <span class="metric-tag" style="background: rgba(15, 118, 110, 0.10); color: var(--accent);">Active</span>
                    </div>
                    <p class="metric-label">Sedang Diproses</p>
                    <div class="metric-value"><?= $stats['proses'] ?></div>
                    <p class="metric-note">Tugas yang sedang berjalan dan perlu monitoring progres berkala.</p>
                </article>

                <article class="metric-card">
                    <div class="metric-top">
                        <div class="metric-icon" style="background: rgba(99, 102, 241, 0.12); color: #4338ca;">
                            <i class="fa-solid fa-tags"></i>
                        </div>
                        <span class="metric-tag" style="background: rgba(99, 102, 241, 0.10); color: #4338ca;">Taxonomy</span>
                    </div>
                    <p class="metric-label">Kategori Aktif</p>
                    <div class="metric-value"><?= $stats['kategori'] ?></div>
                    <p class="metric-note">Jumlah kategori yang dipakai untuk menjaga klasifikasi laporan tetap akurat.</p>
                </article>
            </section>

            <section class="content-shell">
                <?php
                switch ($page) {
                    case 'kategori':
                        include 'kategori.php';
                        break;
                    case 'tambah-kategori':
                        include 'tambah-kategori.php';
                        break;
                    case 'edit-kategori':
                        include 'edit-kategori.php';
                        break;
                    case 'pengaduan':
                        include 'pengaduan.php';
                        break;
                    default:
                ?>
                        <div class="content-head">
                            <div>
                                <h3>Ringkasan Operasional</h3>
                                <p>Berikut susunan kerja utama untuk menjaga dashboard tetap fungsional sebagai ruang kontrol admin harian.</p>
                            </div>
                            <div class="content-badge">
                                <i class="fa-solid fa-calendar-days"></i>
                                <span><?= date('l, d F Y') ?></span>
                            </div>
                        </div>

                        <div class="overview-grid">
                            <div class="overview-panel">
                                <h4>Alur Kerja Utama</h4>
                                <div class="flow-list">
                                    <div class="flow-item">
                                        <div class="flow-step" style="background: var(--warning-soft); color: var(--warning);">1</div>
                                        <div>
                                            <h6>Cek laporan menunggu</h6>
                                            <p>Mulai dari laporan baru agar tidak ada aduan yang terlambat diverifikasi atau tertahan tanpa status.</p>
                                        </div>
                                    </div>
                                    <div class="flow-item">
                                        <div class="flow-step" style="background: var(--info-soft); color: var(--info);">2</div>
                                        <div>
                                            <h6>Perbarui progres penanganan</h6>
                                            <p>Gunakan inbox pengaduan untuk mengubah status menjadi proses dan menambahkan feedback yang relevan.</p>
                                        </div>
                                    </div>
                                    <div class="flow-item">
                                        <div class="flow-step" style="background: var(--accent-soft); color: var(--accent);">3</div>
                                        <div>
                                            <h6>Tutup laporan yang selesai</h6>
                                            <p>Pastikan laporan yang sudah ditangani diberi status selesai agar data operasional tetap akurat.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="overview-panel">
                                <h4>Fokus Hari Ini</h4>
                                <div class="priority-list">
                                    <div class="priority-item">
                                        <div class="priority-mark" style="background: var(--danger-soft); color: var(--danger);">
                                            <i class="fa-solid fa-bolt"></i>
                                        </div>
                                        <div>
                                            <h6>Backlog aktif</h6>
                                            <p><?= $openCases ?> laporan masih membutuhkan perhatian lanjutan dari admin.</p>
                                        </div>
                                    </div>
                                    <div class="priority-item">
                                        <div class="priority-mark" style="background: var(--accent-soft); color: var(--accent);">
                                            <i class="fa-solid fa-chart-line"></i>
                                        </div>
                                        <div>
                                            <h6>Rasio penyelesaian</h6>
                                            <p><?= $completionRate ?>% laporan sudah mencapai status selesai berdasarkan data yang tersedia.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="quick-link-group">
                                    <a href="dashboard.php?page=pengaduan" class="quick-link">
                                        <div>
                                            <strong>Masuk ke Inbox Pengaduan</strong>
                                            <span>Review, filter, dan tanggapi laporan siswa</span>
                                        </div>
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                    <a href="dashboard.php?page=kategori" class="quick-link">
                                        <div>
                                            <strong>Atur Kategori</strong>
                                            <span>Rapikan struktur klasifikasi laporan</span>
                                        </div>
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                <?php
                        break;
                }
                ?>
            </section>
        </main>
    </div>

    <div class="modal fade logout-modal" id="logoutModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="logout-modal-icon">
                        <i class="fa-solid fa-right-from-bracket"></i>
                    </div>
                    <h5 class="logout-modal-title">Akhiri sesi admin?</h5>
                    <p class="logout-modal-text">Anda akan keluar dari dashboard admin dan harus login kembali untuk mengakses panel pengelolaan pengaduan.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="logout-btn-cancel" data-bs-dismiss="modal">Batal</button>
                    <a href="logout.php" class="logout-btn-confirm">
                        <i class="fa-solid fa-power-off"></i>
                        <span>Ya, Logout</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="../js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var logoutModalElement = document.getElementById('logoutModal');
            if (!logoutModalElement) {
                return;
            }

            document.body.appendChild(logoutModalElement);
            var logoutModal = new bootstrap.Modal(logoutModalElement);

            document.querySelectorAll('.js-logout-trigger').forEach(function(trigger) {
                trigger.addEventListener('click', function(event) {
                    event.preventDefault();
                    logoutModal.show();
                });
            });
        });
    </script>
</body>

</html>
<?php ob_end_flush(); ?>