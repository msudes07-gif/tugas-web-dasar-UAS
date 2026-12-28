<?php
include 'koneksi.php';

// pengecekan halaman yang diminta
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

// Daftar halaman yang diizinkan
$halaman_allowed = ['home', 'tentang', 'kontak', '404', 'tambah', 'show', 'edit', 'hapus'];

// Judul setiap halaman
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
// Pemeriksaan halaman
$is_valid_page = in_array($page, $halaman_allowed, true)
    && file_exists("pages/$page.php");
// meneentukan file konten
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
    <link rel="stylesheet" href="style.css">
<style>
    
    @media (max-height: 600px) {
        header.navbar {
            padding-top: 0.4rem !important;
            padding-bottom: 0.4rem !important;
        }
        header .navbar-brand {
            font-size: 1.25rem !important;
        }
        header span {
            font-size: 0.85rem;
        }
        footer {
            padding-top: 0.4rem !important;
            padding-bottom: 0.4rem !important;
            font-size: 0.8rem;
            flex-shrink: 0;
            min-height: 30px;
        }
    }
    @media (max-height: 450px) {
        header.navbar {
            padding-top: 0.2rem !important;
            padding-bottom: 0.2rem !important;
        }
        header .navbar-brand {
            font-size: 1rem !important;
        }
        header span {
            font-size: 0.75rem;
        }
        footer {
            padding-top: 0.2rem !important;
            padding-bottom: 0.2rem !important;
            font-size: 0.7rem;
            flex-shrink: 0;
            min-height: 30px;
        }
    }
    
    .layout-utama {
        padding-top: 6px !important;
        padding-right: 6px !important;
        padding-bottom: 47px !important;
        padding-left: 6px !important;
    }
   
    .layout-baris > * {
        padding: 6px !important;
    }
    
    .layout-baris {
        margin-left: 0 !important;
        margin-right: 0 !important;
        margin-bottom: 16px;
    }
    
    .row {
        margin-bottom: 16px;
    }

    .tombol-simpan {
        background-color: #d1e7dd !important;
        color: #0f5132 !important;
        border: 1px solid #badbcc !important;
        transition: all 0.2s ease;
    }

    .tombol-simpan:hover {
        background-color: #a3cfbb !important;
        color: #0f5132 !important;
        border-color: #75b798 !important;
    }
    
    
</style>
</head>
<body class="bg-light min-vh-100 d-flex flex-column">
    <header class="navbar navbar-dark bg-success shadow-sm px-4 py-3">
        <div class="d-flex align-items-center gap-3">
            
            <a href="index.php?page=home"
               class="navbar-brand fw-bold fs-3 mb-0">
                Tugas UI
            </a>
        </div>
        
        <span class="text-white fw-semibold">
            Website Dasar
        </span>
    </header>
  
    <div class="container-fluid flex-grow-1 d-flex flex-column layout-utama">
        <div class="row flex-grow-1 align-items-stretch layout-baris">
            
            <aside class="offcanvas-lg offcanvas-start col-lg-2 bg-transparent border-0 p-0"
            tabindex="-1" id="menuSidebar">
                
                <div class="bg-success-subtle rounded-3 shadow-sm h-100 p-4">
                  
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
                               class="nav-link fw-semibold <?= $is_valid_page && $page === 'home' ? 'bg-success text-white' : 'text-success-emphasis'; ?>">
                                Home
                            </a>
                            <a href="index.php?page=tentang"
                               class="nav-link fw-semibold <?= $is_valid_page && $page === 'tentang' ? 'bg-success text-white' : 'text-success-emphasis'; ?>">
                                Tentang
                            </a>
                            <a href="index.php?page=kontak"
                               class="nav-link fw-semibold <?= $is_valid_page && $page === 'kontak' ? 'bg-success text-white' : 'text-success-emphasis'; ?>">
                                Kontak
                            </a>
                        </nav>
                    </div>
                </div>
            </aside>
            
            <div class="col-auto d-lg-none pt-3 px-2">
                <button class="btn btn-outline-success w-100"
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
