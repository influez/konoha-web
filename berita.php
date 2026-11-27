<?php
include('includes/config.php');

$k_title = 'Berita';
$k_solid_nav = true;
include('includes/site-header.php');
?>

<section class="k-page-head">
    <div class="k-page-head-media">
        <img src="assets/wallpaper-konoha.png" alt="Panorama Desa Konoha">
    </div>
    <div class="k-wrap">
        <nav class="k-crumbs" aria-label="Breadcrumb">
            <a href="./">Beranda</a>
            <i></i>
            <span>Berita</span>
        </nav>
        <h1>Kabar &amp; <em>Pengumuman</em></h1>
        <p class="k-lede">Semua laporan kegiatan, program warga, dan pengumuman resmi Pemerintah Desa Konoha.</p>
    </div>
</section>

<section class="k-sec" style="padding-top:clamp(34px,4vw,60px)">
    <div class="k-wrap">
        <?php
        $query = "SELECT * FROM news ORDER BY created_at DESC";
        $result = mysqli_query($conn, $query);
        $rows = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
        ?>

        <?php if (count($rows)): ?>
            <div class="k-grid-3">
                <?php foreach ($rows as $i => $row): ?>
                    <a class="k-card k-reveal k-reveal-d<?php echo ($i % 3) + 1; ?>" href="berita-detail?id=<?php echo $row['id']; ?>">
                        <div class="k-card-media">
                            <?php if ($row['image']): ?>
                                <img src="uploads/<?php echo $row['image']; ?>" alt="<?php echo $row['title']; ?>">
                            <?php endif; ?>
                            <?php if ($row['featured']): ?>
                                <span class="k-card-tag">Pilihan</span>
                            <?php endif; ?>
                        </div>
                        <div class="k-card-body">
                            <h3 class="k-card-title"><?php echo $row['title']; ?></h3>
                            <p class="k-card-text"><?php echo $row['content']; ?></p>
                            <div class="k-card-meta">
                                <span><?php echo date('d M Y', strtotime($row['created_at'])); ?></span>
                                <span class="k-card-link">Baca
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M5 12h14M13 6l6 6-6 6" />
                                    </svg>
                                </span>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="k-panel">
                <h3 class="k-card-title">Belum ada berita</h3>
                <p class="k-lede" style="margin-top:10px">Pengumuman desa akan muncul di sini setelah dipublikasikan oleh admin.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include('includes/site-footer.php'); ?>
