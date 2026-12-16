<?php
// ====== Konfigurasi database (sesuaikan dengan XAMPP) ======
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_NAME', 'debstea');
define('DB_USER', 'root');
define('DB_PASS', '');

// URL dasar proyek otomatis mengikuti folder tempat aplikasi diletakkan (XAMPP/Laragon/php -S)
define('ROOT_PATH', dirname(__DIR__));
$docRoot = rtrim(str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: ''), '/');
$rootPath = rtrim(str_replace('\\', '/', realpath(ROOT_PATH) ?: ROOT_PATH), '/');
$autoBase = ($docRoot !== '' && stripos($rootPath, $docRoot) === 0) ? substr($rootPath, strlen($docRoot)) : '/Web-DeBeSTea';
define('BASE_URL', rtrim($autoBase, '/'));

// Aturan login (SDD 4.3)
define('MAKS_PERCOBAAN', 5);
define('MENIT_KUNCI', 15);
define('MENIT_SESI', 30);

date_default_timezone_set('Asia/Jakarta');

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

// Sesi otomatis berakhir setelah 30 menit tidak aktif
if (isset($_SESSION['user'], $_SESSION['last_active']) && time() - $_SESSION['last_active'] > MENIT_SESI * 60) {
    $_SESSION = [];
    session_destroy();
    session_start();
    $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Sesi berakhir, silakan login kembali.'];
}
$_SESSION['last_active'] = time();

function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        try {
            $pdo = new PDO('mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $e) {
            die('<div style="font-family:sans-serif;max-width:640px;margin:40px auto;line-height:1.6">'
                . '<h3>Koneksi database gagal</h3>'
                . '<p>Pastikan <b>MySQL</b> di XAMPP sudah di-<b>Start</b> dan database sudah dibuat.</p>'
                . '<p>Jika MySQL sudah aktif, jalankan <a href="' . htmlspecialchars(BASE_URL . '/setup.php', ENT_QUOTES, 'UTF-8') . '"><b>setup.php</b></a> untuk membuat database &amp; akun awal otomatis.</p>'
                . '<p style="color:#888;font-size:13px">Detail: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '</p></div>');
        }
    }
    return $pdo;
}

require_once __DIR__ . '/functions.php';