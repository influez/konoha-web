<?php
include('includes/config.php');

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$id = $_GET['id'];
$query = "SELECT * FROM news WHERE id = $id";
$result = mysqli_query($conn, $query);
$news = mysqli_fetch_assoc($result);

if (!$news) {
    header('Location: index.php');
    exit();
}

$k_title = $news['title'];
$k_solid_nav = true;
include('includes/site-header.php');
?>

<article class="k-sec" style="padding-top:clamp(60px,8vw,110px)">
    <div class="k-wrap">
        <nav class="k-crumbs" style="color:var(--k-ink-2)" aria-label="Breadcrumb">
            <a href="./">Beranda</a>
            <i></i>
            <a href="berita">Berita</a>
            <i></i>
            <span>Detail</span>
        </nav>

        <div class="k-article">
            <div class="k-article-main">
                <div class="k-kicker"><b><?php echo date('d M Y', strtotime($news['created_at'])); ?></b> Berita desa</div>
                <h1 class="k-h2" style="max-width:26em;font-size:clamp(28px,3.2vw,44px);line-height:1.12;margin-bottom:clamp(24px,3vw,36px)"><?php echo $news['title']; ?></h1>

                <?php if ($news['image']): ?>
                    <figure class="k-article-media" style="margin-left:0;margin-right:0">
                        <img src="uploads/<?php echo $news['image']; ?>" alt="<?php echo $news['title']; ?>">
                    </figure>
                <?php endif; ?>

                <div class="k-article-body">
                    <?php
                    $paras = preg_split('/\r\n|\r|\n/', trim($news['content']));
                    foreach ($paras as $p) {
                        $p = trim($p);
                        if ($p === '') continue;
                        echo '<p>' . $p . '</p>';
                    }
                    ?>
                </div>
            </div>

            <aside class="k-article-aside">
                <div class="k-aside-card">
                    <span>Dipublikasikan</span>
                    <b><?php echo date('d F Y', strtotime($news['created_at'])); ?></b>
                </div>
                <div class="k-aside-card">
                    <span>Kategori</span>
                    <b><?php echo $news['featured'] ? 'Informasi Penting' : 'Kabar Desa'; ?></b>
                </div>
                <div class="k-aside-card">
                    <span>Bagikan</span>
                    <div class="k-share">
                        <a href="https://www.facebook.com/sharer/sharer.php?u=" target="_blank" rel="noopener">Facebook</a>
                        <a href="https://twitter.com/intent/tweet?url=" target="_blank" rel="noopener">X</a>
                    </div>
                </div>
                <div class="k-aside-card">
                    <span>Kembali</span>
                    <a class="k-btn k-btn-line k-btn-sm" href="berita" style="margin-top:8px">Semua berita
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M19 12H5M11 18l-6-6 6-6" />
                        </svg>
                    </a>
                </div>
            </aside>
        </div>
    </div>
</article>

<section class="k-sec" style="padding-top:clamp(34px,4vw,60px)">
    <div class="k-wrap">
        <div class="k-head">
            <div>
                <div class="k-kicker"><b>Lanjut</b> Berita terkait</div>
                <h2 class="k-h2">Kabar <em>lainnya</em></h2>
            </div>
        </div>

        <div class="k-grid-3">
            <?php
            $query = "SELECT * FROM news WHERE id != $id ORDER BY created_at DESC LIMIT 3";
            $result = mysqli_query($conn, $query);
            $i = 0;
            while ($row = mysqli_fetch_assoc($result)):
                $i++;
            ?>
                <a class="k-card k-reveal k-reveal-d<?php echo $i; ?>" href="berita-detail?id=<?php echo $row['id']; ?>">
                    <div class="k-card-media">
                        <?php if ($row['image']): ?>
                            <img src="uploads/<?php echo $row['image']; ?>" alt="<?php echo $row['title']; ?>">
                        <?php endif; ?>
                    </div>
                    <div class="k-card-body">
                        <h3 class="k-card-title"><?php echo $row['title']; ?></h3>
                        <p class="k-card-text"><?php echo substr($row['content'], 0, 100); ?>...</p>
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
            <?php endwhile; ?>
        </div>
    </div>
</section>

<?php include('includes/site-footer.php'); ?>
