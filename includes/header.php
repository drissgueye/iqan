<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/database.php';

$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="IQAN Academy - Jardin d'enfants et maternelle au Sénégal. Éducation de qualité pour vos enfants de 0 à 6 ans.">
    <title><?= isset($pageTitle) ? sanitize($pageTitle) . ' | ' : '' ?><?= SITE_NAME ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
</head>
<body>
    <!-- Top Bar -->
    <div class="top-bar">
        <div class="container">
            <div class="top-bar-left">
                <span><i class="fas fa-phone"></i> <?= SITE_PHONE ?></span>
                <span><i class="fas fa-envelope"></i> <?= SITE_EMAIL ?></span>
            </div>
            <div class="top-bar-right">
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-whatsapp"></i></a>
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="navbar" id="navbar">
        <div class="container">
            <a href="<?= SITE_URL ?>" class="logo">
                <div class="logo-icon">
                    <i class="fas fa-seedling"></i>
                </div>
                <div class="logo-text">
                    <span class="logo-name">IQAN</span>
                    <span class="logo-sub">Academy</span>
                </div>
            </a>
            <button class="nav-toggle" id="navToggle" aria-label="Menu">
                <span></span><span></span><span></span>
            </button>
            <ul class="nav-menu" id="navMenu">
                <li><a href="<?= SITE_URL ?>" class="<?= $currentPage === 'index' ? 'active' : '' ?>">Accueil</a></li>
                <li><a href="<?= SITE_URL ?>/about.php" class="<?= $currentPage === 'about' ? 'active' : '' ?>">À propos</a></li>
                <li><a href="<?= SITE_URL ?>/programs.php" class="<?= $currentPage === 'programs' ? 'active' : '' ?>">Programmes</a></li>
                <li><a href="<?= SITE_URL ?>/gallery.php" class="<?= $currentPage === 'gallery' ? 'active' : '' ?>">Galerie</a></li>
                <li><a href="<?= SITE_URL ?>/news.php" class="<?= $currentPage === 'news' ? 'active' : '' ?>">Actualités</a></li>
                <li><a href="<?= SITE_URL ?>/contact.php" class="<?= $currentPage === 'contact' ? 'active' : '' ?>">Contact</a></li>
                <li><a href="<?= SITE_URL ?>/admissions.php" class="btn-nav">Inscription</a></li>
            </ul>
        </div>
    </nav>

    <?php $flash = getFlashMessage(); if ($flash): ?>
    <div class="flash-message flash-<?= $flash['type'] ?>">
        <div class="container">
            <span><?= sanitize($flash['message']) ?></span>
            <button class="flash-close">&times;</button>
        </div>
    </div>
    <?php endif; ?>
