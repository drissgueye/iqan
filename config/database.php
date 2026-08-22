<?php

// ============================================================
// CONFIGURATION DE LA BASE DE DONNÉES
// ============================================================

define('DB_HOST', 'localhost');
define('DB_NAME', 'iqan_academy');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');


// ============================================================
// CONFIGURATION DU SITE
// ============================================================

define('SITE_NAME', 'IQAN Academy');
define('SITE_TAGLINE', 'Jardin d\'Enfants & Maternelle');
define('SITE_URL', 'http://localhost/sites/iqan');
define('SITE_EMAIL', 'contact@iqanacademy.sn');
define('SITE_PHONE', '+221 33 123 45 67');
define('SITE_ADDRESS', 'Dakar, Sénégal');


// ============================================================
// SESSION
// ============================================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


// ============================================================
// CONNEXION À LA BASE DE DONNÉES
// ============================================================

function getDB(): PDO
{
    static $pdo = null;

    if ($pdo === null) {

        $dsn = 'mysql:host=' . DB_HOST
             . ';dbname=' . DB_NAME
             . ';charset=' . DB_CHARSET;

        try {

            $pdo = new PDO(
                $dsn,
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]
            );

        } catch (PDOException $e) {

            die(
                'Erreur de connexion à la base de données : '
                . $e->getMessage()
            );
        }
    }

    return $pdo;
}


// ============================================================
// SÉCURISATION DES DONNÉES
// ============================================================

function sanitize(string $input): string
{
    return htmlspecialchars(
        trim($input),
        ENT_QUOTES,
        'UTF-8'
    );
}


// ============================================================
// REDIRECTION
// ============================================================

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}


// ============================================================
// AUTHENTIFICATION ADMINISTRATEUR
// ============================================================

function isLoggedIn(): bool
{
    return isset($_SESSION['admin_id']);
}


function requireLogin(): void
{
    if (!isLoggedIn()) {
        redirect(SITE_URL . '/admin/index.php');
    }
}


// ============================================================
// FORMATAGE DES DATES
// ============================================================

function formatDate(string $date): string
{
    $months = [
        1 => 'janvier',
        2 => 'février',
        3 => 'mars',
        4 => 'avril',
        5 => 'mai',
        6 => 'juin',
        7 => 'juillet',
        8 => 'août',
        9 => 'septembre',
        10 => 'octobre',
        11 => 'novembre',
        12 => 'décembre'
    ];

    $ts = strtotime($date);

    return date('j', $ts)
        . ' '
        . $months[(int) date('n', $ts)]
        . ' '
        . date('Y', $ts);
}


// ============================================================
// MESSAGES FLASH
// ============================================================

function flashMessage(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}


function getFlashMessage(): ?array
{
    if (isset($_SESSION['flash'])) {

        $flash = $_SESSION['flash'];

        unset($_SESSION['flash']);

        return $flash;
    }

    return null;
}


// ============================================================
// PARAMÈTRES DU SITE
// ============================================================

/**
 * Récupère un paramètre depuis la table settings.
 *
 * Exemple :
 *
 * getSetting('site_logo');
 * getSetting('site_logo_width');
 */

function getSetting(string $key, string $default = ''): string
{
    try {

        $db = getDB();

        $stmt = $db->prepare("
            SELECT setting_value
            FROM settings
            WHERE setting_key = ?
            LIMIT 1
        ");

        $stmt->execute([$key]);

        $value = $stmt->fetchColumn();

        if ($value !== false && $value !== null) {
            return (string) $value;
        }

        return $default;

    } catch (PDOException $e) {

        return $default;
    }
}


// ============================================================
// LOGO DU SITE
// ============================================================

/**
 * Retourne le chemin du logo.
 *
 * Si aucun logo n'est enregistré dans la base,
 * le logo par défaut est utilisé.
 */

function getSiteLogo(): string
{
    $logo = getSetting(
        'site_logo',
        'assets/images/logo.png'
    );

    $logo = trim($logo);

    if (empty($logo)) {
        $logo = 'assets/images/logo.png';
    }

    return ltrim($logo, '/');
}


// ============================================================
// URL DU LOGO
// ============================================================

/**
 * Retourne l'URL complète du logo.
 */

function getSiteLogoUrl(): string
{
    return SITE_URL . '/' . getSiteLogo();
}


// ============================================================
// TAILLE DU LOGO
// ============================================================

/**
 * Retourne la largeur du logo en pixels.
 *
 * Paramètre utilisé dans la table settings :
 *
 * setting_key   = site_logo_width
 * setting_value = 150
 *
 * Valeur par défaut : 150px
 */

function getSiteLogoWidth(): int
{
    $width = getSetting(
        'site_logo_width',
        '150'
    );

    $width = (int) $width;


    // Taille minimale
    if ($width < 50) {
        $width = 50;
    }


    // Taille maximale
    if ($width > 400) {
        $width = 400;
    }


    return $width;
}


// ============================================================
// HAUTEUR AUTOMATIQUE DU LOGO
// ============================================================

/**
 * Retourne une valeur CSS permettant de conserver
 * automatiquement les proportions de l'image.
 */

function getSiteLogoStyle(): string
{
    $width = getSiteLogoWidth();

    return 'width: ' . $width . 'px; height: auto;';
}