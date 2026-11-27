<?php
$kbase = str_replace('/admin', '', dirname($_SERVER['PHP_SELF']));
$kfile = basename($_SERVER['PHP_SELF']);
$kcounts = isset($k_counts) && is_array($k_counts) ? $k_counts : [];
$kuser = isset($_SESSION['admin_user']) ? $_SESSION['admin_user'] : 'Administrator';
$kinitials = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $kuser) ?: 'AD', 0, 2));

$k_sections = [
    ['id' => 'berita', 'label' => 'Berita', 'href' => $kbase . '/admin/dashboard#berita', 'count' => isset($kcounts['news']) ? $kcounts['news'] : null],
    ['id' => 'galeri', 'label' => 'Galeri', 'href' => $kbase . '/admin/dashboard#galeri', 'count' => isset($kcounts['gallery']) ? $kcounts['gallery'] : null],
    ['id' => 'file', 'label' => 'File unduhan', 'href' => $kbase . '/admin/dashboard#file', 'count' => isset($kcounts['downloads']) ? $kcounts['downloads'] : null],
    ['id' => 'feedback', 'label' => 'Aspirasi warga', 'href' => $kbase . '/admin/dashboard#feedback', 'count' => isset($kcounts['feedback']) ? $kcounts['feedback'] : null],
];
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo isset($k_admin_title) ? $k_admin_title . ' | ' : ''; ?>Admin Desa Konoha</title>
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
    <div class="k-admin-shell">
        <aside class="k-side">
            <a class="k-side-brand" href="<?php echo $kbase; ?>/admin/dashboard">
                <img src="<?php echo $kbase; ?>/assets/logo-konoha-96.png" alt="Lambang Desa Konoha">
                <span>
                    <b>Desa Konoha</b>
                    <small>Konsol Admin</small>
                </span>
            </a>

            <div>
                <p class="k-side-label">Kelola konten</p>
                <nav class="k-side-nav" aria-label="Kelola konten">
                    <?php foreach ($k_sections as $s): ?>
                        <a href="<?php echo $s['href']; ?>" data-jump="<?php echo $s['id']; ?>"<?php echo ($kfile === 'dashboard.php' && isset($k_active_section) && $k_active_section === $s['id']) ? ' aria-current="true"' : ''; ?>>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <?php if ($s['id'] === 'berita'): ?>
                                    <path d="M4 5h11v14H4zM15 9h5v10h-5z" /><path d="M7 9h5M7 12h5M7 15h3" />
                                <?php elseif ($s['id'] === 'galeri'): ?>
                                    <rect x="3" y="4" width="18" height="16" rx="2" /><circle cx="8.5" cy="9.5" r="1.6" /><path d="M21 16l-5-5-8 8" />
                                <?php elseif ($s['id'] === 'file'): ?>
                                    <path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z" /><path d="M14 3v5h5" /><path d="M12 12v5M9.5 14.5L12 17l2.5-2.5" />
                                <?php else: ?>
                                    <path d="M21 15a3 3 0 0 1-3 3H8l-4 3V6a2 2 0 0 1 2-2h12a3 3 0 0 1 3 3z" />
                                <?php endif; ?>
                            </svg>
                            <span><?php echo $s['label']; ?></span>
                            <?php if ($s['count'] !== null): ?><em><?php echo (int) $s['count']; ?></em><?php endif; ?>
                        </a>
                    <?php endforeach; ?>
                </nav>
            </div>

            <div>
                <p class="k-side-label">Situs</p>
                <nav class="k-side-nav" aria-label="Situs">
                    <a href="<?php echo $kbase; ?>/" target="_blank" rel="noopener">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="9" /><path d="M3 12h18M12 3c2.5 3 2.5 15 0 18M12 3c-2.5 3-2.5 15 0 18" />
                        </svg>
                        <span>Lihat portal publik</span>
                    </a>
                </nav>
            </div>

            <div class="k-side-foot">
                <div class="k-side-user">
                    <span class="k-avatar"><?php echo $kinitials; ?></span>
                    <span>
                        <b><?php echo htmlspecialchars($kuser); ?></b>
                        <small>Masuk sebagai admin</small>
                    </span>
                </div>
                <form method="POST">
                    <button type="submit" name="logout" class="k-side-out">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M15 17l5-5-5-5M20 12H9M12 4H6a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h6" />
                        </svg>
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        <div class="k-admin-main">
            <header class="k-admin-top">
                <div>
                    <nav class="k-crumbs" aria-label="Breadcrumb">
                        <a href="<?php echo $kbase; ?>/admin/dashboard">Admin</a>
                        <i></i>
                        <span><?php echo isset($k_admin_crumb) ? $k_admin_crumb : 'Dashboard'; ?></span>
                    </nav>
                    <h1><?php echo isset($k_admin_title) ? $k_admin_title : 'Dashboard'; ?></h1>
                </div>
                <div class="k-admin-meta">
                    <span class="k-chip k-chip-live"><i></i> Sesi aktif</span>
                    <span class="k-chip">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="9" /><path d="M12 7v5l3 2" />
                        </svg>
                        <?php echo date('d M Y'); ?>
                    </span>
                </div>
            </header>
