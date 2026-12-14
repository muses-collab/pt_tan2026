<?php
// Konfigurasi database PT TAN. Sesuaikan dengan XAMPP/hosting Anda.
define('DB_HOST', 'localhost');
define('DB_NAME', 'pt_tan_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('BASE_URL', '/pt_tan_website'); // lokal XAMPP; hosting domain root gunakan ''
if (session_status() === PHP_SESSION_NONE) { session_start(); }
try {
  $pdo = new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4', DB_USER, DB_PASS, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false
  ]);
} catch (PDOException $e) {
  http_response_code(500);
  exit('Koneksi database gagal. Periksa konfigurasi pada config.php dan pastikan database sudah diimpor.');
}
function e($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function go($path){ header('Location: '.BASE_URL.$path); exit; }
function csrf_token(){ if(empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function csrf_check(){ if($_SERVER['REQUEST_METHOD']==='POST' && !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) { http_response_code(419); exit('Sesi formulir tidak valid. Muat ulang halaman dan coba lagi.'); } }
function setting($key,$default=''){ global $pdo; static $cache=[]; if(array_key_exists($key,$cache)) return $cache[$key]; try{$s=$pdo->prepare('SELECT setting_value FROM settings WHERE setting_key=?');$s->execute([$key]);$v=$s->fetchColumn();$cache[$key]=$v===false?$default:$v;return $cache[$key];}catch(Throwable $t){return $default;} }
function admin_only(){ if(empty($_SESSION['admin_id'])) go('/admin/login.php'); }
