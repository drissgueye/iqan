<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../../config/database.php';
requireLogin();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? sanitize($pageTitle) . ' | ' : '' ?>Admin - <?= SITE_NAME ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/admin.css">
</head>
<body>
    <div class="admin-layout">
        <aside class="sidebar">
            <div class="sidebar-logo">
                <i class="fas fa-seedling"></i>
                <span>IQAN Admin</span>
            </div>
            <nav class="sidebar-nav">
                <a href="dashboard.php" class="<?= basename($_SERVER['PHP_SELF']) === 'dashboard.php' ? 'active' : '' ?>">
                    <i class="fas fa-tachometer-alt"></i> Tableau de bord
                </a>
                <a href="news.php" class="<?= basename($_SERVER['PHP_SELF']) === 'news.php' ? 'active' : '' ?>">
                    <i class="fas fa-newspaper"></i> Actualités
                </a>
                <a href="gallery.php" class="<?= basename($_SERVER['PHP_SELF']) === 'gallery.php' ? 'active' : '' ?>">
                    <i class="fas fa-images"></i> Galerie
                </a>
                <a href="messages.php" class="<?= basename($_SERVER['PHP_SELF']) === 'messages.php' ? 'active' : '' ?>">
                    <i class="fas fa-envelope"></i> Messages
                </a>
                <a href="admissions.php" class="<?= basename($_SERVER['PHP_SELF']) === 'admissions.php' ? 'active' : '' ?>">
                    <i class="fas fa-user-plus"></i> Inscriptions
                </a>
                
                <a href="<?= SITE_URL ?>/admin/sliders.php">
                    <i class="fas fa-images"></i>
                    <span>Slider</span>
                </a>
                <a href="<?= SITE_URL ?>/admin/logo.php">
                <i class="fas fa-image"></i>
                Logo du site
                </a>

            </nav>
            <div class="sidebar-footer">
                <a href="<?= SITE_URL ?>" target="_blank"><i class="fas fa-external-link-alt"></i> Voir le site</a>
                <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
            </div>
        </aside>
        <main class="admin-main">
