<?php

$merchant = "zibal";

$db = new PDO('sqlite:' . __DIR__ . '/database.sqlite');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->exec('CREATE TABLE IF NOT EXISTS products (id INTEGER PRIMARY KEY AUTOINCREMENT, title TEXT, price TEXT, content TEXT)');
$db->exec('CREATE TABLE IF NOT EXISTS payments (id INTEGER PRIMARY KEY AUTOINCREMENT, payment_info TEXT, amount INTEGER, product INTEGER, status INTEGER DEFAULT 0)');

function zibal($path, $data) {

    $ch = curl_init("https://gateway.zibal.ir" . $path);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
        CURLOPT_POSTFIELDS => json_encode($data),
    ]);
    return json_decode((string) curl_exec($ch), true) ?: [];
}

function e($s) {
    return htmlspecialchars((string) $s);
}

// ---------- helpers نمایش ----------

function money($n) {
    return number_format((int) $n);
}

// $base: مسیر نسبی تا پوشه اصلی ('' برای صفحات اصلی، '../' برای admin)
function page_head($title, $base = '', $admin = false, $active = '') {
    $nav = $admin
        ? '<a href="products.php"' . ($active == 'products' ? ' class="active"' : '') . '>محصولات</a>'
        . '<a href="payments.php"' . ($active == 'payments' ? ' class="active"' : '') . '>پرداخت‌ها</a>'
        . '<a href="' . $base . 'index.php">مشاهده فروشگاه</a>'
        : '';
    echo '<!doctype html><html lang="fa" dir="rtl"><head><meta charset="utf-8">'
        . '<meta name="viewport" content="width=device-width, initial-scale=1">'
        . '<title>' . e($title) . '</title>'
        . '<link rel="stylesheet" href="' . $base . 'style.css"></head><body>'
        . '<header class="topbar"><div class="inner">'
        . '<a class="brand" href="' . $base . 'index.php">🛍️ فروشگاه</a>'
        . '<nav class="nav">' . $nav . '</nav></div></header>';
}

function page_foot() {
    echo '</body></html>';
}

// نمایش پیام خطا داخل کارت و توقف اجرا
function fail($msg, $base = '') {
    page_head('خطا', $base);
    echo '<main class="container narrow"><div class="card result fail">'
        . '<div class="icon">!</div><h2>' . e($msg) . '</h2>'
        . '<p><a class="btn btn-ghost" href="' . $base . 'index.php">بازگشت به فروشگاه</a></p>'
        . '</div></main>';
    page_foot();
    exit;
}
