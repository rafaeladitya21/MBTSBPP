<?php
/**
 * Data untuk /app: pesan masuk (form Hubungi Kami & Test Drive) dan statistik kunjungan.
 * Disimpan di data/app.sqlite (folder data/ tidak bisa dibuka dari browser, lihat .htaccess).
 *
 * Privasi: alamat IP TIDAK disimpan. Pengunjung dikenali dengan kode acak (hash IP + browser + kunci rahasia),
 * hanya untuk menghitung "berapa orang", bukan siapa.
 */

function app_db(): ?PDO
{
    static $db = false;
    if ($db !== false) return $db;
    try {
        $db = new PDO('sqlite:' . ROOT . '/data/app.sqlite', null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
        $db->exec('PRAGMA journal_mode = WAL; PRAGMA busy_timeout = 3000;');
        $db->exec('CREATE TABLE IF NOT EXISTS visits (
                id INTEGER PRIMARY KEY, ts INTEGER NOT NULL, day TEXT NOT NULL, hour INTEGER NOT NULL,
                vid TEXT NOT NULL, path TEXT NOT NULL, title TEXT, source TEXT, device TEXT)');
        $db->exec('CREATE INDEX IF NOT EXISTS visits_day ON visits(day)');
        $db->exec('CREATE TABLE IF NOT EXISTS messages (
                id INTEGER PRIMARY KEY, type TEXT NOT NULL, created INTEGER NOT NULL,
                name TEXT, phone TEXT, email TEXT, data TEXT, is_read INTEGER NOT NULL DEFAULT 0)');
        $db->exec('CREATE TABLE IF NOT EXISTS meta (k TEXT PRIMARY KEY, v TEXT)');
    } catch (Throwable $e) {
        $db = null;   // database tidak bisa dibuka: website tetap jalan, hanya statistik/pesan yang tidak tersimpan
    }
    return $db;
}

function app_secret(): string
{
    $db = app_db();
    $s = $db?->query("SELECT v FROM meta WHERE k = 'secret'")->fetchColumn();
    if (!$s && $db) {
        $s = bin2hex(random_bytes(16));
        $db->prepare("INSERT OR IGNORE INTO meta (k, v) VALUES ('secret', ?)")->execute([$s]);
    }
    return (string) $s;
}

/* ================= Kunjungan ================= */

/** Catat satu tayangan halaman publik. Bot, pratinjau link, dan admin yang sedang login tidak dihitung. */
function track_visit(string $path, string $title): void
{
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET' || isset($_COOKIE['mbt_admin'])) return;
    $ua = (string) ($_SERVER['HTTP_USER_AGENT'] ?? '');
    if ($ua === '' || preg_match('/bot|crawl|spider|slurp|curl|wget|python|java\/|httpclient|headless|lighthouse|preview|facebookexternalhit|whatsapp|telegram|discord|skype|monitor|scan/i', $ua)) return;
    $db = app_db();
    if (!$db) return;
    try {
        $ip = (string) ($_SERVER['REMOTE_ADDR'] ?? '');
        $vid = substr(hash('sha256', $ip . '|' . $ua . '|' . app_secret()), 0, 20);
        $t = time();
        $db->prepare('INSERT INTO visits (ts, day, hour, vid, path, title, source, device) VALUES (?, ?, ?, ?, ?, ?, ?, ?)')
           ->execute([$t, date('Y-m-d', $t), (int) date('G', $t), $vid, mb_substr($path, 0, 200), mb_substr($title, 0, 160),
                      visit_source((string) ($_SERVER['HTTP_REFERER'] ?? '')),
                      preg_match('/mobi|android|iphone|ipad/i', $ua) ? 'hp' : 'komputer']);
    } catch (Throwable $e) { /* jangan pernah mengganggu pengunjung */ }
}

/** Asal kunjungan dari alamat sebelumnya (referrer). */
function visit_source(string $ref): string
{
    $host = strtolower((string) parse_url($ref, PHP_URL_HOST));
    if ($host === '' || $host === strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''))) return 'Langsung';
    foreach (['google' => 'Google', 'instagram' => 'Instagram', 'facebook' => 'Facebook', 'fb.' => 'Facebook', 'tiktok' => 'TikTok',
              'whatsapp' => 'WhatsApp', 'wa.me' => 'WhatsApp', 'youtube' => 'YouTube', 'youtu.be' => 'YouTube', 'bing' => 'Bing',
              't.co' => 'X / Twitter', 'twitter' => 'X / Twitter', 'x.com' => 'X / Twitter', 'mitsubishi' => 'Situs Mitsubishi'] as $k => $v) {
        if (str_contains($host, $k)) return $v;
    }
    return preg_replace('/^www\./', '', $host);
}

/**
 * Statistik untuk rentang: 'hari' (hari ini per jam), '7', '30', '90' (per hari).
 * Mengembalikan seri grafik, ringkasan, pembanding periode sebelumnya, halaman & sumber teratas, perangkat.
 */
function visit_stats(string $range): array
{
    $db = app_db();
    $today = date('Y-m-d');
    $days = ['hari' => 1, '7' => 7, '30' => 30, '90' => 90][$range] ?? 7;
    $from = date('Y-m-d', strtotime("-" . ($days - 1) . " days"));
    $prevFrom = date('Y-m-d', strtotime("-" . (2 * $days - 1) . " days"));
    $prevTo = date('Y-m-d', strtotime("-$days days"));
    $empty = ['series' => [], 'visitors' => 0, 'views' => 0, 'prevVisitors' => 0, 'pages' => [], 'sources' => [], 'devices' => [], 'from' => $from, 'to' => $today];
    if (!$db) return $empty;

    $one = function (string $sql, array $p) use ($db) { $s = $db->prepare($sql); $s->execute($p); return $s; };
    $series = [];
    if ($range === 'hari') {
        $rows = $one('SELECT hour k, COUNT(DISTINCT vid) v, COUNT(*) n FROM visits WHERE day = ? GROUP BY hour', [$today])->fetchAll(PDO::FETCH_UNIQUE);
        for ($h = 0; $h <= (int) date('G'); $h++) $series[] = ['label' => sprintf('%02d.00', $h), 'v' => (int) ($rows[$h]['v'] ?? 0), 'n' => (int) ($rows[$h]['n'] ?? 0)];
    } else {
        $rows = $one('SELECT day k, COUNT(DISTINCT vid) v, COUNT(*) n FROM visits WHERE day BETWEEN ? AND ? GROUP BY day', [$from, $today])->fetchAll(PDO::FETCH_UNIQUE);
        for ($t = strtotime($from); ($d = date('Y-m-d', $t)) <= $today; $t = strtotime('+1 day', $t)) {
            $series[] = ['label' => $d, 'v' => (int) ($rows[$d]['v'] ?? 0), 'n' => (int) ($rows[$d]['n'] ?? 0)];
        }
    }
    $tot = $one('SELECT COUNT(DISTINCT vid) v, COUNT(*) n FROM visits WHERE day BETWEEN ? AND ?', [$from, $today])->fetch();
    $prev = (int) $one('SELECT COUNT(DISTINCT vid) FROM visits WHERE day BETWEEN ? AND ?', [$prevFrom, $prevTo])->fetchColumn();
    $pages = $one('SELECT path, MAX(title) title, COUNT(*) n FROM visits WHERE day BETWEEN ? AND ? GROUP BY path ORDER BY n DESC LIMIT 8', [$from, $today])->fetchAll();
    $sources = $one('SELECT source, COUNT(DISTINCT vid) n FROM visits WHERE day BETWEEN ? AND ? GROUP BY source ORDER BY n DESC LIMIT 6', [$from, $today])->fetchAll();
    $devices = $one('SELECT device, COUNT(DISTINCT vid) n FROM visits WHERE day BETWEEN ? AND ? GROUP BY device', [$from, $today])->fetchAll(PDO::FETCH_KEY_PAIR);
    return ['series' => $series, 'visitors' => (int) $tot['v'], 'views' => (int) $tot['n'], 'prevVisitors' => $prev,
            'pages' => $pages, 'sources' => $sources, 'devices' => $devices, 'from' => $from, 'to' => $today] + $empty;
}

/* ================= Pesan masuk ================= */

/** Simpan kiriman form publik. $data = field tambahan (model, tanggal, topik, pesan, ...). */
function save_message(string $type, string $name, string $phone, string $email, array $data): bool
{
    $db = app_db();
    if (!$db) return false;
    $cut = fn($s, $n) => mb_substr(trim((string) $s), 0, $n);
    $data = array_map(fn($v) => $cut($v, 2000), array_filter($data, fn($v) => trim((string) $v) !== ''));
    try {
        $db->prepare('INSERT INTO messages (type, created, name, phone, email, data) VALUES (?, ?, ?, ?, ?, ?)')
           ->execute([$type, time(), $cut($name, 100), $cut($phone, 30), $cut($email, 120), json_encode($data, JSON_UNESCAPED_UNICODE)]);
        return true;
    } catch (Throwable $e) { return false; }
}

/** Spam sederhana: kolom jebakan terisi atau form dikirim terlalu cepat (< 3 detik). */
function form_is_spam(): bool
{
    if (trim((string) ($_POST['website'] ?? '')) !== '') return true;
    $t = (int) ($_POST['_t'] ?? 0);
    return $t > 0 && time() - $t < 3;
}

function messages_list(string $filter = 'semua'): array
{
    $db = app_db();
    if (!$db) return [];
    $where = ['test-drive' => "WHERE type = 'test-drive'", 'kontak' => "WHERE type = 'kontak'", 'baru' => 'WHERE is_read = 0'][$filter] ?? '';
    $rows = $db->query("SELECT * FROM messages $where ORDER BY created DESC LIMIT 300")->fetchAll();
    foreach ($rows as &$r) $r['data'] = json_decode((string) $r['data'], true) ?: [];
    return $rows;
}

function messages_count(): array
{
    $db = app_db();
    if (!$db) return ['semua' => 0, 'baru' => 0, 'test-drive' => 0, 'kontak' => 0, 'td7' => 0];
    return $db->query("SELECT COUNT(*) semua, COALESCE(SUM(is_read = 0), 0) baru, COALESCE(SUM(type = 'test-drive'), 0) \"test-drive\",
                       COALESCE(SUM(type = 'kontak'), 0) kontak, COALESCE(SUM(type = 'test-drive' AND created >= " . strtotime('-6 days 00:00') . "), 0) td7 FROM messages")->fetch();
}

/** "0812-3456-789" -> "628123456789" untuk wa.me */
function wa_number(string $phone): string
{
    $d = preg_replace('/\D/', '', $phone);
    if (str_starts_with($d, '0')) $d = '62' . substr($d, 1);
    elseif (str_starts_with($d, '8')) $d = '62' . $d;
    return $d;
}

/** "3 menit lalu", "kemarin 14.20", "5 Des 14.20" */
function time_ago(int $ts): string
{
    $s = time() - $ts;
    if ($s < 60) return 'baru saja';
    if ($s < 3600) return floor($s / 60) . ' menit lalu';
    if (date('Y-m-d', $ts) === date('Y-m-d')) return 'hari ini ' . date('H.i', $ts);
    if (date('Y-m-d', $ts) === date('Y-m-d', strtotime('-1 day'))) return 'kemarin ' . date('H.i', $ts);
    return tgl_id(date('Y-m-d', $ts), true) . ' ' . date('H.i', $ts);
}
