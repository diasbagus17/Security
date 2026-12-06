<?php
require_once __DIR__ . '/config/guard.php';

// Jika sudah login, langsung lempar ke dashboard (tidak perlu login lagi)
if (is_logged_in()) {
    header("Location: index");
    exit;
}

$error = '';

if (isset($_POST['login'])) {
    csrf_verify();

    $username = trim($_POST['username'] ?? '');
    $password = (string) ($_POST['password'] ?? '');

    // Batasi panjang input untuk mencegah penyalahgunaan
    if ($username === '' || $password === '') {
        $error = "Username dan Password wajib diisi!";
    } else {
        // Query pakai prepared statement (aman dari SQL Injection)
        $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE username = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $row = $result ? mysqli_fetch_assoc($result) : null;

        $passwordValid = false;
        if ($row) {
            // Mendukung password lama yang masih plaintext di database (migrasi bertahap)
            // sekaligus password baru yang sudah di-hash dengan password_hash().
            if (password_verify($password, $row['password'])) {
                $passwordValid = true;
            } elseif (hash_equals((string) $row['password'], $password)) {
                // Password lama (plaintext) cocok -> upgrade otomatis ke hash yang aman
                $passwordValid = true;
                $newHash = password_hash($password, PASSWORD_DEFAULT);
                $upd = mysqli_prepare($conn, "UPDATE users SET password = ? WHERE id = ?");
                mysqli_stmt_bind_param($upd, "si", $newHash, $row['id']);
                mysqli_stmt_execute($upd);
            }
        }

        if ($passwordValid) {
            // Cegah session fixation: buat session ID baru setelah login berhasil
            session_regenerate_id(true);

            $db_bagian = isset($row['bagian']) ? trim($row['bagian']) : '';
            $db_role   = (int) ($row['role'] ?? 0);

            $final_bagian = $db_bagian;
            if ($db_bagian === '' || is_numeric($db_bagian)) {
                $final_bagian = ($db_role === 99) ? 'Administrator' : 'Staff';
            }

            $_SESSION['login']    = true;
            $_SESSION['id']       = $row['id'];
            $_SESSION['nama']     = $row['nama'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['bagian']   = $final_bagian;
            $_SESSION['role']     = $db_role;

            header("Location: index.php");
            exit;
        } else {
            $error = "Username atau Password salah!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>D-OUT | Login</title>

    <!-- Favicon / Ikon Tab Web -->
    <link rel="icon" type="image/png" href="logo.png">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/login.css">
</head>
<body class="login-body">
    <div class="login-shell">

        <!-- PANEL BRAND (KIRI) -->
        <aside class="login-aside">
            <div class="lg-brand">
                <div class="lg-logo"><img src="logo.png" alt="D-OUT"></div>
                <div>
                    <div class="name">D-OUT</div>
                    <div class="sub">Document Out Tracking System</div>
                </div>
            </div>

            <div class="lg-hero">
                <h1>Dokumen keluar <span>tercatat</span>, terpantau, terkontrol.</h1>
                <p>Kelola Delivery Order, surat jalan manual, dan data kendaraan keluar masuk di satu tempat. PT CPI &ndash; Plant Ngoro.</p>
                <ul class="lg-points">
                    <li><span class="ico"><i class="fas fa-clipboard-list"></i></span> Data Delivery Order &amp; cek selisih</li>
                    <li><span class="ico"><i class="fas fa-file-alt"></i></span> Pencatatan SJ Manual</li>
                    <li><span class="ico"><i class="fas fa-truck"></i></span> Monitoring kendaraan</li>
                </ul>
            </div>

            <div class="lg-foot">&copy; <?= date('Y'); ?> D-OUT &middot; PT CPI Plant Ngoro</div>
        </aside>

        <!-- PANEL FORM (KANAN) -->
        <main class="login-main">
            <div class="login-card">

                <div class="lg-mobile-brand">
                    <div class="m-logo"><img src="logo.png" alt="D-OUT"></div>
                    <div class="m-name">D-OUT</div>
                </div>

                <div class="lg-heading">
                    <h2>Selamat datang</h2>
                    <p>Masuk dengan akun Anda untuk melanjutkan.</p>
                </div>

                <?php if ($error !== ''): ?>
                    <div class="lg-alert" role="alert">
                        <i class="fas fa-exclamation-triangle"></i>
                        <span><?= h($error); ?></span>
                    </div>
                <?php endif; ?>

                <form action="" method="POST" autocomplete="off">
                    <?= csrf_field(); ?>
                    <div class="lg-field">
                        <label for="username">Username</label>
                        <div class="lg-input">
                            <i class="fas fa-user lead"></i>
                            <input type="text" id="username" name="username" placeholder="Masukkan username..." required autofocus maxlength="50">
                        </div>
                    </div>
                    <div class="lg-field">
                        <label for="password">Password</label>
                        <div class="lg-input">
                            <i class="fas fa-lock lead"></i>
                            <input type="password" id="password" name="password" placeholder="Masukkan password..." required maxlength="255">
                            <button type="button" class="lg-eye" id="lgEye" tabindex="-1" aria-label="Tampilkan password"><i class="fas fa-eye"></i></button>
                        </div>
                    </div>
                    <button type="submit" name="login" class="lg-btn">Login</button>
                </form>

                <div class="lg-footer">&copy; <?= date('Y'); ?> D-OUT &middot; PT CPI Plant Ngoro</div>
            </div>
        </main>

    </div>

    <script>
    document.getElementById('lgEye').addEventListener('click', function () {
        var i = document.getElementById('password'), ic = this.querySelector('i');
        var show = i.type === 'password';
        i.type = show ? 'text' : 'password';
        ic.className = show ? 'fas fa-eye-slash' : 'fas fa-eye';
    });
    </script>
</body>
</html>
