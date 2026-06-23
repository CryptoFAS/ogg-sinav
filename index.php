<?php
declare(strict_types=1);

session_start();

$supportedLanguages = ['tr', 'en'];
$lang = $_SESSION['lang'] ?? 'tr';

if (isset($_GET['lang']) && in_array($_GET['lang'], $supportedLanguages, true)) {
    $lang = $_GET['lang'];
    $_SESSION['lang'] = $lang;
}

if (!in_array($lang, $supportedLanguages, true)) {
    $lang = 'tr';
}

$langFile = __DIR__ . '/lang/' . $lang . '.php';
if (!file_exists($langFile)) {
    $langFile = __DIR__ . '/lang/tr.php';
}
$t = require $langFile;

$allowedPages = ['home', 'about', 'services', 'gallery', 'contact'];
$page = $_GET['page'] ?? 'home';
if (!in_array($page, $allowedPages, true)) {
    $page = 'home';
}

$pageTitleMap = [
    'home' => $t['meta_title_home'],
    'about' => $t['meta_title_about'],
    'services' => $t['meta_title_services'],
    'gallery' => $t['meta_title_gallery'],
    'contact' => $t['meta_title_contact'],
];

$currentTitle = $pageTitleMap[$page] ?? $t['meta_title_home'];
$currentDescription = $t['meta_description'];

require __DIR__ . '/includes/header.php';
if ($page === 'home') {
    require __DIR__ . '/pages/home.php';
} else {
    require __DIR__ . '/pages/' . $page . '.php';
}
require __DIR__ . '/includes/footer.php';
