<?php
require_once 'koneksi.php';

header('Content-Type: application/json');

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $db = new database();
    $perusahaan = get_perusahaan_by_id($db, $_GET['id']);

    if ($perusahaan) {
        echo json_encode([
            'success' => true,
            'data' => $perusahaan
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Data tidak ditemukan'
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'ID tidak valid'
    ]);
}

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