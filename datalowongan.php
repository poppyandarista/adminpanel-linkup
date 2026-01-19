<?php
require_once 'session_check.php';
include 'koneksi.php';

$db = new database();
$data_lowongan = $db->tampil_data_lowongan();
$data_perusahaan = $db->tampil_data_perusahaan();

// Tangani hapus
if (isset($_GET['action']) && $_GET['action'] == 'hapus' && isset($_GET['id'])) {
  $id = $_GET['id'];

  if (is_numeric($id)) {
    if ($db->hapus_lowongan($id)) {
      $data_lowongan = $db->tampil_data_lowongan();
    }
  }
}

// Tangani edit
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'edit') {
  $id_lowongan = $_POST['id_lowongan'];
  $id_perusahaan = $_POST['id_perusahaan'];
  $judul_lowongan = $_POST['judul_lowongan'];
  $kategori_lowongan = $_POST['kategori_lowongan'];
  $waktukerja = $_POST['waktukerja'];
  $provinsi_lowongan = $_POST['provinsi_lowongan'];
  $kota_lowongan = $_POST['kota_lowongan'];
  $lokasi_lowongan = $_POST['lokasi_lowongan'];
  $gaji_lowongan = $_POST['gaji_lowongan'] ? floatval($_POST['gaji_lowongan']) : null;
  $kualifikasi = $_POST['kualifikasi'];
  $deskripsi_lowongan = $_POST['deskripsi_lowongan'];
  $pertanyaan = $_POST['pertanyaan'];
  $tanggal_tutup = $_POST['tanggal_tutup'];
  $status = $_POST['status'];

  // Handle upload gambar jika ada
  $gambar = null;
  if (isset($_FILES['gambar']) && $_FILES['gambar']['name'] != "") {
    $gambar = $_FILES['gambar'];
    $nama_gambar = time() . "_" . basename($gambar['name']);
    $target_dir = "src/images/jobs/";

    if (!is_dir($target_dir)) {
      mkdir($target_dir, 0777, true);
    }

    $target_file = $target_dir . $nama_gambar;

    if ($gambar['size'] > 2000000) {
      $error = "Ukuran gambar terlalu besar! Maksimal 2MB.";
    } elseif (!in_array($gambar['type'], ['image/jpeg', 'image/png', 'image/gif'])) {
      $error = "Format gambar tidak didukung! Gunakan JPG, PNG, atau GIF.";
    } elseif (move_uploaded_file($gambar['tmp_name'], $target_file)) {
      $gambar = $nama_gambar;
    } else {
      $gambar = null;
    }
  } else {
    $gambar = $_POST['gambar_lama'] ?? null;
  }

  // Siapkan data untuk update
  $data = [
    'id_perusahaan' => $id_perusahaan,
    'judul_lowongan' => $judul_lowongan,
    'kategori_lowongan' => $kategori_lowongan,
    'waktukerja' => $waktukerja,
    'provinsi_lowongan' => $provinsi_lowongan,
    'kota_lowongan' => $kota_lowongan,
    'lokasi_lowongan' => $lokasi_lowongan,
    'gaji_lowongan' => $gaji_lowongan,
    'kualifikasi' => $kualifikasi,
    'deskripsi_lowongan' => $deskripsi_lowongan,
    'pertanyaan' => $pertanyaan,
    'tanggal_tutup' => $tanggal_tutup,
    'status' => $status,
    'gambar' => $gambar
  ];

  // Panggil fungsi update (perlu ditambahkan di class database)
  if ($db->update_lowongan($id_lowongan, $data)) {
    $data_lowongan = $db->tampil_data_lowongan();
  }
}

// Get lowongan by ID untuk edit
function get_lowongan_by_id($db, $id)
{
  $query = "SELECT * FROM lowongan WHERE id_lowongan = ?";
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
  <title>Data Lowongan | LinkUp</title>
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

    /* Style untuk tabel lowongan */
    #lowonganTable tbody tr {
      height: 60px !important;
    }

    #lowonganTable td {
      padding-top: 0.75rem !important;
      padding-bottom: 0.75rem !important;
      padding-left: 1rem !important;
      padding-right: 1rem !important;
    }

    #lowonganTable th {
      padding-top: 0.75rem !important;
      padding-bottom: 0.75rem !important;
    }

    /* Modal konfirmasi hapus */
    #modalHapusLowongan {
      display: none;
    }

    #modalHapusLowongan:not(.hidden) {
      display: flex;
    }

    #modalEditLowongan {
      display: none;
    }

    #modalEditLowongan:not(.hidden) {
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

    /* Status badge */
    .status-badge {
      padding: 2px 8px;
      border-radius: 12px;
      font-size: 11px;
      font-weight: 600;
    }

    .status-aktif {
      background-color: #dcfce7;
      color: #166534;
    }

    .dark .status-aktif {
      background-color: #14532d;
      color: #bbf7d0;
    }

    .status-nonaktif {
      background-color: #fee2e2;
      color: #991b1b;
    }

    .dark .status-nonaktif {
      background-color: #7f1d1d;
      color: #fecaca;
    }

    /* Gaji styling */
    .gaji-text {
      font-weight: 600;
      color: #059669;
    }

    .dark .gaji-text {
      color: #34d399;
    }

    /* Deskripsi singkat */
    .deskripsi-singkat {
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
      text-overflow: ellipsis;
      max-width: 250px;
    }

    /* Work type badge */
    .worktype-badge {
      padding: 2px 8px;
      border-radius: 12px;
      font-size: 11px;
      font-weight: 500;
      background-color: #e0e7ff;
      color: #3730a3;
    }

    .dark .worktype-badge {
      background-color: #3730a3;
      color: #e0e7ff;
    }

    /* Form styling */
    .form-group {
      margin-bottom: 1rem;
    }

    .form-label {
      display: block;
      margin-bottom: 0.25rem;
      font-size: 0.875rem;
      font-weight: 500;
      color: #374151;
    }

    .dark .form-label {
      color: #d1d5db;
    }

    .form-control {
      width: 100%;
      padding: 0.5rem 0.75rem;
      font-size: 0.875rem;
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
      min-height: 80px;
      resize: vertical;
    }

    /* Tambahkan di bagian <style> dalam <head> */

    /* Fix untuk tombol hapus di tabel lowongan */
    #lowonganTable .action-buttons button {
      visibility: visible !important;
      opacity: 1 !important;
      display: inline-flex !important;
      align-items: center !important;
      justify-content: center !important;
    }

    /* Styling spesifik untuk tombol Edit dan Hapus di lowongan */
    .btn-edit-lowongan {
      padding: 0.5rem 0.75rem !important;
      font-size: 0.75rem !important;
      background-color: #3b82f6 !important;
      color: white !important;
      border-radius: 0.375rem !important;
      border: none !important;
      display: inline-flex !important;
      align-items: center !important;
      gap: 4px !important;
      cursor: pointer !important;
      transition: background-color 0.2s ease !important;
      white-space: nowrap !important;
    }

    .btn-edit-lowongan:hover {
      background-color: #2563eb !important;
    }

    .btn-hapus-lowongan {
      padding: 0.5rem 0.75rem !important;
      font-size: 0.75rem !important;
      background-color: #ef4444 !important;
      color: white !important;
      border-radius: 0.375rem !important;
      border: none !important;
      display: inline-flex !important;
      align-items: center !important;
      gap: 4px !important;
      cursor: pointer !important;
      transition: background-color 0.2s ease !important;
      white-space: nowrap !important;
    }

    .btn-hapus-lowongan:hover {
      background-color: #dc2626 !important;
    }

    /* Fix untuk kolom aksi di DataTables */
    #lowonganTable td:last-child {
      min-width: 140px !important;
    }

    /* Fix SVG visibility */
    #lowonganTable button svg {
      fill: white !important;
      stroke: white !important;
      display: inline-block !important;
      visibility: visible !important;
      opacity: 1 !important;
    }

    /* ==================== PERBAIKAN DATATABLES v2 UNTUK LOWONGAN ==================== */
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
    #lowonganTable_wrapper .flex {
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

    @media (max-width: 768px) {

      #lowonganTable_wrapper .dt-length,
      #lowonganTable_wrapper .dt-search {
        margin-bottom: 0.5rem !important;
      }

      #lowonganTable_wrapper .dt-info,
      #lowonganTable_wrapper .dt-paging {
        margin-top: 0.5rem !important;
      }
    }
  </style>
</head>

<body
  x-data="{ page: 'dataLowongan', 'loaded': true, 'darkMode': false, 'stickyMenu': false, 'sidebarToggle': false, 'scrollTop': false, 'modalOpen': false }"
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
              Data Lowongan
            </h2>
            <nav>
              <ol class="flex items-center gap-2">
                <li><a class="font-medium" href="index.php">Home ></a></li>
                <li class="font-medium text-primary">Data Lowongan</li>
              </ol>
            </nav>
          </div>


          <div class="rounded-sm border border-stroke bg-white shadow-default dark:border-strokedark dark:bg-boxdark">
            <div
              class="border-b border-stroke px-4 py-4 dark:border-strokedark sm:px-6 xl:px-7.5 flex justify-between items-center">
              <h3 class="font-medium text-black dark:text-white">Tabel Data Lowongan</h3>
              <!-- Hanya tampilkan judul, TIDAK ADA tombol tambah -->
            </div>
            <div class="p-4 sm:p-6 xl:p-7.5">
              <table id="lowonganTable" class="w-full table-auto border-collapse text-left">
                <thead>
                  <tr class="bg-gray-2 dark:bg-meta-4">
                    <th class="px-4 py-3 font-medium text-black dark:text-white">ID Lowongan</th>
                    <th class="px-4 py-3 font-medium text-black dark:text-white">Judul Lowongan</th>
                    <th class="px-4 py-3 font-medium text-black dark:text-white">Perusahaan</th>
                    <th class="px-4 py-3 font-medium text-black dark:text-white">Kategori & Lokasi</th>
                    <th class="px-4 py-3 font-medium text-black dark:text-white">Gaji & Status</th>
                    <th class="px-4 py-3 font-medium text-black dark:text-white">Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  if (!empty($data_lowongan)) {
                    foreach ($data_lowongan as $row) {
                      $format_id = "L" . sprintf("%04d", $row['id_lowongan']);
                      $gaji = $row['gaji_lowongan'] ? "Rp " . number_format($row['gaji_lowongan'], 0, ',', '.') : "Negosiasi";
                      $lokasi = trim($row['kota_lowongan'] . ", " . $row['provinsi_lowongan'], ", ");
                      $kualifikasi_singkat = strlen($row['kualifikasi']) > 100
                        ? substr($row['kualifikasi'], 0, 100) . "..."
                        : $row['kualifikasi'];
                      ?>
                      <tr class="border-b border-[#eee] dark:border-strokedark">
                        <td class="px-4 py-3">
                          <p class="text-black dark:text-white font-medium text-sm"><?php echo $format_id; ?></p>
                          <p class="text-xs text-gray-500"><?php echo date('d M Y', strtotime($row['tanggal_posting'])); ?>
                          </p>
                        </td>

                        <td class="px-4 py-3">
                          <div class="flex items-center gap-2">
                            <div class="h-8 w-8 rounded-full flex items-center justify-center bg-gray-100 dark:bg-gray-800">
                              <?php if (!empty($row['gambar'])): ?>
                                <img src="src/images/jobs/<?php echo $row['gambar']; ?>" alt="Lowongan"
                                  class="rounded-full h-8 w-8 object-cover" />
                              <?php else: ?>
                                <span class="text-xs font-semibold text-gray-600 dark:text-gray-400">
                                  <?php echo substr($row['judul_lowongan'], 0, 2); ?>
                                </span>
                              <?php endif; ?>
                            </div>
                            <div>
                              <h5 class="font-medium text-black dark:text-white text-sm">
                                <?php echo htmlspecialchars($row['judul_lowongan']); ?>
                              </h5>
                              <div class="flex items-center gap-1 mt-1">
                                <span class="worktype-badge">
                                  <?php echo $row['waktukerja']; ?>
                                </span>
                              </div>
                            </div>
                          </div>
                        </td>

                        <td class="px-4 py-3">
                          <p class="text-sm text-black dark:text-white">
                            <?php echo htmlspecialchars($row['nama_perusahaan'] ?? '-'); ?>
                          </p>
                          <p class="text-xs text-gray-500">
                            <?php echo htmlspecialchars($row['kategori_lowongan']); ?>
                          </p>
                        </td>

                        <td class="px-4 py-3">
                          <p class="text-sm text-black dark:text-white"><?php echo htmlspecialchars($lokasi); ?></p>
                          <p class="text-xs text-gray-500 deskripsi-singkat"
                            title="<?php echo htmlspecialchars($row['kualifikasi']); ?>">
                            <?php echo htmlspecialchars($kualifikasi_singkat); ?>
                          </p>
                        </td>

                        <td class="px-4 py-3">
                          <p class="text-sm gaji-text"><?php echo $gaji; ?></p>
                          <span
                            class="status-badge <?php echo $row['status'] == 'Aktif' ? 'status-aktif' : 'status-nonaktif'; ?>">
                            <?php echo $row['status']; ?>
                          </span>
                        </td>

                        <td class="px-4 py-3">
                          <div class="flex flex-col gap-2 sm:flex-row sm:gap-2">
                            <button onclick="showEditForm(<?php echo $row['id_lowongan']; ?>)"
                              class="btn-edit-lowongan inline-flex items-center gap-2 px-3 py-2 text-xs font-medium text-white transition rounded-lg">
                              <svg width="14" height="14" viewBox="0 0 20 20" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                  d="M13.5858 3.58579C14.3668 2.80474 15.6332 2.80474 16.4142 3.58579C17.1953 4.36683 17.1953 5.63316 16.4142 6.41421L15.6213 7.20711L12.7929 4.37868L13.5858 3.58579Z"
                                  fill="white" />
                                <path d="M11.3787 5.79289L3 14.1716V17H5.82842L14.2071 8.62132L11.3787 5.79289Z"
                                  fill="white" />
                              </svg>
                              <span>Edit</span>
                            </button>

                            <button
                              onclick="showDeleteConfirmation(<?php echo $row['id_lowongan']; ?>, '<?php echo addslashes($row['judul_lowongan']); ?>')"
                              class="btn-hapus-lowongan inline-flex items-center gap-2 px-3 py-2 text-xs font-medium text-white transition rounded-lg">
                              <svg width="14" height="14" viewBox="0 0 20 20" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                  d="M9 2C8.62123 2 8.27497 2.214 8.10557 2.55279L7.38197 4H4C3.44772 4 3 4.44772 3 5C3 5.55228 3.44772 6 4 6L4 16C4 17.1046 4.89543 18 6 18H14C15.1046 18 16 17.1046 16 16V6C16.5523 6 17 5.55228 17 5C17 4.44772 16.5523 4 16 4H12.618L11.8944 2.55279C11.725 2.214 11.3788 2 11 2H9ZM7 8C7 7.44772 7.44772 7 8 7C8.55228 7 9 7.44772 9 8V14C9 14.5523 8.55228 15 8 15C7.44772 15 7 14.5523 7 14V8ZM12 7C11.4477 7 11 7.44772 11 8V14C11 14.5523 11.4477 15 12 15C12.5523 15 13 14.5523 13 14V8C13 7.44772 12.5523 7 12 7Z"
                                  fill="white" />
                              </svg>
                              <span>Hapus</span>
                            </button>
                          </div>
                        </td>
                      </tr>
                      <?php
                    }
                  } else {
                    echo "<tr><td colspan='6' class='text-center py-4'>Tidak ada data lowongan</td></tr>";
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

  <!-- Modal Edit Lowongan -->
  <div id="modalEditLowongan"
    class="modal-container fixed inset-0 hidden items-center justify-center transition-all duration-300 z-9999">
    <div class="absolute inset-0 bg-black/20" onclick="hideAllModals()"></div>
    <div
      class="modal-content bg-white dark:bg-boxdark w-full max-w-2xl mx-4 rounded-xl shadow-xl relative flex flex-col overflow-hidden max-h-[90vh]">
      <div class="sticky top-0 z-10 bg-white dark:bg-boxdark border-b border-stroke dark:border-strokedark px-6 py-4">
        <div class="flex items-center justify-between">
          <div>
            <h5 class="text-lg font-bold text-black dark:text-white">Edit Lowongan</h5>
            <p class="text-xs text-gray-500">Edit data lowongan pekerjaan.</p>
          </div>
          <button onclick="hideAllModals()" class="text-gray-400 hover:text-red-500 transition-colors">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path d="M18 6L6 18M6 6l12 12" />
            </svg>
          </button>
        </div>
      </div>
      <div class="p-6 overflow-y-auto flex-1">
        <form action="" method="POST" enctype="multipart/form-data" class="space-y-4" id="editFormLowongan">
          <input type="hidden" name="action" value="edit">
          <input type="hidden" name="id_lowongan" id="edit_id_lowongan">
          <input type="hidden" name="gambar_lama" id="edit_gambar_lama">

          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-medium mb-1 dark:text-white">Judul Lowongan *</label>
              <input type="text" name="judul_lowongan" id="edit_judul_lowongan" required
                class="w-full rounded border border-stroke bg-transparent px-3 py-2 text-sm outline-none focus:border-blue-500 dark:border-strokedark dark:bg-meta-4">
            </div>

            <div>
              <label class="block text-xs font-medium mb-1 dark:text-white">Perusahaan *</label>
              <select name="id_perusahaan" id="edit_id_perusahaan" required
                class="w-full rounded border border-stroke bg-transparent px-3 py-2 text-sm outline-none focus:border-blue-500 dark:border-strokedark dark:bg-meta-4">
                <option value="">Pilih Perusahaan</option>
                <?php foreach ($data_perusahaan as $perusahaan): ?>
                  <option value="<?php echo $perusahaan['id_perusahaan']; ?>">
                    <?php echo htmlspecialchars($perusahaan['nama_perusahaan']); ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>

          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-medium mb-1 dark:text-white">Kategori *</label>
              <input type="text" name="kategori_lowongan" id="edit_kategori_lowongan" required
                class="w-full rounded border border-stroke bg-transparent px-3 py-2 text-sm outline-none focus:border-blue-500 dark:border-strokedark dark:bg-meta-4">
            </div>

            <div>
              <label class="block text-xs font-medium mb-1 dark:text-white">Waktu Kerja *</label>
              <select name="waktukerja" id="edit_waktukerja" required
                class="w-full rounded border border-stroke bg-transparent px-3 py-2 text-sm outline-none focus:border-blue-500 dark:border-strokedark dark:bg-meta-4">
                <option value="">Pilih</option>
                <option value="Fulltime">Fulltime</option>
                <option value="Parttime">Parttime</option>
                <option value="Freelance">Freelance</option>
              </select>
            </div>
          </div>

          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-medium mb-1 dark:text-white">Provinsi</label>
              <input type="text" name="provinsi_lowongan" id="edit_provinsi_lowongan"
                class="w-full rounded border border-stroke bg-transparent px-3 py-2 text-sm outline-none focus:border-blue-500 dark:border-strokedark dark:bg-meta-4">
            </div>

            <div>
              <label class="block text-xs font-medium mb-1 dark:text-white">Kota</label>
              <input type="text" name="kota_lowongan" id="edit_kota_lowongan"
                class="w-full rounded border border-stroke bg-transparent px-3 py-2 text-sm outline-none focus:border-blue-500 dark:border-strokedark dark:bg-meta-4">
            </div>
          </div>

          <div>
            <label class="block text-xs font-medium mb-1 dark:text-white">Alamat Lengkap</label>
            <textarea name="lokasi_lowongan" id="edit_lokasi_lowongan" rows="2"
              class="w-full rounded border border-stroke bg-transparent px-3 py-2 text-sm outline-none focus:border-blue-500 dark:border-strokedark dark:bg-meta-4"></textarea>
          </div>

          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-medium mb-1 dark:text-white">Gaji</label>
              <input type="number" name="gaji_lowongan" id="edit_gaji_lowongan"
                class="w-full rounded border border-stroke bg-transparent px-3 py-2 text-sm outline-none focus:border-blue-500 dark:border-strokedark dark:bg-meta-4">
              <p class="text-xs text-gray-500 mt-1">Kosongkan jika "Negosiasi"</p>
            </div>

            <div>
              <label class="block text-xs font-medium mb-1 dark:text-white">Status *</label>
              <select name="status" id="edit_status" required
                class="w-full rounded border border-stroke bg-transparent px-3 py-2 text-sm outline-none focus:border-blue-500 dark:border-strokedark dark:bg-meta-4">
                <option value="Aktif">Aktif</option>
                <option value="Nonaktif">Nonaktif</option>
              </select>
            </div>
          </div>

          <div>
            <label class="block text-xs font-medium mb-1 dark:text-white">Tanggal Tutup</label>
            <input type="date" name="tanggal_tutup" id="edit_tanggal_tutup"
              class="w-full rounded border border-stroke bg-transparent px-3 py-2 text-sm outline-none focus:border-blue-500 dark:border-strokedark dark:bg-meta-4">
          </div>

          <div>
            <label class="block text-xs font-medium mb-1 dark:text-white">Gambar Lowongan</label>
            <div class="flex flex-col gap-1">
              <div id="currentImage" class="mb-2"></div>
              <div class="flex items-center gap-2">
                <label for="fileInputEditLowongan"
                  class="cursor-pointer bg-gray-100 hover:bg-gray-200 dark:bg-meta-4 px-3 py-2 rounded border border-dashed border-primary text-xs font-medium transition flex-1 text-center">
                  <span id="fileNameEditLowongan">Ganti Gambar...</span>
                </label>
                <input type="file" name="gambar" id="fileInputEditLowongan" class="hidden" accept="image/*"
                  onchange="updateFileName('fileInputEditLowongan', 'fileNameEditLowongan')">
              </div>
              <p class="text-xs text-gray-500">Format: JPG, PNG. Maks: 2MB</p>
            </div>
          </div>

          <div>
            <label class="block text-xs font-medium mb-1 dark:text-white">Deskripsi Lowongan</label>
            <textarea name="deskripsi_lowongan" id="edit_deskripsi_lowongan" rows="3"
              class="w-full rounded border border-stroke bg-transparent px-3 py-2 text-sm outline-none focus:border-blue-500 dark:border-strokedark dark:bg-meta-4"></textarea>
          </div>

          <div>
            <label class="block text-xs font-medium mb-1 dark:text-white">Kualifikasi</label>
            <textarea name="kualifikasi" id="edit_kualifikasi" rows="3"
              class="w-full rounded border border-stroke bg-transparent px-3 py-2 text-sm outline-none focus:border-blue-500 dark:border-strokedark dark:bg-meta-4"></textarea>
          </div>

          <div>
            <label class="block text-xs font-medium mb-1 dark:text-white">Pertanyaan (Opsional)</label>
            <textarea name="pertanyaan" id="edit_pertanyaan" rows="2"
              class="w-full rounded border border-stroke bg-transparent px-3 py-2 text-sm outline-none focus:border-blue-500 dark:border-strokedark dark:bg-meta-4"></textarea>
          </div>

          <div class="flex justify-end gap-2 pt-4">
            <button type="button" onclick="hideAllModals()"
              class="px-4 py-2 text-sm font-medium text-gray-600 bg-gray-100 rounded hover:bg-gray-200 dark:bg-meta-4 dark:text-gray-300">Batal</button>
            <button type="submit"
              class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white transition rounded-lg bg-brand-500 hover:bg-brand-600">
              <svg class="fill-current" width="14" height="14" viewBox="0 0 20 20" fill="none"
                xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" clip-rule="evenodd"
                  d="M16.7071 5.29289C17.0976 5.68342 17.0976 6.31658 16.7071 6.70711L8.70711 14.7071C8.31658 15.0976 7.68342 15.0976 7.29289 14.7071L3.29289 10.7071C2.90237 10.3166 2.90237 9.68342 3.29289 9.29289C3.68342 8.90237 4.31658 8.90237 4.70711 9.29289L8 12.5858L15.2929 5.29289C15.6834 4.90237 16.3166 4.90237 16.7071 5.29289Z"
                  fill="white" />
              </svg>
              Update Lowongan
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Modal Konfirmasi Hapus -->
  <div id="modalHapusLowongan"
    class="fixed inset-0 hidden items-center justify-center transition-all duration-300 z-9999">
    <div class="absolute inset-0 bg-black/20" onclick="hideAllModals()"></div>
    <div
      class="relative bg-white dark:bg-boxdark w-full max-w-xs mx-4 rounded-xl shadow-xl flex flex-col overflow-hidden">
      <button onclick="hideAllModals()"
        class="absolute top-3 right-3 text-gray-400 hover:text-red-500 transition-colors z-10">
        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path d="M18 6L6 18M6 6l12 12" />
        </svg>
      </button>
      <div class="p-5">
        <div class="mx-auto w-12 h-12 mb-3 rounded-full bg-red-100 flex items-center justify-center">
          <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.994-.833-2.764 0L4.406 16.5c-.77.833.192 2.5 1.732 2.5z" />
          </svg>
        </div>
        <div class="text-center mb-4">
          <h5 class="text-lg font-bold text-black dark:text-white mb-1">Konfirmasi Hapus</h5>
          <p class="text-sm text-gray-600 dark:text-gray-400" id="hapusMessageLowongan">
            Apakah Anda yakin ingin menghapus data ini?
          </p>
        </div>
        <div class="flex justify-center gap-2">
          <button type="button" onclick="hideAllModals()"
            class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors">
            Batal
          </button>
          <a href="#" id="confirmDeleteLink"
            class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white transition rounded-lg bg-red-600 hover:bg-red-700">
            Ya, Hapus
          </a>
        </div>
      </div>
    </div>
  </div>

  <!-- ===== Page Wrapper End ===== -->
  <script defer src="bundle.js"></script>
  <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
  <script src="https://cdn.datatables.net/2.0.8/js/dataTables.js"></script>
  <script src="https://cdn.datatables.net/2.0.8/js/dataTables.tailwindcss.js"></script>

  <script>
    $(document).ready(function () {
      $('#lowonganTable').DataTable({
        "dom": '<"flex flex-wrap items-center justify-between gap-3 mb-3"lf>rt<"flex flex-wrap items-center justify-between gap-3 mt-3"ip>',
        "language": {
          "search": "",
          "searchPlaceholder": "Cari lowongan...",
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
        "columnDefs": [
          {
            "targets": 5, // Kolom aksi (index ke-5)
            "orderable": false,
            "searchable": false,
            "className": "action-column"
          }
        ],
        "initComplete": function () {
          // Pastikan ini sama dengan dataadmin.php
          $('.dt-length').addClass('text-xs');
          $('.dt-info').addClass('text-xs mt-3');
          $('.dt-paging').addClass('text-xs mt-3');

          // PERBAIKAN: Tambahkan h-7 untuk tinggi yang cukup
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

          // Debug: cek apakah styling diterapkan
          setTimeout(function () {
            console.log('Lowongan - Search input height:', $('.dt-search input').outerHeight());
            console.log('Lowongan - Length select height:', $('.dt-length select').outerHeight());
          }, 500);
        },
        "drawCallback": function () {
          // Setiap kali DataTables redraw
        }
      });
    });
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
      const modals = ['modalEditLowongan', 'modalHapusLowongan'];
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

    function updateFileName(inputId, labelId) {
      const input = document.getElementById(inputId);
      const label = document.getElementById(labelId);
      if (input.files.length > 0) {
        label.innerText = input.files[0].name;
      } else {
        label.innerText = "Pilih File...";
      }
    }

    async function showEditForm(id) {
      try {
        // Fetch data lowongan via AJAX
        const response = await fetch(`get_lowongan.php?id=${id}`);
        const data = await response.json();

        if (data.success) {
          const lowongan = data.data;

          // Isi form dengan data
          document.getElementById('edit_id_lowongan').value = lowongan.id_lowongan;
          document.getElementById('edit_judul_lowongan').value = lowongan.judul_lowongan;
          document.getElementById('edit_id_perusahaan').value = lowongan.id_perusahaan;
          document.getElementById('edit_kategori_lowongan').value = lowongan.kategori_lowongan;
          document.getElementById('edit_waktukerja').value = lowongan.waktukerja;
          document.getElementById('edit_provinsi_lowongan').value = lowongan.provinsi_lowongan;
          document.getElementById('edit_kota_lowongan').value = lowongan.kota_lowongan;
          document.getElementById('edit_lokasi_lowongan').value = lowongan.lokasi_lowongan;
          document.getElementById('edit_gaji_lowongan').value = lowongan.gaji_lowongan;
          document.getElementById('edit_status').value = lowongan.status;
          document.getElementById('edit_tanggal_tutup').value = lowongan.tanggal_tutup;
          document.getElementById('edit_deskripsi_lowongan').value = lowongan.deskripsi_lowongan;
          document.getElementById('edit_kualifikasi').value = lowongan.kualifikasi;
          document.getElementById('edit_pertanyaan').value = lowongan.pertanyaan || '';

          // Handle gambar
          if (lowongan.gambar) {
            document.getElementById('edit_gambar_lama').value = lowongan.gambar;
            const currentImage = document.getElementById('currentImage');
            currentImage.innerHTML = `
                    <p class="text-xs text-gray-500 mb-1">Gambar saat ini:</p>
                    <img src="src/images/jobs/${lowongan.gambar}" alt="Current" class="h-20 w-20 object-cover rounded">
                `;
          } else {
            document.getElementById('edit_gambar_lama').value = '';
            document.getElementById('currentImage').innerHTML = '<p class="text-xs text-gray-500 mb-1">Tidak ada gambar</p>';
          }

          toggleModal('modalEditLowongan');
        } else {
          alert('Gagal memuat data lowongan');
        }
      } catch (error) {
        console.error('Error:', error);
        alert('Terjadi kesalahan saat memuat data');
      }
    }
    function showDeleteConfirmation(id, nama) {
      const message = document.getElementById('hapusMessageLowongan');
      message.textContent = `Apakah Anda yakin ingin menghapus lowongan "${nama}"?`;

      const deleteLink = document.getElementById('confirmDeleteLink');
      deleteLink.href = `datalowongan.php?action=hapus&id=${id}`;

      toggleModal('modalHapusLowongan');
    }
  </script>
</body>

</html>