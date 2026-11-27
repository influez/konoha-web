<?php
include('includes/config.php');

if (isset($_POST['submit_feedback'])) {
    $name = $_POST['name'];
    $comment = $_POST['comment'];

    $query = "INSERT INTO feedback (name, comment) VALUES ('$name', '$comment')";
    if (mysqli_query($conn, $query)) {
        $feedback_success = "Terima kasih atas feedback Anda!";
    } else {
        $feedback_error = "Maaf, terjadi kesalahan saat menyimpan feedback.";
    }
}

$feedback_query = "SELECT * FROM feedback ORDER BY id DESC LIMIT 5";
$feedback_result = mysqli_query($conn, $feedback_query);

$news_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS n FROM news"))['n'];
$gallery_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS n FROM gallery"))['n'];
$feedback_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS n FROM feedback"))['n'];

$k_title = 'Beranda';
include('includes/site-header.php');
?>

<section class="k-hero">
    <div class="k-hero-media">
        <img src="assets/wallpaper-konoha.png" alt="Panorama Desa Konoha">
    </div>
    <div class="k-hero-leaves" aria-hidden="true"></div>

    <div class="k-hero-copy">
        <p class="k-status"><i></i> Portal resmi dibuka 24 jam untuk warga</p>
        <h1 class="k-h1">
            <span class="k-line"><span>Melayani Ninja</span></span>
            <span class="k-line"><span>dengan <span class="k-morph" data-morph="sepenuh hati|dedikasi|kecepatan">sepenuh hati</span></span></span>
        </h1>
        <p class="k-hero-sub">Berita desa, agenda kegiatan, dan layanan informasi warga Konohagakure dalam satu portal yang tenang dan mudah dibaca.</p>
        <div class="k-hero-actions">
            <a class="k-btn k-btn-lime" href="#berita">
                <span>Baca Berita</span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12h14M13 6l6 6-6 6" />
                </svg>
            </a>
            <a class="k-btn" href="galeri" style="border:1px solid rgba(247,248,242,.45)">
                <span>Lihat Galeri</span>
            </a>
        </div>
    </div>

    <a class="k-cue" href="#tentang">
        <span class="k-cue-line"></span>
        Gulir untuk masuk ke desa
    </a>
</section>

<div class="k-marquee" aria-hidden="true">
    <div class="k-marquee-track">
        <span>Kemanusiaan</span><span>Pendidikan</span><span>Keamanan Desa</span><span>Kesehatan</span><span>Infrastruktur</span><span>Budaya</span><span>Pelatihan Ninja</span>
    </div>
</div>

<section class="k-sec k-manifesto" id="tentang">
    <div class="k-wrap">
        <div class="k-kicker"><b>01</b> Tentang Desa</div>
        <p class="k-man man">
            Konoha dibangun bukan hanya di atas kekuatan chakra, tetapi di atas
            empati warga yang menjaga desa tetap <em>tumbuh, tenang, dan terbuka</em>.
        </p>

        <dl class="k-stats">
            <div class="k-stat k-reveal">
                <dd data-count="<?php echo $news_count; ?>">0</dd>
                <dt>Berita &amp; pengumuman desa yang dipublikasikan</dt>
            </div>
            <div class="k-stat k-reveal k-reveal-d1">
                <dd data-count="<?php echo $gallery_count; ?>">0</dd>
                <dt>Kegiatan warga terdokumentasi di galeri</dt>
            </div>
            <div class="k-stat k-reveal k-reveal-d2">
                <dd data-count="<?php echo $feedback_count; ?>">0</dd>
                <dt>Aspirasi warga yang masuk lewat kanal feedback</dt>
            </div>
            <div class="k-stat k-reveal k-reveal-d3">
                <dd data-count="24" data-suf="/7">0</dd>
                <dt>Jam layanan informasi desa setiap hari</dt>
            </div>
        </dl>
    </div>
</section>

<section class="k-sec" id="berita">
    <div class="k-wrap">
        <div class="k-head">
            <div>
                <div class="k-kicker"><b>02</b> Berita terkini</div>
                <h2 class="k-h2">Kabar dari balai <em>desa</em></h2>
            </div>
            <div class="k-head-side">
                <p class="k-lede">Laporan kegiatan, program warga, dan pengumuman resmi yang paling baru dari Pemerintah Desa Konoha.</p>
                <p style="margin-top:16px"><a class="k-btn k-btn-line k-btn-sm" href="berita">Semua berita
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14M13 6l6 6-6 6" />
                        </svg></a></p>
            </div>
        </div>

        <div class="k-grid-3">
            <?php
            $query = "SELECT * FROM news ORDER BY created_at DESC LIMIT 3";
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
                        <?php if ($row['featured']): ?>
                            <span class="k-card-tag">Pilihan</span>
                        <?php endif; ?>
                    </div>
                    <div class="k-card-body">
                        <h3 class="k-card-title"><?php echo $row['title']; ?></h3>
                        <p class="k-card-text"><?php echo substr($row['content'], 0, 200); ?>...</p>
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

<section class="k-sec" style="padding-top:0">
    <div class="k-wrap">
        <div class="k-head">
            <div>
                <div class="k-kicker"><b>03</b> Informasi penting</div>
                <h2 class="k-h2">Yang perlu warga <em>tahu</em></h2>
            </div>
        </div>

        <div class="k-rows">
            <?php
            $query = "SELECT * FROM news WHERE featured = 1 LIMIT 3";
            $result = mysqli_query($conn, $query);
            $n = 0;
            while ($row = mysqli_fetch_assoc($result)):
                $n++;
            ?>
                <a class="k-row k-reveal" href="berita-detail?id=<?php echo $row['id']; ?>">
                    <span class="k-row-n">0<?php echo $n; ?></span>
                    <span class="k-row-t"><?php echo $row['title']; ?></span>
                    <span class="k-row-date"><?php echo date('d M Y', strtotime($row['created_at'])); ?></span>
                    <span class="k-row-plus" aria-hidden="true"></span>
                </a>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<section class="k-sec" style="padding-top:0">
    <div class="k-wrap">
        <div class="k-head">
            <div>
                <div class="k-kicker"><b>04</b> Galeri terbaru</div>
                <h2 class="k-h2">Potret kegiatan <em>warga</em></h2>
            </div>
            <div class="k-head-side">
                <p><a class="k-btn k-btn-line k-btn-sm" href="galeri">Semua galeri
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14M13 6l6 6-6 6" />
                        </svg></a></p>
            </div>
        </div>

        <div class="k-gal">
            <?php
            $query = "SELECT * FROM gallery ORDER BY created_at DESC LIMIT 4";
            $result = mysqli_query($conn, $query);
            $g = 0;
            while ($row = mysqli_fetch_assoc($result)):
                $g++;
            ?>
                <figure class="k-gal-item k-reveal k-reveal-d<?php echo min($g, 3); ?>" style="margin:0">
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

<section class="k-shade">
    <div class="k-shade-photo" style="background-image:url('uploads/img1.png')" aria-hidden="true"></div>
    <div class="k-wrap">
        <figure class="k-quote k-reveal">
            <div class="k-kicker"><b>05</b> Suara desa</div>
            <blockquote>
                <p>&ldquo;Aku tak akan menarik kembali kata-kataku, karena itulah jalan ninjaku.&rdquo;</p>
            </blockquote>
            <figcaption>
                <span class="k-avatar">NU</span>
                <span><b>Naruto Uzumaki</b><span>Hokage Ketujuh, Desa Konoha</span></span>
            </figcaption>
        </figure>
    </div>
</section>

<section class="k-sec" id="aspirasi">
    <div class="k-wrap">
        <div class="k-head">
            <div>
                <div class="k-kicker"><b>06</b> Kanal warga</div>
                <h2 class="k-h2">Kirim <em>aspirasi</em> Anda</h2>
            </div>
            <div class="k-head-side">
                <p class="k-lede">Setiap masukan dibaca langsung oleh staf balai desa. Sampaikan kritik, saran, atau laporan yang perlu kami tindak lanjuti.</p>
            </div>
        </div>

        <div class="k-split">
            <div class="k-panel">
                <?php if (isset($feedback_success)): ?>
                    <div class="k-alert k-alert-ok"><?php echo $feedback_success; ?></div>
                <?php endif; ?>
                <?php if (isset($feedback_error)): ?>
                    <div class="k-alert k-alert-bad"><?php echo $feedback_error; ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="k-field">
                        <label for="fb-name">Nama</label>
                        <input id="fb-name" type="text" name="name" class="k-input" placeholder="Nama lengkap Anda" required>
                    </div>
                    <div class="k-field">
                        <label for="fb-comment">Komentar</label>
                        <textarea id="fb-comment" name="comment" class="k-input" rows="5" placeholder="Tuliskan masukan Anda untuk desa..." required></textarea>
                    </div>
                    <button type="submit" name="submit_feedback" class="k-btn k-btn-dark">
                        <span>Kirim Aspirasi</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14M13 6l6 6-6 6" />
                        </svg>
                    </button>
                </form>

                <div class="k-note">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 3l7 4v10l-7 4-7-4V7z" />
                        <path d="M12 8v8M8.5 10.5v3M15.5 10.5v3" />
                    </svg>
                    <span>Aspirasi akan tampil di panel kanan setelah dikirim.</span>
                </div>
            </div>

            <div>
                <div class="k-kicker" style="margin-bottom:14px"><b>Terbaru</b> Aspirasi warga</div>
                <div class="k-testi">
                    <?php while ($row = mysqli_fetch_assoc($feedback_result)): ?>
                        <div class="k-testi-item">
                            <div class="k-testi-head">
                                <span class="k-avatar"><?php echo strtoupper(substr($row['name'], 0, 2)); ?></span>
                                <strong><?php echo $row['name']; ?></strong>
                            </div>
                            <p><?php echo $row['comment']; ?></p>
                            <small><?php echo date('d/m/Y', strtotime($row['created_at'])); ?></small>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include('includes/site-footer.php'); ?>
