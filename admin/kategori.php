<?php
include 'akses.php';
include '../koneksi.php';
?>

<style>
    .admin-section-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 24px;
    }

    .admin-section-title {
        margin: 0;
        font-size: 1.45rem;
        font-weight: 700;
        color: #10233c;
    }

    .admin-section-text {
        margin: 8px 0 0;
        color: #64748b;
        line-height: 1.7;
    }

    .btn-admin-primary {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 12px 18px;
        border: none;
        border-radius: 14px;
        background: linear-gradient(135deg, #0f766e, #0b5f59);
        color: #fff;
        font-weight: 600;
        box-shadow: 0 14px 28px rgba(15, 118, 110, 0.18);
    }

    .btn-admin-primary:hover {
        color: #fff;
        opacity: 0.96;
    }

    .category-toolbar {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .toolbar-note {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 14px;
        border-radius: 999px;
        background: rgba(15, 118, 110, 0.08);
        color: #0f766e;
        font-size: 0.9rem;
        font-weight: 600;
    }

    .admin-table-wrap {
        overflow: hidden;
        border-radius: 22px;
        border: 1px solid #d9e2ec;
        background: #fff;
    }

    .admin-table {
        margin-bottom: 0;
    }

    .admin-table thead th {
        border-bottom: 1px solid #d9e2ec;
        background: #f8fafc;
        color: #334155;
        font-weight: 700;
        white-space: nowrap;
        padding: 16px;
    }

    .admin-table td {
        padding: 16px;
        vertical-align: middle;
        color: #10233c;
    }

    .admin-table tbody tr:hover {
        background: #f8fbfc;
    }

    .table-number {
        width: 72px;
        text-align: center;
        color: #64748b;
        font-weight: 600;
    }

    .category-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 12px;
        border-radius: 999px;
        background: rgba(15, 118, 110, 0.1);
        color: #0f766e;
        font-weight: 600;
        font-size: 0.88rem;
    }

    .btn-icon-soft {
        min-width: 132px;
        min-height: 42px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 14px;
        border-radius: 12px;
        border: 1px solid transparent;
        font-weight: 600;
    }

    .btn-edit-soft {
        background: rgba(245, 158, 11, 0.14);
        color: #b45309;
    }

    .btn-delete-soft {
        background: rgba(239, 68, 68, 0.12);
        color: #b91c1c;
    }

    .btn-edit-soft:hover,
    .btn-delete-soft:hover {
        opacity: 0.92;
        color: inherit;
    }

    .empty-state {
        padding: 36px 20px;
        text-align: center;
        color: #64748b;
    }

    @media (max-width: 767.98px) {
        .admin-section-head {
            flex-direction: column;
        }
    }
</style>

<div class="admin-section-head">
    <div>
        <h3 class="admin-section-title">Kategori Pengaduan</h3>
        <p class="admin-section-text">Kelola daftar kategori agar setiap laporan masuk tersusun dengan label yang konsisten dan mudah ditindaklanjuti.</p>
    </div>

    <div class="category-toolbar">
        <span class="toolbar-note">
            <i class="fa fa-circle-info"></i>
            Hapus kategori dipindahkan ke halaman edit.
        </span>
        <a href="dashboard.php?page=tambah-kategori" class="btn btn-admin-primary">
            <i class="fa fa-plus"></i>
            Tambah Kategori
        </a>
    </div>
</div>

<div class="admin-table-wrap">
    <div class="table-responsive">
        <table class="table admin-table align-middle">
            <thead>
                <tr>
                    <th class="table-number">No</th>
                    <th>Kategori</th>
                    <th width="180">Kelola</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                $data = mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY id_kategori DESC");

                if (mysqli_num_rows($data) > 0) {
                    foreach ($data as $kategori) {
                ?>
                        <tr>
                            <td class="table-number"><?= $no++ ?></td>
                            <td>
                                <span class="category-pill">
                                    <i class="fa fa-tag"></i>
                                    <?= htmlspecialchars($kategori['ket_kategori']) ?>
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a class="btn btn-icon-soft btn-edit-soft" href="?page=edit-kategori&id=<?= $kategori['id_kategori'] ?>" title="Edit kategori">
                                        <i class="fa fa-pencil"></i>
                                        Edit Kategori
                                    </a>
                                </div>
                            </td>
                        </tr>
                <?php
                    }
                } else {
                    echo '<tr><td colspan="3" class="empty-state">Belum ada kategori pengaduan yang ditambahkan.</td></tr>';
                }
                ?>
            </tbody>
        </table>
    </div>
</div>
