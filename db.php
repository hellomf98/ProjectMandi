<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'projectmandi');

$conn = mysqli_connect("localhost", "root", "Niraj@2811", "projectmandi");

if (!$conn) {
    die("<div style='font-family:sans-serif;padding:40px;text-align:center'>
        <h2 style='color:#dc2626'>❌ Database Connection Failed</h2>
        <p>Make sure XAMPP MySQL is running and run <code>setup.php</code> first.</p>
        <p style='color:#64748b'>Error: " . mysqli_connect_error() . "</p>
        <a href='setup.php' style='background:#2563eb;color:#fff;padding:10px 24px;border-radius:8px;text-decoration:none'>Run Setup →</a>
    </div>");
}

mysqli_set_charset($conn, 'utf8mb4');

// Session helper
if (session_status() === PHP_SESSION_NONE) session_start();

function isLoggedIn() { return isset($_SESSION['user_id']); }
function isSeller()   { return isset($_SESSION['role']) && $_SESSION['role'] === 'seller'; }
function isBuyer()    { return isset($_SESSION['role']) && $_SESSION['role'] === 'buyer'; }
function currentUser(){ return $_SESSION ?? []; }

function redirect($url) { header("Location: $url"); exit; }

function sanitize($conn, $val) {
    return mysqli_real_escape_string($conn, trim($val));
}

function flashSet($key, $msg, $type='success') {
    $_SESSION['flash'][$key] = ['msg'=>$msg,'type'=>$type];
}
function flashGet($key) {
    $f = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $f;
}
function showFlash($key) {
    $f = flashGet($key);
    if (!$f) return '';
    $colors = ['success'=>'#d1fae5;color:#065f46;border:1px solid #6ee7b7',
               'error'  =>'#fee2e2;color:#991b1b;border:1px solid #fca5a5',
               'info'   =>'#dbeafe;color:#1e40af;border:1px solid #93c5fd'];
    $style = $colors[$f['type']] ?? $colors['info'];
    return "<div style='background:{$style};padding:12px 16px;border-radius:10px;margin-bottom:16px;font-size:.9rem'>{$f['msg']}</div>";
}
?>
