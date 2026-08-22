<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';

$currentPage = basename($_SERVER['PHP_SELF'], '.php');


/*
|--------------------------------------------------------------------------
| LOGO DYNAMIQUE
|--------------------------------------------------------------------------
|
| Le logo est récupéré depuis la table settings.
|
*/

$siteLogo = getSetting(
    'site_logo',
    'assets/images/logo.png'
);

$siteLogo = ltrim($siteLogo, '/');

$logoUrl = SITE_URL . '/' . $siteLogo;


/*
|--------------------------------------------------------------------------
| TAILLE DU LOGO
|--------------------------------------------------------------------------
|
| Les dimensions sont récupérées depuis l'espace administrateur.
|
| site_logo_width
| site_logo_height
|
*/


/*
|--------------------------------------------------------------------------
| LARGEUR
|--------------------------------------------------------------------------
*/

$logoWidth = (int) getSetting(
    'site_logo_width',
    '150'
);


/*
|--------------------------------------------------------------------------
| HAUTEUR
|--------------------------------------------------------------------------
*/

$logoHeight = (int) getSetting(
    'site_logo_height',
    '60'
);


/*
|--------------------------------------------------------------------------
| SÉCURITÉ - LARGEUR
|--------------------------------------------------------------------------
|
| Empêche d'avoir un logo trop petit ou trop grand.
|
*/

if ($logoWidth < 50) {
    $logoWidth = 50;
}

if ($logoWidth > 400) {
    $logoWidth = 400;
}


/*
|--------------------------------------------------------------------------
| SÉCURITÉ - HAUTEUR
|--------------------------------------------------------------------------
*/

if ($logoHeight < 20) {
    $logoHeight = 20;
}

if ($logoHeight > 200) {
    $logoHeight = 200;
}


/*
|--------------------------------------------------------------------------
| DIMENSIONS RESPONSIVE
|--------------------------------------------------------------------------
|
| Sur mobile, on limite automatiquement la taille.
|
*/

$mobileLogoWidth = min($logoWidth, 120);
$mobileLogoHeight = min($logoHeight, 70);

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">


    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >


    <meta
        name="description"
        content="IQAN Academy - Jardin d'enfants et maternelle au Sénégal. Éducation de qualité pour vos enfants de 0 à 6 ans."
    >


    <title>

        <?= isset($pageTitle) ? sanitize($pageTitle) . ' | ' : '' ?>

        <?= SITE_NAME ?>

    </title>


    <!-- =====================================================
         GOOGLE FONTS
         ===================================================== -->

    <link
        rel="preconnect"
        href="https://fonts.googleapis.com"
    >


    <link
        href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&family=Playfair+Display:wght@700&display=swap"
        rel="stylesheet"
    >


    <!-- =====================================================
         FONT AWESOME
         ===================================================== -->

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
    >


    <!-- =====================================================
         CSS
         ===================================================== -->

    <link
        rel="stylesheet"
        href="<?= SITE_URL ?>/assets/css/style.css"
    >


    <!-- =====================================================
         FAVICON DYNAMIQUE
         ===================================================== -->

    <link
        rel="icon"
        type="image/png"
        href="<?= htmlspecialchars($logoUrl, ENT_QUOTES, 'UTF-8') ?>"
    >


    <!-- =====================================================
         STYLE DU LOGO
         ===================================================== -->

    <style>

        /*
        |--------------------------------------------------------------------------
        | LOGO CONTAINER
        |--------------------------------------------------------------------------
        */

        .logo {

            display: flex;

            align-items: center;

            justify-content: center;

            flex-shrink: 0;

        }


        /*
        |--------------------------------------------------------------------------
        | LOGO IMAGE
        |--------------------------------------------------------------------------
        */

        .logo-image {

            width: <?= $logoWidth ?>px;

            height: <?= $logoHeight ?>px;

            max-width: 100%;

            display: block;

            object-fit: contain;

        }


        /*
        |--------------------------------------------------------------------------
        | RESPONSIVE MOBILE
        |--------------------------------------------------------------------------
        */

        @media (max-width: 768px) {

            .logo-image {

                width: <?= $mobileLogoWidth ?>px;

                height: <?= $mobileLogoHeight ?>px;

            }

        }


        /*
        |--------------------------------------------------------------------------
        | PETITS ÉCRANS
        |--------------------------------------------------------------------------
        */

        @media (max-width: 480px) {

            .logo-image {

                width: <?= min($logoWidth, 100) ?>px;

                height: <?= min($logoHeight, 60) ?>px;

            }

        }

    </style>

</head>


<body>


<!-- =====================================================
     TOP BAR
     ===================================================== -->

<div class="top-bar">

    <div class="container">

        <div class="top-bar-left">

            <span>

                <i class="fas fa-phone"></i>

                <?= SITE_PHONE ?>

            </span>


            <span>

                <i class="fas fa-envelope"></i>

                <?= SITE_EMAIL ?>

            </span>

        </div>


        <div class="top-bar-right">

            <a href="#">

                <i class="fab fa-facebook-f"></i>

            </a>


            <a href="#">

                <i class="fab fa-instagram"></i>

            </a>


            <a href="#">

                <i class="fab fa-whatsapp"></i>

            </a>

        </div>

    </div>

</div>


<!-- =====================================================
     NAVIGATION
     ===================================================== -->

<nav
    class="navbar"
    id="navbar"
>

    <div class="container">


        <!-- =================================================
             LOGO DYNAMIQUE
             ================================================= -->

        <a
            href="<?= SITE_URL ?>"
            class="logo"
            aria-label="<?= htmlspecialchars(SITE_NAME, ENT_QUOTES, 'UTF-8') ?> - Accueil"
        >

            <img
                src="<?= htmlspecialchars($logoUrl, ENT_QUOTES, 'UTF-8') ?>"
                alt="<?= htmlspecialchars(SITE_NAME, ENT_QUOTES, 'UTF-8') ?>"
                class="logo-image"
            >

        </a>


        <!-- =================================================
             BOUTON MENU MOBILE
             ================================================= -->

        <button
            class="nav-toggle"
            id="navToggle"
            aria-label="Menu"
            type="button"
        >

            <span></span>

            <span></span>

            <span></span>

        </button>


        <!-- =================================================
             MENU
             ================================================= -->

        <ul
            class="nav-menu"
            id="navMenu"
        >


            <!-- Accueil -->

            <li>

                <a
                    href="<?= SITE_URL ?>"
                    class="<?= $currentPage === 'index' ? 'active' : '' ?>"
                >

                    Accueil

                </a>

            </li>


            <!-- À propos -->

            <li>

                <a
                    href="<?= SITE_URL ?>/about.php"
                    class="<?= $currentPage === 'about' ? 'active' : '' ?>"
                >

                    À propos

                </a>

            </li>


            <!-- Programmes -->

            <li>

                <a
                    href="<?= SITE_URL ?>/programs.php"
                    class="<?= $currentPage === 'programs' ? 'active' : '' ?>"
                >

                    Programmes

                </a>

            </li>


            <!-- Galerie -->

            <li>

                <a
                    href="<?= SITE_URL ?>/gallery.php"
                    class="<?= $currentPage === 'gallery' ? 'active' : '' ?>"
                >

                    Galerie

                </a>

            </li>


            <!-- Actualités -->

            <li>

                <a
                    href="<?= SITE_URL ?>/news.php"
                    class="<?= $currentPage === 'news' ? 'active' : '' ?>"
                >

                    Actualités

                </a>

            </li>


            <!-- Contact -->

            <li>

                <a
                    href="<?= SITE_URL ?>/contact.php"
                    class="<?= $currentPage === 'contact' ? 'active' : '' ?>"
                >

                    Contact

                </a>

            </li>


            <!-- Inscription -->

            <li>

                <a
                    href="<?= SITE_URL ?>/admissions.php"
                    class="btn-nav"
                >

                    Inscription

                </a>

            </li>

        </ul>

    </div>

</nav>


<!-- =====================================================
     MESSAGE FLASH
     ===================================================== -->

<?php

$flash = getFlashMessage();

if ($flash):

?>

    <div
        class="flash-message flash-<?= sanitize($flash['type']) ?>"
    >

        <div class="container">

            <span>

                <?= sanitize($flash['message']) ?>

            </span>


            <button
                class="flash-close"
                type="button"
            >

                &times;

            </button>

        </div>

    </div>

<?php endif; ?>