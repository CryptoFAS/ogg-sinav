<?php
declare(strict_types=1);

$baseParams = ['page' => $page];
$switchToTr = http_build_query(array_merge($baseParams, ['lang' => 'tr']));
$switchToEn = http_build_query(array_merge($baseParams, ['lang' => 'en']));
?>
<header class="site-header">
    <div class="container nav-wrap">
        <a class="brand" href="/index.php?page=home">
            <span class="brand-mark">EKOLSTONE</span>
            <span class="brand-sub"><?= htmlspecialchars($t['brand_tagline'], ENT_QUOTES, 'UTF-8'); ?></span>
        </a>
        <button class="menu-toggle" aria-label="menu" aria-expanded="false">☰</button>
        <nav class="site-nav">
            <a href="/index.php?page=home" class="<?= $page === 'home' ? 'active' : ''; ?>"><?= htmlspecialchars($t['nav_home'], ENT_QUOTES, 'UTF-8'); ?></a>
            <a href="/index.php?page=about" class="<?= $page === 'about' ? 'active' : ''; ?>"><?= htmlspecialchars($t['nav_about'], ENT_QUOTES, 'UTF-8'); ?></a>
            <a href="/index.php?page=services" class="<?= $page === 'services' ? 'active' : ''; ?>"><?= htmlspecialchars($t['nav_services'], ENT_QUOTES, 'UTF-8'); ?></a>
            <a href="/index.php?page=gallery" class="<?= $page === 'gallery' ? 'active' : ''; ?>"><?= htmlspecialchars($t['nav_gallery'], ENT_QUOTES, 'UTF-8'); ?></a>
            <a href="/index.php?page=contact" class="<?= $page === 'contact' ? 'active' : ''; ?>"><?= htmlspecialchars($t['nav_contact'], ENT_QUOTES, 'UTF-8'); ?></a>
        </nav>
        <div class="lang-switch">
            <a href="/index.php?<?= $switchToTr; ?>" class="<?= $lang === 'tr' ? 'active' : ''; ?>">TR</a>
            <a href="/index.php?<?= $switchToEn; ?>" class="<?= $lang === 'en' ? 'active' : ''; ?>">EN</a>
        </div>
    </div>
</header>