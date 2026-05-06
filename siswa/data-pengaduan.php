<?php
include "../koneksi.php";
session_start();

$sql = "SELECT input_aspirasi.*, kategori.ket_kategori, aspirasi.status, siswa.nama, siswa.kelas 
        FROM input_aspirasi
        JOIN kategori ON kategori.id_kategori = input_aspirasi.id_kategori
        JOIN aspirasi ON aspirasi.id_pelaporan = input_aspirasi.id_pelaporan
        JOIN siswa ON siswa.nis = input_aspirasi.nis
        ORDER BY input_aspirasi.id_pelaporan DESC";

$query = mysqli_query($koneksi, $sql);
$rows = [];
$stats = [
    'total' => 0,
    'Selesai' => 0,
    'Proses' => 0,
    'Menunggu' => 0,
];

while ($data = mysqli_fetch_assoc($query)) {
    $rows[] = $data;
    $stats['total']++;

    if ($data['status'] === 'Selesai') {
        $stats['Selesai']++;
    } elseif ($data['status'] === 'Proses') {
        $stats['Proses']++;
    } else {
        $stats['Menunggu']++;
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Laporan | Portal Aspirasi</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        :root {
            --brand-primary: #2563eb;
            --brand-dark: #1e3a8a;
            --brand-light: #eff6ff;
            --slate-50: #f8fafc;
            --slate-100: #f1f5f9;
            --slate-200: #e2e8f0;
            --slate-600: #475569;
            --slate-900: #0f172a;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f1f5f9;
            color: var(--slate-900);
            min-height: 100vh;
        }

        /* Hero Header Blue Theme */
        .hero-section {
            background: linear-gradient(135deg, #1e40af 0%, #1e3a8a 100%);
            padding: 60px 0 120px 0;
            color: white;
            border-radius: 0 0 40px 40px;
            position: relative;
            overflow: hidden;
        }

        .hero-section::before,
        .hero-section::after {
            content: "";
            position: absolute;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.08);
        }

        .hero-section::before {
            width: 260px;
            height: 260px;
            top: -80px;
            right: 10%;
        }

        .hero-section::after {
            width: 180px;
            height: 180px;
            bottom: -60px;
            left: 8%;
        }

        .container-custom {
            max-width: 1100px;
            margin: auto;
            padding: 0 20px;
        }

        .content-offset {
            margin-top: -60px;
        }

        .hero-grid {
            position: relative;
            z-index: 1;
            display: grid;
            grid-template-columns: minmax(0, 1.5fr) minmax(280px, 0.9fr);
            gap: 24px;
            align-items: end;
        }

        .hero-copy h1 {
            font-size: clamp(2rem, 4vw, 3rem);
            line-height: 1.1;
        }

        .hero-panel {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 24px;
            padding: 22px;
            backdrop-filter: blur(10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
        }

        .hero-panel-label {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: rgba(255, 255, 255, 0.8);
        }

        .hero-panel-value {
            font-size: 2.2rem;
            font-weight: 700;
            margin: 8px 0 16px;
        }

        .hero-panel-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: white;
            font-size: 14px;
            margin-bottom: 8px;
        }

        .hero-panel-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            display: inline-block;
            margin-right: 10px;
        }

        .dot-selesai {
            background: #4ade80;
        }

        .dot-proses {
            background: #60a5fa;
        }

        .dot-menunggu {
            background: #fbbf24;
        }

        /* Toolbar & Cards */
        .toolbar-card {
            background: white;
            border: 1px solid var(--slate-200);
            border-radius: 22px;
            padding: 20px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            margin-bottom: 18px;
        }

        .toolbar-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.6fr) minmax(220px, 0.8fr) auto;
            gap: 14px;
            align-items: center;
        }

        .search-box,
        .filter-select {
            display: flex;
            align-items: center;
            gap: 12px;
            background: var(--slate-50);
            border: 1px solid var(--slate-200);
            border-radius: 14px;
            padding: 0 16px;
            min-height: 50px;
        }

        .search-box input,
        .filter-select select {
            width: 100%;
            border: none;
            outline: none;
            background: transparent;
            font-weight: 600;
            color: var(--slate-900);
        }

        .summary-card {
            background: white;
            border-radius: 20px;
            padding: 20px;
            border: 1px solid var(--slate-200);
            transition: 0.3s;
        }

        .summary-card:hover {
            transform: translateY(-5px);
            border-color: var(--brand-primary);
        }

        .summary-card strong {
            font-size: 1.8rem;
            color: var(--brand-primary);
            display: block;
        }

        /* Table Modern */
        .data-card {
            background: white;
            border-radius: 24px;
            padding: 30px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05);
        }

        .table-modern {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 10px;
        }

        .table-modern tbody tr {
            background-color: var(--slate-50);
            transition: 0.2s;
        }

        .table-modern tbody tr:hover {
            background-color: var(--brand-light);
            transform: scale(1.005);
        }

        .table-modern td {
            padding: 18px;
            border: none;
            vertical-align: middle;
        }

        .table-modern td:first-child {
            border-radius: 12px 0 0 12px;
        }

        .table-modern td:last-child {
            border-radius: 0 12px 12px 0;
        }

        /* Status Pills */
        .status-pill {
            padding: 6px 14px;
            border-radius: 50px;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .pill-selesai {
            background: #dcfce7;
            color: #166534;
        }

        .pill-proses {
            background: #dbeafe;
            color: #1e40af;
        }

        .pill-tunggu {
            background: #fef3c7;
            color: #92400e;
        }

        /* Buttons */
        .btn-create {
            background: white;
            color: var(--brand-dark);
            border-radius: 14px;
            padding: 12px 24px;
            font-weight: 700;
            border: none;
            transition: 0.3s;
        }

        .btn-create:hover {
            background: var(--brand-light);
            transform: translateY(-2px);
            text-decoration: none;
        }

        .btn-action {
            background: white;
            color: var(--brand-primary);
            border: 1px solid var(--brand-primary);
            border-radius: 10px;
            padding: 6px 14px;
            font-size: 13px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-action:hover {
            background: var(--brand-primary);
            color: white;
            text-decoration: none;
        }

        .btn-ghost {
            background: var(--slate-900);
            color: white;
            border-radius: 14px;
            padding: 0 20px;
            height: 50px;
            font-weight: 600;
            border: none;
        }

        .ticket-id {
            font-family: monospace;
            background: #e2e8f0;
            padding: 2px 6px;
            border-radius: 4px;
            font-weight: bold;
            color: #475569;
        }

        @media (max-width: 991px) {

            .hero-grid,
            .toolbar-grid,
            .summary-strip {
                grid-template-columns: 1fr;
            }

            .hero-section {
                padding-bottom: 80px;
            }

            .report-card-list {
                display: block;
            }

            .table-responsive {
                display: none;
            }
        }
    </style>
</head>

<body>

    <?php if (isset($_SESSION['status'])): ?>
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '<?= $_SESSION['status']; ?>',
                confirmButtonColor: '#1e3a8a'
            });
        </script>
    <?php unset($_SESSION['status']);
    endif; ?>

    <section class="hero-section">
        <div class="container-custom">
            <div class="hero-grid">
                <div class="hero-copy">
                    <span class="badge badge-pill mb-3" style="background: rgba(255,255,255,0.15); padding: 8px 20px; color: white;">
                        <i class="fa fa-history mr-2"></i> Arsip Digital
                    </span>
                    <h1 class="font-weight-bold">Riwayat Pengaduan</h1>
                    <p class="mb-4 text-white-50">Transparansi laporan fasilitas sekolah. Pantau setiap tahap penanganan aspirasi Anda secara terbuka dan akuntabel.</p>
                    <div class="d-flex flex-wrap align-items-center" style="gap: 12px;">
                        <a href="form.php" class="btn-create shadow-sm">
                            <i class="fa fa-plus-circle mr-2"></i> Buat Laporan Baru
                        </a>
                        <a href="index.php" class="btn btn-link text-white font-weight-bold p-0">
                            <i class="fa fa-arrow-left mr-2"></i> Dashboard
                        </a>
                    </div>
                </div>

                <div class="hero-panel">
                    <div class="hero-panel-label">Statistik Laporan</div>
                    <div class="hero-panel-value"><?= $stats['total']; ?></div>
                    <div class="hero-panel-list">
                        <div class="hero-panel-item">
                            <span><span class="hero-panel-dot dot-selesai"></span>Selesai</span>
                            <strong><?= $stats['Selesai']; ?></strong>
                        </div>
                        <div class="hero-panel-item">
                            <span><span class="hero-panel-dot dot-proses"></span>Proses</span>
                            <strong><?= $stats['Proses']; ?></strong>
                        </div>
                        <div class="hero-panel-item">
                            <span><span class="hero-panel-dot dot-menunggu"></span>Menunggu</span>
                            <strong><?= $stats['Menunggu']; ?></strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="container-custom content-offset">
        <!-- Summary Cards -->
        <div class="row no-gutters mb-4" style="gap: 15px;">
            <div class="col summary-card">
                <small class="text-muted font-weight-bold">TOTAL</small>
                <strong><?= $stats['total']; ?></strong>
            </div>
            <div class="col summary-card">
                <small class="text-muted font-weight-bold">SELESAI</small>
                <strong style="color: #10b981;"><?= $stats['Selesai']; ?></strong>
            </div>
            <div class="col summary-card">
                <small class="text-muted font-weight-bold">PROSES</small>
                <strong style="color: #3b82f6;"><?= $stats['Proses']; ?></strong>
            </div>
            <div class="col summary-card">
                <small class="text-muted font-weight-bold">ANTREAN</small>
                <strong style="color: #f59e0b;"><?= $stats['Menunggu']; ?></strong>
            </div>
        </div>

        <div class="toolbar-card">
            <div class="toolbar-grid">
                <label class="search-box mb-0">
                    <i class="fa fa-search text-muted"></i>
                    <input type="text" id="searchInput" placeholder="Cari laporan...">
                </label>

                <label class="filter-select mb-0">
                    <i class="fa fa-filter text-muted"></i>
                    <select id="statusFilter">
                        <option value="Semua">Semua Status</option>
                        <option value="Selesai">Selesai</option>
                        <option value="Proses">Proses</option>
                        <option value="Menunggu">Menunggu</option>
                    </select>
                </label>

                <button type="button" id="resetFilter" class="btn-ghost">
                    <i class="fa fa-sync-alt mr-2"></i> Reset
                </button>
            </div>
        </div>

        <div class="data-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="font-weight-bold m-0">Daftar Aspirasi</h4>
                <div class="badge badge-light p-2 px-3 border" style="border-radius: 10px;">
                    <span id="visibleCount" class="text-primary font-weight-bold"><?= $stats['total']; ?></span> Data ditemukan
                </div>
            </div>

            <div class="table-responsive">
                <table class="table-modern">
                    <thead>
                        <tr class="text-muted small font-weight-bold text-uppercase">
                            <th class="px-4">Pelapor</th>
                            <th>Kategori</th>
                            <th width="35%">Isi Laporan</th>
                            <th>Status</th>
                            <th class="text-right px-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rows as $data) :
                            $status = $data['status'];
                            $pill = ($status == 'Selesai') ? 'pill-selesai' : (($status == 'Proses') ? 'pill-proses' : 'pill-tunggu');
                            $icon = ($status == 'Selesai') ? 'fa-check-circle' : (($status == 'Proses') ? 'fa-spinner' : 'fa-clock');

                            $search_blob = strtolower($data['nama'] . ' ' . $data['ket_kategori'] . ' ' . strip_tags($data['ket']) . ' ' . $data['status']);
                        ?>
                            <tr class="report-row" data-status="<?= $status; ?>" data-search="<?= htmlspecialchars($search_blob); ?>">
                                <td class="px-4">
                                    <div class="font-weight-bold"><?= htmlspecialchars($data['nama']); ?></div>
                                    <small class="text-muted"><?= $data['kelas']; ?></small>
                                </td>
                                <td>
                                    <span class="badge badge-white border px-2 py-1" style="border-radius: 6px;"><?= $data['ket_kategori']; ?></span>
                                </td>
                                <td>
                                    <div class="text-truncate" style="max-width: 300px;"><?= htmlspecialchars($data['ket']); ?></div>
                                    <span class="ticket-id mt-1 d-inline-block">#<?= $data['id_pelaporan']; ?></span>
                                </td>
                                <td>
                                    <div class="status-pill <?= $pill; ?>">
                                        <i class="fa <?= $icon; ?>"></i> <?= $status; ?>
                                    </div>
                                </td>
                                <td class="text-right px-4">
                                    <a href="detail.php?id=<?= $data['id_pelaporan']; ?>" class="btn-action">
                                        Periksa
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div id="emptyFilterState" class="text-center py-5" style="display: none;">
                <i class="fa fa-search fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Data tidak ditemukan</h5>
                <p class="small text-muted">Coba gunakan kata kunci atau filter lain.</p>
            </div>
        </div>
    </div>

    <footer class="text-center py-5">
        <p class="text-muted small">&copy; 2026 E-Aspirasi Sekolah • Blue Edition</p>
    </footer>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            function applyFilters() {
                const keyword = $('#searchInput').val().toLowerCase();
                const status = $('#statusFilter').val();
                let count = 0;

                $('.report-row').each(function() {
                    const rowStatus = $(this).data('status');
                    const rowSearch = $(this).data('search');

                    const matchesKeyword = rowSearch.includes(keyword);
                    const matchesStatus = (status === 'Semua' || rowStatus === status);

                    if (matchesKeyword && matchesStatus) {
                        $(this).show();
                        count++;
                    } else {
                        $(this).hide();
                    }
                });

                $('#visibleCount').text(count);
                if (count === 0) $('#emptyFilterState').show();
                else $('#emptyFilterState').hide();
            }

            $('#searchInput').on('input', applyFilters);
            $('#statusFilter').on('change', applyFilters);
            $('#resetFilter').on('click', function() {
                $('#searchInput').val('');
                $('#statusFilter').val('Semua');
                applyFilters();
            });
        });
    </script>
</body>

</html>