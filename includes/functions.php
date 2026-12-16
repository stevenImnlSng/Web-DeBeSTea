<?php
// ====== Helper umum ======
function e($s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
}
function url(string $path = ''): string
{
    return BASE_URL . '/' . ltrim($path, '/');
}
function asset(?string $path, string $fallback = ''): string
{
    if (!$path)
        return $fallback;
    $full = ROOT_PATH . '/' . ltrim($path, '/');
    $v = is_file($full) ? '?v=' . filemtime($full) : '';
    return url($path) . $v;
}
function rupiah($n): string
{
    return 'Rp' . number_format((float) $n, 0, ',', '.');
}
function redirect(string $path): void
{
    header('Location: ' . url($path));
    exit;
}

function flash(string $type, string $msg): void
{
    $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
}
function show_flash(): string
{
    if (empty($_SESSION['flash']))
        return '';
    $f = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return '<div class="alert alert-' . e($f['type']) . '">' . e($f['msg']) . '</div>';
}

// ====== CSRF ======
function csrf_token(): string
{
    if (empty($_SESSION['csrf']))
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}
function csrf_check(): void
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(419);
        die('Token keamanan tidak valid. Muat ulang halaman lalu coba lagi.');
    }
}

// ====== Auth & peran ======
function user(): ?array
{
    return $_SESSION['user'] ?? null;
}
function is_role(string ...$roles): bool
{
    return user() && in_array(user()['peran'], $roles, true);
}
function require_login(): void
{
    if (!user()) {
        flash('error', 'Silakan login terlebih dahulu.');
        redirect('login.php');
    }
}
function require_role(string ...$roles): void
{
    require_login();
    if (!is_role(...$roles)) {
        http_response_code(403);
        die('Anda tidak memiliki akses ke halaman ini.');
    }
}

function home_for_role(string $peran): string
{
    return in_array($peran, ['admin', 'staf', 'pemilik'], true)
        ? 'admin/index.php'
        : 'index.html';
}


// ====== Data profil mitra ======
function mitra(): array
{
    static $m = null;
    if ($m === null)
        $m = db()->query('SELECT * FROM profil_mitra ORDER BY id_mitra LIMIT 1')->fetch() ?: [];
    return $m;
}

function wa_link(array $produk): string
{
    if (!empty($produk['link_pesan']))
        return $produk['link_pesan'];
    $nomor = preg_replace('/\D/', '', mitra()['nomor_kontak'] ?? '');
    $pesan = 'Halo DeBSTea, saya ingin memesan ' . $produk['nama_produk'] . ' (' . rupiah($produk['harga']) . ').';
    return 'https://wa.me/' . $nomor . '?text=' . rawurlencode($pesan);
}

// ====== Rekening bank untuk pembayaran transfer ======
// CONTOH — ganti dengan nomor rekening & nama pemilik yang asli sebelum web dipakai.
function rekening_bank(): array
{
    return [
        ['bank' => 'BRI', 'nomor' => '0123-01-000456-50-7', 'atas_nama' => 'DeBSTea'],
        ['bank' => 'BCA', 'nomor' => '123 456 7890', 'atas_nama' => 'DeBSTea'],
        ['bank' => 'BNI', 'nomor' => '0987 654 321', 'atas_nama' => 'DeBSTea'],
    ];
}

// ====== Nomor WhatsApp ======
// Ubah nomor seperti "0812-7001-1122" / "+62 812..." / "812..." menjadi format wa.me "62812...". Null jika tidak valid.
function normalisasi_wa(?string $nomor): ?string
{
    $d = preg_replace('/\D/', '', (string) $nomor);
    if ($d === '')
        return null;
    if (str_starts_with($d, '0'))
        $d = '62' . substr($d, 1);
    elseif (str_starts_with($d, '8'))
        $d = '62' . $d;
    return preg_match('/^62\d{8,13}$/', $d) ? $d : null;
}

// Tautan WhatsApp untuk stokis: pakai kolom nomor_wa, atau cari "WA: ..." di keterangan jika kolom kosong.
function stokis_wa_link(array $s): ?string
{
    $nomor = normalisasi_wa($s['nomor_wa'] ?? null);
    if (!$nomor && preg_match('/(?:WA|WhatsApp|HP|Telp)\s*[:.]?\s*(\+?[\d\s\-]{9,20})/i', $s['keterangan'] ?? '', $m)) {
        $nomor = normalisasi_wa($m[1]);
    }
    if ($nomor) {
        $pesan = 'Halo ' . $s['nama'] . ', saya ingin bertanya tentang produk DeBSTea.';
        return 'https://wa.me/' . $nomor . '?text=' . rawurlencode($pesan);
    }
    // Stokis belum punya nomor sendiri: arahkan ke WhatsApp DeBSTea dengan menyebut nama stokis
    $nomorUsaha = normalisasi_wa(mitra()['nomor_kontak'] ?? null);
    if (!$nomorUsaha)
        return null;
    $lokasi = trim(strtok((string) ($s['keterangan'] ?? ''), "\n"));
    $pesan = 'Halo ' . (mitra()['nama_usaha'] ?? 'DeBSTea') . ', saya ingin memesan melalui stokis '
        . $s['nama'] . ($lokasi !== '' ? ' (' . $lokasi . ')' : '') . '.';
    return 'https://wa.me/' . $nomorUsaha . '?text=' . rawurlencode($pesan);
}

// ====== Validasi & simpan unggahan gambar (SDD 4.3.2) ======
// Mengembalikan path relatif berkas, null jika tidak ada berkas, atau melempar Exception berisi alasan.
function upload_image(string $field, string $folder = 'uploads'): ?string
{
    if (empty($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE)
        return null;
    $f = $_FILES[$field];
    if ($f['error'] !== UPLOAD_ERR_OK)
        throw new Exception('Gagal mengunggah berkas.');

    $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp'];
    if (!isset($allowed[$ext]))
        throw new Exception('Format gambar harus JPG, PNG, atau WEBP.');

    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
    if ($mime !== $allowed[$ext])
        throw new Exception('Isi berkas tidak sesuai dengan ekstensinya.');

    if ($f['size'] > 2 * 1024 * 1024)
        throw new Exception('Ukuran gambar maksimal 2 MB.');

    $dim = @getimagesize($f['tmp_name']);
    if (!$dim || $dim[0] < 50 || $dim[1] < 50 || $dim[0] > 6000 || $dim[1] > 6000)
        throw new Exception('Dimensi gambar tidak valid (50–6000 piksel).');

    $dir = ROOT_PATH . '/' . $folder;
    if (!is_dir($dir))
        mkdir($dir, 0775, true);
    $name = bin2hex(random_bytes(16)) . '.' . ($ext === 'jpeg' ? 'jpg' : $ext);
    if (!move_uploaded_file($f['tmp_name'], $dir . '/' . $name))
        throw new Exception('Gagal menyimpan berkas.');
    return $folder . '/' . $name;
}

function status_label(string $s): string
{
    return [
        'menunggu_pembayaran' => 'Menunggu Pembayaran',
        'dikemas' => 'Dikemas',
        'dikirim' => 'Dikirim',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ][$s] ?? $s;
}

function sapaan(): string
{
    $h = (int) date('H');
    return $h < 11 ? 'Morning' : ($h < 15 ? 'Afternoon' : ($h < 19 ? 'Evening' : 'Night'));
}
