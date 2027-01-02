<?php
/** @var mysqli $koneksi */
include '../koneksi.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Metode permintaan tidak valid.'
    ]);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

$id = filter_var(
    $data['id'] ?? null,
    FILTER_VALIDATE_INT
);

if ($id === false || $id === null || $id <= 0) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'ID mahasiswa tidak valid.'
    ]);
    exit;
}

$stmt = mysqli_prepare(
    $koneksi,
    "DELETE FROM mahasiswa WHERE id = ?"
);

if (!$stmt) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Gagal memproses penghapusan data.'
    ]);
    exit;
}

mysqli_stmt_bind_param($stmt, "i", $id);

$query = mysqli_stmt_execute($stmt);

if ($query && mysqli_stmt_affected_rows($stmt) > 0) {
    echo json_encode([
        'success' => true
    ]);
} else {
    http_response_code(404);
    echo json_encode([
        'success' => false,
        'message' => 'Data mahasiswa tidak ditemukan atau gagal dihapus.'
    ]);
}

mysqli_stmt_close($stmt);
exit;