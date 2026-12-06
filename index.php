<?php
require_once __DIR__ . '/config/guard.php';
require_login(); // wajib login untuk mengakses dashboard

$page = isset($_GET['page']) ? $_GET['page'] : 'view_dokumen';
$role = (int) $_SESSION['role'];

// Jika role adalah 4 dan mengakses halaman selain sj_manual, arahkan ke sj_manual
if ($role === 4 && $page === 'view_dokumen') {
    $page = 'sj_manual';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>D-OUT | Dashboard</title>

    <!-- Favicon / Ikon Tab Web -->
    <link rel="icon" type="image/png" href="logo.png">

    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome untuk Icon -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- CSS Kustom untuk Tabel Padat -->
    <link rel="stylesheet" href="css/view_dokumen.css">

    <!-- Tema tampilan (sidebar, top bar, komponen) -->
    <link rel="stylesheet" href="css/theme.css">
</head>
<body>

    <div class="d-flex">
        <!-- SIDEBAR -->
        <nav id="sidebar">
            <div class="sidebar-header">
                <a href="index" class="sidebar-brand">
                    <div class="brand-logo">
                        <img src="logo.png" alt="D-OUT">
                    </div>
                    <div class="brand-text">
                        <div class="brand-name">D-OUT</div>
                        <div class="brand-sub">Document Out Tracking</div>
                    </div>
                </a>
            </div>

            <!-- MENU NAVIGASI SIDEBAR -->
            <ul class="components">

                <!-- MENU UTAMA: DELIVERY ORDER (Disembunyikan jika role 4) -->
                <?php if (in_array($role, [1, 2, 3, 5, 99], true)): ?>
                    <?php
                    $is_do_active = ($page == 'view_dokumen' || $page == 'analisa' || $page == 'laporan_selisih' || $page == 'tambah' || $page == 'edit_dokumen');
                    ?>
                    <li class="<?= $is_do_active ? 'has-active' : ''; ?>">
                        <a href="#doSubMenu" data-bs-toggle="collapse" class="dropdown-toggle-custom" aria-expanded="<?= $is_do_active ? 'true' : 'false'; ?>">
                            <i class="fas fa-clipboard-list"></i>
                            <span class="menu-label">Delivery Order</span>
                            <i class="fas fa-chevron-down arrow"></i>
                        </a>

                        <!-- KONTEN SUB-MENU (Collapse) -->
                        <div class="collapse <?= $is_do_active ? 'show' : ''; ?>" id="doSubMenu">
                            <ul class="submenu">
                                <li>
                                    <a href="index?page=view_dokumen" class="<?= ($page == 'view_dokumen' || $page == 'edit_dokumen') ? 'active' : ''; ?>">
                                        <i class="fas fa-list"></i> <span class="menu-label">Data Dokumen</span>
                                    </a>
                                </li>

                                <!-- SUB-MENU CEK SELISIH DATA -->
                                <?php if ($role === 2 || $role === 5 || $role === 99): ?>
                                <li>
                                    <a href="index.php?page=analisa" class="<?= ($page == 'analisa' || $page == 'laporan_selisih') ? 'active' : ''; ?>">
                                        <i class="fas fa-chart-bar"></i> <span class="menu-label">Cek Selisih Data</span>
                                    </a>
                                </li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </li>
                <?php endif; ?>

                <!-- MENU UTAMA: SJ MANUAL -->
                <?php if (in_array($role, [1, 2, 3, 4, 5, 99], true)): ?>
                    <li class="<?= ($page == 'sj_manual') ? 'active' : ''; ?>">
                        <a href="index?page=sj_manual">
                            <i class="fas fa-file-alt"></i> <span class="menu-label">SJ Manual</span>
                        </a>
                    </li>
                <?php endif; ?>

                <!-- MENU UTAMA: KENDARAAN -->
                <?php if (in_array($role, [1, 2, 3, 4, 99], true)): ?>
                    <li class="<?= ($page == 'kendaraan') ? 'active' : ''; ?>">
                        <a href="index?page=kendaraan">
                            <i class="fas fa-truck"></i> <span class="menu-label">Kendaraan</span>
                        </a>
                    </li>
                <?php endif; ?>

                <!-- MENU TAMBAH USER: Khusus Role 99 (Admin) -->
                <?php if ($role === 99): ?>
                    <li class="<?= ($page == 'tambah_user') ? 'active' : ''; ?>">
                        <a href="index?page=tambah_user">
                            <i class="fas fa-user-plus"></i> <span class="menu-label">Tambah User</span>
                        </a>
                    </li>
                <?php endif; ?>

                <!-- MENU LOG AKTIVITAS: Khusus Administrator (Role 99) -->
                <?php if ($role === 99): ?>
                    <li class="<?= ($page == 'log_aktivitas') ? 'active' : ''; ?>">
                        <a href="index?page=log_aktivitas">
                            <i class="fas fa-history"></i> <span class="menu-label">Log Aktivitas</span>
                        </a>
                    </li>
                <?php endif; ?>
            </ul>

            <!-- AREA BAWAH: Akun + Logout -->
            <ul class="components sidebar-bottom">
                <?php if (in_array($role, [1, 2, 3, 4, 5, 99], true)): ?>
                    <li class="<?= ($page == 'ganti_password') ? 'active' : ''; ?>">
                        <a href="index?page=ganti_password">
                            <i class="fas fa-key"></i> <span class="menu-label">Ganti Password</span>
                        </a>
                    </li>
                <?php endif; ?>
                <li>
                    <a href="logout.php" class="text-danger">
                        <i class="fas fa-sign-out-alt"></i> <span class="menu-label">Logout</span>
                    </a>
                </li>
            </ul>
        </nav>

        <!-- KONTEN UTAMA -->
        <div id="content">
            <nav class="navbar navbar-expand-lg navbar-custom shadow-sm mb-4 px-4 py-2">
                <div class="container-fluid px-0 d-flex justify-content-between align-items-center">
                    <div class="topbar-user">
                        <span class="ava"><i class="fas fa-user"></i></span>
                        <span>Halo, <strong><?= h($_SESSION['nama'] ?? 'User'); ?></strong></span>
                        <span class="topbar-role"><?= h($_SESSION['bagian'] ?? '-'); ?></span>
                    </div>
                    <span class="topbar-date"><i class="far fa-calendar-alt"></i><?= h(date('d M Y')); ?></span>
                </div>
            </nav>

            <div class="container-fluid px-0">
                <?php
                switch ($page) {
                    case 'view_dokumen':
                        if (in_array($role, [1, 2, 3, 5, 99], true)) {
                            include 'DO/view_dokumen.php';
                        } else {
                            echo "<div class='alert alert-danger text-center'>Akses ditolak! Anda tidak memiliki hak akses ke halaman ini.</div>";
                        }
                        break;
                    case 'sj_manual':
                        if (in_array($role, [1, 2, 3, 4, 5, 99], true)) {
                            include 'sj_manual/sj_manual.php';
                        } else {
                            echo "<div class='alert alert-danger text-center'>Akses ditolak! Anda tidak memiliki hak akses ke halaman ini.</div>";
                        }
                        break;
                    case 'kendaraan':
                        if (in_array($role, [1, 2, 3, 4, 99], true)) {
                            include 'kendaraan/kendaraan.php';
                        } else {
                            echo "<div class='alert alert-danger text-center'>Akses ditolak! Anda tidak memiliki hak akses ke halaman ini.</div>";
                        }
                        break;
                    case 'tambah':
                        if (in_array($role, [1, 2, 3, 5, 99], true)) {
                            include 'DO/tambah_dokumen.php';
                        } else {
                            echo "<div class='alert alert-danger text-center'>Akses ditolak!</div>";
                        }
                        break;
                    case 'edit_dokumen':
                        if ($role === 99) {
                            include 'DO/edit_dokumen.php';
                        } else {
                            echo "<div class='alert alert-danger text-center'>Akses ditolak!</div>";
                        }
                        break;
                    case 'import':
                        if ($role === 1 || $role === 5 || $role === 99) {
                            include 'DO/import.php';
                        } else {
                            echo "<div class='alert alert-danger text-center'>Akses ditolak!</div>";
                        }
                        break;
                    case 'analisa':
                        if ($role === 2 || $role === 5 || $role === 99) {
                            include 'DO/analisa.php';
                        } else {
                            echo "<div class='alert alert-danger text-center'>Akses ditolak! Menu ini khusus Bagian Logistik dan Administrator.</div>";
                        }
                        break;
                    case 'laporan_selisih':
                        if ($role === 2 || $role === 5 || $role === 99) {
                            include 'DO/laporan_selisih.php';
                        } else {
                            echo "<div class='alert alert-danger text-center'>Akses ditolak! Menu-menu ini khusus Bagian Logistik dan Administrator.</div>";
                        }
                        break;
                    case 'tambah_user':
                        if ($role === 99) {
                            include 'tambah_user.php';
                        } else {
                            echo "<div class='alert alert-danger text-center'>Akses ditolak! Halaman ini khusus Administrator.</div>";
                        }
                        break;
                    case 'log_aktivitas':
                        if ($role === 99) {
                            include 'log_aktivitas.php';
                        } else {
                            echo "<div class='alert alert-danger text-center'>Akses ditolak! Halaman ini khusus Administrator.</div>";
                        }
                        break;
                    case 'ganti_password':
                        if (in_array($role, [1, 2, 3, 4, 5, 99], true)) {
                            include 'ganti_password.php';
                        } else {
                            echo "<div class='alert alert-danger text-center'>Akses ditolak!</div>";
                        }
                        break;
                    default:
                        echo "<div class='alert alert-warning text-center'>Halaman tidak ditemukan!</div>";
                        break;
                }
                ?>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>