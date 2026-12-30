<?php
include 'koneksi.php';
$page = isset($_GET['page']) ? $_GET['page'] : 'home';
$halaman_allowed = ['home', 'tentang', 'kontak', '404', 'tambah', 'show', 'edit', 'hapus'];

$titles = [
    'home'    => 'Home',
    'tentang' => 'Tentang',
    'kontak'  => 'Kontak',
    '404'     => '404',
    'tambah'  => 'tambah',
    'show'    => 'show',
    'edit'    => 'edit',
    'hapus'   => 'hapus'
];

$is_valid_page = in_array($page, $halaman_allowed, true)
    && file_exists("pages/$page.php");
if (!$is_valid_page) {
    http_response_code(404);
}
$content_file = $is_valid_page
    ? "pages/$page.php"
    : "pages/404.php";
$page_title = $is_valid_page
    ? $titles[$page]
    : 'Halaman Tidak Ditemukan';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8'); ?></title>

    <link href="pages/bootstrap-5.3.9-dist/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="style.css?v=3">

</head>
<body class="bg-light min-vh-100 d-flex flex-column">
    <header class="navbar navbar-dark app-navbar shadow-sm px-4 py-3">
        <div class="d-flex align-items-center gap-3">
            
            <a href="index.php?page=home"
               class="navbar-brand fw-bold fs-3 mb-0">
                Tugas UAS
            </a>
        </div>
        
        <span class="text-white fw-semibold">
            Ini Hanya Website Dasar 
        </span>
    </header>
  
    <div class="container-fluid flex-grow-1 d-flex flex-column layout-utama">
        <div class="row flex-grow-1 align-items-stretch layout-baris">
            
            <aside class="offcanvas-lg offcanvas-start col-lg-2 bg-transparent border-0 p-0"
            tabindex="-1" id="menuSidebar">
                
                <div class="sidebar-menu rounded-3 shadow-sm h-100 p-4">
                  
                    <div class="offcanvas-header d-lg-none">
                        <h5 class="offcanvas-title">
                            Menu Navigasi
                        </h5>
                        <button type="button"
                                class="btn-close"
                                data-bs-dismiss="offcanvas"
                                data-bs-target="#menuSidebar"
                                aria-label="Tutup menu navigasi">
                        </button>
                    </div>
                    
                    <div class="offcanvas-body p-0">
                        <nav class="nav nav-pills flex-column gap-2">
                            <a href="index.php?page=home"
                               class="nav-link fw-semibold <?= $is_valid_page && $page === 'home' ? 'menu-aktif' : 'menu-tidak-aktif'; ?>">
                                Home
                            </a>
                            <a href="index.php?page=tentang"
                               class="nav-link fw-semibold <?= $is_valid_page && $page === 'tentang' ? 'menu-aktif' : 'menu-tidak-aktif'; ?>">
                                Tentang
                            </a>
                            <a href="index.php?page=kontak"
                               class="nav-link fw-semibold <?= $is_valid_page && $page === 'kontak' ? 'menu-aktif' : 'menu-tidak-aktif'; ?>">
                                Kontak
                            </a>
                        </nav>
                    </div>
                </div>
            </aside>
            
            <div class="col-auto d-lg-none pt-3 px-2">
                <button class="btn btn-sidebar w-100"
                        type="button"
                        data-bs-toggle="offcanvas"
                        data-bs-target="#menuSidebar"
                        aria-controls="menuSidebar">
                    ☰
                </button>
            </div>
           
            <main class="col col-lg-10 p-0 d-flex">
                <div class="bg-white rounded-3 shadow-sm p-4 w-100 flex-grow-1">
                    <?php include($content_file); ?>

                </div>
            </main>
        </div>
    </div>
    <footer class="bg-success-subtle border-top border-success-subtle text-center py-2 fixed-bottom">
    <p class="mb-0 text-success-emphasis">
        &copy; <?= date('Y'); ?> Tugas UI. All rights reserved.
    </p>
    </footer>
    
    <script src="pages/bootstrap-5.3.9-dist/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
