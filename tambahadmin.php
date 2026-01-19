<?php
session_start();
include 'koneksi.php';

$db = new database();

// Debug: Cek apakah data POST terkirim
// echo "<pre>";
// print_r($_POST);
// print_r($_FILES);
// echo "</pre>";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $nama = $_POST['nama_admin'] ?? '';
  $email = $_POST['email_admin'] ?? '';
  $pass = $_POST['password_admin'] ?? '';
  $foto = $_FILES['foto_admin'] ?? null;

  // Validasi input
  if (empty($nama) || empty($email) || empty($pass)) {
    echo "<script>
                alert('Semua field wajib diisi!');
                window.history.back();
              </script>";
    exit();
  }

  // Panggil fungsi tambah_admin
  $simpan = $db->tambah_admin($nama, $email, $pass, $foto);

  if ($simpan) {
    echo "<script>
                alert('Data admin berhasil ditambahkan!');
                window.location.href = 'dataadmin.php';
              </script>";
  } else {
    echo "<script>
                alert('Gagal menambah data admin!');
                window.history.back();
              </script>";
  }
} else {
  echo "<script>
            alert('Akses tidak valid!');
            window.location.href = 'dataadmin.php';
          </script>";
}
?>

<script>
  // Untuk form tambah admin (jika ada)
  document.getElementById('formTambahAdmin').addEventListener('submit', function (e) {
    e.preventDefault();

    // Validasi file
    const fileInput = document.getElementById('fileInput');
    const file = fileInput.files[0];

    if (file) {
      // Validasi ukuran file
      const maxSize = 2 * 1024 * 1024;
      if (file.size > maxSize) {
        showNotification('error', 'Ukuran foto terlalu besar! Maksimal 2MB.');
        return;
      }

      // Validasi tipe file
      const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
      if (!allowedTypes.includes(file.type)) {
        showNotification('error', 'Format file tidak didukung! Hanya JPG, PNG, atau GIF.');
        return;
      }
    }

    // Lanjutkan submit...
  });
</script>