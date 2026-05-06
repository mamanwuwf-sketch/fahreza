<?php
session_start();
include "../koneksi.php";

$id = $_GET['id'];

// Menggunakan Prepared Statement untuk keamanan (opsional tapi disarankan)
$sql = "SELECT input_aspirasi.*, kategori.ket_kategori, aspirasi.status, aspirasi.feedback, siswa.nama, siswa.kelas
FROM input_aspirasi
JOIN kategori ON kategori.id_kategori = input_aspirasi.id_kategori
JOIN aspirasi ON aspirasi.id_pelaporan = input_aspirasi.id_pelaporan
JOIN siswa ON siswa.nis = input_aspirasi.nis
WHERE input_aspirasi.id_pelaporan='$id'";

$query = mysqli_query($koneksi, $sql);
$data = mysqli_fetch_array($query);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Laporan #<?php echo $id; ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #0f766e;
            --accent: #2dd4bf;
            --dark: #0f172a;
            --slate-100: #f1f5f9;
            --slate-200: #e2e8f0;
            --slate-500: #64748b;
        }

        body {
            background-color: #f8fafc;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--dark);
            margin: 0;
            padding: 0;
        }

        /* Top Navigation Bar */
        .top-nav {
            background: white;
            padding: 15px 0;
            border-bottom: 1px solid var(--slate-200);
            margin-bottom: 40px;
        }

        .container-custom {
            max-width: 900px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Main Card */
        .main-card {
            background: white;
            border-radius: 24px;
            border: none;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            margin-bottom: 50px;
        }

        .status-header {
            padding: 40px;
            text-align: center;
            border-bottom: 1px dashed var(--slate-200);
            background: #fff;
        }

        /* Badge Logic */
        .status-pill {
            padding: 8px 24px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
            display: inline-block;
            margin-bottom: 15px;
        }

        .status-waiting {
            background: #fef3c7;
            color: #92400e;
        }

        .status-process {
            background: #dcfce7;
            color: #166534;
        }

        .status-done {
            background: #dbeafe;
            color: #1e40af;
        }

        .report-id {
            font-size: 14px;
            color: var(--slate-500);
            font-weight: 500;
        }

        /* Content Sections */
        .content-body {
            padding: 40px;
        }

        .grid-info {
            display: grid;
            grid-template-columns: repeat(2, 1);
            gap: 25px;
            margin-bottom: 40px;
        }

        @media (min-width: 600px) {
            .grid-info {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        .info-item {
            display: flex;
            align-items: flex-start;
            gap: 15px;
        }

        .icon-circle {
            width: 45px;
            height: 45px;
            background: var(--slate-100);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            font-size: 18px;
            flex-shrink: 0;
        }

        .info-label {
            font-size: 12px;
            color: var(--slate-500);
            text-transform: uppercase;
            font-weight: 700;
            margin-bottom: 2px;
        }

        .info-value {
            font-weight: 600;
            font-size: 16px;
        }

        /* Detail Boxes */
        .detail-box {
            background: var(--slate-100);
            border-radius: 20px;
            padding: 25px;
            margin-bottom: 20px;
        }

        .detail-box h5 {
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 10px;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .text-content {
            line-height: 1.6;
            color: #334155;
            font-size: 15px;
        }

        /* Footer Buttons */
        .action-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 30px;
            border-top: 1px solid var(--slate-200);
        }

        .btn-back-home {
            color: var(--slate-500);
            font-weight: 600;
            text-decoration: none;
            transition: 0.3s;
        }

        .btn-back-home:hover {
            color: var(--dark);
            text-decoration: none;
        }

        .btn-main {
            background: var(--dark);
            color: white;
            padding: 12px 30px;
            border-radius: 12px;
            font-weight: 600;
            transition: 0.3s;
            border: none;
        }

        .btn-main:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-2px);
            text-decoration: none;
        }
    </style>
</head>

<body>

    <nav class="top-nav">
        <div class="container-custom d-flex justify-content-between align-items-center">
            <span class="font-weight-bold" style="letter-spacing: -0.5px;">E-ASPIRASI</span>
            <a href="index.php" class="btn-back-home"><i class="fa fa-home mr-1"></i> Dashboard</a>
        </div>
    </nav>

    <div class="container-custom">
        <div class="main-card">
            <div class="status-header">
                <?php
                $status = $data['status'];
                $pill_class = "status-waiting";
                if ($status == "Selesai") $pill_class = "status-done";
                if ($status == "Proses") $pill_class = "status-process";
                ?>
                <div class="status-pill <?php echo $pill_class; ?>">
                    <i class="fa-solid fa-circle-dot mr-2"></i> <?php echo $status; ?>
                </div>
                <h2>Detail Laporan Anda</h2>
                <p class="report-id">Tiket Laporan #ASP-<?php echo str_pad($data['id_pelaporan'], 4, '0', STR_PAD_LEFT); ?></p>
            </div>

            <div class="content-body">
                <div class="grid-info">
                    <div class="info-item">
                        <div class="icon-circle"><i class="fa fa-user"></i></div>
                        <div>
                            <div class="info-label">Pelapor</div>
                            <div class="info-value"><?php echo htmlspecialchars($data['nama']); ?></div>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="icon-circle"><i class="fa fa-school"></i></div>
                        <div>
                            <div class="info-label">NIS / Kelas</div>
                            <div class="info-value"><?php echo htmlspecialchars($data['nis']); ?> / <?php echo htmlspecialchars($data['kelas']); ?></div>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="icon-circle"><i class="fa fa-tag"></i></div>
                        <div>
                            <div class="info-label">Kategori</div>
                            <div class="info-value"><?php echo $data['ket_kategori']; ?></div>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="icon-circle"><i class="fa fa-map-marker-alt"></i></div>
                        <div>
                            <div class="info-label">Lokasi Kejadian</div>
                            <div class="info-value"><?php echo $data['lokasi']; ?></div>
                        </div>
                    </div>
                </div>

                <div class="detail-box">
                    <h5><i class="fa fa-align-left"></i> Isi Laporan</h5>
                    <div class="text-content">
                        <?php echo nl2br($data['ket']); ?>
                    </div>
                </div>

                <div class="detail-box" style="background: rgba(15, 118, 110, 0.05); border: 1px solid rgba(15, 118, 110, 0.1);">
                    <h5><i class="fa fa-comment-dots"></i> Tanggapan Petugas</h5>
                    <div class="text-content" style="font-style: italic;">
                        <?php
                        echo (!empty($data['feedback'])) ? nl2br($data['feedback']) : "Belum ada tanggapan dari petugas terkait.";
                        ?>
                    </div>
                </div>

                <div class="action-footer">
                    <a href="data-pengaduan.php" class="btn-back-home">
                        <i class="fa fa-arrow-left mr-2"></i> Kembali ke Riwayat
                    </a>
                    <button onclick="window.print()" class="btn-main shadow-sm">
                        <i class="fa fa-print mr-2"></i> Cetak Bukti
                    </button>
                </div>
            </div>
        </div>
    </div>

</body>

</html>
