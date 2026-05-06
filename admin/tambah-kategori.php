<?php
include 'akses.php';
include '../koneksi.php';

$pesanError = '';

if (isset($_POST['tombol'])) {
    $ket = trim($_POST['ket_kategori']);

    if ($ket === '') {
        $pesanError = 'Kategori pengaduan wajib diisi.';
    } else {
        $ket = mysqli_real_escape_string($koneksi, $ket);
        $query = mysqli_query($koneksi, "INSERT INTO kategori (ket_kategori) VALUES ('$ket')");

        if ($query) {
            echo "<script>
            alert('Data berhasil disimpan');
            window.location='dashboard.php?page=kategori';
            </script>";
        } else {
            $pesanError = 'Data gagal disimpan.';
        }
    }
}
?>

<style>
    .form-shell {
        max-width: 760px;
    }

    .form-card-admin {
        padding: 28px;
        border-radius: 24px;
        background: #ffffff;
        border: 1px solid #d9e2ec;
        box-shadow: 0 18px 36px rgba(15, 23, 42, 0.08);
    }

    .form-kicker {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 14px;
        border-radius: 999px;
        background: rgba(15, 118, 110, 0.12);
        color: #0f766e;
        font-size: 0.84rem;
        font-weight: 600;
    }

    .form-title-admin {
        margin: 18px 0 10px;
        font-size: 1.6rem;
        font-weight: 700;
        color: #10233c;
    }

    .form-text-admin {
        margin-bottom: 24px;
        color: #64748b;
        line-height: 1.7;
    }

    .label-admin {
        margin-bottom: 8px;
        font-weight: 600;
        color: #334155;
    }

    .input-admin {
        min-height: 50px;
        border-radius: 16px;
        border: 1px solid #cbd5e1;
        padding: 12px 16px;
        box-shadow: none !important;
    }

    .input-admin:focus {
        border-color: rgba(15, 118, 110, 0.42);
        box-shadow: 0 0 0 4px rgba(15, 118, 110, 0.1) !important;
    }

    .actions-admin {
        display: flex;
        gap: 12px;
        margin-top: 24px;
    }

    .btn-admin-main,
    .btn-admin-outline {
        flex: 1;
        min-height: 50px;
        border-radius: 14px;
        font-weight: 600;
    }

    .btn-admin-main {
        background: linear-gradient(135deg, #0f766e, #115e59);
        border: none;
    }

    .btn-admin-outline {
        border: 1px solid #cbd5e1;
        color: #334155;
        background: #fff;
    }

    @media (max-width: 575.98px) {
        .form-card-admin {
            padding: 22px;
        }

        .actions-admin {
            flex-direction: column;
        }
    }
</style>

<div class="form-shell">
    <div class="form-card-admin">
        <span class="form-kicker"><i class="fa fa-plus-circle"></i> Form Master Data</span>
        <h3 class="form-title-admin">Tambah Kategori Pengaduan</h3>
        <p class="form-text-admin">Tambahkan kategori baru untuk membantu proses klasifikasi laporan sarana sekolah menjadi lebih rapi dan mudah dipantau.</p>

        <form method="POST">
            <?php if ($pesanError !== '') { ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($pesanError) ?>
                </div>
            <?php } ?>

            <div class="mb-3">
                <label class="form-label label-admin">Kategori Pengaduan</label>
                <input type="text" name="ket_kategori" class="form-control input-admin" required placeholder="Contoh: Meja Rusak" value="<?= isset($_POST['ket_kategori']) ? htmlspecialchars($_POST['ket_kategori']) : '' ?>">
            </div>

            <div class="actions-admin">
                <button type="submit" name="tombol" class="btn btn-success btn-admin-main">
                    <i class="fa fa-save"></i> Simpan Kategori
                </button>
                <a href="dashboard.php?page=kategori" class="btn btn-admin-outline">
                    <i class="fa fa-arrow-left"></i> Kembali
                </a>
            </div>
        </form>
    </div>
</div>
