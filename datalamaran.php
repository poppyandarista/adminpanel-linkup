<?php
require_once 'session_check.php';
include 'koneksi.php';

$db = new database();
$data_lamaran = $db->tampil_data_lamaran();

// Tangani hapus
if (isset($_GET['action']) && $_GET['action'] == 'hapus' && isset($_GET['id'])) {
    $id = $_GET['id'];

    if (is_numeric($id)) {
        if ($db->hapus_lamaran($id)) {
            $data_lamaran = $db->tampil_data_lamaran();
        }
    }
}

// Tangani update status
if (isset($_GET['action']) && $_GET['action'] == 'update_status' && isset($_GET['id']) && isset($_GET['status'])) {
    $id = $_GET['id'];
    $status = $_GET['status'];
    $catatan = $_GET['catatan'] ?? '';

    if (is_numeric($id)) {
        if ($db->update_status_lamaran($id, $status, $catatan)) {
            $data_lamaran = $db->tampil_data_lamaran();
        }
    }
}
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport"
        content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>Data Lamaran | LinkUp</title>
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

        /* Style untuk tabel lamaran */
        #lamaranTable tbody tr {
            height: 60px !important;
        }

        #lamaranTable td {
            padding-top: 0.75rem !important;
            padding-bottom: 0.75rem !important;
            padding-left: 1rem !important;
            padding-right: 1rem !important;
        }

        #lamaranTable th {
            padding-top: 0.75rem !important;
            padding-bottom: 0.75rem !important;
        }

        /* Modal */
        #modalHapusLamaran,
        #modalUpdateStatus {
            display: none;
        }

        #modalHapusLamaran:not(.hidden),
        #modalUpdateStatus:not(.hidden) {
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

        /* Status badges */
        .status-badge {
            padding: 3px 10px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
            text-align: center;
            display: inline-block;
            min-width: 70px;
        }

        .status-diproses {
            background-color: #fef3c7;
            color: #92400e;
            border: 1px solid #fbbf24;
        }

        .dark .status-diproses {
            background-color: #92400e;
            color: #fef3c7;
            border-color: #d97706;
        }

        .status-diterima {
            background-color: #d1fae5;
            color: #065f46;
            border: 1px solid #10b981;
        }

        .dark .status-diterima {
            background-color: #065f46;
            color: #d1fae5;
            border-color: #059669;
        }

        .status-ditolak {
            background-color: #fee2e2;
            color: #991b1b;
            border: 1px solid #ef4444;
        }

        .dark .status-ditolak {
            background-color: #991b1b;
            color: #fee2e2;
            border-color: #dc2626;
        }

        /* Catatan HRD */
        .catatan-box {
            background: #f0f9ff;
            border: 1px solid #e0f2fe;
            border-radius: 6px;
            padding: 8px 10px;
            font-size: 12px;
            color: #0369a1;
            margin-top: 5px;
        }

        .dark .catatan-box {
            background: #0c4a6e;
            border-color: #0369a1;
            color: #bae6fd;
        }

        /* Form styling */
        .form-group {
            margin-bottom: 12px;
        }

        .form-label {
            display: block;
            margin-bottom: 4px;
            font-size: 12px;
            font-weight: 600;
            color: #374151;
        }

        .dark .form-label {
            color: #d1d5db;
        }

        .form-control {
            width: 100%;
            padding: 6px 10px;
            font-size: 13px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            background-color: white;
        }

        .dark .form-control {
            background-color: #374151;
            border-color: #4b5563;
            color: #f3f4f6;
        }

        .form-textarea {
            min-height: 60px;
            resize: vertical;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .status-badge {
                min-width: 60px;
                font-size: 10px;
                padding: 2px 8px;
            }
        }

        /* Avatar kecil */
        .avatar-small {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            object-fit: cover;
        }

        .avatar-placeholder-small {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background-color: #4f46e5;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 12px;
        }

        /* Tombol aksi */
        .action-btn {
            padding: 0.35rem 0.75rem;
            font-size: 0.75rem;
            border-radius: 5px;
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

        /* ==================== PERBAIKAN DATATABLES v2 UNTUK LAMARAN ==================== */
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
        #lamaranTable_wrapper .flex {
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

        /* ==================== PERBAIKAN TAMBAHAN UNTUK RESPONSIVENESS ==================== */
        @media (max-width: 768px) {

            #lamaranTable_wrapper .dt-length,
            #lamaranTable_wrapper .dt-search {
                margin-bottom: 0.5rem !important;
            }

            #lamaranTable_wrapper .dt-info,
            #lamaranTable_wrapper .dt-paging {
                margin-top: 0.5rem !important;
            }
        }
    </style>
</head>

<body
    x-data="{ page: 'dataLamaran', 'loaded': true, 'darkMode': false, 'stickyMenu': false, 'sidebarToggle': false, 'scrollTop': false, 'modalOpen': false }"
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
                            Data Lamaran
                        </h2>
                        <nav>
                            <ol class="flex items-center gap-2">
                                <li><a class="font-medium" href="index.php">Home ></a></li>
                                <li class="font-medium text-primary">Data Lamaran</li>
                            </ol>
                        </nav>
                    </div>

                    <div
                        class="rounded-sm border border-stroke bg-white shadow-default dark:border-strokedark dark:bg-boxdark">
                        <div
                            class="border-b border-stroke px-4 py-4 dark:border-strokedark sm:px-6 xl:px-7.5 flex justify-between items-center">
                            <h3 class="font-medium text-black dark:text-white">Tabel Data Lamaran</h3>
                            <!-- Hanya tampilkan judul, TIDAK ADA tombol tambah dan refresh -->
                        </div>
                        <div class="p-4 sm:p-6 xl:p-7.5">
                            <table id="lamaranTable" class="w-full table-auto border-collapse text-left">
                                <thead>
                                    <tr class="bg-gray-2 dark:bg-meta-4">
                                        <th class="px-4 py-3 font-medium text-black dark:text-white">ID Lamaran</th>
                                        <th class="px-4 py-3 font-medium text-black dark:text-white">Pelamar</th>
                                        <th class="px-4 py-3 font-medium text-black dark:text-white">Perusahaan &
                                            Lowongan</th>
                                        <th class="px-4 py-3 font-medium text-black dark:text-white">Tanggal Lamar</th>
                                        <th class="px-4 py-3 font-medium text-black dark:text-white">Status</th>
                                        <th class="px-4 py-3 font-medium text-black dark:text-white">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if (!empty($data_lamaran)) {
                                        foreach ($data_lamaran as $row) {
                                            $format_id = "A" . sprintf("%04d", $row['id_lamaran']);
                                            $tanggal = date('d M Y', strtotime($row['tanggal_lamar']));

                                            // Get status class
                                            $status_class = '';
                                            switch ($row['status_lamaran']) {
                                                case 'Diproses':
                                                    $status_class = 'status-diproses';
                                                    break;
                                                case 'Diterima':
                                                    $status_class = 'status-diterima';
                                                    break;
                                                case 'Ditolak':
                                                    $status_class = 'status-ditolak';
                                                    break;
                                            }
                                            ?>
                                            <tr class="border-b border-[#eee] dark:border-strokedark">
                                                <td class="px-4 py-3">
                                                    <p class="text-black dark:text-white font-medium text-sm">
                                                        <?php echo $format_id; ?>
                                                    </p>
                                                    <?php if (!empty($row['catatan_hrd'])): ?>
                                                        <div class="catatan-box"
                                                            title="<?php echo htmlspecialchars($row['catatan_hrd']); ?>">
                                                            <span class="font-medium">Catatan:</span>
                                                            <?php echo substr(htmlspecialchars($row['catatan_hrd']), 0, 50) . (strlen($row['catatan_hrd']) > 50 ? '...' : ''); ?>
                                                        </div>
                                                    <?php endif; ?>
                                                </td>

                                                <td class="px-4 py-3">
                                                    <div class="flex items-center gap-2">
                                                        <div class="flex-shrink-0">
                                                            <?php if (!empty($row['foto_user'])): ?>
                                                                <img src="src/images/user/<?php echo $row['foto_user']; ?>"
                                                                    alt="Foto" class="avatar-small">
                                                            <?php else: ?>
                                                                <div class="avatar-placeholder-small">
                                                                    <?php echo !empty($row['nama_user']) ? substr($row['nama_user'], 0, 1) : 'P'; ?>
                                                                </div>
                                                            <?php endif; ?>
                                                        </div>
                                                        <div>
                                                            <h5 class="font-medium text-black dark:text-white text-sm">
                                                                <?php echo htmlspecialchars($row['nama_user'] ?? 'Pelamar'); ?>
                                                            </h5>
                                                            <p class="text-xs text-gray-500">
                                                                <?php echo $row['email_user'] ?? '-'; ?>
                                                            </p>
                                                        </div>
                                                    </div>
                                                </td>

                                                <td class="px-4 py-3">
                                                    <div class="flex items-center gap-2 mb-2">
                                                        <div class="perusahaan-logo-container">
                                                            <?php if (!empty($row['logo_perusahaan'])): ?>
                                                                <img src="src/images/company/<?php echo $row['logo_perusahaan']; ?>"
                                                                    alt="Logo" class="perusahaan-logo" />
                                                            <?php else: ?>
                                                                <span class="perusahaan-placeholder">
                                                                    <?php echo substr($row['nama_perusahaan'] ?? 'CO', 0, 2); ?>
                                                                </span>
                                                            <?php endif; ?>
                                                        </div>
                                                        <div>
                                                            <p class="text-sm text-black dark:text-white font-medium">
                                                                <?php echo htmlspecialchars($row['nama_perusahaan'] ?? '-'); ?>
                                                            </p>
                                                            <p class="text-xs text-gray-500">
                                                                <?php echo htmlspecialchars($row['judul_lowongan'] ?? '-'); ?>
                                                            </p>
                                                        </div>
                                                    </div>
                                                </td>

                                                <td class="px-4 py-3">
                                                    <p class="text-sm text-black dark:text-white">
                                                        <?php echo $tanggal; ?>
                                                    </p>
                                                </td>

                                                <td class="px-4 py-3">
                                                    <span class="status-badge <?php echo $status_class; ?>">
                                                        <?php echo $row['status_lamaran']; ?>
                                                    </span>
                                                </td>

                                                <td class="px-4 py-3">
                                                    <div class="flex gap-2">
                                                        <!-- Ganti tombol edit yang lama dengan ini -->
                                                        <div class="flex gap-2">
                                                            <button onclick="showUpdateStatus(
                                                            <?php echo $row['id_lamaran']; ?>,
                                                            '<?php echo addslashes($row['nama_user'] ?? 'Pelamar'); ?>',
                                                            '<?php echo addslashes($row['judul_lowongan'] ?? '-'); ?>',
                                                            '<?php echo addslashes($row['status_lamaran']); ?>',
                                                            '<?php echo addslashes($row['catatan_hrd'] ?? ''); ?>'
                                                        )"
                                                                class="inline-flex items-center gap-1 px-2 py-1.5 text-xs font-medium text-white transition rounded bg-brand-500 hover:bg-brand-600 action-btn">
                                                                <svg class="fill-current h-3 w-3" width="20" height="20"
                                                                    viewBox="0 0 20 20" fill="none"
                                                                    xmlns="http://www.w3.org/2000/svg">
                                                                    <path
                                                                        d="M13.5858 3.58579C14.3668 2.80474 15.6332 2.80474 16.4142 3.58579C17.1953 4.36683 17.1953 5.63316 16.4142 6.41421L15.6213 7.20711L12.7929 4.37868L13.5858 3.58579Z"
                                                                        fill="white" />
                                                                    <path
                                                                        d="M11.3787 5.79289L3 14.1716V17H5.82842L14.2071 8.62132L11.3787 5.79289Z"
                                                                        fill="white" />
                                                                </svg>
                                                                Edit
                                                            </button>

                                                            <button
                                                                onclick="showDeleteConfirmation(<?php echo $row['id_lamaran']; ?>, '<?php echo addslashes($row['judul_lowongan'] ?? 'lamaran'); ?>')"
                                                                style="background-color: #dc2626;"
                                                                class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-medium text-white transition rounded-lg hover:opacity-80">
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5"
                                                                    viewBox="0 0 20 20" fill="currentColor">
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
                                        echo "<tr><td colspan='6' class='text-center py-4'>Tidak ada data lamaran</td></tr>";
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

    <!-- Modal Update Status -->
    <div id="modalUpdateStatus"
        class="modal-container fixed inset-0 hidden items-center justify-center transition-all duration-300 z-9999">
        <div class="absolute inset-0 bg-black/20" onclick="hideAllModals()"></div>
        <div
            class="modal-content bg-white dark:bg-boxdark w-full max-w-md mx-4 rounded-xl shadow-xl relative flex flex-col overflow-hidden">
            <div
                class="sticky top-0 z-10 bg-white dark:bg-boxdark border-b border-stroke dark:border-strokedark px-4 py-3">
                <div class="flex items-center justify-between">
                    <div>
                        <h5 class="text-base font-bold text-black dark:text-white">Update Status Lamaran</h5>
                        <p class="text-xs text-gray-500">Ubah status lamaran pelamar</p>
                    </div>
                    <button onclick="hideAllModals()" class="text-gray-400 hover:text-red-500 transition-colors p-1">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path d="M18 6L6 18M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
            <div class="p-4">
                <form id="formUpdateStatus" class="space-y-3">
                    <input type="hidden" id="updateLamaranId" name="id">

                    <div class="grid grid-cols-2 gap-3">
                        <div class="form-group">
                            <label class="form-label">Pelamar</label>
                            <input type="text" id="updatePelamarNama" class="form-control" readonly>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Lowongan</label>
                            <input type="text" id="updateLowonganJudul" class="form-control" readonly>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div class="form-group">
                            <label class="form-label">Status Saat Ini</label>
                            <input type="text" id="updateStatusSaatIni" class="form-control" readonly>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Status Baru *</label>
                            <select name="status" id="updateStatusBaru" required class="form-control">
                                <option value="">Pilih Status</option>
                                <option value="Diproses">Diproses</option>
                                <option value="Diterima">Diterima</option>
                                <option value="Ditolak">Ditolak</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Catatan HRD (Opsional)</label>
                        <textarea name="catatan" id="updateCatatan" rows="3" class="form-control form-textarea"
                            placeholder="Tambahkan catatan untuk pelamar..."></textarea>
                    </div>

                    <div class="flex justify-end gap-2 pt-3">
                        <button type="button" onclick="hideAllModals()"
                            class="px-3 py-1.5 text-xs font-medium text-gray-600 bg-gray-100 rounded hover:bg-gray-200 dark:bg-meta-4 dark:text-gray-300">Batal</button>
                        <button type="button" onclick="updateStatusLamaran()"
                            class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium text-white transition rounded bg-brand-500 hover:bg-brand-600">
                            Update Status
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Konfirmasi Hapus -->
    <div id="modalHapusLamaran"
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
                    <p class="text-sm text-gray-600 dark:text-gray-400" id="hapusMessageLamaran">
                        Apakah Anda yakin ingin menghapus data ini?
                    </p>
                </div>
                <div class="flex justify-center gap-2">
                    <button type="button" onclick="hideAllModals()"
                        class="px-3 py-1.5 text-xs font-medium text-gray-700 bg-gray-100 rounded hover:bg-gray-200 transition-colors">
                        Batal
                    </button>
                    <button type="button" id="confirmDeleteLink" style="background-color: #dc2626;"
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
            $('#lamaranTable').DataTable({
                "dom": '<"flex flex-wrap items-center justify-between gap-3 mb-3"lf>rt<"flex flex-wrap items-center justify-between gap-3 mt-3"ip>',
                "language": {
                    "search": "",
                    "searchPlaceholder": "Cari lamaran...",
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
            const modals = ['modalUpdateStatus', 'modalHapusLamaran'];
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

        // Fungsi untuk menampilkan modal update status (TANPA AJAX)
        function showUpdateStatus(id, nama_pelamar, judul_lowongan, status_saat_ini, catatan) {
            // Isi form dengan data yang sudah ada di halaman
            document.getElementById('updateLamaranId').value = id;
            document.getElementById('updatePelamarNama').value = nama_pelamar || 'Pelamar';
            document.getElementById('updateLowonganJudul').value = judul_lowongan || '-';
            document.getElementById('updateStatusSaatIni').value = status_saat_ini || 'Diproses';
            document.getElementById('updateStatusBaru').value = status_saat_ini || 'Diproses';
            document.getElementById('updateCatatan').value = catatan || '';

            toggleModal('modalUpdateStatus');
        }

        function updateStatusLamaran() {
            const id = document.getElementById('updateLamaranId').value;
            const status = document.getElementById('updateStatusBaru').value;
            const catatan = document.getElementById('updateCatatan').value;

            if (!status) {
                alert('Silakan pilih status baru!');
                return;
            }

            // Encode catatan untuk URL
            const catatanEncoded = encodeURIComponent(catatan);

            // Redirect untuk update
            window.location.href = `datalamaran.php?action=update_status&id=${id}&status=${status}&catatan=${catatanEncoded}`;
        }

        function showDeleteConfirmation(id, judul) {
            const message = document.getElementById('hapusMessageLamaran');
            message.textContent = `Apakah Anda yakin ingin menghapus lamaran untuk "${judul}"?`;

            const deleteLink = document.getElementById('confirmDeleteLink');
            deleteLink.href = `datalamaran.php?action=hapus&id=${id}`;

            toggleModal('modalHapusLamaran');
        }
    </script>
</body>

</html>