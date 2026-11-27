<?php
include('includes/config.php');

$k_title = 'Galeri';
$k_solid_nav = true;
include('includes/site-header.php');
?>

<section class="k-page-head">
    <div class="k-page-head-media">
        <img src="uploads/img2.png" alt="Kegiatan warga Desa Konoha">
    </div>
    <div class="k-wrap">
        <nav class="k-crumbs" aria-label="Breadcrumb">
            <a href="./">Beranda</a>
            <i></i>
            <span>Galeri</span>
        </nav>
        <h1>Potret <em>Kegiatan</em></h1>
        <p class="k-lede">Dokumentasi kegiatan, upacara, dan momen kebersamaan warga Desa Konoha.</p>
    </div>
</section>

<section class="k-sec" style="padding-top:clamp(34px,4vw,60px)">
    <div class="k-wrap">
        <div class="k-head">
            <div>
                <div class="k-kicker"><b>01</b> Foto</div>
                <h2 class="k-h2">Album <em>desa</em></h2>
            </div>
        </div>

        <div class="k-gal">
            <?php
            $query = "SELECT * FROM gallery ORDER BY id DESC";
            $result = mysqli_query($conn, $query);
            $i = 0;
            while ($row = mysqli_fetch_assoc($result)):
                $i++;
                $wide = $i === 1 ? ' k-gal-wide' : '';
            ?>
                <figure class="k-gal-item<?php echo $wide; ?> k-reveal" style="margin:0">
                    <a href="uploads/<?php echo $row['image_path']; ?>" data-lightbox data-title="<?php echo $row['title']; ?>" data-meta="<?php echo date('d M Y', strtotime($row['created_at'])); ?>">
                        <img src="uploads/<?php echo $row['image_path']; ?>" alt="<?php echo $row['title']; ?>">
                    </a>
                    <figcaption>
                        <b><?php echo $row['title']; ?></b>
                        <span><?php echo date('d M Y', strtotime($row['created_at'])); ?></span>
                    </figcaption>
                </figure>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<section class="k-sec" style="padding-top:clamp(34px,4vw,60px)">
    <div class="k-wrap">
        <div class="k-head">
            <div>
                <div class="k-kicker"><b>02</b> Video</div>
                <h2 class="k-h2">Arsip <em>video</em></h2>
            </div>
            <div class="k-head-side">
                <p class="k-lede">Cuplikan suasana desa dalam format video.</p>
            </div>
        </div>

        <div class="k-split">
            <div class="k-video" data-video role="img" aria-label="Pratinjau video kegiatan desa">
                <img src="uploads/img3.png" alt="Suasana kegiatan desa">
                <div class="k-video-play">
                    <i>
                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M8 5l11 7-11 7z" />
                        </svg>
                    </i>
                    <small>Putar cuplikan desa &middot; 02:14</small>
                </div>
            </div>
            <div class="k-testi">
                <div class="k-testi-item">
                    <strong>Upacara Bulan Dana Ninja Medis 2025</strong>
                    <p>Warga berkumpul di aula utama markas ninja medis untuk membuka penggalangan dana kemanusiaan tahunan.</p>
                    <small>Video &middot; 02:14</small>
                </div>
                <div class="k-testi-item">
                    <strong>Peluncuran SADESHIN</strong>
                    <p>Hokage Ketujuh meresmikan program Satu Desa Satu Shinobi di Gedung Hokage Lama.</p>
                    <small>Video &middot; 03:40</small>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include('includes/site-footer.php'); ?>
