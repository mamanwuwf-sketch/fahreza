<?php
session_start();
include "../koneksi.php";

header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: Sat, 01 Jan 2000 00:00:00 GMT');

/* proteksi login */
if (empty($_SESSION['login'])) {
    header("location:../login-admin.php");
    exit;
}

/* validasi id */
if (!isset($_GET['id'])) {
    header("location:dashboard.php?page=pengaduan");
    exit;
}

$id = mysqli_real_escape_string($koneksi, $_GET['id']);

/* ambil data */
$sql = "SELECT 
    input_aspirasi.id_pelaporan,
    input_aspirasi.nis,
    input_aspirasi.lokasi,
    input_aspirasi.ket,
    siswa.nama,
    siswa.kelas,
    kategori.ket_kategori,
    aspirasi.status,
    aspirasi.feedback
FROM input_aspirasi
JOIN siswa ON siswa.nis = input_aspirasi.nis
JOIN kategori ON kategori.id_kategori = input_aspirasi.id_kategori
JOIN aspirasi ON aspirasi.id_pelaporan = input_aspirasi.id_pelaporan
WHERE input_aspirasi.id_pelaporan='$id'";

$query = mysqli_query($koneksi, $sql);
$data = mysqli_fetch_assoc($query);

/* kalau data tidak ada */
if (!$data) {
    header("location:dashboard.php?page=pengaduan");
    exit;
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Tanggapi Pengaduan</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body style="background: linear-gradient(135deg,#667eea,#764ba2); min-height:100vh;">

    <div class="container py-5">

        <div class="card shadow-lg border-0" style="border-radius:20px;">

            <div class="card-header text-center"
                style="background: linear-gradient(135deg,#36d1dc,#5b86e5); color:white;">
                
                <h4>💬 Tanggapi Pengaduan</h4>
            </div>

            <div class="card-body p-4">

                <!-- INFO -->
                <div class="row mb-4">

                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Nama Siswa</label>
                        <div class="form-control bg-light"><?= $data['nama']; ?></div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">NIS</label>
                        <div class="form-control bg-light"><?= $data['nis']; ?></div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Kelas</label>
                        <div class="form-control bg-light"><?= $data['kelas']; ?></div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Kategori</label>
                        <div class="form-control bg-light"><?= $data['ket_kategori']; ?></div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Status Saat Ini</label>
                        <div class="form-control bg-light">
                            <?php
                            if ($data['status'] == "Selesai") {
                                echo "<span class='badge bg-success'>Selesai</span>";
                            } elseif ($data['status'] == "Proses") {
                                echo "<span class='badge bg-info'>Proses</span>";
                            } else {
                                echo "<span class='badge bg-warning text-dark'>Menunggu</span>";
                            }
                            ?>
                        </div>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="fw-bold">Lokasi</label>
                        <div class="form-control bg-light"><?= $data['lokasi']; ?></div>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="fw-bold">Isi Pengaduan</label>
                        <div class="form-control bg-light"><?= $data['ket']; ?></div>
                    </div>

                </div>

                <hr>

                <!-- FORM -->
                <form method="POST">

                    <div class="mb-3">
                        <label class="fw-bold">Ubah Status</label>
                        <select name="status" class="form-select" required>
                            <option value="Menunggu" <?= $data['status'] == 'Menunggu' ? 'selected' : '' ?>>Menunggu</option>
                            <option value="Proses" <?= $data['status'] == 'Proses' ? 'selected' : '' ?>>Proses</option>
                            <option value="Selesai" <?= $data['status'] == 'Selesai' ? 'selected' : '' ?>>Selesai</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="fw-bold">Feedback</label>
                        <textarea name="feedback" class="form-control" rows="4"><?= $data['feedback']; ?></textarea>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" name="simpan" class="btn btn-success">
                            Simpan Tanggapan
                        </button>

                        <a href="dashboard.php?page=pengaduan" class="btn btn-secondary">
                            Kembali
                        </a>
                    </div>

                </form>

            </div>
        </div>

    </div>

</body>

</html>

<?php
if (isset($_POST['simpan'])) {

    $status = mysqli_real_escape_string($koneksi, $_POST['status']);
    $feedback = mysqli_real_escape_string($koneksi, $_POST['feedback']);

    mysqli_query($koneksi, "UPDATE aspirasi SET
        status='$status',
        feedback='$feedback'
        WHERE id_pelaporan='$id'");

    echo "<script>
        alert('Tanggapan berhasil disimpan');
        window.location='dashboard.php?page=pengaduan';
    </script>";
}
?>
