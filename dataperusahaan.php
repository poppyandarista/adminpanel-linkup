<?php
require_once 'session_check.php';
include 'koneksi.php';

$db = new database();
$data_perusahaan = $db->tampil_data_perusahaan();

// Tangani hapus
if (isset($_GET['action']) && $_GET['action'] == 'hapus' && isset($_GET['id'])) {
  $id = $_GET['id'];

  if (is_numeric($id)) {
    // Hapus dulu lowongan yang terkait dengan perusahaan ini
    $result = $db->hapus_perusahaan($id);
    if ($result) {
      $success = "Data perusahaan berhasil dihapus";
      // Refresh data
      $data_perusahaan = $db->tampil_data_perusahaan();
    } else {
      $error = "Gagal menghapus data perusahaan. Mungkin masih ada lowongan terkait.";
    }
  }
}

// Tangani edit
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'edit') {
  $id_perusahaan = $_POST['id_perusahaan'];
  $nama_perusahaan = $_POST['nama_perusahaan'];
  $email_perusahaan = $_POST['email_perusahaan'];
  $password_perusahaan = $_POST['password_perusahaan'] ?: null;
  $provinsi_perusahaan = $_POST['provinsi_perusahaan'];
  $kota_perusahaan = $_POST['kota_perusahaan'];
  $alamat_perusahaan = $_POST['alamat_perusahaan'];
  $nohp_perusahaan = $_POST['nohp_perusahaan'];
  $deskripsi_perusahaan = $_POST['deskripsi_perusahaan'];

  // Handle upload logo jika ada
  $logo_perusahaan = null;
  if (isset($_FILES['logo_perusahaan']) && $_FILES['logo_perusahaan']['name'] != "") {
    $logo = $_FILES['logo_perusahaan'];
    $nama_logo = time() . "_" . basename($logo['name']);
    $target_dir = "src/images/company/";

    if (!is_dir($target_dir)) {
      mkdir($target_dir, 0777, true);
    }

    $target_file = $target_dir . $nama_logo;

    if ($logo['size'] > 2000000) {
      $error = "Ukuran logo terlalu besar! Maksimal 2MB.";
    } elseif (!in_array($logo['type'], ['image/jpeg', 'image/png', 'image/gif'])) {
      $error = "Format logo tidak didukung! Gunakan JPG, PNG, atau GIF.";
    } elseif (move_uploaded_file($logo['tmp_name'], $target_file)) {
      $logo_perusahaan = $nama_logo;
    } else {
      $logo_perusahaan = null;
    }
  } else {
    $logo_perusahaan = $_POST['logo_lama'] ?? null;
  }

  // Siapkan data untuk update
  $data = [
    'nama_perusahaan' => $nama_perusahaan,
    'email_perusahaan' => $email_perusahaan,
    'password_perusahaan' => $password_perusahaan,
    'provinsi_perusahaan' => $provinsi_perusahaan,
    'kota_perusahaan' => $kota_perusahaan,
    'alamat_perusahaan' => $alamat_perusahaan,
    'nohp_perusahaan' => $nohp_perusahaan,
    'deskripsi_perusahaan' => $deskripsi_perusahaan,
    'logo_perusahaan' => $logo_perusahaan
  ];

  // Panggil fungsi update (perlu ditambahkan di class database)
  if ($db->update_perusahaan($id_perusahaan, $data)) {
    $success = "Data perusahaan berhasil diperbarui";
    $data_perusahaan = $db->tampil_data_perusahaan();
  } else {
    $error = "Gagal memperbarui data perusahaan";
  }
}

// Get perusahaan by ID untuk edit
function get_perusahaan_by_id($db, $id)
{
  $query = "SELECT * FROM perusahaan WHERE id_perusahaan = ?";
  $stmt = $db->koneksi->prepare($query);
  $stmt->bind_param("i", $id);
  $stmt->execute();
  $result = $stmt->get_result();
  return $result->fetch_assoc();
}
?>

<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport"
    content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0" />
  <meta http-equiv="X-UA-Compatible" content="ie=edge" />
  <title>Data Perusahaan | LinkUp</title>
  <link rel="icon" href="favicon.ico">
  <link href="style.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.datatables.net/2.0.8/css/dataTables.tailwindcss.css">
  <style>
    .page-overlay {
      position: fixed;
      inset: 0;
      background-color: rgba(75, 85, 99, 0.5) !important;
      z-index: 9998 !important;
      pointer-events: auto;
    }

    #main-wrapper header,
    #main-wrapper aside {
      z-index: 50 !important;
    }

    .modal-container {
      z-index: 10000 !important;
    }

    .modal-content {
      z-index: 10001 !important;
    }

    .force-overlay {
      z-index: 9999 !important;
    }

    /* Style untuk tabel perusahaan */
    #perusahaanTable tbody tr {
      height: 60px !important;
    }

    #perusahaanTable td {
      padding-top: 0.75rem !important;
      padding-bottom: 0.75rem !important;
      padding-left: 1rem !important;
      padding-right: 1rem !important;
    }

    #perusahaanTable th {
      padding-top: 0.75rem !important;
      padding-bottom: 0.75rem !important;
    }

    /* Modal konfirmasi hapus */
    #modalHapusPerusahaan {
      display: none;
    }

    #modalHapusPerusahaan:not(.hidden) {
      display: flex;
    }

    #modalEditPerusahaan {
      display: none;
    }

    #modalEditPerusahaan:not(.hidden) {
      display: flex;
    }

    .modal-content {
      max-height: 90vh;
      overflow-y: auto;
    }

    @media (max-width: 640px) {
      .modal-content {
        max-width: 95%;
        margin: 0 10px;
      }
    }

    /* Deskripsi singkat */
    .deskripsi-singkat {
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
      text-overflow: ellipsis;
      max-width: 200px;
    }

    /* Logo perusahaan di tabel - KOTAK */
    .perusahaan-logo-container {
      width: 40px;
      height: 40px;
      border-radius: 8px;
      overflow: hidden;
      display: flex;
      align-items: center;
      justify-content: center;
      background-color: #f3f4f6;
    }

    .dark .perusahaan-logo-container {
      background-color: #374151;
    }

    .perusahaan-logo {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .perusahaan-placeholder {
      font-size: 0.8rem;
      font-weight: 600;
      color: #6b7280;
    }

    .dark .perusahaan-placeholder {
      color: #9ca3af;
    }

    /* Tombol aksi */
    .action-btn {
      padding: 0.35rem 0.75rem;
      font-size: 0.75rem;
      border-radius: 5px;
    }

    /* Form styling */
    .form-group {
      margin-bottom: 0.75rem;
    }

    .form-label {
      display: block;
      margin-bottom: 0.25rem;
      font-size: 0.8rem;
      font-weight: 500;
      color: #374151;
    }

    .dark .form-label {
      color: #d1d5db;
    }

    .form-control {
      width: 100%;
      padding: 0.4rem 0.6rem;
      font-size: 0.8rem;
      border: 1px solid #d1d5db;
      border-radius: 0.375rem;
      background-color: white;
      transition: border-color 0.15s ease-in-out;
    }

    .dark .form-control {
      background-color: #374151;
      border-color: #4b5563;
      color: #f3f4f6;
    }

    .form-control:focus {
      outline: none;
      border-color: #3b82f6;
      box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }

    .form-textarea {
      min-height: 70px;
      resize: vertical;
      font-size: 0.8rem;
      padding: 0.4rem 0.6rem;
    }

    /* Logo preview di modal edit */
    .logo-preview-container {
      width: 100px;
      height: 100px;
      border-radius: 10px;
      overflow: hidden;
      margin-top: 5px;
      display: flex;
      align-items: center;
      justify-content: center;
      background-color: #f3f4f6;
      border: 1px solid #e5e7eb;
    }

    .dark .logo-preview-container {
      background-color: #374151;
      border-color: #4b5563;
    }

    .logo-preview {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    /* Modal edit yang lebih kecil */
    .compact-modal {
      max-width: 600px;
      width: 90%;
      max-height: 80vh;
    }

    /* Scrollbar untuk modal */
    .modal-scroll {
      max-height: calc(80vh - 100px);
      overflow-y: auto;
      padding-right: 8px;
    }

    .modal-scroll::-webkit-scrollbar {
      width: 6px;
    }

    .modal-scroll::-webkit-scrollbar-track {
      background: #f1f1f1;
      border-radius: 3px;
    }

    .dark .modal-scroll::-webkit-scrollbar-track {
      background: #374151;
    }

    .modal-scroll::-webkit-scrollbar-thumb {
      background: #c1c1c1;
      border-radius: 3px;
    }

    .dark .modal-scroll::-webkit-scrollbar-thumb {
      background: #4b5563;
    }

    /* ==================== TAMBAHAN UNTUK VALIDASI FILE ==================== */
    /* File error message */
    .file-error {
      font-size: 0.75rem;
      margin-top: 0.25rem;
      min-height: 1rem;
    }

    /* File name container */
    .file-name-container {
      margin-top: 0.5rem;
    }

    .file-name-box {
      display: flex;
      align-items: center;
      justify-content: space-between;
      background-color: #f8fafc;
      border: 1px solid #e2e8f0;
      border-radius: 0.375rem;
      padding: 0.5rem 0.75rem;
      margin-top: 0.25rem;
    }

    .dark .file-name-box {
      background-color: #1e293b;
      border-color: #334155;
    }

    .file-name-text {
      font-size: 0.75rem;
      color: #374151;
      overflow: hidden;
      text-overflow: ellipsis;
      white-space: nowrap;
      flex: 1;
    }

    .dark .file-name-text {
      color: #d1d5db;
    }

    .clear-file-btn {
      background: none;
      border: none;
      color: #ef4444;
      cursor: pointer;
      font-size: 1.25rem;
      padding: 0;
      margin-left: 0.5rem;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .clear-file-btn:hover {
      color: #dc2626;
    }

    /* Disabled button state */
    .btn-disabled {
      background-color: #9ca3af !important;
      cursor: not-allowed !important;
      opacity: 0.5 !important;
    }

    /* Success and error colors */
    .text-success {
      color: #10b981 !important;
    }

    .text-error {
      color: #ef4444 !important;
    }

    /* Notification styles */
    .notification {
      position: fixed;
      top: 20px;
      right: 20px;
      z-index: 99999;
      max-width: 350px;
    }

    .notification-content {
      padding: 1rem 1.5rem;
      border-radius: 0.5rem;
      margin-bottom: 0.5rem;
      box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
      animation: slideInRight 0.3s ease-out;
    }

    .notification-success {
      background-color: #10b981;
      color: white;
    }

    .notification-error {
      background-color: #ef4444;
      color: white;
    }

    @keyframes slideInRight {
      from {
        transform: translateX(100%);
        opacity: 0;
      }

      to {
        transform: translateX(0);
        opacity: 1;
      }
    }

    /* Loading spinner */
    .spinner {
      animation: spin 1s linear infinite;
    }

    @keyframes spin {
      from {
        transform: rotate(0deg);
      }

      to {
        transform: rotate(360deg);
      }
    }

    /* Tombol disabled state untuk perusahaan */
    .btn-disabled {
      background-color: #9ca3af !important;
      cursor: not-allowed !important;
      opacity: 0.5 !important;
    }

    /* Success and error colors */
    .text-success {
      color: #10b981 !important;
    }

    .text-error {
      color: #ef4444 !important;
    }

    /* ==================== PERBAIKAN DATATABLES v2 ==================== */
    .dt-length,
    .dt-search,
    .dt-info,
    .dt-paging {
      font-size: 0.75rem !important;
      /* text-xs */
    }

    .dt-length {
      margin-bottom: 0.75rem !important;
      /* mb-3 */
    }

    .dt-search {
      margin-bottom: 0.75rem !important;
      /* mb-3 */
    }

    .dt-info {
      margin-top: 0.75rem !important;
      /* mt-3 */
    }

    .dt-paging {
      margin-top: 0.75rem !important;
      /* mt-3 */
    }

    /* Input dan Select - TAMBAHKAN line-height dan vertical alignment */
    .dt-search input,
    .dt-length select {
      height: 1.75rem !important;
      /* h-7 */
      min-height: 1.75rem !important;
      line-height: 1rem !important;
      padding-top: 0.25rem !important;
      /* py-1 */
      padding-bottom: 0.25rem !important;
      padding-left: 0.5rem !important;
      /* px-2 */
      padding-right: 0.5rem !important;
      font-size: 0.75rem !important;
      /* text-xs */
      vertical-align: middle !important;
    }

    /* Label harus flex dan align items center */
    .dt-length label,
    .dt-search label {
      display: flex !important;
      align-items: center !important;
      gap: 0.5rem !important;
      /* gap-2 */
      font-size: 0.75rem !important;
      /* text-xs */
    }

    /* Pagination buttons */
    .dt-paging .dt-paging-button {
      min-height: 1.5rem !important;
      /* h-6 */
      height: 1.5rem !important;
      display: inline-flex !important;
      align-items: center !important;
      justify-content: center !important;
      vertical-align: middle !important;
    }

    /* Pastikan container flex */
    #perusahaanTable_wrapper .flex {
      display: flex !important;
      align-items: center !important;
    }

    /* FIX: Untuk select dropdown angka */
    .dt-length select option {
      font-size: 0.75rem !important;
      padding: 0.25rem !important;
    }

    /* PERBAIKAN KHUSUS: Untuk angka dalam dropdown */
    select.dt-input option {
      padding: 4px 8px !important;
      font-size: 12px !important;
    }

    /* ==================== TAMBAHAN UNTUK BUTTON TAMBAH ==================== */
    .btn-tambah-perusahaan {
      padding: 0.5rem 0.75rem !important;
      /* py-2 px-3 */
      font-size: 0.75rem !important;
      /* text-xs */
    }

    .btn-tambah-perusahaan svg {
      width: 16px !important;
      height: 16px !important;
    }
  </style>
</head>

<body
  x-data="{ page: 'dataPerusahaan', 'loaded': true, 'darkMode': false, 'stickyMenu': false, 'sidebarToggle': false, 'scrollTop': false, 'modalOpen': false }"
  x-init="
         darkMode = JSON.parse(localStorage.getItem('darkMode'));
         $watch('darkMode', value => localStorage.setItem('darkMode', JSON.stringify(value)))"
  :class="{'dark bg-gray-900': darkMode === true}">
  <!-- ===== Preloader Start ===== -->
  <div x-show="loaded"
    x-init="window.addEventListener('DOMContentLoaded', () => {setTimeout(() => loaded = false, 500)})"
    class="fixed left-0 top-0 z-999999 flex h-screen w-screen items-center justify-center bg-white dark:bg-black">
    <div class="h-16 w-16 animate-spin rounded-full border-4 border-solid border-brand-500 border-t-transparent">
    </div>
  </div>
  <!-- ===== Preloader End ===== -->

  <!-- Overlay untuk seluruh halaman -->
  <div id="pageOverlay" class="page-overlay force-overlay hidden" onclick="hideAllModals()"></div>

  <!-- ===== Page Wrapper Start ===== -->
  <div id="main-wrapper" class="flex h-screen overflow-hidden transition-all duration-300">
    <!-- ===== Sidebar Start ===== -->
    <?php include 'sidebar.php'; ?>
    <!-- ===== Sidebar End ===== -->

    <!-- ===== Content Area Start ===== -->
    <div class="relative flex flex-col flex-1 overflow-x-hidden overflow-y-auto">
      <!-- Small Device Overlay Start -->
      <div @click="sidebarToggle = false" :class="sidebarToggle ? 'block lg:hidden' : 'hidden'"
        class="fixed w-full h-screen z-9 bg-gray-900/50"></div>
      <!-- Small Device Overlay End -->

      <!-- ===== Header Start ===== -->
      <?php include("header.php") ?>
      <!-- ===== Header End ===== -->

      <!-- ===== Main Content Start ===== -->
      <main>
        <div class="mx-auto max-w-screen-2xl p-4 md:p-6 2xl:p-10">
          <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="text-title-md2 font-bold text-black dark:text-white">
              Data Perusahaan
            </h2>
            <nav>
              <ol class="flex items-center gap-2">
                <li><a class="font-medium" href="index.php">Home ></a></li>
                <li class="font-medium text-primary">Data Perusahaan</li>
              </ol>
            </nav>
          </div>

          <div class="rounded-sm border border-stroke bg-white shadow-default dark:border-strokedark dark:bg-boxdark">
            <div
              class="border-b border-stroke px-4 py-4 dark:border-strokedark sm:px-6 xl:px-7.5 flex justify-between items-center">
              <h3 class="font-medium text-black dark:text-white">Tabel Data Perusahaan</h3>
            </div>
            <div class="p-4 sm:p-6 xl:p-7.5">
              <table id="perusahaanTable" class="w-full table-auto border-collapse text-left">
                <thead>
                  <tr class="bg-gray-2 dark:bg-meta-4">
                    <th class="px-4 py-3 font-medium text-black dark:text-white">ID Perusahaan</th>
                    <th class="px-4 py-3 font-medium text-black dark:text-white">Perusahaan</th>
                    <th class="px-4 py-3 font-medium text-black dark:text-white">Email</th>
                    <th class="px-4 py-3 font-medium text-black dark:text-white">Lokasi</th>
                    <th class="px-4 py-3 font-medium text-black dark:text-white">Kontak</th>
                    <th class="px-4 py-3 font-medium text black dark:text-white">Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  if (!empty($data_perusahaan)) {
                    foreach ($data_perusahaan as $row) {
                      $format_id = "C" . sprintf("%04d", $row['id_perusahaan']);
                      $lokasi = trim($row['kota_perusahaan'] . ", " . $row['provinsi_perusahaan'], ", ");
                      $deskripsi_singkat = strlen($row['deskripsi_perusahaan']) > 100
                        ? substr($row['deskripsi_perusahaan'], 0, 100) . "..."
                        : $row['deskripsi_perusahaan'];
                      ?>
                      <tr class="border-b border-[#eee] dark:border-strokedark">
                        <td class="px-4 py-3">
                          <p class="text-black dark:text-white font-medium"><?php echo $format_id; ?></p>
                        </td>

                        <td class="px-4 py-3">
                          <div class="flex items-center gap-2">
                            <!-- Logo menjadi KOTAK -->
                            <div class="perusahaan-logo-container">
                              <?php if (!empty($row['logo_perusahaan'])): ?>
                                <img src="src/images/company/<?php echo $row['logo_perusahaan']; ?>" alt="Logo"
                                  class="perusahaan-logo" />
                              <?php else: ?>
                                <span class="perusahaan-placeholder">
                                  <?php echo substr($row['nama_perusahaan'], 0, 2); ?>
                                </span>
                              <?php endif; ?>
                            </div>
                            <div>
                              <h5 class="font-medium text-black dark:text-white text-sm">
                                <?php echo htmlspecialchars($row['nama_perusahaan']); ?>
                              </h5>
                              <p class="text-xs text-gray-500 deskripsi-singkat"
                                title="<?php echo htmlspecialchars($row['deskripsi_perusahaan']); ?>">
                                <?php echo htmlspecialchars($deskripsi_singkat); ?>
                              </p>
                            </div>
                          </div>
                        </td>

                        <td class="px-4 py-3">
                          <p class="text-sm text-black dark:text-white">
                            <?php echo $row['email_perusahaan']; ?>
                          </p>
                        </td>

                        <td class="px-4 py-3">
                          <p class="text-sm text-black dark:text-white">
                            <?php echo htmlspecialchars($lokasi); ?>
                          </p>
                          <p class="text-xs text-gray-500">
                            <?php echo htmlspecialchars($row['alamat_perusahaan']); ?>
                          </p>
                        </td>

                        <td class="px-4 py-3">
                          <p class="text-sm text-black dark:text-white">
                            <?php echo $row['nohp_perusahaan'] ?: '-'; ?>
                          </p>
                        </td>

                        <td class="px-4 py-3">
                          <div class="flex gap-2">
                            <!-- Ganti tombol edit yang lama dengan ini -->
                            <div class="flex gap-2">
                              <button onclick="showEditForm(<?php echo $row['id_perusahaan']; ?>)"
                                style="background-color: #2563eb;"
                                class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-medium text-white transition rounded-lg hover:opacity-80">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 20 20"
                                  fill="currentColor">
                                  <path
                                    d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                                </svg>
                                Edit
                              </button>

                              <button
                                onclick="showDeleteConfirmation(<?php echo $row['id_perusahaan']; ?>, '<?php echo addslashes($row['nama_perusahaan']); ?>')"
                                style="background-color: #dc2626;"
                                class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-medium text-white transition rounded-lg hover:opacity-80">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 20 20"
                                  fill="currentColor">
                                  <path fill-rule="evenodd"
                                    d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z"
                                    clip-rule="evenodd" />
                                </svg>
                                Hapus
                              </button>
                            </div>
                          </div>
                        </td>
                      </tr>
                      <?php
                    }
                  } else {
                    echo "<tr><td colspan='6' class='text-center py-4'>Tidak ada data perusahaan</td></tr>";
                  }
                  ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </main>
      <!-- ===== Main Content End ===== -->
    </div>
    <!-- ===== Content Area End ===== -->
  </div>

  <!-- Modal Edit Perusahaan -->
  <div id="modalEditPerusahaan"
    class="modal-container fixed inset-0 hidden items-center justify-center transition-all duration-300 z-9999">
    <div class="absolute inset-0 bg-black/20" onclick="hideAllModals()"></div>
    <div
      class="modal-content bg-white dark:bg-boxdark compact-modal mx-4 rounded-xl shadow-xl relative flex flex-col overflow-hidden">
      <div class="sticky top-0 z-10 bg-white dark:bg-boxdark border-b border-stroke dark:border-strokedark px-4 py-3">
        <div class="flex items-center justify-between">
          <div>
            <h5 class="text-base font-bold text-black dark:text-white">Edit Perusahaan</h5>
            <p class="text-xs text-gray-500">Edit data perusahaan</p>
          </div>
          <button onclick="hideAllModals()" class="text-gray-400 hover:text-red-500 transition-colors p-1">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path d="M18 6L6 18M6 6l12 12" />
            </svg>
          </button>
        </div>
      </div>
      <div class="p-4 modal-scroll">
        <form action="" method="POST" enctype="multipart/form-data" class="space-y-3" id="editFormPerusahaan">
          <input type="hidden" name="action" value="edit">
          <input type="hidden" name="id_perusahaan" id="edit_id_perusahaan">
          <input type="hidden" name="logo_lama" id="edit_logo_lama">

          <div class="grid grid-cols-2 gap-3">
            <div class="form-group">
              <label class="form-label">Nama Perusahaan *</label>
              <input type="text" name="nama_perusahaan" id="edit_nama_perusahaan" required class="form-control">
            </div>

            <div class="form-group">
              <label class="form-label">Email *</label>
              <input type="email" name="email_perusahaan" id="edit_email_perusahaan" required class="form-control">
            </div>
          </div>

          <div class="form-group">
            <label class="form-label">Password (Kosongkan jika tidak diubah)</label>
            <input type="password" name="password_perusahaan" id="edit_password_perusahaan" class="form-control">
          </div>

          <div class="grid grid-cols-2 gap-3">
            <div class="form-group">
              <label class="form-label">Provinsi</label>
              <input type="text" name="provinsi_perusahaan" id="edit_provinsi_perusahaan" class="form-control">
            </div>

            <div class="form-group">
              <label class="form-label">Kota</label>
              <input type="text" name="kota_perusahaan" id="edit_kota_perusahaan" class="form-control">
            </div>
          </div>

          <div class="form-group">
            <label class="form-label">Alamat</label>
            <textarea name="alamat_perusahaan" id="edit_alamat_perusahaan" rows="2"
              class="form-control form-textarea"></textarea>
          </div>

          <div class="form-group">
            <label class="form-label">No. HP</label>
            <input type="text" name="nohp_perusahaan" id="edit_nohp_perusahaan" class="form-control">
          </div>

          <div class="form-group">
            <label class="form-label">Logo Perusahaan</label>
            <div id="currentLogo" class="mb-1">
              <!-- Preview logo akan ditampilkan di sini -->
            </div>

            <div id="filePreviewContainer" class="hidden mb-2">
              <div class="file-name-box">
                <span id="fileNameText" class="file-name-text"></span>
                <button type="button" onclick="clearFileInputPerusahaan()" class="clear-file-btn">×</button>
              </div>
            </div>

            <div class="flex items-center gap-2">
              <label for="fileInputEditPerusahaan"
                class="cursor-pointer bg-gray-100 hover:bg-gray-200 dark:bg-meta-4 px-3 py-2 rounded border border-dashed border-primary text-xs font-medium transition flex-1 text-center">
                <span>Ganti Logo...</span>
              </label>
              <input type="file" name="logo_perusahaan" id="fileInputEditPerusahaan" class="hidden" accept="image/*">
            </div>

            <!-- Error message untuk file -->
            <div id="fileErrorPerusahaan" class="file-error"></div>

            <p class="text-xs text-gray-500">Format: JPG, PNG. Maks: 2MB</p>
          </div>

          <div class="form-group">
            <label class="form-label">Deskripsi Perusahaan</label>
            <textarea name="deskripsi_perusahaan" id="edit_deskripsi_perusahaan" rows="3"
              class="form-control form-textarea"></textarea>
          </div>

          <div class="flex justify-end gap-2 pt-3">
            <button type="button" onclick="hideAllModals()"
              class="px-3 py-1.5 text-xs font-medium text-gray-600 bg-gray-100 rounded hover:bg-gray-200 dark:bg-meta-4 dark:text-gray-300">Batal</button>
            <button type="submit" id="submitEditPerusahaanBtn"
              class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium text-white transition rounded bg-brand-500 hover:bg-brand-600">
              <svg class="fill-current" width="12" height="12" viewBox="0 0 20 20" fill="none"
                xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" clip-rule="evenodd"
                  d="M16.7071 5.29289C17.0976 5.68342 17.0976 6.31658 16.7071 6.70711L8.70711 14.7071C8.31658 15.0976 7.68342 15.0976 7.29289 14.7071L3.29289 10.7071C2.90237 10.3166 2.90237 9.68342 3.29289 9.29289C3.68342 8.90237 4.31658 8.90237 4.70711 9.29289L8 12.5858L15.2929 5.29289C15.6834 4.90237 16.3166 4.90237 16.7071 5.29289Z"
                  fill="white" />
              </svg>
              Update Perusahaan
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Modal Konfirmasi Hapus -->
  <div id="modalHapusPerusahaan"
    class="fixed inset-0 hidden items-center justify-center transition-all duration-300 z-9999">
    <div class="absolute inset-0 bg-black/20" onclick="hideAllModals()"></div>
    <div
      class="relative bg-white dark:bg-boxdark w-full max-w-xs mx-4 rounded-xl shadow-xl flex flex-col overflow-hidden">
      <button onclick="hideAllModals()"
        class="absolute top-3 right-3 text-gray-400 hover:text-red-500 transition-colors z-10 p-1">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path d="M18 6L6 18M6 6l12 12" />
        </svg>
      </button>
      <div class="p-4">
        <div class="mx-auto w-10 h-10 mb-2 rounded-full bg-red-100 flex items-center justify-center">
          <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.994-.833-2.764 0L4.406 16.5c-.77.833.192 2.5 1.732 2.5z" />
          </svg>
        </div>
        <div class="text-center mb-3">
          <h5 class="text-base font-bold text-black dark:text-white mb-1">Konfirmasi Hapus</h5>
          <p class="text-sm text-gray-600 dark:text-gray-400" id="hapusMessagePerusahaan">
            Apakah Anda yakin ingin menghapus data ini?
          </p>
        </div>
        <div class="flex justify-center gap-2">
          <button type="button" onclick="hideAllModals()"
            class="px-3 py-1.5 text-xs font-medium text-gray-700 bg-gray-100 rounded hover:bg-gray-200 transition-colors">
            Batal
          </button>
          <button type="button" id="confirmDeleteBtnPerusahaan" style="background-color: #dc2626;"
            class="inline-flex items-center gap-2 px-4 py-3 text-sm font-medium text-white transition rounded-lg hover:bg-red-700 shadow-theme-xs">
            Ya, Hapus
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Notification container -->
  <div id="notificationContainer" class="notification"></div>

  <!-- ===== Page Wrapper End ===== -->
  <script defer src="bundle.js"></script>
  <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
  <script src="https://cdn.datatables.net/2.0.8/js/dataTables.js"></script>
  <script src="https://cdn.datatables.net/2.0.8/js/dataTables.tailwindcss.js"></script>

  <script>
    $(document).ready(function () {
      $('#perusahaanTable').DataTable({
        "dom": '<"flex flex-wrap items-center justify-between gap-3 mb-3"lf>rt<"flex flex-wrap items-center justify-between gap-3 mt-3"ip>',
        "language": {
          "search": "",
          "searchPlaceholder": "Cari perusahaan...",
          "lengthMenu": "Tampilkan _MENU_ data",
          "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
          "paginate": {
            "previous": "‹",
            "next": "›"
          }
        },
        "pageLength": 5,
        "responsive": true,
        "order": [[0, "desc"]],
        "initComplete": function () {
          $('.dt-length').addClass('text-xs');
          $('.dt-info').addClass('text-xs mt-3');
          $('.dt-paging').addClass('text-xs mt-3');

          // PASTIKAN INI SAMA DENGAN dataadmin.php
          $('.dt-search input').addClass('rounded-lg border border-stroke bg-transparent py-1 px-2 outline-none focus:border-primary dark:border-strokedark dark:bg-meta-4 text-xs h-7');
          $('.dt-length select').addClass('rounded-lg border border-stroke bg-transparent py-1 px-2 outline-none dark:border-strokedark dark:bg-meta-4 text-xs h-7');

          $('.dt-paging .dt-paging-button').addClass('rounded-md border border-stroke bg-transparent px-1.5 py-0.5 text-[0.6875rem] h-6 min-w-6 mx-0.5 dark:border-strokedark dark:bg-meta-4');
          $('.dt-paging .dt-paging-button.current').addClass('bg-blue-500 text-white border-blue-500');

          $('.dt-paging .dt-paging-button:not(.current)').hover(
            function () {
              $(this).addClass('bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-200');
            },
            function () {
              $(this).removeClass('bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-200');
            }
          );

          $('.dt-paging.paging_simple_numbers').addClass('flex items-center gap-1');
          $('.dt-info').css('margin-right', '1rem');
        }
      });
    });

    // Variabel global untuk validasi
    let isFileValid = true;
    let currentPerusahaanId = null;

    function toggleModal(modalId) {
      const modal = document.getElementById(modalId);
      const overlay = document.getElementById('pageOverlay');

      if (modal.style.display === 'none' || modal.classList.contains('hidden')) {
        // Buka modal
        modal.style.display = 'flex';
        modal.classList.remove('hidden');
        modal.classList.add('flex');

        if (overlay) {
          overlay.classList.remove('hidden');
          overlay.classList.add('block');
        }

        document.body.style.overflow = 'hidden';
      } else {
        // Tutup modal
        modal.style.display = 'none';
        modal.classList.add('hidden');
        modal.classList.remove('flex');

        if (overlay) {
          overlay.classList.add('hidden');
          overlay.classList.remove('block');
        }

        document.body.style.overflow = 'auto';
      }
    }

    function hideAllModals() {
      const modals = ['modalEditPerusahaan', 'modalHapusPerusahaan'];
      modals.forEach(modalId => {
        const modal = document.getElementById(modalId);
        if (modal) {
          modal.style.display = 'none';
          modal.classList.add('hidden');
          modal.classList.remove('flex');
        }
      });

      const overlay = document.getElementById('pageOverlay');
      if (overlay) {
        overlay.classList.add('hidden');
        overlay.classList.remove('block');
      }

      document.body.style.overflow = 'auto';
    }

    // Fungsi untuk validasi file input
    function validateFileInputPerusahaan() {
      const input = document.getElementById('fileInputEditPerusahaan');
      const file = input.files[0];
      const errorElement = document.getElementById('fileErrorPerusahaan');
      const fileNameElement = document.getElementById('fileNameText');
      const filePreviewContainer = document.getElementById('filePreviewContainer');
      const submitBtn = document.getElementById('submitEditPerusahaanBtn');

      // Reset error message
      errorElement.innerHTML = '';
      isFileValid = true;

      if (file) {
        // Validasi ukuran file (max 2MB)
        const maxSize = 2 * 1024 * 1024; // 2MB in bytes
        if (file.size > maxSize) {
          errorElement.innerHTML = '<span class="text-error">❌ Ukuran file terlalu besar (maks 2MB)</span>';
          isFileValid = false;
          input.value = '';
          filePreviewContainer.classList.add('hidden');
          updateSubmitButtonStatePerusahaan();
          return;
        }

        // Validasi tipe file
        const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        const allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];

        // Validasi MIME type
        if (!allowedTypes.includes(file.type)) {
          errorElement.innerHTML = '<span class="text-error">❌ Format tidak didukung (hanya JPG, PNG, GIF)</span>';
          isFileValid = false;
          input.value = '';
          filePreviewContainer.classList.add('hidden');
          updateSubmitButtonStatePerusahaan();
          return;
        }

        // Validasi ekstensi file
        const fileName = file.name;
        const fileExt = fileName.split('.').pop().toLowerCase();

        if (!allowedExtensions.includes(fileExt)) {
          errorElement.innerHTML = '<span class="text-error">❌ Ekstensi file tidak valid</span>';
          isFileValid = false;
          input.value = '';
          filePreviewContainer.classList.add('hidden');
          updateSubmitButtonStatePerusahaan();
          return;
        }

        // File valid, tampilkan preview dan nama file
        const reader = new FileReader();
        reader.onload = function (e) {
          // Update preview di currentLogo
          const currentLogo = document.getElementById('currentLogo');
          currentLogo.innerHTML = `
                <div class="logo-preview-container">
                    <img src="${e.target.result}" alt="Logo Preview" class="logo-preview">
                </div>
            `;
        };
        reader.readAsDataURL(file);

        // Tampilkan nama file
        fileNameElement.textContent = fileName;
        filePreviewContainer.classList.remove('hidden');

        errorElement.innerHTML = '<span class="text-success">✓ File valid</span>';
      } else {
        filePreviewContainer.classList.add('hidden');
      }

      // Update status tombol submit
      updateSubmitButtonStatePerusahaan();
    }

    // Fungsi untuk mengubah state tombol submit di perusahaan
    function updateSubmitButtonStatePerusahaan() {
      const submitBtn = document.getElementById('submitEditPerusahaanBtn');

      if (!submitBtn) return;

      // Validasi form lainnya
      const nama = document.getElementById('edit_nama_perusahaan').value.trim();
      const email = document.getElementById('edit_email_perusahaan').value.trim();

      const isFormValid = nama !== '' && email !== '' && isFileValid;

      if (isFormValid) {
        // Aktifkan tombol
        submitBtn.disabled = false;
        submitBtn.classList.remove('btn-disabled');
        submitBtn.classList.add('bg-brand-500', 'hover:bg-brand-600', 'cursor-pointer');
      } else {
        // Nonaktifkan tombol
        submitBtn.disabled = true;
        submitBtn.classList.remove('bg-brand-500', 'hover:bg-brand-600', 'cursor-pointer');
        submitBtn.classList.add('btn-disabled');
      }
    }

    // Fungsi untuk menghapus file input di perusahaan
    function clearFileInputPerusahaan() {
      const input = document.getElementById('fileInputEditPerusahaan');
      const filePreviewContainer = document.getElementById('filePreviewContainer');
      const errorElement = document.getElementById('fileErrorPerusahaan');
      const fileNameText = document.getElementById('fileNameText');

      input.value = '';
      filePreviewContainer.classList.add('hidden');
      errorElement.innerHTML = '';
      fileNameText.textContent = '';
      isFileValid = true;

      // Reset ke logo sebelumnya
      const logoLama = document.getElementById('edit_logo_lama').value;
      const currentLogo = document.getElementById('currentLogo');
      if (logoLama) {
        currentLogo.innerHTML = `
            <div class="logo-preview-container">
                <img src="src/images/company/${logoLama}" alt="Logo" class="logo-preview">
            </div>
        `;
      } else {
        currentLogo.innerHTML = `
            <div class="logo-preview-container flex items-center justify-center">
                <span class="text-xs text-gray-500">Tidak ada logo</span>
            </div>
        `;
      }

      updateSubmitButtonStatePerusahaan();
    }

    // Fungsi untuk validasi file
    function validateFileInput() {
      const input = document.getElementById('fileInputEditPerusahaan');
      const file = input.files[0];
      const errorElement = document.getElementById('fileErrorPerusahaan');
      const fileNameElement = document.getElementById('fileNameText');
      const filePreviewContainer = document.getElementById('filePreviewContainer');

      // Reset error message
      errorElement.innerHTML = '';
      isFileValid = true;

      if (file) {
        // Validasi ukuran file (max 2MB)
        const maxSize = 2 * 1024 * 1024;
        if (file.size > maxSize) {
          errorElement.innerHTML = '<span class="text-error">❌ Ukuran file terlalu besar (maks 2MB)</span>';
          isFileValid = false;
          input.value = '';
          filePreviewContainer.classList.add('hidden');
          updateSubmitButtonState();
          return;
        }
        // Validasi tipe file
        const allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        if (!allowedTypes.includes(file.type)) {
          errorElement.innerHTML = '<span class="text-error">❌ Format tidak didukung (hanya JPG, PNG, GIF)</span>';
          isFileValid = false;
          input.value = '';
          filePreviewContainer.classList.add('hidden');
          updateSubmitButtonState();
          return;
        }
        // Validasi ekstensi file
        const fileName = file.name;
        const fileExt = fileName.split('.').pop().toLowerCase();
        const allowedExt = ['jpg', 'jpeg', 'png', 'gif'];

        if (!allowedExt.includes(fileExt)) {
          errorElement.innerHTML = '<span class="text-error">❌ Ekstensi file tidak valid</span>';
          isFileValid = false;
          input.value = '';
          filePreviewContainer.classList.add('hidden');
          updateSubmitButtonState();
          return;
        }

        // File valid, tampilkan preview dan nama file
        const reader = new FileReader();
        reader.onload = function (e) {
          // Update preview di currentLogo
          const currentLogo = document.getElementById('currentLogo');
          currentLogo.innerHTML = `
            <div class="logo-preview-container">
              <img src="${e.target.result}" alt="Logo Preview" class="logo-preview">
            </div>
          `;
        };
        reader.readAsDataURL(file);

        // Tampilkan nama file
        fileNameElement.textContent = fileName;
        filePreviewContainer.classList.remove('hidden');

        errorElement.innerHTML = '<span class="text-success">✓ File valid</span>';
      } else {
        filePreviewContainer.classList.add('hidden');
      }

      // Update status tombol submit
      updateSubmitButtonState();
    }

    // Fungsi untuk menghapus file input
    function clearFileInput() {
      const input = document.getElementById('fileInputEditPerusahaan');
      const filePreviewContainer = document.getElementById('filePreviewContainer');
      const errorElement = document.getElementById('fileErrorPerusahaan');

      input.value = '';
      filePreviewContainer.classList.add('hidden');
      errorElement.innerHTML = '';
      isFileValid = true;

      // Reset ke logo sebelumnya dengan fetch yang benar
      if (currentPerusahaanId) {
        // Reset ke logo lama yang sudah ada di hidden input
        const logoLama = document.getElementById('edit_logo_lama').value;
        const currentLogo = document.getElementById('currentLogo');
        if (logoLama) {
          currentLogo.innerHTML = `
            <div class="logo-preview-container">
              <img src="src/images/company/${logoLama}" alt="Logo" class="logo-preview">
            </div>
          `;
        } else {
          currentLogo.innerHTML = `
            <div class="logo-preview-container flex items-center justify-center">
              <span class="text-xs text-gray-500">Tidak ada logo</span>
            </div>
          `;
        }
      }

      updateSubmitButtonState();
    }

    // Fungsi untuk mengubah state tombol submit
    function updateSubmitButtonState() {
      const submitBtn = document.getElementById('submitEditPerusahaanBtn');

      if (!submitBtn) return;

      // Validasi form lainnya
      const nama = document.getElementById('edit_nama_perusahaan').value.trim();
      const email = document.getElementById('edit_email_perusahaan').value.trim();

      const isFormValid = nama !== '' && email !== '' && isFileValid;

      if (isFormValid) {
        // Aktifkan tombol
        submitBtn.disabled = false;
        submitBtn.classList.remove('btn-disabled');
        submitBtn.classList.add('bg-brand-500', 'hover:bg-brand-600', 'cursor-pointer');
      } else {
        // Nonaktifkan tombol
        submitBtn.disabled = true;
        submitBtn.classList.remove('bg-brand-500', 'hover:bg-brand-600', 'cursor-pointer');
        submitBtn.classList.add('btn-disabled');
      }
    }

    // Fungsi untuk menampilkan notifikasi
    function showNotification(type, message) {
      const notificationContainer = document.getElementById('notificationContainer');

      const notification = document.createElement('div');
      notification.className = `notification-content notification-${type}`;
      notification.innerHTML = `
        <div class="flex items-center gap-2">
          <span class="text-lg">${type === 'success' ? '✓' : '❌'}</span>
          <span>${message}</span>
        </div>
      `;

      notificationContainer.appendChild(notification);

      // Hapus notifikasi setelah 5 detik
      setTimeout(() => {
        notification.remove();
      }, 5000);
    }

    async function showEditForm(id) {
      try {
        currentPerusahaanId = id;

        // Fetch data perusahaan via AJAX
        const response = await fetch(`get_perusahaan.php?id=${id}`);
        const data = await response.json();

        if (data.success) {
          const perusahaan = data.data;

          // Isi form dengan data
          document.getElementById('edit_id_perusahaan').value = perusahaan.id_perusahaan;
          document.getElementById('edit_nama_perusahaan').value = perusahaan.nama_perusahaan;
          document.getElementById('edit_email_perusahaan').value = perusahaan.email_perusahaan;
          document.getElementById('edit_provinsi_perusahaan').value = perusahaan.provinsi_perusahaan || '';
          document.getElementById('edit_kota_perusahaan').value = perusahaan.kota_perusahaan || '';
          document.getElementById('edit_alamat_perusahaan').value = perusahaan.alamat_perusahaan || '';
          document.getElementById('edit_nohp_perusahaan').value = perusahaan.nohp_perusahaan || '';
          document.getElementById('edit_deskripsi_perusahaan').value = perusahaan.deskripsi_perusahaan || '';

          // Handle logo
          const currentLogo = document.getElementById('currentLogo');
          if (perusahaan.logo_perusahaan) {
            document.getElementById('edit_logo_lama').value = perusahaan.logo_perusahaan;
            currentLogo.innerHTML = `
              <div class="logo-preview-container">
                <img src="src/images/company/${perusahaan.logo_perusahaan}" alt="Logo" class="logo-preview">
              </div>
            `;
          } else {
            document.getElementById('edit_logo_lama').value = '';
            currentLogo.innerHTML = `
              <div class="logo-preview-container flex items-center justify-center">
                <span class="text-xs text-gray-500">Tidak ada logo</span>
              </div>
            `;
          }

          // Reset file input dan validasi
          const fileInput = document.getElementById('fileInputEditPerusahaan');
          fileInput.value = '';
          document.getElementById('filePreviewContainer').classList.add('hidden');
          document.getElementById('fileErrorPerusahaan').innerHTML = '';
          isFileValid = true;
          updateSubmitButtonState();

          toggleModal('modalEditPerusahaan');
        } else {
          showNotification('error', 'Gagal memuat data perusahaan');
        }
      } catch (error) {
        console.error('Error:', error);
        showNotification('error', 'Terjadi kesalahan saat memuat data');
      }
    }

    function showDeleteConfirmation(id, nama) {
      const message = document.getElementById('hapusMessagePerusahaan');
      message.textContent = `Apakah Anda yakin ingin menghapus perusahaan "${nama}"? (Semua lowongan terkait juga akan dihapus)`;

      // Set event listener untuk tombol hapus
      const deleteBtn = document.getElementById('confirmDeleteBtnPerusahaan');
      deleteBtn.onclick = function () {
        window.location.href = `dataperusahaan.php?action=hapus&id=${id}`;
      };

      toggleModal('modalHapusPerusahaan');
    }

    // Event listeners untuk validasi real-time
    document.addEventListener('DOMContentLoaded', function () {
      // Setup event listeners untuk perusahaan
      const fileInput = document.getElementById('fileInputEditPerusahaan');
      if (fileInput) {
        fileInput.addEventListener('change', validateFileInputPerusahaan);
      }

      // Event listener untuk tombol clear file perusahaan
      const clearFileBtn = document.getElementById('clearFileBtn');
      if (clearFileBtn) {
        clearFileBtn.addEventListener('click', clearFileInputPerusahaan);
      }

      // Event listeners untuk validasi real-time form perusahaan
      const namaInput = document.getElementById('edit_nama_perusahaan');
      const emailInput = document.getElementById('edit_email_perusahaan');

      if (namaInput) {
        namaInput.addEventListener('input', updateSubmitButtonStatePerusahaan);
      }

      if (emailInput) {
        emailInput.addEventListener('input', updateSubmitButtonStatePerusahaan);
      }

      // Handle submit form perusahaan
      const form = document.getElementById('editFormPerusahaan');
      if (form) {
        form.addEventListener('submit', function (e) {
          // Validasi akhir sebelum submit
          const fileInput = document.getElementById('fileInputEditPerusahaan');
          const file = fileInput.files[0];

          if (file) {
            // Validasi ulang ukuran file
            const maxSize = 2 * 1024 * 1024;
            if (file.size > maxSize) {
              e.preventDefault();
              showNotification('error', 'Ukuran logo terlalu besar! Maksimal 2MB.');
              return false;
            }

            // Validasi ulang tipe file
            const allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
            if (!allowedTypes.includes(file.type)) {
              e.preventDefault();
              showNotification('error', 'Format logo tidak didukung! Gunakan JPG, PNG, atau GIF.');
              return false;
            }
          }

          // Validasi form lainnya
          const nama = document.getElementById('edit_nama_perusahaan').value.trim();
          const email = document.getElementById('edit_email_perusahaan').value.trim();

          if (!nama || !email) {
            e.preventDefault();
            showNotification('error', 'Nama dan Email harus diisi.');
            return false;
          }

          // Validasi email format
          const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
          if (!emailRegex.test(email)) {
            e.preventDefault();
            showNotification('error', 'Format email tidak valid.');
            return false;
          }

          // Tampilkan loading
          const submitBtn = document.getElementById('submitEditPerusahaanBtn');
          const originalText = submitBtn.innerHTML;
          submitBtn.innerHTML = '<svg class="spinner h-4 w-4 mr-2 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Memproses...';
          submitBtn.disabled = true;

          // Form akan dikirim secara normal ke server
          // Server-side validation akan menangani sisanya
        });
      }

      // Inisialisasi status tombol submit perusahaan
      updateSubmitButtonStatePerusahaan();
    });

  </script>
</body>

</html>