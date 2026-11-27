<?php
include('includes/config.php');

$k_title = 'Kontak';
$k_solid_nav = true;
include('includes/site-header.php');
?>

<section class="k-page-head">
    <div class="k-page-head-media">
        <img src="assets/wallpaper-konoha.png" alt="Kantor Desa Konoha">
    </div>
    <div class="k-wrap">
        <nav class="k-crumbs" aria-label="Breadcrumb">
            <a href="./">Beranda</a>
            <i></i>
            <span>Kontak</span>
        </nav>
        <h1>Hubungi <em>Balai Desa</em></h1>
        <p class="k-lede">Sampaikan pertanyaan, permohonan layanan, atau laporan warga langsung ke staf Pemerintah Desa Konoha.</p>
    </div>
</section>

<section class="k-sec" style="padding-top:clamp(34px,4vw,60px)">
    <div class="k-wrap">
        <div class="k-split">
            <div class="k-panel">
                <div class="k-kicker" style="margin-bottom:16px"><b>01</b> Kirim pesan</div>
                <form method="post" action="">
                    <div class="k-field">
                        <label for="ct-name">Nama</label>
                        <input id="ct-name" type="text" name="name" class="k-input" placeholder="Nama lengkap" required>
                    </div>
                    <div class="k-field">
                        <label for="ct-email">Email</label>
                        <input id="ct-email" type="email" name="email" class="k-input" placeholder="nama@email.com" required>
                    </div>
                    <div class="k-field">
                        <label for="ct-subject">Subjek</label>
                        <input id="ct-subject" type="text" name="subject" class="k-input" placeholder="Topik pesan" required>
                    </div>
                    <div class="k-field">
                        <label for="ct-message">Pesan</label>
                        <textarea id="ct-message" name="message" class="k-input" rows="5" placeholder="Tuliskan pesan Anda..." required></textarea>
                    </div>
                    <button type="submit" class="k-btn k-btn-dark">
                        <span>Kirim Pesan</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14M13 6l6 6-6 6" />
                        </svg>
                    </button>
                </form>

                <div class="k-note">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="9" />
                        <path d="M12 8v.01M12 12v4" />
                    </svg>
                    <span>Jam layanan kantor: Senin &ndash; Jumat, 08.00 &ndash; 16.00 WIB.</span>
                </div>
            </div>

            <div>
                <div class="k-kicker" style="margin-bottom:16px"><b>02</b> Detail kontak</div>
                <div class="k-contact" style="grid-template-columns:minmax(0,1fr)">
                    <div class="k-contact-item">
                        <span>Alamat</span>
                        <b>Jl. Konohagakure No. 1, Desa Daun, Negara Api</b>
                    </div>
                    <div class="k-contact-item">
                        <span>Telepon</span>
                        <b>(021) 123123123</b>
                    </div>
                    <div class="k-contact-item">
                        <span>Email</span>
                        <b>contact@konohagakure.go</b>
                    </div>
                </div>

                <div class="k-map" role="img" aria-label="Peta lokasi kantor Desa Konoha">
                    <svg viewBox="0 0 600 320" fill="none" aria-hidden="true">
                        <g stroke="rgba(60,99,24,.24)" stroke-width="1.4">
                            <path d="M0 70h600M0 150h600M0 236h600M120 0v320M260 0v320M420 0v320M520 0v320" />
                        </g>
                        <path d="M-10 250 C 90 210, 180 268, 300 232 S 470 178, 610 206" fill="none" stroke="rgba(134,171,205,.7)" stroke-width="10" stroke-linecap="round" />
                        <path d="M-10 250 C 90 210, 180 268, 300 232 S 470 178, 610 206" fill="none" stroke="rgba(255,255,255,.65)" stroke-width="3" stroke-dasharray="10 14" stroke-linecap="round" />
                        <circle cx="316" cy="150" r="34" fill="rgba(211,227,131,.5)" />
                        <circle cx="316" cy="150" r="10" fill="#3c6318" />
                        <circle cx="150" cy="196" r="6" fill="rgba(184,92,52,.6)" />
                        <circle cx="470" cy="118" r="6" fill="rgba(184,92,52,.6)" />
                    </svg>
                    <span class="k-map-pin">Kantor Desa &middot; Konohagakure</span>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include('includes/site-footer.php'); ?>
