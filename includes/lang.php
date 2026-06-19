<?php
if (!isset($_SESSION)) session_start();

if (isset($_GET['lang']) && in_array($_GET['lang'], ['en', 'fa'])) {
    $_SESSION['lang'] = $_GET['lang'];
}
$lang = $_SESSION['lang'] ?? 'en';
$isRTL = ($lang === 'fa');
$dir = $isRTL ? 'rtl' : 'ltr';

function t($row, $key) {
    global $lang;
    $col = $key . '_' . $lang;
    return $row[$col] ?? $row[$key . '_en'] ?? '';
}

function setting($key) {
    global $pdo, $lang;
    static $cache = [];
    if (!isset($cache[$key])) {
        $stmt = $pdo->prepare("SELECT value_en, value_fa FROM settings WHERE setting_key = ?");
        $stmt->execute([$key]);
        $cache[$key] = $stmt->fetch();
    }
    $col = 'value_' . $lang;
    return $cache[$key][$col] ?? $cache[$key]['value_en'] ?? '';
}
