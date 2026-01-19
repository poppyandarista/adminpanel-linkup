<?php
require_once 'session_check.php';
include 'koneksi.php';

$db = new database();
$data_admin = $db->tampil_data_admin();
?>

<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport"
    content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0" />
  <meta http-equiv="X-UA-Compatible" content="ie=edge" />
  <title>
    Data Admin | LinkUp
  </title>
  <link rel="icon" href="favicon.ico">
  <link href="style.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.datatables.net/2.0.8/css/dataTables.tailwindcss.css">
  <style>
    /* Overlay untuk seluruh halaman saat modal aktif */
    .page-overlay {
      position: fixed;
      inset: 0;
      background-color: rgba(75, 85, 99, 0.5) !important;
      /* Abu-abu medium transparan */
      z-index: 9998 !important;
      /* Turunkan sedikit */
      pointer-events: auto;
    }

    /* Turunkan z-index header dan sidebar */
    #main-wrapper header,
    #main-wrapper aside {
      z-index: 50 !important;
    }

    /* Modal harus di atas overlay */
    .modal-container {
      z-index: 10000 !important;
      /* Naikkan */
    }

    /* Pastikan modal konten di atas overlay */
    .modal-content {
      z-index: 10001 !important;
      /* Lebih tinggi lagi */
    }

    /* Force overlay di atas semua */
    .force-overlay {
      z-index: 9999 !important;
    }

    /* PERKECIL JARAK ANTAR BARIS TABEL */
    #adminTable tbody tr {
      height: 60px !important;
      /* Perkecil tinggi baris */
    }

    #adminTable td {
      padding-top: 0.75rem !important;
      /* py-3 (kurangi dari py-5) */
      padding-bottom: 0.75rem !important;
      padding-left: 1rem !important;
      /* px-4 (tetap) */
      padding-right: 1rem !important;
    }

    #adminTable th {
      padding-top: 0.75rem !important;
      /* py-3 (kurangi dari py-4) */
      padding-bottom: 0.75rem !important;
    }

    /* Perkecil tinggi gambar user */
    #adminTable .h-10.w-10 {
      height: 2rem !important;
      /* 8px */
      width: 2rem !important;
    }

    /* Perkecil padding tombol aksi */
    #adminTable .px-4.py-3 {
      padding-left: 0.75rem !important;
      /* px-3 */
      padding-right: 0.75rem !important;
      padding-top: 0.5rem !important;
      /* py-2 */
      padding-bottom: 0.5rem !important;
    }

    /* Perkecil font size tombol */
    #adminTable button.text-sm {
      font-size: 0.75rem !important;
      /* text-xs */
    }

    /* Perkecil gap antara item dalam baris */
    #adminTable .gap-3 {
      gap: 0.5rem !important;
      /* gap-2 */
    }

    /* Perkecil margin bottom pada h5 dan p di kolom user */
    #adminTable h5.font-medium {
      margin-bottom: 0.125rem !important;
    }

    #adminTable p.text-sm {
      font-size: 0.75rem !important;
      /* text-xs */
      line-height: 1rem !important;
    }

    /* Padatkan konten di dalam sel */
    #adminTable .flex.items-center {
      align-items: center !important;
      min-height: 2.5rem !important;
    }

    /* PERKECIL TOMBOL TAMBAH ADMIN */
    .btn-tambah-admin {
      padding: 0.5rem 0.75rem !important;
      /* py-2 px-3 */
      font-size: 0.75rem !important;
      /* text-xs */
    }

    .btn-tambah-admin svg {
      width: 16px !important;
      height: 16px !important;
    }

    /* PERKECIL ELEMEN DATATABLES */
    .dt-length,
    .dt-paging,
    .dt-info {
      font-size: 0.75rem !important;
      /* text-xs */
    }

    .dt-length select {
      padding: 0.25rem 0.5rem !important;
      /* py-1 px-2 */
      font-size: 0.75rem !important;
      height: 1.75rem !important;
    }

    .dt-search input {
      padding: 0.25rem 0.5rem !important;
      /* py-1 px-2 */
      font-size: 0.75rem !important;
      height: 1.75rem !important;
    }

    /* PERKECIL PAGINATION DENGAN JARAK ATAS */
    .dt-paging {
      margin-top: 0.75rem !important;
      /* mt-3 */
    }

    .dt-paging .dt-paging-button {
      padding: 0.125rem 0.375rem !important;
      /* py-0.5 px-1.5 (lebih kecil) */
      font-size: 0.6875rem !important;
      /* lebih kecil dari text-xs */
      height: 1.5rem !important;
      /* h-6 */
      min-width: 1.5rem !important;
      /* min-w-6 */
      margin: 0 0.125rem !important;
      /* mx-0.5 */
    }

    .dt-paging .dt-paging-button.current {
      background-color: rgb(59 130 246) !important;
      /* bg-blue-500 */
      color: white !important;
      border-color: rgb(59 130 246) !important;
    }

    .dt-paging .dt-paging-button:not(.current):hover {
      background-color: rgb(243 244 246) !important;
      /* bg-gray-100 */
      color: rgb(55 65 81) !important;
      /* text-gray-700 */
    }

    .dark .dt-paging .dt-paging-button:not(.current):hover {
      background-color: rgb(55 65 81) !important;
      /* dark:bg-gray-700 */
      color: rgb(229 231 235) !important;
      /* dark:text-gray-200 */
    }

    /* Kompensasi untuk layout yang lebih kecil */
    .dt-input {
      border-radius: 0.375rem !important;
      /* rounded-md */
    }

    /* Jarak atas untuk info dan pagination */
    .dt-info {
      margin-top: 0.75rem !important;
      /* mt-3 */
    }

    /* Container pagination lebih kompak */
    .dt-paging.paging_simple_numbers {
      display: flex !important;
      align-items: center !important;
      gap: 0.25rem !important;
      /* gap-1 */
    }

    /* Tambahkan ke style yang sudah ada */
    .z-9999 {
      z-index: 9999 !important;
    }

    /* Pastikan modal konfirmasi hapus memiliki z-index yang tinggi */
    #modalHapusAdmin.modal-container {
      z-index: 10010 !important;
    }

    #modalHapusAdmin .modal-content {
      z-index: 10011 !important;
    }

    /* Modal konfirmasi hapus yang lebih kecil */
    #modalHapusAdmin {
      display: none;
    }

    #modalHapusAdmin:not(.hidden) {
      display: flex;
    }

    /* Agar modal tambah admin juga lebih kompak */
    #modalTambahAdmin {
      display: none;
    }

    #modalTambahAdmin:not(.hidden) {
      display: flex;
    }

    /* Pastikan modal konten tidak terlalu tinggi */
    .modal-content {
      max-height: 90vh;
      overflow-y: auto;
    }

    /* Responsif untuk mobile */
    @media (max-width: 640px) {
      .modal-content {
        max-width: 95%;
        margin: 0 10px;
      }
    }

    /* Notifikasi styles */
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

    .notification-warning {
      background-color: #f59e0b;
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

    @keyframes slideOutRight {
      from {
        transform: translateX(0);
        opacity: 1;
      }

      to {
        transform: translateX(100%);
        opacity: 0;
      }
    }

    /* Error message untuk file input */
    .file-error {
      font-size: 0.75rem;
      margin-top: 0.25rem;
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

    /* Tambahkan di bagian <style> */
    /* File name truncation */
    .file-name-truncate {
      max-width: 150px;
      /* Sesuaikan dengan kebutuhan */
      overflow: hidden;
      text-overflow: ellipsis;
      white-space: nowrap;
      display: inline-block;
      vertical-align: middle;
    }

    /* Tooltip styling */
    .file-name-tooltip {
      position: relative;
      cursor: help;
    }

    .file-name-tooltip:hover::after {
      content: attr(data-fullname);
      position: absolute;
      bottom: 100%;
      left: 50%;
      transform: translateX(-50%);
      background-color: rgba(0, 0, 0, 0.8);
      color: white;
      padding: 6px 10px;
      border-radius: 4px;
      font-size: 12px;
      white-space: nowrap;
      z-index: 100;
      margin-bottom: 5px;
      pointer-events: none;
    }

    .file-name-tooltip:hover::before {
      content: '';
      position: absolute;
      bottom: 100%;
      left: 50%;
      transform: translateX(-50%);
      border-width: 5px;
      border-style: solid;
      border-color: rgba(0, 0, 0, 0.8) transparent transparent transparent;
      margin-bottom: -5px;
      pointer-events: none;
    }

    /* Tambahkan di bagian CSS yang sudah ada */
    .min-w-0 {
      min-width: 0 !important;
    }

    .truncate {
      overflow: hidden !important;
      text-overflow: ellipsis !important;
      white-space: nowrap !important;
    }

    /* Tooltip styling improvement */
    .file-name-tooltip {
      position: relative;
      cursor: help;
    }

    .file-name-tooltip:hover::after {
      content: attr(data-fullname);
      position: absolute;
      bottom: 100%;
      left: 0;
      background-color: rgba(0, 0, 0, 0.9);
      color: white;
      padding: 8px 12px;
      border-radius: 4px;
      font-size: 12px;
      white-space: normal;
      max-width: 300px;
      word-break: break-word;
      z-index: 1000;
      margin-bottom: 8px;
      pointer-events: none;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .file-name-tooltip:hover::before {
      content: '';
      position: absolute;
      bottom: 100%;
      left: 10px;
      border-width: 5px;
      border-style: solid;
      border-color: rgba(0, 0, 0, 0.9) transparent transparent transparent;
      margin-bottom: -1px;
      pointer-events: none;
    }

    /* Tombol disabled state */
    .bg-gray-400 {
      background-color: #9ca3af !important;
    }

    .opacity-50 {
      opacity: 0.5 !important;
    }

    .cursor-not-allowed {
      cursor: not-allowed !important;
    }

    /* Animations */
    @keyframes spin {
      0% {
        transform: rotate(0deg);
      }

      100% {
        transform: rotate(360deg);
      }
    }

    .animate-spin {
      animation: spin 1s linear infinite;
    }
  </style>
</head>

<body
  x-data="{ page: 'basicTables', 'loaded': true, 'darkMode': false, 'stickyMenu': false, 'sidebarToggle': false, 'scrollTop': false, 'modalOpen': false }"
  x-init="
         darkMode = JSON.parse(localStorage.getItem('darkMode'));
         $watch('darkMode', value => localStorage.setItem('darkMode', JSON.stringify(value)))"
  :class="{'dark bg-gray-900': darkMode === true}">
  <!-- ===== Preloader Start ===== -->
  <div x-show="loaded"
    x-init="window.addEventListener('DOMContentLoaded', () => {setTimeout(() => loaded = false, 500)})"
    class="fixed left-0 top-0 z-999999 flex h-screen w-screen items-center justify-center bg-white dark:bg-black">
    <div class="h-16 w-16 animate-spin rounded-full border-4 border-solid border-brand-500 border-t-transparent"></div>
  </div>

  <!-- ===== Preloader End ===== -->

  <!-- Overlay untuk seluruh halaman -->
  <div id="pageOverlay" class="page-overlay force-overlay hidden" onclick="toggleModal('modalTambahAdmin')"></div>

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
              Data Admin
            </h2>
            <nav>
              <ol class="flex items-center gap-2">
                <li><a class="font-medium" href="index.php">Home ></a></li>
                <li class="font-medium text-primary">Data Admin</li>
              </ol>
            </nav>
          </div>

          <div class="rounded-sm border border-stroke bg-white shadow-default dark:border-strokedark dark:bg-boxdark">
            <div
              class="border-b border-stroke px-4 py-4 dark:border-strokedark sm:px-6 xl:px-7.5 flex justify-between items-center">
              <h3 class="font-medium text-black dark:text-white">Tabel Data Admin</h3>
              <button onclick="toggleModal('modalTambahAdmin')"
                class="btn-tambah-admin inline-flex items-center gap-2 text-xs font-medium text-white transition rounded-lg bg-brand-500 shadow-theme-xs hover:bg-brand-600">
                <svg class="fill-current" width="16" height="16" viewBox="0 0 20 20" fill="none"
                  xmlns="http://www.w3.org/2000/svg">
                  <path fill-rule="evenodd" clip-rule="evenodd"
                    d="M9.77692 3.24224C9.91768 3.17186 10.0834 3.17186 10.2241 3.24224L15.3713 5.81573L10.3359 8.33331C10.1248 8.43888 9.87626 8.43888 9.66512 8.33331L4.6298 5.81573L9.77692 3.24224ZM3.70264 7.0292V13.4124C3.70264 13.6018 3.80964 13.775 3.97903 13.8597L9.25016 16.4952L9.25016 9.7837C9.16327 9.75296 9.07782 9.71671 8.99432 9.67496L3.70264 7.0292ZM10.7502 16.4955V9.78396C10.8373 9.75316 10.923 9.71683 11.0067 9.67496L16.2984 7.0292V13.4124C16.2984 13.6018 16.1914 13.775 16.022 13.8597L10.7502 16.4955ZM9.41463 17.4831L9.10612 18.1002C9.66916 18.3817 10.3319 18.3817 10.8949 18.1002L16.6928 15.2013C17.3704 14.8625 17.7984 14.17 17.7984 13.4124V6.58831C17.7984 5.83076 17.3704 5.13823 16.6928 4.79945L10.8949 1.90059C10.3319 1.61908 9.66916 1.61907 9.10612 1.90059L9.44152 2.57141L9.10612 1.90059L3.30823 4.79945C2.63065 5.13823 2.20264 5.83076 2.20264 6.58831V13.4124C2.20264 14.17 2.63065 14.8625 3.30823 15.2013L9.10612 18.1002L9.41463 17.4831Z"
                    fill="" />
                </svg>
                Tambah Admin
              </button>
            </div>
            <div class="p-4 sm:p-6 xl:p-7.5">
              <table id="adminTable" class="w-full table-auto border-collapse text-left">
                <thead>
                  <tr class="bg-gray-2 dark:bg-meta-4">
                    <th class="px-4 py-3 font-medium text-black dark:text-white">ID Admin</th>
                    <th class="px-4 py-3 font-medium text-black dark:text-white">User</th>
                    <th class="px-4 py-3 font-medium text-black dark:text-white">Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  if (!empty($data_admin)) {
                    foreach ($data_admin as $row) {
                      $format_id = "A" . sprintf("%04d", $row['id_admin']);
                      ?>
                      <tr class="border-b border-[#eee] dark:border-strokedark">
                        <td class="px-4 py-3">
                          <p class="text-black dark:text-white"><?php echo $format_id; ?></p>
                        </td>

                        <td class="px-4 py-3">
                          <div class="flex items-center gap-2">
                            <div class="h-8 w-8 rounded-full">
                              <img src="src/images/user/<?php echo $row['foto_admin'] ?: 'user-01.png'; ?>" alt="User"
                                class="rounded-full h-8 w-8 object-cover" />
                            </div>
                            <div>
                              <h5 class="font-medium text-black dark:text-white text-sm"><?php echo $row['nama_admin']; ?>
                              </h5>
                              <p class="text-xs text-gray-500"><?php echo $row['email_admin']; ?></p>
                            </div>
                          </div>
                        </td>

                        <td class="px-4 py-3">
                          <div class="flex gap-2">
                            <!-- Ganti tombol edit yang lama dengan ini -->
                            <div class="flex gap-2">
                              <button onclick="editAdmin(<?php echo $row['id_admin']; ?>)"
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
                                onclick="showDeleteConfirmation(<?php echo $row['id_admin']; ?>, '<?php echo addslashes($row['nama_admin']); ?>')"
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
                    echo "<tr><td colspan='3' class='text-center py-4'>Data Kosong</td></tr>";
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

  <!-- Modal Tambah Admin -->
  <div id="modalTambahAdmin"
    class="modal-container fixed inset-0 hidden items-center justify-center transition-all duration-300 z-9999">
    <div class="absolute inset-0 bg-black/20" onclick="toggleModal('modalTambahAdmin')"></div>

    <div
      class="modal-content bg-white dark:bg-boxdark w-full max-w-md mx-4 rounded-xl shadow-xl relative flex flex-col overflow-hidden">
      <button onclick="toggleModal('modalTambahAdmin')"
        class="absolute top-4 right-4 text-gray-400 hover:text-red-500 transition-colors">
        <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path d="M18 6L6 18M6 6l12 12" />
        </svg>
      </button>

      <div class="p-6">
        <div class="mb-6">
          <h5 class="text-xl font-bold text-black dark:text-white">Tambah Admin Baru</h5>
          <p class="text-sm text-gray-500">Isi data admin yang akan ditambahkan.</p>
        </div>

        <form id="formTambahAdmin" action="tambahadmin.php" method="POST" enctype="multipart/form-data"
          class="space-y-4">
          <div>
            <label class="block text-sm font-medium mb-1 dark:text-white">Nama Admin *</label>
            <input type="text" name="nama_admin" id="tambah_nama_admin" required
              class="w-full rounded-lg border border-stroke bg-transparent px-4 py-2 outline-none focus:border-blue-500 dark:border-strokedark dark:bg-meta-4">
          </div>

          <div>
            <label class="block text-sm font-medium mb-1 dark:text-white">Email *</label>
            <input type="email" name="email_admin" id="tambah_email_admin" required
              class="w-full rounded-lg border border-stroke bg-transparent px-4 py-2 outline-none focus:border-blue-500 dark:border-strokedark dark:bg-meta-4">
          </div>

          <div>
            <label class="block text-sm font-medium mb-1 dark:text-white">Password *</label>
            <input type="password" name="password_admin" id="tambah_password_admin" required
              class="w-full rounded-lg border border-stroke bg-transparent px-4 py-2 outline-none focus:border-blue-500 dark:border-strokedark dark:bg-meta-4">
          </div>

          <div>
            <label class="block text-sm font-medium mb-1 dark:text-white">Foto Admin</label>
            <div class="flex items-center gap-3">
              <div
                class="w-16 h-16 rounded-full overflow-hidden border-2 border-gray-200 bg-gray-100 flex items-center justify-center">
                <img id="tambah_current_foto" src="src/images/user/user-01.png" alt="Foto Admin"
                  class="w-full h-full object-cover">
              </div>
              <div class="flex-1">
                <div class="mb-2">
                  <label for="tambah_fileInput"
                    class="cursor-pointer bg-gray-100 hover:bg-gray-200 dark:bg-meta-4 px-4 py-2 rounded-lg border border-dashed border-primary text-sm font-medium transition flex-1 text-center block">
                    Pilih File...
                  </label>
                  <input type="file" name="foto_admin" id="tambah_fileInput" class="hidden" accept="image/*"
                    onchange="validateTambahFileInput()">
                </div>

                <!-- Container untuk nama file -->
                <div id="tambah_file_name_container" class="hidden mb-2">
                  <div class="flex items-center justify-between bg-gray-50 dark:bg-gray-800 rounded-lg p-2">
                    <div class="flex-1 min-w-0">
                      <span id="tambah_fileName"
                        class="file-name-tooltip block text-sm text-gray-700 dark:text-gray-300 truncate"
                        data-fullname=""></span>
                    </div>
                    <button type="button" onclick="clearTambahFileInput()"
                      class="ml-2 text-red-500 hover:text-red-700 text-sm font-medium">
                      ×
                    </button>
                  </div>
                </div>

                <!-- Error message -->
                <div id="tambah_fileError" class="file-error text-xs mt-1"></div>
              </div>
            </div>
            <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG, GIF. Maks: 2MB</p>
          </div>

          <div class="flex justify-end gap-3 pt-4">
            <button type="button" onclick="toggleModal('modalTambahAdmin')"
              class="px-4 py-2 text-sm font-medium text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200">Batal</button>
            <button type="submit" id="tambah_submit_btn"
              class="inline-flex items-center gap-2 px-4 py-3 text-sm font-medium text-white transition rounded-lg bg-brand-500 shadow-theme-xs hover:bg-brand-600">
              <svg class="fill-current" width="20" height="20" viewBox="0 0 20 20" fill="none"
                xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" clip-rule="evenodd"
                  d="M10 3a1 1 0 00-1 1v5H4a1 1 0 100 2h5v5a1 1 0 102 0v-5h5a1 1 0 100-2h-5V4a1 1 0 00-1-1z"
                  fill="white" />
              </svg>
              Simpan
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Modal Edit Admin -->
  <div id="modalEditAdmin"
    class="modal-container fixed inset-0 hidden items-center justify-center transition-all duration-300 z-9999">
    <div class="absolute inset-0 bg-black/20" onclick="toggleModal('modalEditAdmin')"></div>

    <div
      class="modal-content bg-white dark:bg-boxdark w-full max-w-md mx-4 rounded-xl shadow-xl relative flex flex-col overflow-hidden">
      <button onclick="toggleModal('modalEditAdmin')"
        class="absolute top-4 right-4 text-gray-400 hover:text-red-500 transition-colors">
        <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path d="M18 6L6 18M6 6l12 12" />
        </svg>
      </button>

      <div class="p-6">
        <div class="mb-6">
          <h5 class="text-xl font-bold text-black dark:text-white">Edit Admin</h5>
          <p class="text-sm text-gray-500">Edit data admin.</p>
        </div>

        <form id="formEditAdmin" method="POST" enctype="multipart/form-data" class="space-y-4">
          <input type="hidden" name="id_admin" id="edit_id_admin">

          <div>
            <label class="block text-sm font-medium mb-1 dark:text-white">Nama Admin *</label>
            <input type="text" name="nama_admin" id="edit_nama_admin" required
              class="w-full rounded-lg border border-stroke bg-transparent px-4 py-2 outline-none focus:border-blue-500 dark:border-strokedark dark:bg-meta-4">
          </div>

          <div>
            <label class="block text-sm font-medium mb-1 dark:text-white">Email *</label>
            <input type="email" name="email_admin" id="edit_email_admin" required
              class="w-full rounded-lg border border-stroke bg-transparent px-4 py-2 outline-none focus:border-blue-500 dark:border-strokedark dark:bg-meta-4">
          </div>

          <div>
            <label class="block text-sm font-medium mb-1 dark:text-white">Password (Kosongkan jika tidak diubah)</label>
            <input type="password" name="password_admin" id="edit_password_admin"
              class="w-full rounded-lg border border-stroke bg-transparent px-4 py-2 outline-none focus:border-blue-500 dark:border-strokedark dark:bg-meta-4">
          </div>

          <div>
            <div>
              <label class="block text-sm font-medium mb-1 dark:text-white">Foto Admin</label>
              <div class="flex items-center gap-3">
                <div class="w-16 h-16 rounded-full overflow-hidden border-2 border-gray-200">
                  <img id="edit_current_foto" src="" alt="Foto Admin" class="w-full h-full object-cover">
                </div>
                <div class="flex-1">
                  <div class="mb-2">
                    <label for="edit_fileInput"
                      class="cursor-pointer bg-gray-100 hover:bg-gray-200 dark:bg-meta-4 px-4 py-2 rounded-lg border border-dashed border-primary text-sm font-medium transition flex-1 text-center block">
                      Pilih File...
                    </label>
                    <input type="file" name="foto_admin" id="edit_fileInput" class="hidden" accept="image/*"
                      onchange="validateFileInput()">
                  </div>

                  <!-- Container untuk nama file -->
                  <div id="file_name_container" class="hidden mb-2">
                    <div class="flex items-center justify-between bg-gray-50 dark:bg-gray-800 rounded-lg p-2">
                      <div class="flex-1 min-w-0">
                        <span id="edit_fileName"
                          class="file-name-tooltip block text-sm text-gray-700 dark:text-gray-300 truncate"
                          data-fullname=""></span>
                      </div>
                      <button type="button" onclick="clearFileInput()"
                        class="ml-2 text-red-500 hover:text-red-700 text-sm font-medium">
                        ×
                      </button>
                    </div>
                  </div>

                  <!-- Error message -->
                  <div id="edit_fileError" class="file-error text-xs mt-1"></div>
                </div>
              </div>
              <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG, GIF. Maks: 2MB</p>
            </div>
          </div>

          <div class="flex justify-end gap-3 pt-4">
            <button type="button" onclick="toggleModal('modalEditAdmin')"
              class="px-4 py-2 text-sm font-medium text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200">Batal</button>
            <button type="submit" id="edit_submit_btn"
              class="inline-flex items-center gap-2 px-4 py-3 text-sm font-medium text-white transition rounded-lg bg-brand-500 shadow-theme-xs hover:bg-brand-600">
              <svg class="fill-current" width="20" height="20" viewBox="0 0 20 20" fill="none"
                xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" clip-rule="evenodd"
                  d="M16.7071 5.29289C17.0976 5.68342 17.0976 6.31658 16.7071 6.70711L8.70711 14.7071C8.51957 14.8946 8.26522 15 8 15H5C4.44772 15 4 14.5523 4 14V11C4 10.7348 4.10536 10.4804 4.29289 10.2929L12.2929 2.29289C12.6834 1.90237 13.3166 1.90237 13.7071 2.29289L16.7071 5.29289ZM6 11.4142V13H7.58579L14.5858 6L14 5.41421L7 12.4142L6 11.4142ZM16 5L15.2929 4.29289L13 6.58579L13.5858 7.17157L16 5Z"
                  fill="white" />
              </svg>
              Update
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Modal Konfirmasi Hapus -->
  <!-- Modal Konfirmasi Hapus -->
  <div id="modalHapusAdmin" class="fixed inset-0 hidden items-center justify-center transition-all duration-300 z-9999">

    <!-- Background overlay -->
    <div class="absolute inset-0 bg-black/20" onclick="toggleModal('modalHapusAdmin')"></div>

    <!-- Modal Content - Diperkecil jadi kotak -->
    <div
      class="relative bg-white dark:bg-boxdark w-full max-w-xs mx-4 rounded-xl shadow-xl flex flex-col overflow-hidden">
      <button onclick="toggleModal('modalHapusAdmin')"
        class="absolute top-3 right-3 text-gray-400 hover:text-red-500 transition-colors z-10">
        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path d="M18 6L6 18M6 6l12 12" />
        </svg>
      </button>

      <div class="p-5">
        <!-- Icon Warning - Diperkecil -->
        <div class="mx-auto w-12 h-12 mb-3 rounded-full bg-red-100 flex items-center justify-center">
          <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.994-.833-2.764 0L4.406 16.5c-.77.833.192 2.5 1.732 2.5z" />
          </svg>
        </div>

        <div class="text-center mb-4">
          <h5 class="text-lg font-bold text-black dark:text-white mb-1">Konfirmasi Hapus</h5>
          <p class="text-sm text-gray-600 dark:text-gray-400" id="hapusMessage">
            Apakah Anda yakin ingin menghapus data ini?
          </p>
        </div>

        <div class="flex justify-center gap-2">
          <button type="button" onclick="toggleModal('modalHapusAdmin')"
            class="px-4 py-2 text-xs font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors">
            Batal
          </button>
          <button type="button" id="confirmDeleteBtn" style="background-color: #dc2626;"
            class="inline-flex items-center gap-2 px-4 py-3 text-sm font-medium text-white transition rounded-lg hover:bg-red-700 shadow-theme-xs">
            Ya, Hapus
          </button>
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
      $('#adminTable').DataTable({
        "dom": '<"flex flex-wrap items-center justify-between gap-3 mb-3"lf>rt<"flex flex-wrap items-center justify-between gap-3 mt-3"ip>',
        "language": {
          "search": "",
          "searchPlaceholder": "Search...",
          "lengthMenu": "Show _MENU_ entries",
          "info": "Showing _START_ to _END_ of _TOTAL_ entries",
          "paginate": {
            "previous": "‹",
            "next": "›"
          }
        },
        "pageLength": 5,
        "responsive": true,
        "initComplete": function () {
          $('.dt-length').addClass('text-xs');
          $('.dt-info').addClass('text-xs mt-3');
          $('.dt-paging').addClass('text-xs mt-3');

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

    // Variabel global untuk status validasi
    let isFileValid = true;
    let currentEditAdminId = null;
    let adminToDelete = null;
    let adminNameToDelete = '';

    function toggleModal(modalId) {
      const modal = document.getElementById(modalId);
      const overlay = document.getElementById('pageOverlay');
      const wrapper = document.getElementById('main-wrapper');
      const header = document.querySelector('header');
      const sidebar = document.querySelector('aside');

      if (modal.style.display === 'none' || modal.classList.contains('hidden')) {
        // Tutup modal lain yang mungkin terbuka
        const openModals = document.querySelectorAll('.fixed.inset-0:not(.hidden)');
        openModals.forEach(openModal => {
          if (openModal.id !== modalId && openModal.id.includes('modal')) {
            openModal.style.display = 'none';
            openModal.classList.add('hidden');
            openModal.classList.remove('flex');
          }
        });

        // Buka modal
        modal.style.display = 'flex';
        modal.classList.remove('hidden');
        modal.classList.add('flex');

        if (overlay) {
          overlay.classList.remove('hidden');
          overlay.classList.add('block');
        }

        document.body.style.overflow = 'hidden';

        // Turunkan z-index header dan sidebar
        if (header) header.style.zIndex = '50';
        if (sidebar) sidebar.style.zIndex = '50';

        // Nonaktifkan scrolling pada wrapper
        if (wrapper) {
          wrapper.style.overflow = 'hidden';
        }

        // Reset status validasi saat modal dibuka
        if (modalId === 'modalEditAdmin') {
          isFileValid = true;
          updateSubmitButtonState();
        }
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

        // Reset z-index header dan sidebar
        if (header) header.style.zIndex = '';
        if (sidebar) sidebar.style.zIndex = '';

        // Aktifkan kembali scrolling pada wrapper
        if (wrapper) {
          wrapper.style.overflow = '';
        }
      }
    }

    function showDeleteConfirmation(id, name) {
      adminToDelete = id;
      adminNameToDelete = name;

      const message = document.getElementById('hapusMessage');
      message.textContent = `Apakah Anda yakin ingin menghapus admin "${name}"? Tindakan ini tidak dapat dibatalkan.`;

      toggleModal('modalHapusAdmin');
    }

    function deleteAdmin() {
      if (adminToDelete) {
        window.location.href = 'tambahadmin.php?action=hapus&id=' + adminToDelete;
      }
    }

    // Variabel untuk modal tambah admin
    let isTambahFileValid = true;

    // Fungsi untuk validasi file di modal tambah
    function validateTambahFileInput() {
      const input = document.getElementById('tambah_fileInput');
      const file = input.files[0];
      const errorElement = document.getElementById('tambah_fileError');
      const fileNameElement = document.getElementById('tambah_fileName');
      const fileNameContainer = document.getElementById('tambah_file_name_container');
      const submitBtn = document.getElementById('tambah_submit_btn');

      // Reset error message
      errorElement.innerHTML = '';
      isTambahFileValid = true;

      if (file) {
        // Validasi ukuran file (max 2MB)
        const maxSize = 2 * 1024 * 1024;
        if (file.size > maxSize) {
          errorElement.innerHTML = '<span class="text-red-500">❌ Ukuran file terlalu besar (maks 2MB)</span>';
          isTambahFileValid = false;
          input.value = '';
          fileNameContainer.classList.add('hidden');
        }
        // Validasi tipe file
        else {
          const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
          if (!allowedTypes.includes(file.type)) {
            errorElement.innerHTML = '<span class="text-red-500">❌ Format tidak didukung (hanya JPG, PNG, GIF)</span>';
            isTambahFileValid = false;
            input.value = '';
            fileNameContainer.classList.add('hidden');
          } else {
            // Validasi ekstensi file
            const fileName = file.name;
            const fileExt = fileName.split('.').pop().toLowerCase();
            const allowedExt = ['jpg', 'jpeg', 'png', 'gif'];

            if (!allowedExt.includes(fileExt)) {
              errorElement.innerHTML = '<span class="text-red-500">❌ Ekstensi file tidak valid</span>';
              isTambahFileValid = false;
              input.value = '';
              fileNameContainer.classList.add('hidden');
            } else {
              // File valid, tampilkan preview dan nama file
              const reader = new FileReader();
              reader.onload = function (e) {
                document.getElementById('tambah_current_foto').src = e.target.result;
              };
              reader.readAsDataURL(file);

              // Tampilkan nama file dengan truncation
              fileNameElement.textContent = truncateFileName(fileName, 30);
              fileNameElement.setAttribute('data-fullname', fileName);
              fileNameContainer.classList.remove('hidden');

              errorElement.innerHTML = '<span class="text-green-500">✓ File valid</span>';
            }
          }
        }
      } else {
        fileNameContainer.classList.add('hidden');
      }

      // Update status tombol submit
      updateTambahSubmitButtonState();
    }

    // Fungsi untuk menghapus file input di modal tambah
    function clearTambahFileInput() {
      const input = document.getElementById('tambah_fileInput');
      const fileNameContainer = document.getElementById('tambah_file_name_container');
      const errorElement = document.getElementById('tambah_fileError');

      input.value = '';
      fileNameContainer.classList.add('hidden');
      errorElement.innerHTML = '';
      isTambahFileValid = true;

      // Reset ke foto default
      document.getElementById('tambah_current_foto').src = 'src/images/user/user-01.png';

      updateTambahSubmitButtonState();
    }

    // Fungsi untuk mengubah state tombol submit di modal tambah
    function updateTambahSubmitButtonState() {
      const submitBtn = document.getElementById('tambah_submit_btn');

      if (!submitBtn) return;

      // Validasi form lainnya
      const nama = document.getElementById('tambah_nama_admin').value.trim();
      const email = document.getElementById('tambah_email_admin').value.trim();
      const password = document.getElementById('tambah_password_admin').value.trim();

      const isFormValid = nama !== '' && email !== '' && password !== '' && isTambahFileValid;

      if (isFormValid) {
        // Aktifkan tombol
        submitBtn.disabled = false;
        submitBtn.classList.remove('bg-gray-400', 'cursor-not-allowed', 'opacity-50');
        submitBtn.classList.add('bg-brand-500', 'hover:bg-brand-600', 'cursor-pointer');
      } else {
        // Nonaktifkan tombol
        submitBtn.disabled = true;
        submitBtn.classList.remove('bg-brand-500', 'hover:bg-brand-600', 'cursor-pointer');
        submitBtn.classList.add('bg-gray-400', 'cursor-not-allowed', 'opacity-50');
      }
    }

    // Reset modal tambah saat dibuka
    function resetTambahModal() {
      document.getElementById('tambah_nama_admin').value = '';
      document.getElementById('tambah_email_admin').value = '';
      document.getElementById('tambah_password_admin').value = '';
      document.getElementById('tambah_current_foto').src = 'src/images/user/user-01.png';

      // Reset file input
      document.getElementById('tambah_fileInput').value = '';
      document.getElementById('tambah_file_name_container').classList.add('hidden');
      document.getElementById('tambah_fileError').innerHTML = '';
      document.getElementById('tambah_fileName').textContent = '';
      document.getElementById('tambah_fileName').setAttribute('data-fullname', '');

      isTambahFileValid = true;
      updateTambahSubmitButtonState();
    }

    // Event listener untuk tombol konfirmasi hapus
    document.addEventListener('DOMContentLoaded', function () {
      const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
      if (confirmDeleteBtn) {
        confirmDeleteBtn.addEventListener('click', deleteAdmin);
      }
    });

    // Event listeners untuk modal tambah admin
    const tambahNamaInput = document.getElementById('tambah_nama_admin');
    const tambahEmailInput = document.getElementById('tambah_email_admin');
    const tambahPasswordInput = document.getElementById('tambah_password_admin');

    if (tambahNamaInput) {
      tambahNamaInput.addEventListener('input', updateTambahSubmitButtonState);
    }

    if (tambahEmailInput) {
      tambahEmailInput.addEventListener('input', updateTambahSubmitButtonState);
    }

    if (tambahPasswordInput) {
      tambahPasswordInput.addEventListener('input', updateTambahSubmitButtonState);
    }

    // Validasi file input untuk modal tambah
    const tambahFileInput = document.getElementById('tambah_fileInput');
    if (tambahFileInput) {
      tambahFileInput.addEventListener('change', validateTambahFileInput);
    }

    // Handle submit form tambah
    const formTambah = document.getElementById('formTambahAdmin');
    if (formTambah) {
      formTambah.addEventListener('submit', function (e) {
        e.preventDefault();

        // Validasi akhir sebelum submit
        const fileInput = document.getElementById('tambah_fileInput');
        const file = fileInput.files[0];

        if (file) {
          // Validasi ulang
          const maxSize = 2 * 1024 * 1024;
          const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];

          if (file.size > maxSize) {
            showNotification('error', 'Ukuran file terlalu besar! Maksimal 2MB.');
            return;
          }

          if (!allowedTypes.includes(file.type)) {
            showNotification('error', 'Format file tidak didukung! Hanya JPG, PNG, atau GIF.');
            return;
          }
        }

        // Validasi form lainnya
        const nama = document.getElementById('tambah_nama_admin').value.trim();
        const email = document.getElementById('tambah_email_admin').value.trim();
        const password = document.getElementById('tambah_password_admin').value.trim();

        if (!nama || !email || !password) {
          showNotification('error', 'Nama, Email, dan Password harus diisi.');
          return;
        }

        // Validasi email format
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
          showNotification('error', 'Format email tidak valid.');
          return;
        }

        // Tampilkan loading
        const submitBtn = document.getElementById('tambah_submit_btn');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<svg class="animate-spin h-4 w-4 mr-2 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Menyimpan...';
        submitBtn.disabled = true;

        // Kirim form
        const formData = new FormData(this);

        fetch('tambahadmin.php', {
          method: 'POST',
          body: formData
        })
          .then(response => response.text())
          .then(data => {
            // Karena tambahadmin.php menggunakan window.location, kita perlu redirect
            // Tetapi kita akan tetap handle error jika ada
            console.log('Response:', data);

            // Reset form setelah berhasil
            resetTambahModal();
            toggleModal('modalTambahAdmin');

            // Reload halaman untuk update data
            setTimeout(() => {
              location.reload();
            }, 1000);
          })
          .catch(error => {
            console.error('Error:', error);
            showNotification('error', 'Terjadi kesalahan saat menambah data');
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
            updateTambahSubmitButtonState();
          });
      });
    }

    function toggleModal(modalId) {
      const modal = document.getElementById(modalId);
      const overlay = document.getElementById('pageOverlay');
      const wrapper = document.getElementById('main-wrapper');
      const header = document.querySelector('header');
      const sidebar = document.querySelector('aside');

      if (modal.style.display === 'none' || modal.classList.contains('hidden')) {
        // Tutup modal lain yang mungkin terbuka
        const openModals = document.querySelectorAll('.fixed.inset-0:not(.hidden)');
        openModals.forEach(openModal => {
          if (openModal.id !== modalId && openModal.id.includes('modal')) {
            openModal.style.display = 'none';
            openModal.classList.add('hidden');
            openModal.classList.remove('flex');
          }
        });

        // Buka modal
        modal.style.display = 'flex';
        modal.classList.remove('hidden');
        modal.classList.add('flex');

        if (overlay) {
          overlay.classList.remove('hidden');
          overlay.classList.add('block');
        }

        document.body.style.overflow = 'hidden';

        // Turunkan z-index header dan sidebar
        if (header) header.style.zIndex = '50';
        if (sidebar) sidebar.style.zIndex = '50';

        // Nonaktifkan scrolling pada wrapper
        if (wrapper) {
          wrapper.style.overflow = 'hidden';
        }

        // Reset status validasi saat modal dibuka
        if (modalId === 'modalEditAdmin') {
          isFileValid = true;
          updateSubmitButtonState();
        }

        // Reset modal tambah saat dibuka
        if (modalId === 'modalTambahAdmin') {
          resetTambahModal();
        }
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

        // Reset z-index header dan sidebar
        if (header) header.style.zIndex = '';
        if (sidebar) sidebar.style.zIndex = '';

        // Aktifkan kembali scrolling pada wrapper
        if (wrapper) {
          wrapper.style.overflow = '';
        }
      }
    }
    function editAdmin(id) {
      currentEditAdminId = id;

      fetch(`getadmin.php?id=${id}`)
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            document.getElementById('edit_id_admin').value = data.data.id_admin;
            document.getElementById('edit_nama_admin').value = data.data.nama_admin;
            document.getElementById('edit_email_admin').value = data.data.email_admin;

            const fotoUrl = `src/images/user/${data.data.foto_admin || 'user-01.png'}`;
            document.getElementById('edit_current_foto').src = fotoUrl;

            // Reset file container
            document.getElementById('file_name_container').classList.add('hidden');
            document.getElementById('edit_fileName').textContent = '';
            document.getElementById('edit_fileName').setAttribute('data-fullname', '');

            // Reset status validasi
            isFileValid = true;
            document.getElementById('edit_fileError').innerHTML = '';
            updateSubmitButtonState();

            toggleModal('modalEditAdmin');
          } else {
            showNotification('error', 'Gagal mengambil data admin');
          }
        })
        .catch(error => {
          console.error('Error:', error);
          showNotification('error', 'Terjadi kesalahan saat mengambil data');
        });
    }

    // Fungsi untuk menghapus file input
    function clearFileInput() {
      const input = document.getElementById('edit_fileInput');
      const fileNameContainer = document.getElementById('file_name_container');
      const errorElement = document.getElementById('edit_fileError');

      input.value = '';
      fileNameContainer.classList.add('hidden');
      errorElement.innerHTML = '';
      isFileValid = true;

      // Reset ke foto sebelumnya
      if (currentEditAdminId) {
        fetch(`getadmin.php?id=${currentEditAdminId}`)
          .then(response => response.json())
          .then(data => {
            if (data.success) {
              const fotoUrl = `src/images/user/${data.data.foto_admin || 'user-01.png'}`;
              document.getElementById('edit_current_foto').src = fotoUrl;
            }
          });
      }

      updateSubmitButtonState();
    }

    // Fungsi validasi file
    function validateFileInput() {
      const input = document.getElementById('edit_fileInput');
      const file = input.files[0];
      const errorElement = document.getElementById('edit_fileError');
      const fileNameElement = document.getElementById('edit_fileName');
      const fileNameContainer = document.getElementById('file_name_container');

      // Reset error message
      errorElement.innerHTML = '';
      isFileValid = true;

      if (file) {
        // Validasi ukuran file (max 2MB)
        const maxSize = 2 * 1024 * 1024;
        if (file.size > maxSize) {
          errorElement.innerHTML = '<span class="text-red-500">❌ Ukuran file terlalu besar (maks 2MB)</span>';
          isFileValid = false;
          input.value = '';
          fileNameContainer.classList.add('hidden');
        }
        // Validasi tipe file
        else {
          const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
          if (!allowedTypes.includes(file.type)) {
            errorElement.innerHTML = '<span class="text-red-500">❌ Format tidak didukung (hanya JPG, PNG, GIF)</span>';
            isFileValid = false;
            input.value = '';
            fileNameContainer.classList.add('hidden');
          } else {
            // Validasi ekstensi file
            const fileName = file.name;
            const fileExt = fileName.split('.').pop().toLowerCase();
            const allowedExt = ['jpg', 'jpeg', 'png', 'gif'];

            if (!allowedExt.includes(fileExt)) {
              errorElement.innerHTML = '<span class="text-red-500">❌ Ekstensi file tidak valid</span>';
              isFileValid = false;
              input.value = '';
              fileNameContainer.classList.add('hidden');
            } else {
              // File valid, tampilkan preview dan nama file
              const reader = new FileReader();
              reader.onload = function (e) {
                document.getElementById('edit_current_foto').src = e.target.result;
              };
              reader.readAsDataURL(file);

              // Tampilkan nama file dengan truncation
              fileNameElement.textContent = truncateFileName(fileName, 30);
              fileNameElement.setAttribute('data-fullname', fileName);
              fileNameContainer.classList.remove('hidden');

              errorElement.innerHTML = '<span class="text-green-500">✓ File valid</span>';
            }
          }
        }
      } else {
        fileNameContainer.classList.add('hidden');
      }

      // Update status tombol submit
      updateSubmitButtonState();
    }

    // Fungsi untuk memotong nama file
    function truncateFileName(fileName, maxLength) {
      if (fileName.length <= maxLength) {
        return fileName;
      }
      const extension = fileName.split('.').pop();
      const nameWithoutExt = fileName.substring(0, fileName.length - extension.length - 1);
      const truncatedName = nameWithoutExt.substring(0, maxLength - extension.length - 4) + '...';
      return truncatedName + '.' + extension;
    }

    // Fungsi untuk mengubah state tombol submit
    function updateSubmitButtonState() {
      const submitBtn = document.getElementById('edit_submit_btn');

      if (!submitBtn) return;

      // Validasi form lainnya
      const nama = document.getElementById('edit_nama_admin').value.trim();
      const email = document.getElementById('edit_email_admin').value.trim();

      const isFormValid = nama !== '' && email !== '' && isFileValid;

      if (isFormValid) {
        // Aktifkan tombol
        submitBtn.disabled = false;
        submitBtn.classList.remove('bg-gray-400', 'cursor-not-allowed', 'opacity-50');
        submitBtn.classList.add('bg-brand-500', 'hover:bg-brand-600', 'cursor-pointer');
      } else {
        // Nonaktifkan tombol
        submitBtn.disabled = true;
        submitBtn.classList.remove('bg-brand-500', 'hover:bg-brand-600', 'cursor-pointer');
        submitBtn.classList.add('bg-gray-400', 'cursor-not-allowed', 'opacity-50');
      }
    }

    // Event listeners untuk validasi real-time
    document.addEventListener('DOMContentLoaded', function () {
      // Validasi form input
      const namaInput = document.getElementById('edit_nama_admin');
      const emailInput = document.getElementById('edit_email_admin');

      if (namaInput) {
        namaInput.addEventListener('input', updateSubmitButtonState);
      }

      if (emailInput) {
        emailInput.addEventListener('input', updateSubmitButtonState);
      }

      // Handle submit form
      const form = document.getElementById('formEditAdmin');
      if (form) {
        form.addEventListener('submit', function (e) {
          e.preventDefault();

          // Validasi akhir sebelum submit
          const fileInput = document.getElementById('edit_fileInput');
          const file = fileInput.files[0];

          if (file) {
            // Validasi ulang
            const maxSize = 2 * 1024 * 1024;
            const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];

            if (file.size > maxSize) {
              showNotification('error', 'Ukuran file terlalu besar! Maksimal 2MB.');
              return;
            }

            if (!allowedTypes.includes(file.type)) {
              showNotification('error', 'Format file tidak didukung! Hanya JPG, PNG, atau GIF.');
              return;
            }
          }

          // Validasi form lainnya
          const nama = document.getElementById('edit_nama_admin').value.trim();
          const email = document.getElementById('edit_email_admin').value.trim();

          if (!nama || !email) {
            showNotification('error', 'Nama dan Email harus diisi.');
            return;
          }

          // Tampilkan loading
          const submitBtn = document.getElementById('edit_submit_btn');
          const originalText = submitBtn.innerHTML;
          submitBtn.innerHTML = '<svg class="animate-spin h-4 w-4 mr-2 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Memproses...';
          submitBtn.disabled = true;

          // Kirim form
          const formData = new FormData(this);

          fetch('updateadmin.php', {
            method: 'POST',
            body: formData
          })
            .then(response => response.json())
            .then(data => {
              if (data.success) {
                showNotification('success', 'Data admin berhasil diupdate!');
                toggleModal('modalEditAdmin');

                setTimeout(() => {
                  location.reload();
                }, 1500);
              } else {
                showNotification('error', 'Gagal mengupdate data: ' + data.message);
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
                updateSubmitButtonState();
              }
            })
            .catch(error => {
              console.error('Error:', error);
              showNotification('error', 'Terjadi kesalahan saat mengupdate data');
              submitBtn.innerHTML = originalText;
              submitBtn.disabled = false;
              updateSubmitButtonState();
            });
        });
      }
    });

    // Fungsi untuk menampilkan notifikasi
    function showNotification(type, message) {
      let notification = document.getElementById('customNotification');
      if (!notification) {
        notification = document.createElement('div');
        notification.id = 'customNotification';
        notification.className = 'fixed top-4 right-4 z-99999 max-w-sm';
        document.body.appendChild(notification);
      }

      const icon = type === 'success' ? '✓' : '❌';
      const bgColor = type === 'success' ? 'bg-green-500' : 'bg-red-500';

      notification.innerHTML = `
            <div class="${bgColor} text-white px-6 py-4 rounded-lg shadow-lg mb-3 animate-slide-in">
                <div class="flex items-center gap-3">
                    <span class="text-lg">${icon}</span>
                    <span>${message}</span>
                </div>
            </div>
        `;

      setTimeout(() => {
        notification.innerHTML = '';
      }, 5000);
    }

    // Tambahkan style untuk animasi dan tombol disabled
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slide-in {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        @keyframes spin {
            from {
                transform: rotate(0deg);
            }
            to {
                transform: rotate(360deg);
            }
        }
        
        .animate-slide-in {
            animation: slide-in 0.3s ease-out;
        }
        
        .animate-spin {
            animation: spin 1s linear infinite;
        }
        
        .text-xs {
            font-size: 0.75rem;
            line-height: 1rem;
        }
        
        /* Tombol disabled */
        button:disabled {
            cursor: not-allowed !important;
        }
        
        .bg-gray-400 {
            background-color: #9ca3af !important;
        }
        
        .opacity-50 {
            opacity: 0.5 !important;
        }
        
        .cursor-not-allowed {
            cursor: not-allowed !important;
        }
        
        .cursor-pointer {
            cursor: pointer !important;
        }
        
        /* Truncate text */
        .truncate {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        
        .min-w-0 {
            min-width: 0;
        }
        
        /* Tooltip styling */
        .file-name-tooltip {
            position: relative;
            display: inline-block;
        }
        
        .file-name-tooltip:hover::after {
            content: attr(data-fullname);
            position: absolute;
            bottom: 100%;
            left: 50%;
            transform: translateX(-50%);
            background-color: rgba(0, 0, 0, 0.9);
            color: white;
            padding: 8px 12px;
            border-radius: 4px;
            font-size: 12px;
            white-space: normal;
            max-width: 300px;
            word-break: break-word;
            z-index: 1000;
            margin-bottom: 5px;
            pointer-events: none;
        }
        
        .file-name-tooltip:hover::before {
            content: '';
            position: absolute;
            bottom: 100%;
            left: 50%;
            transform: translateX(-50%);
            border-width: 5px;
            border-style: solid;
            border-color: rgba(0, 0, 0, 0.9) transparent transparent transparent;
            margin-bottom: -1px;
            pointer-events: none;
        }
    `;
    document.head.appendChild(style);
  </script>

</body>

</html>