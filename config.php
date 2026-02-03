<?php
session_start();

$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_si_klinik";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// FUNGSI INI YANG KURANG TADI:
function cekLogin($role_yang_dibutuhkan) {
    // Jika tidak ada session user, lempar ke login
    if (!isset($_SESSION['user'])) {
        header("Location: index.php");
        exit();
    }
    
    // Jika role user tidak sesuai, lempar ke login
    if ($_SESSION['user']['role'] !== $role_yang_dibutuhkan) {
        header("Location: index.php");
        exit();
    }
}
function getEnvKey($key) {
    $path = __DIR__ . '/.env';
    if (!file_exists($path)) return null;
    $lines = file($path);
    foreach ($lines as $line) {
        list($name, $value) = explode('=', $line);
        if (trim($name) == $key) return trim($value);
    }
    return null;
}
?>