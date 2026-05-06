<?php
include 'akses.php';
include '../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan_tanggapan'])) {
    $id = mysqli_real_escape_string($koneksi, $_POST['id_pelaporan']);
    $statusBaru = mysqli_real_escape_string($koneksi, $_POST['status']);
    $feedbackBaru = mysqli_real_escape_string($koneksi, $_POST['feedback']);

    $statusSebelum = '';
    $statusResult = mysqli_query($koneksi, "SELECT status FROM aspirasi WHERE id_pelaporan='$id' LIMIT 1");
    if ($statusResult && mysqli_num_rows($statusResult) > 0) {
        $statusData = mysqli_fetch_assoc($statusResult);
        $statusSebelum = $statusData['status'];
    }

    mysqli_query($koneksi, "UPDATE aspirasi SET status='$statusBaru', feedback='$feedbackBaru' WHERE id_pelaporan='$id'");

    if ($statusSebelum !== '' && $statusSebelum !== $statusBaru) {
        header('Location: dashboard.php?page=pengaduan&status_update=changed&from=' . urlencode($statusSebelum) . '&to=' . urlencode($statusBaru));
        exit;
    }

    header('Location: dashboard.php?page=pengaduan&status_update=success');
    exit;
}

function statusBadge($status)
{
    if ($status === 'Menunggu') {
        return "<span class='status-badge status-waiting'><i class='fas fa-hourglass-half'></i> Menunggu</span>";
    }

    if ($status === 'Proses') {
        return "<span class='status-badge status-process'><i class='fas fa-spinner'></i> Proses</span>";
    }

    return "<span class='status-badge status-done'><i class='fas fa-circle-check'></i> Selesai</span>";
}

$filterTanggal = isset($_GET['filter_tanggal']) ? trim($_GET['filter_tanggal']) : '';
$filterBulan = isset($_GET['filter_bulan']) ? trim($_GET['filter_bulan']) : '';
$filterKategori = isset($_GET['filter_kategori']) ? trim($_GET['filter_kategori']) : '';
$filterSiswa = isset($_GET['filter_siswa']) ? trim($_GET['filter_siswa']) : '';
$filterNama = isset($_GET['filter_nama']) ? trim($_GET['filter_nama']) : '';
$filterStatus = isset($_GET['filter_status']) ? trim($_GET['filter_status']) : '';

$kategoriList = mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY ket_kategori ASC");
$siswaList = mysqli_query($koneksi, "SELECT nis, nama, kelas FROM siswa ORDER BY nama ASC, nis ASC");

$sql = "SELECT input_aspirasi.*, kategori.ket_kategori, aspirasi.status, aspirasi.feedback, siswa.nama, siswa.kelas
FROM input_aspirasi
JOIN kategori ON input_aspirasi.id_kategori = kategori.id_kategori
JOIN aspirasi ON aspirasi.id_pelaporan = input_aspirasi.id_pelaporan
JOIN siswa ON siswa.nis = input_aspirasi.nis
WHERE 1=1";

if ($filterTanggal !== '') {
    $tanggal = mysqli_real_escape_string($koneksi, $filterTanggal);
    $sql .= " AND DATE(input_aspirasi.tgl_input) = '$tanggal'";
}

if ($filterBulan !== '') {
    $bulan = mysqli_real_escape_string($koneksi, $filterBulan);
    $sql .= " AND DATE_FORMAT(input_aspirasi.tgl_input, '%Y-%m') = '$bulan'";
}

if ($filterKategori !== '') {
    $idKategori = (int) $filterKategori;
    $sql .= " AND input_aspirasi.id_kategori = '$idKategori'";
}

if ($filterSiswa !== '') {
    $nis = mysqli_real_escape_string($koneksi, $filterSiswa);
    $sql .= " AND input_aspirasi.nis = '$nis'";
}

if ($filterNama !== '') {
    $nama = mysqli_real_escape_string($koneksi, $filterNama);
    $sql .= " AND siswa.nama LIKE '%$nama%'";
}

if ($filterStatus !== '') {
    $status = mysqli_real_escape_string($koneksi, $filterStatus);
    $sql .= " AND aspirasi.status = '$status'";
}

$sql .= " ORDER BY input_aspirasi.tgl_input DESC, input_aspirasi.id_pelaporan DESC";
$query = mysqli_query($koneksi, $sql);
?>

<style>
    .admin-page-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 18px;
        margin-bottom: 24px;
    }

    .admin-page-title {
        margin: 0;
        font-size: 1.5rem;
        font-weight: 700;
        color: #10233c;
    }

    .admin-page-text {
        margin: 8px 0 0;
        color: #64748b;
        line-height: 1.7;
        max-width: 760px;
    }

    .filter-panel {
        padding: 22px;
        margin-bottom: 24px;
        border-radius: 22px;
        background: linear-gradient(180deg, #ffffff, #f8fafc);
        border: 1px solid #d9e2ec;
        box-shadow: 0 16px 30px rgba(15, 23, 42, 0.06);
    }

    .filter-title {
        margin-bottom: 16px;
        font-size: 1.05rem;
        font-weight: 700;
        color: #10233c;
    }

    .filter-label {
        margin-bottom: 8px;
        font-size: 0.9rem;
        font-weight: 600;
        color: #334155;
    }

    .filter-input {
        min-height: 48px;
        border-radius: 14px;
        border: 1px solid #cbd5e1;
        box-shadow: none !important;
    }

    .filter-input:focus {
        border-color: rgba(15, 118, 110, 0.42);
        box-shadow: 0 0 0 4px rgba(15, 118, 110, 0.1) !important;
    }

    .btn-filter-main,
    .btn-filter-soft {
        min-height: 48px;
        border-radius: 14px;
        font-weight: 600;
    }

    .btn-filter-main {
        background: linear-gradient(135deg, #0f766e, #115e59);
        border: none;
        color: #fff;
    }

    .btn-filter-soft {
        border: 1px solid #cbd5e1;
        color: #334155;
        background: #fff;
    }

    .result-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        margin-bottom: 18px;
    }

    .result-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 14px;
        border-radius: 999px;
        background: rgba(15, 118, 110, 0.1);
        color: #0f766e;
        font-weight: 600;
        font-size: 0.9rem;
    }

    .table-shell {
        overflow: hidden;
        border-radius: 22px;
        border: 1px solid #d9e2ec;
        background: #fff;
    }

    .pengaduan-table {
        margin-bottom: 0;
    }

    .pengaduan-table thead th {
        background: #f8fafc;
        border-bottom: 1px solid #d9e2ec;
        color: #334155;
        font-weight: 700;
        white-space: nowrap;
        padding: 16px;
    }

    .pengaduan-table td {
        padding: 16px;
        vertical-align: top;
        color: #10233c;
    }

    .pengaduan-table tbody tr:hover {
        background: #fbfdfe;
    }

    .row-number {
        width: 64px;
        text-align: center;
        color: #64748b;
        font-weight: 600;
    }

    .student-box strong,
    .date-box strong,
    .desc-box strong {
        display: block;
        margin-bottom: 4px;
    }

    .table-muted {
        color: #64748b;
        font-size: 0.9rem;
        line-height: 1.6;
    }

    .category-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 12px;
        border-radius: 999px;
        background: rgba(59, 130, 246, 0.1);
        color: #1d4ed8;
        font-weight: 600;
        font-size: 0.88rem;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 12px;
        border-radius: 999px;
        font-weight: 700;
        font-size: 0.86rem;
    }

    .status-waiting {
        background: #fff7e6;
        color: #b45309;
    }

    .status-process {
        background: rgba(59, 130, 246, 0.12);
        color: #1d4ed8;
    }

    .status-done {
        background: rgba(34, 197, 94, 0.12);
        color: #15803d;
    }

    .btn-action-main {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-width: 132px;
        min-height: 42px;
        padding: 10px 14px;
        border: none;
        border-radius: 12px;
        background: linear-gradient(135deg, #0f766e, #115e59);
        color: #fff;
        font-weight: 600;
    }

    .btn-action-main.disabled,
    .btn-action-main:disabled {
        background: #cbd5e1;
        color: #64748b;
        opacity: 1;
        cursor: not-allowed;
    }

    .feedback-preview {
        margin-top: 10px;
        padding: 12px 14px;
        border-radius: 14px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        color: #475569;
        font-size: 0.9rem;
        line-height: 1.6;
    }

    .empty-state {
        padding: 40px 20px;
        text-align: center;
        color: #64748b;
    }

.modal-content {
        border: none;
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 24px 50px rgba(15, 23, 42, 0.18);
    }

    .modal {
        z-index: 1060;
    }

    .modal-backdrop {
        z-index: 1055;
    }

    .modal-header {
        padding: 22px 24px;
        background: linear-gradient(135deg, #0f172a, #1e3a5f);
        color: #fff;
        border-bottom: none;
    }

    .modal-body {
        padding: 24px;
        background: #f8fafc;
    }

    .modal-footer {
        padding: 0 24px 24px;
        border-top: none;
        background: #f8fafc;
    }

    .modal-info-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 18px;
    }

    .modal-info-card {
        padding: 14px 16px;
        border-radius: 16px;
        background: #fff;
        border: 1px solid #e2e8f0;
    }

    .modal-info-card span {
        display: block;
        margin-bottom: 6px;
        color: #64748b;
        font-size: 0.84rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    .modal-info-card strong {
        color: #10233c;
    }

    .modal-textarea,
    .modal-select {
        border-radius: 14px;
        border: 1px solid #cbd5e1;
        box-shadow: none !important;
    }

    .modal-textarea:focus,
    .modal-select:focus {
        border-color: rgba(15, 118, 110, 0.42);
        box-shadow: 0 0 0 4px rgba(15, 118, 110, 0.1) !important;
    }

    .btn-modal-main,
    .btn-modal-soft {
        min-height: 46px;
        border-radius: 14px;
        font-weight: 600;
    }

    .btn-modal-main {
        background: linear-gradient(135deg, #0f766e, #115e59);
        border: none;
    }

    .btn-modal-soft {
        border: 1px solid #cbd5e1;
        color: #334155;
        background: #fff;
    }

    .notif-popup .modal-content {
        border: none;
        border-radius: 28px;
        overflow: hidden;
        box-shadow: 0 28px 60px rgba(15, 23, 42, 0.22);
    }

    .notif-popup .modal-body {
        padding: 30px 28px 26px;
        background: linear-gradient(180deg, #f8fbff, #eef6ff);
        text-align: center;
    }

    .notif-popup.is-done .modal-body {
        background: linear-gradient(180deg, #f3fff7, #e8fcef);
    }

    .notif-popup-icon {
        width: 76px;
        height: 76px;
        margin: 0 auto 18px;
        border-radius: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #dbeafe, #bfdbfe);
        color: #1d4ed8;
        font-size: 1.8rem;
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.7);
    }

    .notif-popup.is-done .notif-popup-icon {
        background: linear-gradient(135deg, #dcfce7, #bbf7d0);
        color: #15803d;
    }

    .notif-popup-title {
        margin: 0 0 10px;
        color: #10233c;
        font-size: 1.35rem;
        font-weight: 800;
    }

    .notif-popup-text {
        margin: 0;
        color: #475569;
        line-height: 1.7;
        font-size: 0.96rem;
    }

    .notif-popup .modal-footer {
        justify-content: center;
        padding: 0 28px 28px;
        border-top: none;
        background: transparent;
    }

    .notif-popup-btn {
        min-width: 160px;
    }

    @media (max-width: 991.98px) {
        .admin-page-head,
        .result-meta {
            flex-direction: column;
            align-items: flex-start;
        }
    }

    @media (max-width: 767.98px) {
        .modal-info-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="admin-page-head">
    <div>
        <h3 class="admin-page-title">Daftar Pengaduan Sarana</h3>
        <p class="admin-page-text">Tinjau seluruh laporan siswa, gunakan filter untuk mempersempit data, lalu tanggapi langsung melalui modal agar alur kerja admin tetap cepat dan rapi.</p>
    </div>
</div>

<?php
$popupTitle = '';
$popupText = '';
$popupIcon = 'fa-bell';
$popupDone = false;

if (isset($_GET['status_update']) && $_GET['status_update'] === 'changed' && isset($_GET['from'], $_GET['to'])) {
    $popupDone = $_GET['to'] === 'Selesai';
    $popupIcon = $popupDone ? 'fa-circle-check' : 'fa-bell';
    $popupTitle = $popupDone ? 'Pengaduan berhasil diselesaikan' : 'Status pengaduan berhasil diubah';
    $popupText = $popupDone
        ? 'Status laporan sudah berpindah dari <b>' . htmlspecialchars($_GET['from']) . '</b> menjadi <b>Selesai</b>.'
        : 'Status berubah dari <b>' . htmlspecialchars($_GET['from']) . '</b> menjadi <b>' . htmlspecialchars($_GET['to']) . '</b>.';
} elseif (isset($_GET['status_update']) && $_GET['status_update'] === 'success') {
    $popupIcon = 'fa-floppy-disk';
    $popupTitle = 'Tanggapan berhasil disimpan';
    $popupText = 'Feedback admin sudah tersimpan pada laporan ini.';
}
?>

<div class="filter-panel">
    <div class="filter-title">Filter Pengaduan</div>
    <form method="GET">
        <input type="hidden" name="page" value="pengaduan">
        <div class="row g-3">
            <div class="col-md-6 col-xl-2">
                <label class="filter-label">Tanggal</label>
                <input type="date" name="filter_tanggal" class="form-control filter-input" value="<?= htmlspecialchars($filterTanggal) ?>">
            </div>
            <div class="col-md-6 col-xl-2">
                <label class="filter-label">Bulan</label>
                <input type="month" name="filter_bulan" class="form-control filter-input" value="<?= htmlspecialchars($filterBulan) ?>">
            </div>
            <div class="col-md-6 col-xl-2">
                <label class="filter-label">Kategori</label>
                <select name="filter_kategori" class="form-select filter-input">
                    <option value="">Semua kategori</option>
                    <?php while ($itemKategori = mysqli_fetch_assoc($kategoriList)) { ?>
                        <option value="<?= $itemKategori['id_kategori'] ?>" <?= $filterKategori == $itemKategori['id_kategori'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($itemKategori['ket_kategori']) ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <div class="col-md-6 col-xl-3">
                <label class="filter-label">Siswa</label>
                <select name="filter_siswa" class="form-select filter-input">
                    <option value="">Semua siswa</option>
                    <?php while ($itemSiswa = mysqli_fetch_assoc($siswaList)) { ?>
                        <option value="<?= $itemSiswa['nis'] ?>" <?= $filterSiswa === $itemSiswa['nis'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($itemSiswa['nama']) ?> - <?= htmlspecialchars($itemSiswa['nis']) ?> - <?= htmlspecialchars($itemSiswa['kelas']) ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <div class="col-md-6 col-xl-3">
                <label class="filter-label">Nama Siswa</label>
                <input type="text" name="filter_nama" class="form-control filter-input" value="<?= htmlspecialchars($filterNama) ?>" placeholder="Cari nama siswa">
            </div>
            <div class="col-md-6 col-xl-3">
                <label class="filter-label">Status</label>
                <select name="filter_status" class="form-select filter-input">
                    <option value="">Semua status</option>
                    <option value="Menunggu" <?= $filterStatus === 'Menunggu' ? 'selected' : '' ?>>Menunggu</option>
                    <option value="Proses" <?= $filterStatus === 'Proses' ? 'selected' : '' ?>>Proses</option>
                    <option value="Selesai" <?= $filterStatus === 'Selesai' ? 'selected' : '' ?>>Selesai</option>
                </select>
            </div>
            <div class="col-12 d-flex flex-wrap gap-2 mt-3">
                <button type="submit" class="btn btn-filter-main">
                    <i class="fas fa-filter"></i> Terapkan Filter
                </button>
                <a href="dashboard.php?page=pengaduan" class="btn btn-filter-soft">
                    <i class="fas fa-rotate-left"></i> Reset
                </a>
            </div>
        </div>
    </form>
</div>

<div class="result-meta">
    <span class="result-badge"><i class="fas fa-table-list"></i> <?= mysqli_num_rows($query) ?> data ditemukan</span>
</div>

<div class="table-shell">
    <div class="table-responsive">
        <table class="table pengaduan-table align-middle">
            <thead>
                <tr>
                    <th class="row-number">No</th>
                    <th>Siswa</th>
                    <th>Kategori</th>
                    <th>Laporan</th>
                    <th>Waktu</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                $modalMarkup = '';
                if (mysqli_num_rows($query) > 0) {
                    while ($pengaduan = mysqli_fetch_assoc($query)) {
                        $modalId = 'modalTanggapi' . $pengaduan['id_pelaporan'];
                        $statusSekarang = $pengaduan['status'];
                ?>
                        <tr>
                            <td class="row-number"><?= $no++; ?></td>
                            <td>
                                <div class="student-box">
                                    <strong><?= htmlspecialchars($pengaduan['nama']) ?></strong>
                                    <div class="table-muted"><?= htmlspecialchars($pengaduan['nis']) ?> - Kelas <?= htmlspecialchars($pengaduan['kelas']) ?></div>
                                </div>
                            </td>
                            <td>
                                <span class="category-badge">
                                    <i class="fas fa-tag"></i>
                                    <?= htmlspecialchars($pengaduan['ket_kategori']) ?>
                                </span>
                            </td>
                            <td>
                                <div class="desc-box">
                                    <strong><?= htmlspecialchars($pengaduan['lokasi']) ?></strong>
                                    <div class="table-muted"><?= nl2br(htmlspecialchars($pengaduan['ket'])) ?></div>
                                </div>
                                <?php if (!empty($pengaduan['feedback'])) { ?>
                                    <div class="feedback-preview">
                                        <strong>Feedback admin:</strong><br>
                                        <?= nl2br(htmlspecialchars($pengaduan['feedback'])) ?>
                                    </div>
                                <?php } ?>
                            </td>
                            <td>
                                <div class="date-box">
                                    <strong><?= date('d M Y', strtotime($pengaduan['tgl_input'])) ?></strong>
                                    <div class="table-muted"><?= date('H:i', strtotime($pengaduan['tgl_input'])) ?> WIB</div>
                                </div>
                            </td>
                            <td><?= statusBadge($statusSekarang) ?></td>
                            <td>
                                <button type="button" class="btn btn-action-main" data-bs-toggle="modal" data-bs-target="#<?= $modalId ?>" <?= $statusSekarang === 'Selesai' ? 'disabled' : '' ?>>
                                    <i class="fas fa-reply"></i>
                                    Tanggapi
                                </button>
                            </td>
                        </tr>

                        <?php ob_start(); ?>
                        <div class="modal fade" id="<?= $modalId ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-lg modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <div>
                                            <h5 class="modal-title mb-1">Tanggapi Pengaduan</h5>
                                            <div class="opacity-75">ID laporan #<?= $pengaduan['id_pelaporan'] ?></div>
                                        </div>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form method="POST">
                                        <div class="modal-body">
                                            <input type="hidden" name="id_pelaporan" value="<?= $pengaduan['id_pelaporan'] ?>">

                                            <div class="modal-info-grid">
                                                <div class="modal-info-card">
                                                    <span>Nama</span>
                                                    <strong><?= htmlspecialchars($pengaduan['nama']) ?></strong>
                                                </div>
                                                <div class="modal-info-card">
                                                    <span>NIS</span>
                                                    <strong><?= htmlspecialchars($pengaduan['nis']) ?></strong>
                                                </div>
                                                <div class="modal-info-card">
                                                    <span>Kelas</span>
                                                    <strong><?= htmlspecialchars($pengaduan['kelas']) ?></strong>
                                                </div>
                                                <div class="modal-info-card">
                                                    <span>Kategori</span>
                                                    <strong><?= htmlspecialchars($pengaduan['ket_kategori']) ?></strong>
                                                </div>
                                                <div class="modal-info-card">
                                                    <span>Waktu Input</span>
                                                    <strong><?= date('d M Y H:i', strtotime($pengaduan['tgl_input'])) ?> WIB</strong>
                                                </div>
                                            </div>

                                            <div class="modal-info-card mb-3">
                                                <span>Lokasi</span>
                                                <strong><?= htmlspecialchars($pengaduan['lokasi']) ?></strong>
                                            </div>

                                            <div class="modal-info-card mb-3">
                                                <span>Isi Pengaduan</span>
                                                <strong><?= nl2br(htmlspecialchars($pengaduan['ket'])) ?></strong>
                                            </div>

                                            <div class="mb-3">
                                                <label class="filter-label">Ubah Status</label>
                                                <select name="status" class="form-select modal-select" required>
                                                    <option value="Menunggu" <?= $statusSekarang === 'Menunggu' ? 'selected' : '' ?>>Menunggu</option>
                                                    <option value="Proses" <?= $statusSekarang === 'Proses' ? 'selected' : '' ?>>Proses</option>
                                                    <option value="Selesai" <?= $statusSekarang === 'Selesai' ? 'selected' : '' ?>>Selesai</option>
                                                </select>
                                            </div>

                                            <div>
                                                <label class="filter-label">Feedback</label>
                                                <textarea name="feedback" class="form-control modal-textarea" rows="5" placeholder="Tuliskan tindak lanjut atau hasil verifikasi admin"><?= htmlspecialchars($pengaduan['feedback']) ?></textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer d-flex gap-2">
                                            <button type="button" class="btn btn-modal-soft" data-bs-dismiss="modal">Tutup</button>
                                            <button type="submit" name="simpan_tanggapan" class="btn btn-modal-main text-white">
                                                <i class="fas fa-save"></i> Simpan Tanggapan
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <?php $modalMarkup .= ob_get_clean(); ?>
                <?php
                    }
                } else {
                    echo '<tr><td colspan="7" class="empty-state">Tidak ada data pengaduan yang sesuai dengan filter yang dipilih.</td></tr>';
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?= $modalMarkup ?>

<?php if ($popupTitle !== '') { ?>
    <div class="modal fade notif-popup <?= $popupDone ? 'is-done' : '' ?>" id="statusPopup" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="notif-popup-icon">
                        <i class="fas <?= $popupIcon ?>"></i>
                    </div>
                    <h5 class="notif-popup-title"><?= $popupTitle ?></h5>
                    <p class="notif-popup-text"><?= $popupText ?></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-modal-main text-white notif-popup-btn" data-bs-dismiss="modal">Mengerti</button>
                </div>
            </div>
        </div>
    </div>
<?php } ?>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.modal[id^="modalTanggapi"]').forEach(function(modal) {
            if (modal.parentElement !== document.body) {
                document.body.appendChild(modal);
            }
        });

        var statusPopup = document.getElementById('statusPopup');
        if (statusPopup) {
            document.body.appendChild(statusPopup);
            var popupInstance = new bootstrap.Modal(statusPopup);
            popupInstance.show();
        }
    });
</script>
