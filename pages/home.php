<?php
/** @var mysqli $koneksi */
$title = "SELAMAT DATANG DI HALAMAN UTAMA";
?>

<section class="p-4 p-md-5 mb-4 home-hero rounded-4 shadow-sm">
    <div class="d-flex flex-column flex-md-row align-items-center gap-4">
        <!-- stiker orang -->
        <div class="home-hero-icon text-white rounded-circle p-3 fs-1 flex-shrink-0">
            <span>👥</span>
        </div>
        <!-- ucapan sambutan -->
        <div class="text-center text-md-start">
            <h1 class="home-title fw-bold fs-2 mb-2">
                <?= $title; ?>
            </h1>
            <p class="text-dark fs-5 mb-2">
                Belajarlah Dengan Sungguh-Sungguh, Biar Ga Dikira Hasil AI
            </p>
            <p class="home-subtitle fw-semibold mb-0">
                HEHEHEHE
            </p>
        </div>
    </div>
</section>
<section aria-label="Fitur utama">
    <div class="mb-3">
        <a href="pages/tambah.php" class="btn home-btn rounded-3 shadow-sm px-4 py-2 fw-semibold">
            <span class="me-2">+</span>
            Tambah Data Mahasiswa
        </a>
    </div>
    <?php
    $query = mysqli_query($koneksi, "SELECT * FROM mahasiswa");
    if (!$query) {
        die("Query database gagal: " . mysqli_error($koneksi));
    }
    ?>
    <div class="table-responsive">
        <table class="table table-hover table-bordered align-middle mb-0 border-success-subtle">
            <tr>
                <th class="home-table-header text-white text-center py-3">Nama Depan</th>
                <th class="home-table-header text-white text-center py-3">Nama Belakang</th>
                <th class="home-table-header text-white py-3 text-center">Aksi</th>
            </tr>
            <?php
            while ($row = mysqli_fetch_assoc($query)) {
                $id = (int) $row['id'];
                $nama_lengkap = trim($row['nama_lengkap'] ?? '');
                $nama = preg_split('/\s+/', $nama_lengkap, 2, PREG_SPLIT_NO_EMPTY);
                $nama_depan = $nama[0] ?? '-';
                $nama_belakang = $nama[1] ?? '';
            ?>
                <tr>
                    <td class="text-center">
                        <?= htmlspecialchars($nama_depan); ?>
                    </td>
                    <td class="text-center">
                        <?= htmlspecialchars($nama_belakang); ?>
                    </td>
                    <td class="text-center">
                        <a href="index.php?page=show&id=<?= $id; ?>"
                           class="btn btn-primary btn-sm rounded-3 px-3">
                            Show
                        </a>
                        <a href="index.php?page=edit&id=<?= $id; ?>"
                           class="btn home-edit-btn btn-sm rounded-3 px-3">
                            Edit
                        </a>                        
                        <a href="pages/hapus.php?id=<?= $id; ?>"
                        class="btn btn-danger btn-sm rounded-3 px-3"
                        onclick="return confirm('Yakin ingin menghapus data ini?')">
                            Hapus
                        </a>
                    </td>
                </tr>
            <?php
            }
            ?>
        </table>
    </div>
</section>
