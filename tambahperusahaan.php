<?php
session_start();
include 'koneksi.php';

$db = new database();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email_perusahaan'] ?? '';
    $password = $_POST['password_perusahaan'] ?? '';
    $nama = $_POST['nama_perusahaan'] ?? '';
    $logo = $_FILES['logo_perusahaan'] ?? null;
    $deskripsi = $_POST['deskripsi_perusahaan'] ?? '';
    $provinsi = $_POST['provinsi_perusahaan'] ?? '';
    $kota = $_POST['kota_perusahaan'] ?? '';
    $alamat = $_POST['alamat_perusahaan'] ?? '';
    $nohp = $_POST['nohp_perusahaan'] ?? '';

    // Validasi input wajib
    if (empty($email) || empty($password) || empty($nama)) {
        echo "<script>
                alert('Email, Password, dan Nama Perusahaan wajib diisi!');
                window.history.back();
              </script>";
        exit();
    }

    // Panggil fungsi tambah_perusahaan
    $simpan = $db->tambah_perusahaan($email, $password, $nama, $logo, $deskripsi, $provinsi, $kota, $alamat, $nohp);

    if ($simpan) {
        echo "<script>
                alert('Data perusahaan berhasil ditambahkan!');
                window.location.href = 'datapernusahaan.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal menambah data perusahaan!');
                window.history.back();
              </script>";
    }
} else {
    echo "<script>
            alert('Akses tidak valid!');
            window.location.href = 'datapernusahaan.php';
          </script>";
}
?>