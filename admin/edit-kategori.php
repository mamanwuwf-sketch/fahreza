<?php
include 'akses.php';
include '../koneksi.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$pesanError = '';

$pilih = mysqli_query($koneksi, "SELECT * FROM kategori WHERE id_kategori='$id'");
$kategori = mysqli_fetch_array($pilih);

if (!$kategori) {
    echo "<script>
    alert('Kategori tidak ditemukan');
    window.location='dashboard.php?page=kategori';
    </script>";
    return;
}

if (isset($_POST['tombol'])) {
    $ket = trim($_POST['ket_kategori']);

    if ($ket === '') {
        $pesanError = 'Kategori pengaduan wajib diisi.';
    } else {
        $ket = mysqli_real_escape_string($koneksi, $ket);
        $data = mysqli_query($koneksi, "UPDATE kategori SET ket_kategori='$ket' WHERE id_kategori='$id'");

        if ($data) {
            echo "<script>
            alert('Data sukses diupdate');
            window.location='dashboard.php?page=kategori';
            </script>";
        } else {
            $pesanError = 'Data gagal diupdate.';
        }
    }
}

if (isset($_POST['hapus'])) {
    $hapus = mysqli_query($koneksi, "DELETE FROM kategori WHERE id_kategori='$id'");

    if ($hapus) {
        echo "<script>
        alert('Data sukses dihapus');
        window.location='dashboard.php?page=kategori';
        </script>";
    } else {
        $pesanError = 'Data gagal dihapus.';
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
        background: rgba(59, 130, 246, 0.12);
        color: #1d4ed8;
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
        border-color: rgba(59, 130, 246, 0.38);
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1) !important;
    }

    .actions-admin {
        display: flex;
        gap: 12px;
        margin-top: 24px;
    }

    .btn-admin-main,
    .btn-admin-outline,
    .btn-admin-danger {
        flex: 1;
        min-height: 50px;
        border-radius: 14px;
        font-weight: 600;
    }

    .btn-admin-main {
        background: linear-gradient(135deg, #1d4ed8, #1e40af);
        border: none;
    }

    .btn-admin-outline {
        border: 1px solid #cbd5e1;
        color: #334155;
        background: #fff;
    }

    .btn-admin-danger {
        background: linear-gradient(135deg, #dc2626, #b91c1c);
        border: none;
        color: #fff;
    }

    .danger-note {
        margin-top: 18px;
        padding: 16px 18px;
        border-radius: 16px;
        background: rgba(239, 68, 68, 0.08);
        border: 1px solid rgba(239, 68, 68, 0.18);
        color: #991b1b;
        line-height: 1.7;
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
        <span class="form-kicker"><i class="fa fa-pen-to-square"></i> Form Pembaruan</span>
        <h3 class="form-title-admin">Edit Kategori Pengaduan</h3>
        <p class="form-text-admin">Perbarui nama kategori agar struktur klasifikasi pengaduan tetap relevan dan mudah digunakan oleh admin. Aksi hapus juga disatukan di halaman ini agar pengelolaan lebih ringkas.</p>

        <form method="post">
            <?php if ($pesanError !== '') { ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($pesanError) ?>
                </div>
            <?php } ?>

            <div class="mb-3">
                <label class="form-label label-admin">Kategori Pengaduan</label>
                <input value="<?= htmlspecialchars(isset($_POST['ket_kategori']) ? $_POST['ket_kategori'] : $kategori['ket_kategori']) ?>" type="text" name="ket_kategori" class="form-control input-admin" required>
            </div>

            <div class="danger-note">
                <i class="fa fa-triangle-exclamation"></i>
                Hapus kategori hanya jika data ini memang sudah tidak dipakai pada proses klasifikasi pengaduan.
            </div>

            <div class="actions-admin">
                <button name="tombol" type="submit" class="btn btn-primary btn-admin-main">
                    <i class="fa fa-save"></i> Simpan Perubahan
                </button>
                <button name="hapus" type="submit" class="btn btn-admin-danger" onclick="return confirm('Hapus kategori <?= htmlspecialchars(addslashes($kategori['ket_kategori'])) ?>?')">
                    <i class="fa fa-trash"></i> Hapus Kategori
                </button>
                <a href="dashboard.php?page=kategori" class="btn btn-admin-outline">
                    <i class="fa fa-arrow-left"></i> Kembali
                </a>
            </div>
        </form>
    </div>
</div>
