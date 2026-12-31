<?php
$pageTitle = $pageTitle ?? 'MyServer';
$activePage = $activePage ?? 'home';
$metaDescription = $metaDescription ?? 'Profil layanan dan informasi kontak MyServer.';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= htmlspecialchars($metaDescription, ENT_QUOTES, 'UTF-8') ?>">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <script>
        (function () {
            try {
                var saved = localStorage.getItem('myserver_theme');
                if (saved === 'dark') {
                    document.documentElement.setAttribute('data-theme', 'dark');
                }
            } catch (e) {}
        })();
    </script>
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>
<body>
    <a href="#main-content" class="skip-link">Lewati ke konten utama</a>

    <header class="site-header">
        <div class="container nav-bar">
            <a href="index.php" class="brand-mark">
                <span class="brand-square" aria-hidden="true"></span>
                <span>MyServer</span>
            </a>

            <div class="nav-controls">
                <nav id="primary-nav" class="nav-panel" aria-label="Navigasi utama">
                    <ul class="nav-list">
                        <li>
                            <a href="index.php"
                               class="nav-link<?= $activePage === 'home' ? ' is-active' : '' ?>"
                               <?= $activePage === 'home' ? 'aria-current="page"' : '' ?>>
                                Beranda
                            </a>
                        </li>
                        <li>
                            <a href="about.php"
                               class="nav-link<?= $activePage === 'about' ? ' is-active' : '' ?>"
                               <?= $activePage === 'about' ? 'aria-current="page"' : '' ?>>
                                Tentang
                            </a>
                        </li>
                        <li>
                            <a href="contact.php"
                               class="nav-link<?= $activePage === 'contact' ? ' is-active' : '' ?>"
                               <?= $activePage === 'contact' ? 'aria-current="page"' : '' ?>>
                                Kontak
                            </a>
                        </li>
                    </ul>
                </nav>

                <button type="button"
                        id="theme-toggle"
                        class="theme-toggle"
                        aria-pressed="false"
                        aria-label="Aktifkan mode gelap">
                    Mode Gelap
                </button>

                <button type="button"
                        id="menu-toggle"
                        class="menu-toggle"
                        aria-expanded="false"
                        aria-controls="primary-nav"
                        aria-label="Buka menu navigasi">
                    Menu
                </button>
            </div>
        </div>
    </header>
