<?php
/** @var mysqli $koneksi */
include '../koneksi.php';
if (!isset($_GET['id'])) {
    header('Location: ../index.php?page=home');
    exit;
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($id === false || $id === null || $id <= 0) {
    echo "<script>
        alert('ID mahasiswa tidak valid.');
        window.location.href='../index.php?page=home';
    </script>";
    exit;
}

$stmt = mysqli_prepare(
    $koneksi,
    "DELETE FROM mahasiswa WHERE id = ?"
);

if (!$stmt) {
    echo "<script>
        alert('Gagal memproses penghapusan data.');
        window.location.href='../index.php?page=home';
    </script>";
    exit;
}
mysqli_stmt_bind_param($stmt, "i", $id);

$query = mysqli_stmt_execute($stmt);

if ($query && mysqli_stmt_affected_rows($stmt) > 0) {

    echo "<script>
        alert('Data mahasiswa berhasil dihapus.');
        window.location.href='../index.php?page=home';
    </script>";

} else {

    echo "<script>
        alert('Data mahasiswa tidak ditemukan atau gagal dihapus.');
        window.location.href='../index.php?page=home';
    </script>";
}

mysqli_stmt_close($stmt);

exit;
?>
