<?php
$kbase = str_replace('/admin', '', dirname($_SERVER['PHP_SELF']));
$kpage = basename($_SERVER['PHP_SELF']);
$knav = [
    ['label' => 'Beranda', 'href' => $kbase . '/', 'file' => 'index.php'],
    ['label' => 'Berita', 'href' => $kbase . '/berita', 'file' => 'berita.php'],
    ['label' => 'Galeri', 'href' => $kbase . '/galeri', 'file' => 'galeri.php'],
    ['label' => 'Kontak', 'href' => $kbase . '/kontak', 'file' => 'kontak.php'],
];
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo isset($k_title) ? $k_title . ' | ' : ''; ?>Portal Desa Konoha</title>
    <meta name="description" content="Portal resmi Pemerintah Desa Konoha — berita, galeri kegiatan, dan layanan informasi bagi warga desa.">
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo $kbase; ?>/assets/logo-konoha-32.png">
    <link rel="icon" type="image/png" sizes="128x128" href="<?php echo $kbase; ?>/assets/logo-konoha-128.png">
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo $kbase; ?>/assets/logo-konoha-180.png">
    <meta name="theme-color" content="#0E1E40">
    <link rel="stylesheet" href="<?php echo $kbase; ?>/assets/css/fonts.css">
    <link rel="stylesheet" href="<?php echo $kbase; ?>/assets/css/site.css">
</head>

<body class="k-body<?php echo isset($k_solid_nav) ? ' k-solid-nav' : ''; ?>">
    <a class="k-sr" href="#kmain">Lewati ke konten</a>

    <header class="k-nav" id="knav"<?php echo isset($k_solid_nav) ? ' data-solid' : ''; ?>>
        <div class="k-nav-in">
            <a class="k-brand" href="<?php echo $kbase; ?>/">
                <img src="<?php echo $kbase; ?>/assets/logo-konoha-96.png" alt="Lambang Desa Konoha">
                <span>Desa Konoha<small>Pemerintah Desa</small></span>
            </a>
            <nav class="k-links" aria-label="Navigasi utama">
                <?php foreach ($knav as $item): ?>
                    <a href="<?php echo $item['href']; ?>" <?php echo $kpage === $item['file'] ? 'data-on' : ''; ?>><?php echo $item['label']; ?></a>
                <?php endforeach; ?>
            </nav>
            <div class="k-nav-end">
                <a class="k-btn k-btn-dark k-nav-cta" href="<?php echo $kbase; ?>/kontak">
                    <span>Hubungi Kami</span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14M13 6l6 6-6 6" />
                    </svg>
                </a>
                <button class="k-burger" type="button" aria-expanded="false" aria-controls="ksheet" aria-label="Menu">
                    <span></span><span></span>
                </button>
            </div>
        </div>
    </header>

    <div class="k-sheet" id="ksheet" role="dialog" aria-modal="true" aria-label="Menu" hidden>
        <?php foreach ($knav as $i => $item): ?>
            <a href="<?php echo $item['href']; ?>" style="--i: <?php echo $i; ?>"><span>0<?php echo $i + 1; ?></span><?php echo $item['label']; ?></a>
        <?php endforeach; ?>
        <a href="<?php echo $kbase; ?>/admin" style="--i: <?php echo count($knav); ?>"><span>0<?php echo count($knav) + 1; ?></span>Admin</a>
    </div>

    <main id="kmain">
