<?php
/**
 * /kelola-berita — tulis, edit, hapus berita + upload foto.
 * Password: $SITE['admin_password'] di config/config.php.
 * Data: data/berita.json · Foto: assets/img/berita/{id}/ (foto pertama = sampul).
 */
$noindex = true;
header('X-Robots-Tag: noindex');

session_name('mbt_admin');
session_set_cookie_params(['path' => BASE_URL, 'httponly' => true, 'samesite' => 'Lax']);
session_start();
$_SESSION['csrf'] ??= bin2hex(random_bytes(16));
$csrf = $_SESSION['csrf'];
$self = url('app');
$logged = !empty($_SESSION['news_admin']);
$pass = (string) ($SITE['admin_password'] ?? '');
$ajax = ($_SERVER['HTTP_X_NA_AJAX'] ?? '') === '1';
$inline = ($_SERVER['HTTP_X_NA_INLINE'] ?? '') === '1';   // aksi kecil di galeri: balas JSON, halaman tidak dimuat ulang

/** Selesai: simpan pesan, lalu pindah halaman (atau kirim alamat tujuan ke JS bila dikirim lewat upload berprogres). */
$go = function (string $msg = '', string $type = 'ok', string $query = '', string $link = '', array $extra = []) use ($self, $ajax, $inline) {
    if ($inline) {
        header('Content-Type: application/json');
        echo json_encode(['ok' => $type !== 'err', 'msg' => $msg] + $extra);
        exit;
    }
    if ($msg !== '') $_SESSION['flash'] = [$type, $msg, $link];
    if ($ajax) {
        header('Content-Type: application/json');
        echo json_encode(['redirect' => $self . $query]);
        exit;
    }
    header('Location: ' . $self . $query, true, 303);
    exit;
};

// Upload melebihi post_max_size: PHP mengosongkan $_POST & $_FILES
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$_POST && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
    $go('Foto yang dikirim sekaligus terlalu besar. Simpan dengan lebih sedikit foto dulu, lalu tambah lagi lewat Edit.', 'err');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $act = $_POST['act'] ?? '';
    if (!hash_equals($csrf, (string) ($_POST['csrf'] ?? ''))) $go('Sesi sudah kedaluwarsa. Silakan coba lagi.', 'err');

    if ($act === 'login') {
        if ($pass !== '' && hash_equals($pass, (string) ($_POST['password'] ?? ''))) {
            session_regenerate_id(true);
            $_SESSION['news_admin'] = true;
            $go();
        }
        sleep(1);
        $go('Password salah. Coba lagi.', 'err');
    }
    if (!$logged) $go();

    if ($act === 'logout') {
        $_SESSION = [];
        session_destroy();
        header('Location: ' . $self, true, 303);
        exit;
    }

    /* ----- Galeri Customer: foto di assets/img/galeri-customer/ -----
       Nama file = keterangan: "pak-budi-xpander__a1b2c3.webp" -> "Pak Budi Xpander".
       Tanpa keterangan: "foto__a1b2c3.webp". Urutan galeri = waktu file (terbaru di depan). */
    if (str_starts_with($act, 'g_')) {
        $gdir = ROOT . '/assets/img/galeri-customer';
        if (!is_dir($gdir)) mkdir($gdir, 0775, true);
        $gfile = function () use ($gdir, $go): string {
            $f = basename((string) ($_POST['file'] ?? ''));
            if (!preg_match('/\.(jpe?g|png|webp)$/i', $f) || !is_file("$gdir/$f")) $go('Foto tidak ditemukan.', 'err', '?galeri=1');
            return $f;
        };
        $tag = fn() => '__' . bin2hex(random_bytes(3));

        if ($act === 'g_upload') {
            $types = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'];
            $ok = 0; $failed = 0;
            $up = $_FILES['photos'] ?? null;
            if ($up && is_array($up['name'])) {
                foreach ($up['name'] as $i => $name) {
                    if ($up['error'][$i] === UPLOAD_ERR_NO_FILE) continue;
                    $info = $up['error'][$i] === UPLOAD_ERR_OK && $up['size'][$i] <= 15 * 1024 * 1024 ? @getimagesize($up['tmp_name'][$i]) : false;
                    if (!$info || !isset($types[$info[2]])) { $failed++; continue; }
                    $file = 'foto' . $tag() . '.' . $types[$info[2]];
                    if (move_uploaded_file($up['tmp_name'][$i], "$gdir/$file")) { touch("$gdir/$file", time() + $i); $ok++; } else $failed++;
                }
            }
            $go(($ok ? "$ok foto ditambahkan ke Galeri Customer." : 'Tidak ada foto yang ditambahkan.') . ($failed ? " $failed foto gagal (harus JPG / PNG / WEBP, maks 15 MB)." : ''), $failed || !$ok ? 'warn' : 'ok', '?galeri=1', url('galeri-customer'));
        }
        if ($act === 'g_delete') {
            $f = $gfile();
            @unlink("$gdir/$f");
            $go('Foto dihapus dari galeri.', 'ok', '?galeri=1');
        }
        if ($act === 'g_first') {
            $f = $gfile();
            touch("$gdir/$f");
            clearstatcache();
            $go('Foto dipindah ke paling depan.', 'ok', '?galeri=1');
        }
        if ($act === 'g_caption') {
            $f = $gfile();
            $cap = trim(mb_substr((string) ($_POST['caption'] ?? ''), 0, 60));
            $slug = substr(slugify($cap), 0, 60);
            $ext = strtolower(pathinfo($f, PATHINFO_EXTENSION));
            $new = ($slug !== '' ? $slug : 'foto') . $tag() . '.' . $ext;
            $mt = filemtime("$gdir/$f");
            rename("$gdir/$f", "$gdir/$new");
            touch("$gdir/$new", $mt);
            $go($slug !== '' ? 'Keterangan disimpan.' : 'Keterangan dihapus.', 'ok', '?galeri=1', '', ['file' => $new, 'src' => asset('img/galeri-customer/' . rawurlencode($new))]);
        }
        $go();
    }

    /* ----- Pesan masuk: tandai dibaca / belum, hapus ----- */
    if (in_array($act, ['m_read', 'm_unread', 'm_delete'], true)) {
        $db = app_db();
        $mid = (int) ($_POST['id'] ?? 0);
        $back = '?pesan=' . rawurlencode((string) ($_POST['filter'] ?? 'semua'));
        if (!$db || $mid <= 0) $go('Pesan tidak ditemukan.', 'err', $back);
        if ($act === 'm_delete') {
            $db->prepare('DELETE FROM messages WHERE id = ?')->execute([$mid]);
            $go('Pesan dihapus.', 'ok', $back, '', ['unread' => (int) messages_count()['baru']]);
        }
        $db->prepare('UPDATE messages SET is_read = ? WHERE id = ?')->execute([$act === 'm_read' ? 1 : 0, $mid]);
        $go($act === 'm_read' ? 'Ditandai sudah dibaca.' : 'Ditandai belum dibaca.', 'ok', $back, '', ['unread' => (int) messages_count()['baru']]);
    }

    if ($act === 'delete') {
        $item = news_find_id($_POST['id'] ?? '') ?? $go('Berita tidak ditemukan.', 'err');
        $dir = ROOT . '/assets/img/' . NEWS_IMG . '/' . $item['id'];
        foreach (glob($dir . '/*') ?: [] as $f) @unlink($f);
        @rmdir($dir);
        news_write(array_filter(news_all(), fn($x) => $x['id'] !== $item['id']));
        $go('Berita "' . $item['title'] . '" sudah dihapus.', 'ok', '?berita=1');
    }

    if ($act === 'save') {
        $old = news_find_id($_POST['id'] ?? '');
        $id = $old['id'] ?? bin2hex(random_bytes(6));
        $title = trim(mb_substr((string) ($_POST['title'] ?? ''), 0, 160));
        $body = trim((string) ($_POST['body'] ?? ''));
        $back = $old ? '?edit=' . $id : '?baru=1';
        if ($title === '' || $body === '') $go('Judul dan isi berita wajib diisi.', 'err', $back);

        $date = (string) ($_POST['date'] ?? '');
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) || !strtotime($date)) $date = date('Y-m-d');

        $dir = ROOT . '/assets/img/' . NEWS_IMG . '/' . $id;
        if (!is_dir($dir)) mkdir($dir, 0775, true);

        // Foto lama yang masih dipakai; sisanya dihapus dari disk
        $had = $old['photos'] ?? [];
        $keep = array_values(array_intersect(array_map('basename', (array) ($_POST['keep'] ?? [])), $had));
        foreach (array_diff($had, $keep) as $f) @unlink($dir . '/' . $f);

        // Foto baru (indeks = urutan kiriman)
        $types = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'];
        $added = []; $failed = 0;
        $up = $_FILES['photos'] ?? null;
        if ($up && is_array($up['name'])) {
            foreach ($up['name'] as $i => $name) {
                if ($up['error'][$i] === UPLOAD_ERR_NO_FILE) continue;
                $tmp = $up['tmp_name'][$i];
                $info = $up['error'][$i] === UPLOAD_ERR_OK && $up['size'][$i] <= 15 * 1024 * 1024 ? @getimagesize($tmp) : false;
                if (!$info || !isset($types[$info[2]]) || count($keep) + count($added) >= 40) { $failed++; continue; }
                $file = bin2hex(random_bytes(8)) . '.' . $types[$info[2]];
                if (move_uploaded_file($tmp, $dir . '/' . $file)) $added[$i] = $file; else $failed++;
            }
        }

        // Urutan akhir dari form: ["k:namafile", "n:0", ...]; yang tidak disebut ditaruh di belakang
        $photos = [];
        foreach ((array) json_decode((string) ($_POST['order'] ?? '[]'), true) as $tok) {
            $tok = (string) $tok;
            if (str_starts_with($tok, 'k:') && in_array($f = substr($tok, 2), $keep, true)) $photos[] = $f;
            elseif (str_starts_with($tok, 'n:') && isset($added[(int) substr($tok, 2)])) $photos[] = $added[(int) substr($tok, 2)];
        }
        $photos = array_values(array_unique(array_merge($photos, $keep, array_values($added))));

        $item = [
            'id'      => $id,
            'slug'    => $old['slug'] ?? news_slug($title),
            'title'   => $title,
            'label'   => trim(mb_substr((string) ($_POST['label'] ?? ''), 0, 30)),
            'date'    => $date,
            'excerpt' => trim(mb_substr((string) ($_POST['excerpt'] ?? ''), 0, 320)),
            'body'    => $body,
            'photos'  => $photos,
            'created' => $old['created'] ?? date('c'),
            'updated' => date('c'),
        ];
        $list = array_filter(news_all(), fn($x) => $x['id'] !== $id);
        $list[] = $item;
        news_write($list);

        $msg = ($old ? 'Perubahan tersimpan.' : 'Berita berhasil diterbitkan!') . ($failed ? " $failed foto gagal diunggah (harus JPG / PNG / WEBP, maks 15 MB)." : '');
        $go($msg, $failed ? 'warn' : 'ok', '?edit=' . $id, url('berita/' . $item['slug']));
    }
    $go();
}

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
$editing = $logged && isset($_GET['edit']) ? news_find_id($_GET['edit']) : null;
$creating = $logged && isset($_GET['baru']);
// Halaman yang dibuka (menu samping di includes/app-header.php memakai $view)
$view = !$logged ? 'login'
    : ($editing || $creating ? 'berita'
    : (isset($_GET['galeri']) ? 'galeri'
    : (isset($_GET['berita']) ? 'berita'
    : (isset($_GET['pesan']) ? 'pesan' : 'dashboard'))));
$galleryView = $view === 'galeri';
$news = $logged ? news_all() : [];
$gphotos = $galleryView ? gallery_photos() : [];
$gShown = count(array_filter($gphotos, fn($p) => !$p['dup']));
$mcount = $logged ? messages_count() : ['baru' => 0];
$title = ['login' => 'Masuk', 'dashboard' => 'Dashboard', 'pesan' => 'Pesan Masuk', 'berita' => 'Berita', 'galeri' => 'Galeri Customer'][$view];
$labels = array_values(array_unique(array_filter(array_merge(['Event', 'Kegiatan', 'Serah Terima', 'Promo', 'Info Produk'], array_column($news, 'label')))));
?>
<section class="na">
    <div class="container">
        <?php if ($flash): ?>
            <div class="na-flash is-<?= e($flash[0]) ?>" role="status" data-na-flash>
                <?= icon($flash[0] === 'ok' ? 'circle-check' : 'circle-alert', 20) ?>
                <span><?= e($flash[1]) ?></span>
                <?php if (!empty($flash[2])): ?><a href="<?= e($flash[2]) ?>" target="_blank" class="na-flash-link">Lihat di website <?= icon('arrow-up-right', 14) ?></a><?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if (!$logged): ?>
            <!-- ===================== Login ===================== -->
            <form method="post" class="na-login">
                <span class="na-login-ico"><?= icon('newspaper', 28) ?></span>
                <h1>Masuk ke App</h1>
                <p>Kelola pesan masuk, statistik pengunjung, berita, dan galeri customer.</p>
                <input type="hidden" name="act" value="login">
                <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                <?php if ($pass === ''): ?>
                    <p class="na-flash is-err">Password admin belum diatur di <code>config/config.php</code> (<code>admin_password</code>).</p>
                <?php endif; ?>
                <label class="field"><span>Password</span>
                    <span class="na-pass">
                        <input class="input" type="password" name="password" autocomplete="current-password" required autofocus data-na-pass>
                        <button type="button" class="na-pass-eye" data-na-eye aria-label="Tampilkan password"><?= icon('eye', 18) ?></button>
                    </span>
                </label>
                <button class="btn btn-primary btn-block mt"><?= icon('log-in', 18) ?> Masuk</button>
                <a href="<?= url() ?>" class="na-back"><?= icon('left', 14) ?> Kembali ke website</a>
            </form>

        <?php elseif ($editing || $creating): $n = $editing; ?>
            <!-- ===================== Editor ===================== -->
            <form method="post" enctype="multipart/form-data" class="na-editor" id="naForm" data-na-form data-na-draft="<?= e($n['id'] ?? 'baru') ?>">
                <input type="hidden" name="act" value="save">
                <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                <input type="hidden" name="id" value="<?= e($n['id'] ?? '') ?>">
                <input type="hidden" name="order" value="" data-na-order>

                <div class="na-head">
                    <a href="<?= e($self) ?>?berita=1" class="back-link" data-na-leave><?= icon('left', 16) ?> Semua berita</a>
                    <h1><?= $n ? 'Edit Berita' : 'Tulis Berita Baru' ?></h1>
                    <p class="na-draft-note" data-na-draft-note><?= icon('cloud', 14) ?> <span>Tulisan tersimpan otomatis di browser ini sampai Anda menekan <?= $n ? 'Simpan' : 'Terbitkan' ?>.</span></p>
                </div>

                <div class="na-restore" data-na-restore hidden>
                    <?= icon('history', 20) ?>
                    <span>Ada tulisan yang belum tersimpan dari sebelumnya.</span>
                    <button type="button" class="btn btn-primary btn-sm" data-na-restore-yes>Pulihkan</button>
                    <button type="button" class="btn btn-ghost btn-sm" data-na-restore-no>Abaikan</button>
                </div>

                <div class="na-cols">
                    <div class="na-main">
                        <!-- 1. Foto -->
                        <section class="na-card">
                            <header class="na-card-head">
                                <span class="na-step">1</span>
                                <div><h2>Foto</h2><p>Foto pertama otomatis jadi <b>sampul</b>. Seret foto untuk mengubah urutan.</p></div>
                            </header>
                            <div class="na-photos" data-na-photos>
                                <?php foreach (($n['photos'] ?? []) as $i => $f): ?>
                                    <div class="na-ph" data-na-ph data-key="k:<?= e($f) ?>" draggable="true">
                                        <img src="<?= e(news_photo($n, $i)) ?>" alt="" draggable="false">
                                        <input type="hidden" name="keep[]" value="<?= e($f) ?>">
                                        <span class="na-cover-tag"><?= icon('star', 12) ?> Sampul</span>
                                        <div class="na-ph-tools">
                                            <button type="button" data-na-move="-1" aria-label="Geser ke kiri"><?= icon('left', 16) ?></button>
                                            <button type="button" data-na-cover class="na-ph-cover"><?= icon('star', 14) ?> Jadikan sampul</button>
                                            <button type="button" data-na-move="1" aria-label="Geser ke kanan"><?= icon('right', 16) ?></button>
                                            <button type="button" data-na-remove class="is-del" aria-label="Hapus foto"><?= icon('trash', 16) ?></button>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                                <label class="na-drop" data-na-drop>
                                    <input type="file" accept="image/jpeg,image/png,image/webp" multiple data-na-file>
                                    <span class="na-drop-ico"><?= icon('image-plus', 26) ?></span>
                                    <b>Tambah foto</b>
                                    <small>Klik di sini atau seret foto dari komputer. Bisa pilih banyak sekaligus.</small>
                                </label>
                            </div>
                            <p class="na-status" data-na-status></p>
                        </section>

                        <!-- 2. Judul & info -->
                        <section class="na-card">
                            <header class="na-card-head">
                                <span class="na-step">2</span>
                                <div><h2>Judul &amp; info</h2><p>Judul singkat dan jelas lebih menarik dibaca.</p></div>
                            </header>
                            <label class="field">
                                <span class="na-label-row">Judul berita <small data-na-count="title">0 / 160</small></span>
                                <textarea class="input na-title" name="title" rows="1" maxlength="160" placeholder="Contoh: Serah Terima Xpander Cross untuk Keluarga Bapak Andi" required data-na-autosize data-na-field="title"><?= e($n['title'] ?? '') ?></textarea>
                            </label>
                            <div class="field">
                                <span>Kategori <small>(pilih salah satu atau ketik sendiri)</small></span>
                                <div class="na-chips" data-na-chips>
                                    <?php foreach ($labels as $l): ?><button type="button" class="na-chip" data-na-chip="<?= e($l) ?>"><?= e($l) ?></button><?php endforeach; ?>
                                </div>
                                <input class="input" name="label" maxlength="30" value="<?= e($n['label'] ?? '') ?>" placeholder="Kategori lain…" data-na-field="label">
                            </div>
                            <label class="field na-date"><span>Tanggal</span><input class="input" type="date" name="date" value="<?= e($n['date'] ?? date('Y-m-d')) ?>" required data-na-field="date"></label>
                        </section>

                        <!-- 3. Isi -->
                        <section class="na-card">
                            <header class="na-card-head">
                                <span class="na-step">3</span>
                                <div><h2>Isi berita</h2><p>Ceritakan kegiatannya. Tekan <b>Enter dua kali</b> untuk paragraf baru.</p></div>
                            </header>
                            <div class="na-tabs" role="tablist">
                                <button type="button" class="na-tab is-active" data-na-tab="write" role="tab" aria-selected="true"><?= icon('pencil', 15) ?> Tulis</button>
                                <button type="button" class="na-tab" data-na-tab="preview" role="tab" aria-selected="false"><?= icon('eye', 15) ?> Pratinjau</button>
                            </div>
                            <div data-na-pane="write">
                                <div class="na-tools" aria-label="Format tulisan">
                                    <button type="button" data-na-fmt="h"><?= icon('heading', 16) ?> Sub-judul</button>
                                    <button type="button" data-na-fmt="q"><?= icon('quote', 16) ?> Kutipan</button>
                                    <button type="button" data-na-fmt="l"><?= icon('list', 16) ?> Daftar poin</button>
                                </div>
                                <textarea class="input na-textarea na-body" name="body" rows="12" required data-na-autosize data-na-field="body" placeholder="Tulis isi berita di sini…"><?= e($n['body'] ?? '') ?></textarea>
                            </div>
                            <div class="na-preview nw-body" data-na-pane="preview" hidden></div>

                            <details class="na-more"<?= trim($n['excerpt'] ?? '') !== '' ? ' open' : '' ?>>
                                <summary><?= icon('plus', 16) ?> Ringkasan singkat <small>(opsional)</small></summary>
                                <label class="field">
                                    <span class="na-label-row">Tampil di bawah judul &amp; di kartu berita. Kosongkan untuk dibuat otomatis. <small data-na-count="excerpt">0 / 320</small></span>
                                    <textarea class="input na-textarea" name="excerpt" rows="2" maxlength="320" data-na-autosize data-na-field="excerpt" placeholder="Satu-dua kalimat inti berita"><?= e($n['excerpt'] ?? '') ?></textarea>
                                </label>
                            </details>
                        </section>
                    </div>

                    <aside class="na-side">
                        <div class="na-card na-publish">
                            <h3><?= $n ? 'Simpan perubahan' : 'Siap diterbitkan?' ?></h3>
                            <ul class="na-checks">
                                <li data-na-check="photo"><i></i> Foto sampul</li>
                                <li data-na-check="title"><i></i> Judul</li>
                                <li data-na-check="body"><i></i> Isi berita</li>
                            </ul>
                            <button class="btn btn-primary btn-block na-save" data-na-submit><?= icon($n ? 'save' : 'send', 18) ?> <span><?= $n ? 'Simpan perubahan' : 'Terbitkan berita' ?></span></button>
                            <div class="na-upload" data-na-upload hidden><span><i data-na-upbar></i></span><small data-na-uptext>Mengunggah…</small></div>
                            <?php if ($n): ?>
                                <a href="<?= url('berita/' . $n['slug']) ?>" target="_blank" class="btn btn-outline btn-block btn-sm"><?= icon('external-link', 16) ?> Lihat di website</a>
                            <?php endif; ?>
                        </div>

                        <div class="na-card na-cardprev">
                            <h3>Tampilan di daftar berita</h3>
                            <div class="nw-card na-prevcard">
                                <div class="nw-card-img" data-na-pv-img><div class="nw-noimg"><?= icon('image', 30) ?></div></div>
                                <p class="nw-meta"><span class="nw-label" data-na-pv-label hidden></span><span data-na-pv-date></span></p>
                                <h3 data-na-pv-title>Judul berita</h3>
                            </div>
                        </div>

                        <?php if ($n): ?>
                            <button type="submit" form="naDel" class="na-del-link"><?= icon('trash', 15) ?> Hapus berita ini</button>
                        <?php endif; ?>
                    </aside>
                </div>

                <!-- Bar simpan (HP) -->
                <div class="na-mbar">
                    <span data-na-mstatus><?= $n ? 'Edit berita' : 'Berita baru' ?></span>
                    <button class="btn btn-primary" data-na-submit><?= icon($n ? 'save' : 'send', 18) ?> <span><?= $n ? 'Simpan' : 'Terbitkan' ?></span></button>
                </div>
            </form>
            <?php if ($n): ?>
                <form method="post" id="naDel" data-na-confirm="Hapus berita &quot;<?= e($n['title']) ?>&quot; beserta semua fotonya? Tindakan ini tidak bisa dibatalkan." hidden>
                    <input type="hidden" name="act" value="delete">
                    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                    <input type="hidden" name="id" value="<?= e($n['id']) ?>">
                </form>
            <?php endif; ?>

        <?php elseif ($galleryView): ?>
            <!-- ===================== Galeri Customer ===================== -->
            <div class="na-top">
                <div>
                    <h1>Galeri Customer</h1>
                    <p class="muted"><?= $gShown ?> foto tampil di halaman Galeri Customer. Foto terbaru tampil paling depan.</p>
                </div>
                <div class="btn-row">
                    <a href="<?= url('galeri-customer') ?>" target="_blank" class="btn btn-outline"><?= icon('external-link', 18) ?> Buka halaman Galeri</a>
                </div>
            </div>

            <form method="post" enctype="multipart/form-data" class="na-card na-gup" data-ga-upload>
                <input type="hidden" name="act" value="g_upload">
                <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                <label class="na-drop na-gdrop" data-ga-drop>
                    <input type="file" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple data-ga-file>
                    <span class="na-drop-ico"><?= icon('image-plus', 26) ?></span>
                    <b>Tambah foto serah terima</b>
                    <small>Klik di sini atau seret foto. Bisa pilih banyak sekaligus. Foto dikecilkan otomatis.</small>
                </label>
                <div class="na-gqueue" data-ga-queue hidden>
                    <div class="na-gq-thumbs" data-ga-thumbs></div>
                    <div class="na-gq-bar">
                        <span data-ga-qtext></span>
                        <button type="button" class="btn btn-ghost btn-sm" data-ga-cancel>Batal</button>
                        <button class="btn btn-primary" data-ga-send><?= icon('upload', 18) ?> <span>Unggah ke galeri</span></button>
                    </div>
                    <div class="na-upload" data-ga-progress hidden><span><i data-ga-bar></i></span><small data-ga-ptext></small></div>
                </div>
            </form>

            <?php if (!$gphotos): ?>
                <div class="na-empty"><span class="na-empty-ico"><?= icon('images', 34) ?></span><h2>Belum ada foto</h2><p class="muted">Tambahkan foto serah terima pertama lewat kotak di atas.</p></div>
            <?php else: ?>
                <p class="na-ghint"><?= icon('info', 15) ?> Ketik keterangan di bawah foto (mis. nama customer & mobilnya), lalu tekan Enter. Kosongkan bila tidak perlu.</p>
                <div class="na-ggrid" data-ga-grid>
                    <?php foreach ($gphotos as $i => $g): ?>
                        <form method="post" class="na-gitem<?= $g['dup'] ? ' is-dup' : '' ?>" data-ga-item>
                            <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                            <input type="hidden" name="file" value="<?= e($g['file']) ?>" data-ga-filename>
                            <div class="na-gimg">
                                <img src="<?= e($g['src']) ?>" alt="" loading="lazy">
                                <?php if ($g['dup']): ?>
                                    <span class="na-gbadge is-dup" title="Foto ini sama persis dengan foto lain, jadi tidak ditampilkan. Boleh dihapus."><?= icon('copy', 12) ?> Duplikat · tidak tampil</span>
                                <?php elseif ($i === 0): ?>
                                    <span class="na-gbadge"><?= icon('star', 12) ?> Paling depan</span>
                                <?php endif; ?>
                                <div class="na-gtools">
                                    <?php if (!$g['dup']): ?><button name="act" value="g_first" title="Tampilkan paling depan" aria-label="Tampilkan paling depan"><?= icon('arrow-up-to-line', 16) ?></button><?php endif; ?>
                                    <button name="act" value="g_delete" class="is-del" title="Hapus foto" aria-label="Hapus foto" data-ga-del><?= icon('trash', 16) ?></button>
                                </div>
                            </div>
                            <div class="na-gcap">
                                <input class="input" name="caption" value="<?= e($g['cap']) ?>" maxlength="60" placeholder="Keterangan (opsional)" data-ga-caption data-orig="<?= e($g['cap']) ?>">
                                <button name="act" value="g_caption" class="na-gsave" aria-label="Simpan keterangan" data-ga-capsave><?= icon('check', 16) ?></button>
                            </div>
                        </form>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

        <?php elseif ($view === 'berita'): ?>
            <!-- ===================== Daftar berita ===================== -->
            <div class="na-top">
                <div>
                    <h1>Berita</h1>
                    <p class="muted"><?= $news ? count($news) . ' berita sudah tayang di website.' : 'Belum ada berita yang tayang.' ?></p>
                </div>
                <div class="btn-row">
                    <a href="<?= url('berita') ?>" target="_blank" class="btn btn-outline"><?= icon('external-link', 18) ?> Buka halaman Berita</a>
                    <a href="<?= e($self) ?>?baru=1" class="btn btn-primary"><?= icon('plus', 18) ?> Tulis berita baru</a>
                </div>
            </div>

            <?php if (!$news): ?>
                <div class="na-empty">
                    <span class="na-empty-ico"><?= icon('newspaper', 34) ?></span>
                    <h2>Mulai tulis berita pertama</h2>
                    <ol class="na-guide">
                        <li><b>Pilih foto</b><span>Foto kegiatan, event, atau serah terima.</span></li>
                        <li><b>Tulis judul &amp; cerita</b><span>Singkat saja, seperti menulis caption.</span></li>
                        <li><b>Terbitkan</b><span>Berita langsung tampil di website.</span></li>
                    </ol>
                    <a href="<?= e($self) ?>?baru=1" class="btn btn-primary"><?= icon('plus', 18) ?> Tulis berita baru</a>
                </div>
            <?php else: ?>
                <?php if (count($news) > 4): ?>
                    <label class="na-search"><?= icon('search', 18) ?><input type="search" placeholder="Cari judul berita…" data-na-search></label>
                <?php endif; ?>
                <div class="na-list" data-na-list>
                    <?php foreach ($news as $x): ?>
                        <article class="na-item" data-na-item="<?= e(mb_strtolower($x['title'] . ' ' . $x['label'])) ?>">
                            <a href="<?= e($self) ?>?edit=<?= e($x['id']) ?>" class="na-item-img">
                                <?php if ($src = news_photo($x)): ?><img src="<?= e($src) ?>" alt="" loading="lazy"><?php else: ?><?= icon('image-off', 22) ?><?php endif; ?>
                            </a>
                            <div class="na-item-body">
                                <p class="nw-meta"><?php if ($x['label']): ?><span class="nw-label"><?= e($x['label']) ?></span><?php endif; ?><span><?= tgl_id($x['date']) ?></span><span><?= icon('images', 13) ?> <?= count($x['photos']) ?> foto</span></p>
                                <a href="<?= e($self) ?>?edit=<?= e($x['id']) ?>" class="na-item-title"><?= e($x['title']) ?></a>
                            </div>
                            <div class="na-item-actions">
                                <a href="<?= e($self) ?>?edit=<?= e($x['id']) ?>" class="btn btn-sm btn-outline"><?= icon('pencil', 15) ?> Edit</a>
                                <a href="<?= url('berita/' . $x['slug']) ?>" target="_blank" class="btn btn-sm btn-ghost"><?= icon('eye', 15) ?> Lihat</a>
                                <form method="post" data-na-confirm="Hapus berita &quot;<?= e($x['title']) ?>&quot; beserta semua fotonya? Tindakan ini tidak bisa dibatalkan.">
                                    <input type="hidden" name="act" value="delete">
                                    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                                    <input type="hidden" name="id" value="<?= e($x['id']) ?>">
                                    <button class="btn btn-sm btn-ghost na-del"><?= icon('trash', 15) ?> Hapus</button>
                                </form>
                            </div>
                        </article>
                    <?php endforeach; ?>
                    <p class="na-noresult" data-na-noresult hidden>Tidak ada berita yang cocok.</p>
                </div>
            <?php endif; ?>

        <?php elseif ($view === 'pesan'):
            $filter = in_array($_GET['pesan'] ?? '', ['baru', 'test-drive', 'kontak'], true) ? $_GET['pesan'] : 'semua';
            $msgs = messages_list($filter);
            $typeName = ['test-drive' => 'Test Drive', 'kontak' => 'Hubungi Kami'];
        ?>
            <!-- ===================== Pesan masuk ===================== -->
            <div class="na-top">
                <div>
                    <h1>Pesan Masuk</h1>
                    <p class="muted">Permintaan test drive dan pesan dari halaman Hubungi Kami.</p>
                </div>
            </div>
            <nav class="ap-filter" aria-label="Saring pesan">
                <?php foreach (['semua' => 'Semua', 'baru' => 'Belum dibaca', 'test-drive' => 'Test Drive', 'kontak' => 'Hubungi Kami'] as $k => $l): ?>
                    <a href="<?= e($self) ?>?pesan=<?= $k ?>"<?= $filter === $k ? ' class="is-active" aria-current="page"' : '' ?>><?= $l ?> <small><?= (int) $mcount[$k] ?></small></a>
                <?php endforeach; ?>
            </nav>

            <?php if (!$msgs): ?>
                <div class="na-empty">
                    <span class="na-empty-ico"><?= icon('inbox', 34) ?></span>
                    <h2><?= $filter === 'baru' ? 'Semua pesan sudah dibaca' : 'Belum ada pesan' ?></h2>
                    <p class="muted">Pesan dari form <b>Test Drive</b> dan <b>Hubungi Kami</b> di website akan muncul di sini.</p>
                </div>
            <?php else: ?>
                <div class="ap-msgs">
                    <?php foreach ($msgs as $m):
                        $d = $m['data'];
                        $about = $m['type'] === 'test-drive' ? 'test drive ' . ($d['Model'] ?? 'Mitsubishi') : ($d['Topik'] ?? 'pertanyaan Anda');
                        $waText = 'Halo ' . $m['name'] . ', saya ' . $SITE['sales']['name'] . ' dari Mitsubishi Balikpapan. Terima kasih sudah menghubungi kami tentang ' . $about . '.';
                        $waNum = wa_number((string) $m['phone']);
                    ?>
                        <form method="post" class="ap-msg<?= $m['is_read'] ? '' : ' is-new' ?>" data-ap-msg>
                            <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                            <input type="hidden" name="id" value="<?= (int) $m['id'] ?>">
                            <input type="hidden" name="filter" value="<?= e($filter) ?>">
                            <span class="ap-msg-ico is-<?= e($m['type']) ?>"><?= icon($m['type'] === 'test-drive' ? 'steering-wheel' : 'message-circle', 20) ?></span>
                            <div class="ap-msg-body">
                                <div class="ap-msg-head">
                                    <b><?= e($m['name']) ?></b>
                                    <span class="ap-type"><?= e($typeName[$m['type']] ?? $m['type']) ?></span>
                                    <span class="ap-new-dot" title="Belum dibaca">Baru</span>
                                    <time datetime="<?= date('c', (int) $m['created']) ?>"><?= e(time_ago((int) $m['created'])) ?></time>
                                </div>
                                <p class="ap-contact">
                                    <?php if ($m['phone']): ?><span><?= icon('phone', 14) ?> <?= e($m['phone']) ?></span><?php endif; ?>
                                    <?php if ($m['email']): ?><span><?= icon('mail', 14) ?> <?= e($m['email']) ?></span><?php endif; ?>
                                </p>
                                <?php if ($d): ?>
                                    <dl class="ap-data">
                                        <?php foreach ($d as $k => $v): ?>
                                            <div<?= $k === 'Pesan' ? ' class="is-wide"' : '' ?>><dt><?= e($k) ?></dt><dd><?= nl2br(e($v)) ?></dd></div>
                                        <?php endforeach; ?>
                                    </dl>
                                <?php endif; ?>
                                <div class="ap-actions">
                                    <?php if ($waNum !== ''): ?>
                                        <a href="https://wa.me/<?= e($waNum) ?>?text=<?= rawurlencode($waText) ?>" target="_blank" rel="noopener" class="btn btn-sm ap-wa" data-ap-wa><?= icon('message-circle', 16) ?> Balas via WhatsApp</a>
                                        <a href="tel:<?= e(preg_replace('/[^\d+]/', '', (string) $m['phone'])) ?>" class="btn btn-sm btn-outline"><?= icon('phone', 15) ?> Telepon</a>
                                    <?php endif; ?>
                                    <?php if ($m['email']): ?><a href="mailto:<?= e($m['email']) ?>" class="btn btn-sm btn-ghost"><?= icon('mail', 15) ?> Email</a><?php endif; ?>
                                    <span class="ap-spacer"></span>
                                    <button name="act" value="m_read" class="btn btn-sm btn-ghost ap-mark-read"><?= icon('check', 15) ?> Tandai dibaca</button>
                                    <button name="act" value="m_unread" class="btn btn-sm btn-ghost ap-mark-unread"><?= icon('mail', 15) ?> Tandai belum dibaca</button>
                                    <button name="act" value="m_delete" class="btn btn-sm btn-ghost na-del" aria-label="Hapus pesan"><?= icon('trash', 15) ?></button>
                                </div>
                            </div>
                        </form>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

        <?php else:
            /* ===================== Dashboard ===================== */
            $range = in_array($_GET['r'] ?? '', ['hari', '7', '30', '90'], true) ? $_GET['r'] : '7';
            $st = visit_stats($range);
            $rangeName = ['hari' => 'Hari ini', '7' => '7 hari', '30' => '30 hari', '90' => '3 bulan'];
            $prevName = ['hari' => 'kemarin', '7' => '7 hari sebelumnya', '30' => '30 hari sebelumnya', '90' => '3 bulan sebelumnya'][$range];
            $fromTs = strtotime($st['from'] . ' 00:00');
            $db = app_db();
            $mr = $db ? $db->query("SELECT COALESCE(SUM(type = 'test-drive'), 0) td, COALESCE(SUM(type = 'kontak'), 0) kt FROM messages WHERE created >= $fromTs")->fetch() : ['td' => 0, 'kt' => 0];
            $latest = array_slice(messages_list('semua'), 0, 4);
            $delta = $st['prevVisitors'] > 0 ? round(($st['visitors'] - $st['prevVisitors']) / $st['prevVisitors'] * 100) : null;
            $nf = fn($n) => number_format((int) $n, 0, ',', '.');
            $chart = ['range' => $range, 'series' => $st['series']];
            $maxPage = max(1, ...array_map(fn($p) => (int) $p['n'], $st['pages'] ?: [['n' => 1]]));
            $maxSrc = max(1, ...array_map(fn($p) => (int) $p['n'], $st['sources'] ?: [['n' => 1]]));
            $devTotal = max(1, array_sum($st['devices']));
        ?>
            <div class="na-top ap-top">
                <div>
                    <span class="ap-hello">Halo, Mas <?= e($SITE['sales']['name']) ?> · <?= tgl_id(date('Y-m-d')) ?></span>
                    <h1>Dashboard</h1>
                </div>
            </div>

            <nav class="ap-filter" aria-label="Rentang waktu">
                <?php foreach ($rangeName as $k => $l): ?>
                    <a href="<?= e($self) ?>?r=<?= $k ?>"<?= $range === (string) $k ? ' class="is-active" aria-current="page"' : '' ?>><?= $l ?></a>
                <?php endforeach; ?>
            </nav>

            <div class="ap-kpis">
                <div class="ap-kpi is-hero">
                    <span class="ap-kpi-label">Pengunjung · <?= mb_strtolower($rangeName[$range]) ?></span>
                    <b class="ap-hero"><?= $nf($st['visitors']) ?></b>
                    <?php if ($delta !== null): ?>
                        <span class="ap-delta is-<?= $delta >= 0 ? 'up' : 'down' ?>"><?= icon($delta >= 0 ? 'trending-up' : 'trending-down', 15) ?> <?= $delta >= 0 ? 'Naik' : 'Turun' ?> <?= abs($delta) ?>% dari <?= $prevName ?></span>
                    <?php else: ?>
                        <span class="ap-delta">Belum ada data <?= $prevName ?> untuk dibandingkan</span>
                    <?php endif; ?>
                </div>
                <div class="ap-kpi"><span class="ap-kpi-label">Halaman dilihat</span><b><?= $nf($st['views']) ?></b><span class="ap-kpi-sub"><?= $st['visitors'] ? number_format($st['views'] / $st['visitors'], 1, ',', '.') : '0' ?> halaman per pengunjung</span></div>
                <a class="ap-kpi is-link" href="<?= e($self) ?>?pesan=test-drive"><span class="ap-kpi-label">Permintaan test drive</span><b><?= $nf($mr['td']) ?></b><span class="ap-kpi-sub"><?= mb_strtolower($rangeName[$range]) ?> <?= icon('arrow-right', 13) ?></span></a>
                <a class="ap-kpi is-link" href="<?= e($self) ?>?pesan=baru"><span class="ap-kpi-label">Pesan belum dibaca</span><b><?= $nf($mcount['baru']) ?></b><span class="ap-kpi-sub"><?= $nf($mr['kt']) ?> pesan Hubungi Kami <?= mb_strtolower($rangeName[$range]) ?></span></a>
            </div>

            <section class="na-card ap-chart-card">
                <div class="ap-card-head">
                    <div>
                        <h2><?= $range === 'hari' ? 'Pengunjung per jam, hari ini' : 'Pengunjung per hari, ' . mb_strtolower($rangeName[$range]) . ' terakhir' ?></h2>
                        <p>Arahkan kursor ke grafik untuk melihat angka tiap <?= $range === 'hari' ? 'jam' : 'hari' ?>.</p>
                    </div>
                    <button type="button" class="btn btn-sm btn-ghost" data-ap-table-toggle aria-expanded="false"><?= icon('table', 15) ?> <span>Lihat tabel</span></button>
                </div>
                <div class="ap-chart" data-ap-chart data-chart="<?= e(json_encode($chart)) ?>">
                    <?php if (!$st['visitors']): ?><p class="ap-chart-empty">Belum ada kunjungan tercatat di rentang ini. Data mulai terkumpul sejak fitur ini aktif.</p><?php endif; ?>
                </div>
                <div class="ap-table-wrap" data-ap-table hidden>
                    <table class="ap-table">
                        <thead><tr><th><?= $range === 'hari' ? 'Jam' : 'Tanggal' ?></th><th>Pengunjung</th><th>Halaman dilihat</th></tr></thead>
                        <tbody>
                            <?php foreach (array_reverse($st['series']) as $s): ?>
                                <tr><td><?= $range === 'hari' ? e($s['label']) : tgl_id($s['label'], true) ?></td><td><?= $nf($s['v']) ?></td><td><?= $nf($s['n']) ?></td></tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <div class="ap-grid">
                <section class="na-card">
                    <h2 class="ap-h">Halaman paling banyak dilihat</h2>
                    <?php if (!$st['pages']): ?><p class="muted ap-none">Belum ada data.</p><?php else: ?>
                        <ol class="ap-bars">
                            <?php foreach ($st['pages'] as $p): ?>
                                <li>
                                    <span class="ap-bar-label"><a href="<?= e(rtrim(BASE_URL, '/') . $p['path']) ?>" target="_blank"><?= e($p['title'] ?: $p['path']) ?></a></span>
                                    <span class="ap-bar-val"><?= $nf($p['n']) ?></span>
                                    <span class="ap-bar"><i style="width:<?= round($p['n'] / $maxPage * 100, 1) ?>%"></i></span>
                                </li>
                            <?php endforeach; ?>
                        </ol>
                    <?php endif; ?>
                </section>

                <section class="na-card">
                    <h2 class="ap-h">Asal pengunjung</h2>
                    <?php if (!$st['sources']): ?><p class="muted ap-none">Belum ada data.</p><?php else: ?>
                        <ol class="ap-bars">
                            <?php foreach ($st['sources'] as $s): ?>
                                <li>
                                    <span class="ap-bar-label"><?= e($s['source']) ?></span>
                                    <span class="ap-bar-val"><?= $nf($s['n']) ?> orang</span>
                                    <span class="ap-bar"><i style="width:<?= round($s['n'] / $maxSrc * 100, 1) ?>%"></i></span>
                                </li>
                            <?php endforeach; ?>
                        </ol>
                        <?php $hp = (int) ($st['devices']['hp'] ?? 0); $pc = (int) ($st['devices']['komputer'] ?? 0); ?>
                        <h3 class="ap-h ap-h-sm">Perangkat</h3>
                        <div class="ap-seg" role="img" aria-label="HP <?= round($hp / $devTotal * 100) ?>%, Komputer <?= round($pc / $devTotal * 100) ?>%">
                            <?php if ($hp): ?><i class="is-1" style="flex:<?= $hp ?>" title="HP: <?= $hp ?> orang"></i><?php endif; ?>
                            <?php if ($pc): ?><i class="is-2" style="flex:<?= $pc ?>" title="Komputer: <?= $pc ?> orang"></i><?php endif; ?>
                        </div>
                        <p class="ap-legend"><span><i class="is-1"></i> HP <b><?= round($hp / $devTotal * 100) ?>%</b></span><span><i class="is-2"></i> Komputer <b><?= round($pc / $devTotal * 100) ?>%</b></span></p>
                    <?php endif; ?>
                </section>
            </div>

            <section class="na-card ap-latest">
                <div class="ap-card-head">
                    <h2 class="ap-h">Pesan terbaru</h2>
                    <a href="<?= e($self) ?>?pesan=semua" class="link-arrow">Semua pesan <?= icon('arrow', 15) ?></a>
                </div>
                <?php if (!$latest): ?><p class="muted ap-none">Belum ada pesan masuk.</p><?php else: ?>
                    <ul class="ap-mini">
                        <?php foreach ($latest as $m): ?>
                            <li class="<?= $m['is_read'] ? '' : 'is-new' ?>">
                                <span class="ap-msg-ico is-<?= e($m['type']) ?>"><?= icon($m['type'] === 'test-drive' ? 'steering-wheel' : 'message-circle', 16) ?></span>
                                <span class="ap-mini-body"><b><?= e($m['name']) ?></b><small><?= e($m['type'] === 'test-drive' ? 'Test drive ' . ($m['data']['Model'] ?? '') : ($m['data']['Topik'] ?? 'Hubungi Kami')) ?></small></span>
                                <time><?= e(time_ago((int) $m['created'])) ?></time>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </section>
        <?php endif; ?>
    </div>
</section>
