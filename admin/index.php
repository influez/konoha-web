<?php
session_start();
include('../includes/config.php');

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $query = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $_SESSION['admin'] = true;
        $row = mysqli_fetch_assoc($result);
        $_SESSION['admin_user'] = $row['username'];
        header('Location: dashboard');
        exit();
    } else {
        $error = "Username atau password salah!";
    }
}

$kbase = str_replace('/admin', '', dirname($_SERVER['PHP_SELF']));
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk Admin | Portal Desa Konoha</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo $kbase; ?>/assets/logo-konoha-32.png">
    <link rel="icon" type="image/png" sizes="128x128" href="<?php echo $kbase; ?>/assets/logo-konoha-128.png">
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo $kbase; ?>/assets/logo-konoha-180.png">
    <meta name="theme-color" content="#0E1E40">
    <link rel="stylesheet" href="<?php echo $kbase; ?>/assets/css/fonts.css">
    <link rel="stylesheet" href="<?php echo $kbase; ?>/assets/css/site.css">
    <link rel="stylesheet" href="<?php echo $kbase; ?>/assets/css/admin.css">
</head>

<body class="k-body k-admin">
    <div class="k-login">
        <section class="k-login-art">
            <img src="<?php echo $kbase; ?>/assets/images/berita-header.png" alt="Panorama Desa Konoha">
            <a class="k-brand" href="<?php echo $kbase; ?>/">
                <img src="<?php echo $kbase; ?>/assets/logo-konoha-96.png" alt="Lambang Desa Konoha">
                <span>Pemerintah Desa Konoha</span>
            </a>
            <div class="k-login-emblem">
                <img src="<?php echo $kbase; ?>/assets/logo-konoha.svg" alt="Lambang Desa Konoha">
            </div>
            <div>
                <blockquote>&ldquo;Konoha dibangun bukan hanya di atas kekuatan chakra, tapi juga <em>semangat api</em>.&rdquo;</blockquote>
                <small>Konsol pengelolaan konten desa</small>
            </div>
        </section>

        <section class="k-login-form-wrap">
            <div class="k-login-form">
                <div class="k-kicker"><b>Admin</b> Akses terbatas</div>
                <h1>Masuk ke <em>konsol</em> desa</h1>
                <p class="k-lede">Kelola berita, galeri, file unduhan, dan aspirasi warga Desa Konoha.</p>

                <?php if (isset($error)): ?>
                    <div class="k-alert k-alert-bad" style="margin-top:20px"><?php echo $error; ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="k-field">
                        <label for="login-user">Username</label>
                        <input id="login-user" type="text" name="username" class="k-input" placeholder="Masukkan username" required autofocus>
                    </div>
                    <div class="k-field">
                        <label for="login-pass">Password</label>
                        <input id="login-pass" type="password" name="password" class="k-input" placeholder="Masukkan password" required>
                    </div>
                    <button type="submit" name="login" class="k-btn k-btn-dark" style="width:100%;height:48px">
                        <span>Masuk</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14M13 6l6 6-6 6" />
                        </svg>
                    </button>
                </form>

                <div class="k-login-hint">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 3l7 4v5c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V7z" /><path d="M9.5 12l1.8 1.8 3.4-3.6" />
                    </svg>
                    <span>Halaman ini hanya untuk pengelola desa. Sesi akan berakhir saat Anda menekan Keluar.</span>
                </div>

                <p style="margin-top:22px;font-size:13px;color:var(--k-ink-2)">
                    <a href="<?php echo $kbase; ?>/" style="text-decoration:underline">&larr; Kembali ke portal publik</a>
                </p>
            </div>
        </section>
    </div>
</body>

</html>
