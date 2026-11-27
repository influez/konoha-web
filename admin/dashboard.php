<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: ./');
    exit();
}

include('../includes/config.php');

// Handle Logout
if (isset($_POST['logout'])) {
    session_destroy();
    header('Location: ./');
    exit();
}

// Handle News CRUD Actions
if (isset($_POST['delete_news'])) {
    $news_id = $_POST['news_id'];
    // Get image file name before deleting
    $query = "SELECT image FROM news WHERE id = $news_id";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);

    // Delete the image file if it exists
    if ($row['image'] && file_exists("../uploads/" . $row['image'])) {
        unlink("../uploads/" . $row['image']);
    }

    $query = "DELETE FROM news WHERE id = $news_id";
    if (mysqli_query($conn, $query)) {
        $success = "Berita berhasil dihapus.";
    }
}

if (isset($_POST['update_news'])) {
    $news_id = $_POST['news_id'];
    $title = $_POST['edit_title'];
    $content = $_POST['edit_content'];
    $featured = isset($_POST['edit_featured']) ? 1 : 0;
    $news_date = $_POST['edit_news_date'];

    $image_update = "";
    if (isset($_FILES['edit_news_image']) && $_FILES['edit_news_image']['error'] == 0) {
        // Delete old image if exists
        $query = "SELECT image FROM news WHERE id = $news_id";
        $result = mysqli_query($conn, $query);
        $row = mysqli_fetch_assoc($result);
        if ($row['image'] && file_exists("../uploads/" . $row['image'])) {
            unlink("../uploads/" . $row['image']);
        }

        // Upload new image
        $image = basename($_FILES["edit_news_image"]["name"]);
        move_uploaded_file($_FILES["edit_news_image"]["tmp_name"], "../uploads/" . $image);
        $image_update = ", image = '$image'";
    }

    $query = "UPDATE news SET title = '$title', content = '$content', featured = $featured, created_at = '$news_date'$image_update WHERE id = $news_id";
    if (mysqli_query($conn, $query)) {
        $success = "Berita berhasil diperbarui.";
    }
}

// Handle Gallery CRUD Actions
if (isset($_POST['delete_gallery'])) {
    $gallery_id = $_POST['gallery_id'];
    // Get image file name before deleting
    $query = "SELECT image_path FROM gallery WHERE id = $gallery_id";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);

    // Delete the image file if it exists
    if ($row['image_path'] && file_exists("../uploads/" . $row['image_path'])) {
        unlink("../uploads/" . $row['image_path']);
    }

    $query = "DELETE FROM gallery WHERE id = $gallery_id";
    if (mysqli_query($conn, $query)) {
        $success = "Foto berhasil dihapus.";
    }
}

if (isset($_POST['update_gallery'])) {
    $gallery_id = $_POST['gallery_id'];
    $title = $_POST['edit_gallery_title'];
    $description = $_POST['edit_gallery_description'];
    $gallery_date = $_POST['edit_gallery_date'];

    $image_update = "";
    if (isset($_FILES['edit_gallery_image']) && $_FILES['edit_gallery_image']['error'] == 0) {
        // Delete old image if exists
        $query = "SELECT image_path FROM gallery WHERE id = $gallery_id";
        $result = mysqli_query($conn, $query);
        $row = mysqli_fetch_assoc($result);
        if ($row['image_path'] && file_exists("../uploads/" . $row['image_path'])) {
            unlink("../uploads/" . $row['image_path']);
        }

        // Upload new image
        $image = basename($_FILES["edit_gallery_image"]["name"]);
        move_uploaded_file($_FILES["edit_gallery_image"]["tmp_name"], "../uploads/" . $image);
        $image_update = ", image_path = '$image'";
    }

    $query = "UPDATE gallery SET title = '$title', description = '$description', created_at = '$gallery_date'$image_update WHERE id = $gallery_id";
    if (mysqli_query($conn, $query)) {
        $success = "Foto berhasil diperbarui.";
    }
}

// Handle Feedback Actions
if (isset($_POST['delete_feedback'])) {
    $feedback_id = $_POST['feedback_id'];

    $query = "DELETE FROM feedback WHERE id = $feedback_id";
    if (mysqli_query($conn, $query)) {
        $success = "Feedback berhasil dihapus.";
    }
}

if (isset($_POST['update_feedback'])) {
    $feedback_id = $_POST['feedback_id'];
    $name = $_POST['edit_name'];
    $comment = $_POST['edit_comment'];
    $status = $_POST['edit_status'];


    $query = "UPDATE feedback SET name = '$name', comment = '$comment', status = '$status' WHERE id = $feedback_id";
    if (mysqli_query($conn, $query)) {
        $success = "Feedback berhasil diperbarui.";
    }
}

// Handle News Form Submission
if (isset($_POST['submit_news'])) {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $featured = isset($_POST['featured']) ? 1 : 0;

    $image = '';
    if (isset($_FILES['news_image']) && $_FILES['news_image']['error'] == 0) {
        $target_dir = "../uploads/";
        $image = basename($_FILES["news_image"]["name"]);

        move_uploaded_file($_FILES["news_image"]["tmp_name"], $target_dir . $image);
    }

    // Get custom date or use current date
    $news_date = isset($_POST['news_date']) ? $_POST['news_date'] : date('Y-m-d H:i:s');

    $query = "INSERT INTO news (title, content, image, featured, created_at) VALUES ('$title', '$content', '$image', $featured, '$news_date')";
    mysqli_query($conn, $query);
    $success = "Berita berhasil ditambahkan.";
}

// Handle Gallery Upload
if (isset($_POST['submit_gallery'])) {
    $title = $_POST['gallery_title'];
    $description = $_POST['gallery_description'];

    if (isset($_FILES['gallery_image']) && $_FILES['gallery_image']['error'] == 0) {
        $target_dir = "../uploads/";
        $image = basename($_FILES["gallery_image"]["name"]);

        move_uploaded_file($_FILES["gallery_image"]["tmp_name"], $target_dir . $image);

        // Get custom date or use current date
        $gallery_date = isset($_POST['gallery_date']) ? $_POST['gallery_date'] : date('Y-m-d H:i:s');

        $query = "INSERT INTO gallery (title, description, image_path, created_at) VALUES ('$title', '$description', '$image', '$gallery_date')";
        mysqli_query($conn, $query);
        $success = "Foto berhasil ditambahkan ke galeri.";
    }
}

if (isset($_POST['submit_file'])) {
    $title = $_POST['file_title'];
    $description = $_POST['file_description'];

    if (isset($_FILES['uploadfile']) && $_FILES['uploadfile']['error'] == 0) {
        $target_dir = "../uploads/docs/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $file = basename($_FILES["uploadfile"]["name"]);

        move_uploaded_file($_FILES["uploadfile"]["tmp_name"], $target_dir . $file);

        // Get custom date or use current date
        $file_date = isset($_POST['file_date']) ? $_POST['file_date'] : date('Y-m-d H:i:s');

        $query = "INSERT INTO downloads (title, file_path, description, created_at) VALUES ('$title', 'docs/$file', '$description', '$file_date')";
        mysqli_query($conn, $query);
        $success = "File berhasil diunggah.";
    }
}

/* ---- ringkasan untuk tampilan ---- */
$k_counts = [
    'news' => mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS n FROM news"))['n'],
    'gallery' => mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS n FROM gallery"))['n'],
    'downloads' => mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS n FROM downloads"))['n'],
    'feedback' => mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS n FROM feedback"))['n'],
];
$k_featured = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS n FROM news WHERE featured = 1"))['n'];
$k_pending = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS n FROM feedback WHERE status = 'pending'"))['n'];
$k_dl_total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(download_count), 0) AS n FROM downloads"))['n'];

/* ---- baris data (dipakai tabel dan modal edit) ---- */
$k_news_rows = [];
$result = mysqli_query($conn, "SELECT * FROM news ORDER BY created_at DESC");
while ($row = mysqli_fetch_assoc($result)) {
    $k_news_rows[] = $row;
}

$k_gallery_rows = [];
$result = mysqli_query($conn, "SELECT * FROM gallery ORDER BY created_at DESC");
while ($row = mysqli_fetch_assoc($result)) {
    $k_gallery_rows[] = $row;
}

$k_dl_rows = [];
$result = mysqli_query($conn, "SELECT * FROM downloads ORDER BY created_at DESC");
while ($row = mysqli_fetch_assoc($result)) {
    $k_dl_rows[] = $row;
}

$k_fb_rows = [];
$result = mysqli_query($conn, "SELECT * FROM feedback ORDER BY created_at DESC");
while ($row = mysqli_fetch_assoc($result)) {
    $k_fb_rows[] = $row;
}

$k_admin_title = 'Dashboard';
$k_admin_crumb = 'Ringkasan konten';
include('../includes/admin-shell-header.php');
?>

<?php if (isset($success)): ?>
    <div class="k-alert k-alert-ok" data-flash style="display:flex;align-items:center;gap:10px">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M20 6L9 17l-5-5" />
        </svg>
        <span><?php echo $success; ?></span>
    </div>
<?php endif; ?>
<?php if (isset($error)): ?>
    <div class="k-alert k-alert-bad" data-flash><?php echo $error; ?></div>
<?php endif; ?>

<section class="k-admin-stats">
    <div class="k-admin-stat">
        <span>Berita</span>
        <b><?php echo (int) $k_counts['news']; ?></b>
        <small><?php echo (int) $k_featured; ?> ditandai informasi penting</small>
    </div>
    <div class="k-admin-stat">
        <span>Galeri</span>
        <b><?php echo (int) $k_counts['gallery']; ?></b>
        <small>Foto kegiatan terpublikasi</small>
    </div>
    <div class="k-admin-stat">
        <span>File unduhan</span>
        <b><?php echo (int) $k_counts['downloads']; ?></b>
        <small><?php echo (int) $k_dl_total; ?> total unduhan</small>
    </div>
    <div class="k-admin-stat">
        <span>Aspirasi warga</span>
        <b><?php echo (int) $k_counts['feedback']; ?></b>
        <small><?php echo (int) $k_pending; ?> menunggu ditinjau</small>
    </div>
</section>

<div class="k-admin-grid">

    <!-- ============================ BERITA ============================ -->
    <section class="k-panel k-anchor" id="berita">
        <div class="k-panel-head">
            <div>
                <h2>Kelola Berita <span><?php echo (int) $k_counts['news']; ?></span></h2>
                <p style="margin-top:6px">Tulis kabar desa, tandai informasi penting, dan atur tanggal publikasi.</p>
            </div>
        </div>

        <form method="POST" enctype="multipart/form-data">
            <div class="k-form-grid">
                <div class="k-field k-span-2">
                    <label for="news-title">Judul berita</label>
                    <input id="news-title" type="text" name="title" class="k-input" placeholder="Contoh: Pasar warga dibuka setiap Sabtu" required>
                </div>
                <div class="k-field k-span-2">
                    <label for="news-content">Konten</label>
                    <textarea id="news-content" name="content" class="k-input" rows="6" placeholder="Tulis isi berita di sini..." required></textarea>
                </div>
                <div class="k-field">
                    <label for="news-image">Gambar utama</label>
                    <input id="news-image" type="file" name="news_image" class="k-file">
                    <small data-file-name style="font-size:12px;color:var(--k-ink-2)">Belum ada berkas dipilih</small>
                </div>
                <div class="k-field">
                    <label for="news-date">Tanggal publikasi</label>
                    <input id="news-date" type="datetime-local" name="news_date" class="k-input" value="<?php echo date('Y-m-d\TH:i'); ?>" required>
                </div>
                <div class="k-span-2">
                    <label class="k-check">
                        <input type="checkbox" name="featured">
                        Tampilkan di blok &ldquo;Informasi penting&rdquo; halaman utama
                    </label>
                </div>
            </div>
            <button type="submit" name="submit_news" class="k-btn k-btn-dark">
                <span>Simpan berita</span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12h14M13 6l6 6-6 6" />
                </svg>
            </button>
        </form>

        <div class="k-panel-head" style="margin-top:30px;margin-bottom:12px">
            <h2 style="font-size:14.5px">Daftar berita</h2>
        </div>
        <div class="k-table-wrap">
            <table class="k-table">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Tanggal</th>
                        <th>Penting</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!count($k_news_rows)): ?>
                        <tr>
                            <td colspan="4">
                                <div class="k-empty">Belum ada berita. Gunakan formulir di atas untuk menulis berita pertama.</div>
                            </td>
                        </tr>
                    <?php endif; ?>
                    <?php foreach ($k_news_rows as $row): ?>
                        <tr>
                            <td>
                                <div class="k-cell-title">
                                    <?php if ($row['image']): ?>
                                        <img class="k-thumb" src="../uploads/<?php echo $row['image']; ?>" alt="">
                                    <?php else: ?>
                                        <span class="k-thumb" aria-hidden="true"></span>
                                    <?php endif; ?>
                                    <span><b><?php echo $row['title']; ?></b></span>
                                </div>
                            </td>
                            <td><small><?php echo date('d/m/Y', strtotime($row['created_at'])); ?></small></td>
                            <td>
                                <span class="k-badge <?php echo $row['featured'] ? 'k-badge-yes' : 'k-badge-no'; ?>">
                                    <?php echo $row['featured'] ? 'Ya' : 'Tidak'; ?>
                                </span>
                            </td>
                            <td>
                                <div class="k-actions">
                                    <button type="button" class="k-act" data-modal-target="editNews<?php echo $row['id']; ?>">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M4 20h4l10-10-4-4L4 16z" /><path d="M14 6l4 4" />
                                        </svg>
                                        Edit
                                    </button>
                                    <form method="POST" data-confirm="Apakah Anda yakin ingin menghapus berita ini?">
                                        <input type="hidden" name="news_id" value="<?php echo $row['id']; ?>">
                                        <button type="submit" name="delete_news" class="k-act k-act-danger">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M4 7h16M9 7V5h6v2M6 7l1 13h10l1-13" />
                                            </svg>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- ============================ GALERI ============================ -->
    <section class="k-panel k-anchor" id="galeri">
        <div class="k-panel-head">
            <div>
                <h2>Kelola Galeri <span><?php echo (int) $k_counts['gallery']; ?></span></h2>
                <p style="margin-top:6px">Unggah dokumentasi kegiatan warga ke album desa.</p>
            </div>
        </div>

        <form method="POST" enctype="multipart/form-data">
            <div class="k-form-grid">
                <div class="k-field">
                    <label for="gal-title">Judul foto</label>
                    <input id="gal-title" type="text" name="gallery_title" class="k-input" placeholder="Contoh: Upacara bulan dana" required>
                </div>
                <div class="k-field">
                    <label for="gal-date">Tanggal unggah</label>
                    <input id="gal-date" type="datetime-local" name="gallery_date" class="k-input" value="<?php echo date('Y-m-d\TH:i'); ?>" required>
                </div>
                <div class="k-field k-span-2">
                    <label for="gal-desc">Deskripsi</label>
                    <textarea id="gal-desc" name="gallery_description" class="k-input" rows="3" placeholder="Keterangan singkat foto..."></textarea>
                </div>
                <div class="k-field k-span-2">
                    <label for="gal-image">Berkas foto</label>
                    <input id="gal-image" type="file" name="gallery_image" class="k-file" required>
                    <small data-file-name style="font-size:12px;color:var(--k-ink-2)">Belum ada berkas dipilih</small>
                </div>
            </div>
            <button type="submit" name="submit_gallery" class="k-btn k-btn-dark">
                <span>Unggah foto</span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 16V5M7 10l5-5 5 5M5 19h14" />
                </svg>
            </button>
        </form>

        <div class="k-panel-head" style="margin-top:30px;margin-bottom:12px">
            <h2 style="font-size:14.5px">Daftar foto</h2>
        </div>
        <div class="k-table-wrap">
            <table class="k-table">
                <thead>
                    <tr>
                        <th>Foto</th>
                        <th>Judul</th>
                        <th>Deskripsi</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!count($k_gallery_rows)): ?>
                        <tr>
                            <td colspan="5">
                                <div class="k-empty">Belum ada foto di galeri.</div>
                            </td>
                        </tr>
                    <?php endif; ?>
                    <?php foreach ($k_gallery_rows as $row): ?>
                        <tr>
                            <td><img class="k-thumb" src="../uploads/<?php echo $row['image_path']; ?>" alt="<?php echo $row['title']; ?>"></td>
                            <td><b><?php echo $row['title']; ?></b></td>
                            <td><small><?php echo substr($row['description'], 0, 90); ?></small></td>
                            <td><small><?php echo date('d/m/Y', strtotime($row['created_at'])); ?></small></td>
                            <td>
                                <div class="k-actions">
                                    <button type="button" class="k-act" data-modal-target="editGallery<?php echo $row['id']; ?>">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M4 20h4l10-10-4-4L4 16z" /><path d="M14 6l4 4" />
                                        </svg>
                                        Edit
                                    </button>
                                    <form method="POST" data-confirm="Apakah Anda yakin ingin menghapus foto ini?">
                                        <input type="hidden" name="gallery_id" value="<?php echo $row['id']; ?>">
                                        <button type="submit" name="delete_gallery" class="k-act k-act-danger">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M4 7h16M9 7V5h6v2M6 7l1 13h10l1-13" />
                                            </svg>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- ============================ FILE ============================ -->
    <section class="k-panel k-anchor" id="file">
        <div class="k-panel-head">
            <div>
                <h2>File Unduhan <span><?php echo (int) $k_counts['downloads']; ?></span></h2>
                <p style="margin-top:6px">Dokumen layanan publik yang dapat diunduh warga.</p>
            </div>
        </div>

        <form method="POST" enctype="multipart/form-data">
            <div class="k-form-grid">
                <div class="k-field">
                    <label for="file-title">Judul file</label>
                    <input id="file-title" type="text" name="file_title" class="k-input" placeholder="Contoh: Formulir pendaftaran" required>
                </div>
                <div class="k-field">
                    <label for="file-date">Tanggal unggah</label>
                    <input id="file-date" type="datetime-local" name="file_date" class="k-input" value="<?php echo date('Y-m-d\TH:i'); ?>" required>
                </div>
                <div class="k-field k-span-2">
                    <label for="file-desc">Deskripsi</label>
                    <textarea id="file-desc" name="file_description" class="k-input" rows="3" placeholder="Keterangan singkat dokumen..."></textarea>
                </div>
                <div class="k-field k-span-2">
                    <label for="file-upload">Berkas</label>
                    <input id="file-upload" type="file" name="uploadfile" class="k-file" required>
                    <small data-file-name style="font-size:12px;color:var(--k-ink-2)">Belum ada berkas dipilih</small>
                </div>
            </div>
            <button type="submit" name="submit_file" class="k-btn k-btn-dark">
                <span>Unggah file</span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 16V5M7 10l5-5 5 5M5 19h14" />
                </svg>
            </button>
        </form>

        <div class="k-panel-head" style="margin-top:30px;margin-bottom:12px">
            <h2 style="font-size:14.5px">Daftar file</h2>
        </div>
        <div class="k-table-wrap">
            <table class="k-table">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Path</th>
                        <th>Unduhan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!count($k_dl_rows)): ?>
                        <tr>
                            <td colspan="4">
                                <div class="k-empty">Belum ada file yang diunggah.</div>
                            </td>
                        </tr>
                    <?php endif; ?>
                    <?php foreach ($k_dl_rows as $row): ?>
                        <tr>
                            <td><b><?php echo $row['title']; ?></b></td>
                            <td><small><?php echo $row['file_path']; ?></small></td>
                            <td><span class="k-badge k-badge-no"><?php echo (int) $row['download_count']; ?>x</span></td>
                            <td>
                                <div class="k-actions">
                                    <a href="download?file=<?php echo $row['file_path']; ?>" class="k-act k-act-ok">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M12 4v12M7 11l5 5 5-5M5 20h14" />
                                        </svg>
                                        Unduh
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- ============================ FEEDBACK ============================ -->
    <section class="k-panel k-anchor" id="feedback">
        <div class="k-panel-head">
            <div>
                <h2>Aspirasi Warga <span><?php echo (int) $k_counts['feedback']; ?></span></h2>
                <p style="margin-top:6px">Tinjau masukan warga lalu tentukan statusnya.</p>
            </div>
        </div>

        <div class="k-table-wrap">
            <table class="k-table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Komentar</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!count($k_fb_rows)): ?>
                        <tr>
                            <td colspan="5">
                                <div class="k-empty">Belum ada aspirasi yang masuk.</div>
                            </td>
                        </tr>
                    <?php endif; ?>
                    <?php foreach ($k_fb_rows as $row): ?>
                        <?php
                        $k_status = isset($row['status']) ? $row['status'] : 'pending';
                        $k_status_badge = 'k-badge-wait';
                        $k_status_text = 'Menunggu';
                        if ($k_status == 'approved') {
                            $k_status_badge = 'k-badge-ok';
                            $k_status_text = 'Disetujui';
                        } elseif ($k_status == 'rejected') {
                            $k_status_badge = 'k-badge-no2';
                            $k_status_text = 'Ditolak';
                        }
                        ?>
                        <tr>
                            <td>
                                <div class="k-cell-title">
                                    <span class="k-avatar" aria-hidden="true"><?php echo strtoupper(substr($row['name'], 0, 2)); ?></span>
                                    <span><b><?php echo $row['name']; ?></b></span>
                                </div>
                            </td>
                            <td><small><?php echo $row['comment']; ?></small></td>
                            <td><small><?php echo date('d/m/Y H:i', strtotime($row['created_at'])); ?></small></td>
                            <td><span class="k-badge <?php echo $k_status_badge; ?>"><?php echo $k_status_text; ?></span></td>
                            <td>
                                <div class="k-actions">
                                    <button type="button" class="k-act" data-modal-target="editFeedback<?php echo $row['id']; ?>">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M4 20h4l10-10-4-4L4 16z" /><path d="M14 6l4 4" />
                                        </svg>
                                        Edit
                                    </button>
                                    <form method="POST" data-confirm="Apakah Anda yakin ingin menghapus feedback ini?">
                                        <input type="hidden" name="feedback_id" value="<?php echo $row['id']; ?>">
                                        <button type="submit" name="delete_feedback" class="k-act k-act-danger">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M4 7h16M9 7V5h6v2M6 7l1 13h10l1-13" />
                                            </svg>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

</div><!-- /k-admin-grid -->

<!-- ======================== MODAL EDIT ======================== -->
<?php foreach ($k_news_rows as $row): ?>
    <div class="k-modal" id="editNews<?php echo $row['id']; ?>" role="dialog" aria-modal="true" aria-label="Edit berita">
        <div class="k-modal-box">
            <form method="POST" enctype="multipart/form-data">
                <div class="k-modal-head">
                    <h3>Edit berita</h3>
                    <button type="button" class="k-modal-x" data-modal-close aria-label="Tutup">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                            <path d="M6 6l12 12M18 6L6 18" />
                        </svg>
                    </button>
                </div>
                <div class="k-modal-body">
                    <input type="hidden" name="news_id" value="<?php echo $row['id']; ?>">
                    <div class="k-field">
                        <label>Judul berita</label>
                        <input type="text" name="edit_title" class="k-input" value="<?php echo $row['title']; ?>" required>
                    </div>
                    <div class="k-field">
                        <label>Konten</label>
                        <textarea name="edit_content" class="k-input" rows="8" required><?php echo $row['content']; ?></textarea>
                    </div>
                    <div class="k-field">
                        <label>Gambar saat ini</label>
                        <?php if ($row['image']): ?>
                            <img id="newsPrev<?php echo $row['id']; ?>" src="../uploads/<?php echo $row['image']; ?>" alt="" style="max-height:130px;border-radius:12px;border:1px solid var(--k-line)">
                        <?php else: ?>
                            <img id="newsPrev<?php echo $row['id']; ?>" alt="" style="max-height:130px;border-radius:12px;border:1px solid var(--k-line);display:none">
                            <p style="font-size:13px;color:var(--k-ink-2)">Belum ada gambar.</p>
                        <?php endif; ?>
                    </div>
                    <div class="k-field">
                        <label>Ganti gambar (kosongkan jika tidak ingin mengubah)</label>
                        <input type="file" name="edit_news_image" class="k-file" data-preview-for="newsPrev<?php echo $row['id']; ?>">
                        <small data-file-name style="font-size:12px;color:var(--k-ink-2)">Belum ada berkas dipilih</small>
                    </div>
                    <div class="k-field">
                        <label>Tanggal publikasi</label>
                        <input type="datetime-local" name="edit_news_date" class="k-input" value="<?php echo date('Y-m-d\TH:i', strtotime($row['created_at'])); ?>" required>
                    </div>
                    <label class="k-check">
                        <input type="checkbox" name="edit_featured" <?php echo $row['featured'] ? 'checked' : ''; ?>>
                        Tampilkan di halaman utama
                    </label>
                </div>
                <div class="k-modal-foot">
                    <button type="button" class="k-btn k-btn-line" data-modal-close>Tutup</button>
                    <button type="submit" name="update_news" class="k-btn k-btn-dark">Simpan perubahan</button>
                </div>
            </form>
        </div>
    </div>
<?php endforeach; ?>

<?php foreach ($k_gallery_rows as $row): ?>
    <div class="k-modal" id="editGallery<?php echo $row['id']; ?>" role="dialog" aria-modal="true" aria-label="Edit foto">
        <div class="k-modal-box">
            <form method="POST" enctype="multipart/form-data">
                <div class="k-modal-head">
                    <h3>Edit foto galeri</h3>
                    <button type="button" class="k-modal-x" data-modal-close aria-label="Tutup">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                            <path d="M6 6l12 12M18 6L6 18" />
                        </svg>
                    </button>
                </div>
                <div class="k-modal-body">
                    <input type="hidden" name="gallery_id" value="<?php echo $row['id']; ?>">
                    <div class="k-field">
                        <label>Judul foto</label>
                        <input type="text" name="edit_gallery_title" class="k-input" value="<?php echo $row['title']; ?>" required>
                    </div>
                    <div class="k-field">
                        <label>Deskripsi</label>
                        <textarea name="edit_gallery_description" class="k-input" rows="3"><?php echo $row['description']; ?></textarea>
                    </div>
                    <div class="k-field">
                        <label>Foto saat ini</label>
                        <img id="galPrev<?php echo $row['id']; ?>" src="../uploads/<?php echo $row['image_path']; ?>" alt="" style="max-height:160px;border-radius:12px;border:1px solid var(--k-line)">
                    </div>
                    <div class="k-field">
                        <label>Ganti foto (kosongkan jika tidak ingin mengubah)</label>
                        <input type="file" name="edit_gallery_image" class="k-file" data-preview-for="galPrev<?php echo $row['id']; ?>">
                        <small data-file-name style="font-size:12px;color:var(--k-ink-2)">Belum ada berkas dipilih</small>
                    </div>
                    <div class="k-field">
                        <label>Tanggal unggah</label>
                        <input type="datetime-local" name="edit_gallery_date" class="k-input" value="<?php echo date('Y-m-d\TH:i', strtotime($row['created_at'])); ?>" required>
                    </div>
                </div>
                <div class="k-modal-foot">
                    <button type="button" class="k-btn k-btn-line" data-modal-close>Tutup</button>
                    <button type="submit" name="update_gallery" class="k-btn k-btn-dark">Simpan perubahan</button>
                </div>
            </form>
        </div>
    </div>
<?php endforeach; ?>

<?php foreach ($k_fb_rows as $row): ?>
    <div class="k-modal" id="editFeedback<?php echo $row['id']; ?>" role="dialog" aria-modal="true" aria-label="Edit aspirasi">
        <div class="k-modal-box" style="max-width:540px">
            <form method="POST">
                <div class="k-modal-head">
                    <h3>Edit aspirasi</h3>
                    <button type="button" class="k-modal-x" data-modal-close aria-label="Tutup">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                            <path d="M6 6l12 12M18 6L6 18" />
                        </svg>
                    </button>
                </div>
                <div class="k-modal-body">
                    <input type="hidden" name="feedback_id" value="<?php echo $row['id']; ?>">
                    <div class="k-field">
                        <label>Nama</label>
                        <input type="text" name="edit_name" class="k-input" value="<?php echo $row['name']; ?>" required>
                    </div>
                    <div class="k-field">
                        <label>Komentar</label>
                        <textarea name="edit_comment" class="k-input" rows="4" required><?php echo $row['comment']; ?></textarea>
                    </div>
                    <div class="k-field">
                        <label>Status</label>
                        <select name="edit_status" class="k-input">
                            <option value="pending" <?php echo $row['status'] == 'pending' ? 'selected' : ''; ?>>Menunggu</option>
                            <option value="approved" <?php echo $row['status'] == 'approved' ? 'selected' : ''; ?>>Disetujui</option>
                            <option value="rejected" <?php echo $row['status'] == 'rejected' ? 'selected' : ''; ?>>Ditolak</option>
                        </select>
                    </div>
                </div>
                <div class="k-modal-foot">
                    <button type="button" class="k-btn k-btn-line" data-modal-close>Tutup</button>
                    <button type="submit" name="update_feedback" class="k-btn k-btn-dark">Simpan</button>
                </div>
            </form>
        </div>
    </div>
<?php endforeach; ?>

<?php include('../includes/admin-shell-footer.php'); ?>
