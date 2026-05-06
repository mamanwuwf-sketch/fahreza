<?php

$koneksi = mysqli_connect("localhost", "root", "", "pengaduan_sarana");

if (!$koneksi) {
    die("Koneksi gagal : " . mysqli_connect_error());
}
