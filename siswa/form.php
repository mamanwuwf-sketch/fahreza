<?php
session_start();
include "../koneksi.php";

// Ambil data kategori untuk dropdown
$kategori = mysqli_query($koneksi, "SELECT * FROM kategori");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pengaduan | Siswa Workspace</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        :root {
            /* Tema Biru Putih (Sesuai Portal) */
            --accent: #2563eb;
            /* Biru Primer */
            --accent-dark: #1e40af;
            /* Biru Gelap */
            --accent-soft: rgba(37, 99, 235, 0.1);
            --canvas: #f8fafc;
            /* Putih Kebiruan */
            --surface: #ffffff;
            /* Putih Murni */
            --text-main: #1e293b;
            /* Teks Utama */
            --text-dim: #64748b;
            /* Teks Redup */
            --line: rgba(37, 99, 235, 0.15);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--canvas);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background-image:
                radial-gradient(at 0% 0%, rgba(37, 99, 235, 0.08) 0, transparent 40%);
        }

        /* Background Decor Biru Modern */
        .bg-decor {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 350px;
            background: linear-gradient(135deg, #0f172a 0%, #1e40af 100%);
            z-index: -1;
            border-bottom: 5px solid var(--accent);
            border-radius: 0 0 60px 60px;
        }

        .container {
            max-width: 850px;
            margin-top: 50px;
            margin-bottom: 60px;
        }

        .header-title {
            color: white;
            margin-bottom: 35px;
            text-align: center;
        }

        .header-title h2 {
            font-weight: 800;
            letter-spacing: -1px;
        }

        /* Card Modern Putih */
        .glass-card {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 28px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.08);
            padding: 45px;
            position: relative;
            overflow: hidden;
        }

        .glass-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 6px;
            background: var(--accent);
        }

        /* Form Controls */
        .form-group label {
            font-weight: 700;
            font-size: 11.5px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--accent);
            margin-bottom: 10px;
            display: block;
        }

        .form-control-modern {
            background: #f1f5f9;
            border: 1px solid transparent;
            border-radius: 14px;
            padding: 14px 20px;
            height: auto;
            color: var(--text-main) !important;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .form-control-modern:focus {
            background: #ffffff;
            border-color: var(--accent);
            box-shadow: 0 0 0 4px var(--accent-soft);
            outline: none;
        }

        /* Buttons */
        .btn-send {
            background: var(--accent);
            color: white;
            border-radius: 14px;
            padding: 18px 30px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            border: none;
            width: 100%;
            margin-top: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            transition: all 0.3s;
        }

        .btn-send:hover {
            background: var(--accent-dark);
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(37, 99, 235, 0.3);
            color: white;
        }

        .btn-outline-back {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 14px;
            padding: 10px 22px;
            color: white;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 30px;
            transition: 0.3s;
        }

        .btn-outline-back:hover {
            background: white;
            color: var(--accent-dark);
            text-decoration: none;
        }

        .icon-box {
            width: 65px;
            height: 65px;
            background: var(--accent-soft);
            color: var(--accent);
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            margin-bottom: 25px;
        }

        /* Select box arrow style */
        select.form-control-modern {
            appearance: none;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%232563eb'%3e%3cpath fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 1.25rem center;
            background-size: 16px 12px;
        }

        @media (max-width: 768px) {
            .glass-card {
                padding: 30px 20px;
            }

            .container {
                margin-top: 30px;
            }
        }
    </style>
</head>

<body>
    <div class="bg-decor"></div>

    <div class="container">
        <a href="index.php" class="btn-outline-back">
            <i class="fas fa-arrow-left"></i> Kembali ke Portal
        </a>

        <div class="header-title">
            <h2>Kirim Pengaduan</h2>
            <p style="opacity: 0.8;">Sampaikan keluhan fasilitas sekolah untuk kenyamanan bersama</p>
        </div>

        <div class="glass-card">
            <div class="icon-box">
                <i class="fas fa-edit"></i>
            </div>

            <form action="" method="post">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Nomor Induk Siswa (NIS)</label>
                            <input type="text" name="nis" class="form-control-modern w-100" maxlength="5" minlength="5" pattern="[0-9]{5}"
                                oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,5)" placeholder="Contoh: 12345" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control-modern w-100" placeholder="Nama sesuai daftar kelas" required>
                        </div>
                    </div>
                    <div class="col-md-6 mt-2">
                        <div class="form-group">
                            <label>Pilih Kelas</label>
                            <select name="kelas" class="form-control-modern w-100" required>
                                <option value="" hidden>Tentukan Kelas...</option>
                                <option value="X PPLG 1">X PPLG 1</option>
                                <option value="XI PPLG 2">XI PPLG 2</option>
                                <option value="XII RPL 3">XII RPL 3</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6 mt-2">
                        <div class="form-group">
                            <label>Kategori Fasilitas</label>
                            <select name="id_kategori" class="form-control-modern w-100" required>
                                <option value="" hidden>Pilih kategori sarana...</option>
                                <?php while ($data = mysqli_fetch_assoc($kategori)): ?>
                                    <option value="<?= $data['id_kategori'] ?>"><?= $data['ket_kategori'] ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>

                    <div class="col-12 mt-2">
                        <div class="form-group">
                            <label>Lokasi Spesifik</label>
                            <input type="text" name="lokasi" class="form-control-modern w-100" placeholder="Misal: Lantai 2, Dekat Jendela, dsb." required>
                        </div>
                    </div>

                    <div class="col-12 mt-2">
                        <div class="form-group">
                            <label>Detail Kerusakan</label>
                            <textarea name="ket" class="form-control-modern w-100" rows="4" placeholder="Jelaskan kondisi kerusakan secara singkat..." required></textarea>
                        </div>
                    </div>
                </div>

                <button type="submit" name="tombol" class="btn-send">
                    <span>Kirim Laporan</span>
                    <i class="fas fa-paper-plane"></i>
                </button>
            </form>
        </div>

        <p class="text-center mt-5 text-dim small">
            &copy; 2026 <strong>Siswa Workspace</strong>. Semua data laporan bersifat rahasia.
        </p>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>

<?php
if (isset($_POST['tombol'])) {
    $nis = trim($_POST['nis']);
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $kelas = mysqli_real_escape_string($koneksi, $_POST['kelas']);
    $id_kategori = mysqli_real_escape_string($koneksi, $_POST['id_kategori']);
    $lokasi = mysqli_real_escape_string($koneksi, $_POST['lokasi']);
    $ket = mysqli_real_escape_string($koneksi, $_POST['ket']);

    if (!preg_match('/^[0-9]{5}$/', $nis)) {
        echo "<script>Swal.fire({title: 'Error', text: 'NIS wajib 5 digit angka!', icon: 'error', confirmButtonColor: '#2563eb'});</script>";
        exit;
    }

    $nis = mysqli_real_escape_string($koneksi, $nis);
    date_default_timezone_set('Asia/Jakarta');
    $tgl = date('Y-m-d H:i:s');

    // Simpan Siswa
    $cekSiswa = mysqli_query($koneksi, "SELECT * FROM siswa WHERE nis='$nis'");
    if (mysqli_num_rows($cekSiswa) == 0) {
        mysqli_query($koneksi, "INSERT INTO siswa(nis, nama, kelas) VALUES('$nis', '$nama', '$kelas')");
    } else {
        mysqli_query($koneksi, "UPDATE siswa SET nama='$nama', kelas='$kelas' WHERE nis='$nis'");
    }

    $queryAspirasi = "INSERT INTO input_aspirasi(nis, id_kategori, lokasi, ket, tgl_input) VALUES('$nis', '$id_kategori', '$lokasi', '$ket', '$tgl')";

    if (mysqli_query($koneksi, $queryAspirasi)) {
        $id_pelaporan = mysqli_insert_id($koneksi);
        $status_awal = "Menunggu";
        mysqli_query($koneksi, "INSERT INTO aspirasi(id_pelaporan, id_kategori, status) VALUES('$id_pelaporan', '$id_kategori', '$status_awal')");

        echo "
        <script>
            Swal.fire({
                title: 'Laporan Terkirim!',
                text: 'Data Anda telah masuk ke sistem antrean.',
                icon: 'success',
                confirmButtonColor: '#2563eb',
                confirmButtonText: 'Cek Status'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'data-pengaduan.php';
                }
            });
        </script>";
    } else {
        echo "<script>Swal.fire({title: 'Gagal', text: 'Terjadi masalah pada server.', icon: 'error', confirmButtonColor: '#2563eb'});</script>";
    }
}
?>