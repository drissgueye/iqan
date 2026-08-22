<?php

session_start();

require_once __DIR__ . '/../config/database.php';

requireLogin();

$db = getDB();

$pageTitle = 'Gestion du logo';

$message = '';
$error = '';

/*
|--------------------------------------------------------------------------
| TRAITEMENT DU FORMULAIRE
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    /*
    |--------------------------------------------------------------------------
    | MODIFICATION DE LA LARGEUR
    |--------------------------------------------------------------------------
    */

    if (isset($_POST['logo_width'])) {

        $logoWidth = (int) $_POST['logo_width'];

        // Limites de sécurité
        if ($logoWidth < 50) {
            $logoWidth = 50;
        }

        if ($logoWidth > 400) {
            $logoWidth = 400;
        }

        $stmt = $db->prepare("
            INSERT INTO settings (setting_key, setting_value)
            VALUES ('site_logo_width', ?)
            ON DUPLICATE KEY UPDATE
                setting_value = VALUES(setting_value)
        ");

        $stmt->execute([$logoWidth]);

        $message = 'La taille du logo a été mise à jour.';
    }


    /*
    |--------------------------------------------------------------------------
    | MODIFICATION DU LOGO
    |--------------------------------------------------------------------------
    */

    if (
        isset($_FILES['logo']) &&
        $_FILES['logo']['error'] !== UPLOAD_ERR_NO_FILE
    ) {

        if ($_FILES['logo']['error'] !== UPLOAD_ERR_OK) {

            $error = 'Une erreur est survenue lors du téléchargement du logo.';

        } else {

            $file = $_FILES['logo'];

            /*
            |--------------------------------------------------------------------------
            | TYPES AUTORISÉS
            |--------------------------------------------------------------------------
            */

            $allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/webp',
                'image/svg+xml'
            ];

            /*
            |--------------------------------------------------------------------------
            | VÉRIFICATION MIME
            |--------------------------------------------------------------------------
            */

            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mimeType = $finfo->file($file['tmp_name']);

            if (!in_array($mimeType, $allowedTypes, true)) {

                $error = 'Format non autorisé. Utilisez JPG, PNG, WEBP ou SVG.';

            } else {

                /*
                |--------------------------------------------------------------------------
                | EXTENSION
                |--------------------------------------------------------------------------
                */

                $extension = strtolower(
                    pathinfo($file['name'], PATHINFO_EXTENSION)
                );

                /*
                |--------------------------------------------------------------------------
                | DOSSIER UPLOAD
                |--------------------------------------------------------------------------
                */

                $uploadDir = __DIR__ . '/../uploads/logo/';

                if (!is_dir($uploadDir)) {

                    mkdir($uploadDir, 0755, true);
                }

                /*
                |--------------------------------------------------------------------------
                | NOM UNIQUE
                |--------------------------------------------------------------------------
                */

                $fileName =
                    'logo_' .
                    time() .
                    '_' .
                    bin2hex(random_bytes(4)) .
                    '.' .
                    $extension;

                $destination = $uploadDir . $fileName;

                /*
                |--------------------------------------------------------------------------
                | UPLOAD
                |--------------------------------------------------------------------------
                */

                if (move_uploaded_file(
                    $file['tmp_name'],
                    $destination
                )) {

                    $logoPath = 'uploads/logo/' . $fileName;

                    /*
                    |--------------------------------------------------------------------------
                    | ENREGISTREMENT EN BASE
                    |--------------------------------------------------------------------------
                    */

                    $stmt = $db->prepare("
                        INSERT INTO settings (
                            setting_key,
                            setting_value
                        )
                        VALUES (
                            'site_logo',
                            ?
                        )
                        ON DUPLICATE KEY UPDATE
                            setting_value = VALUES(setting_value)
                    ");

                    $stmt->execute([$logoPath]);

                    $message = 'Le logo a été modifié avec succès.';

                } else {

                    $error = 'Impossible de télécharger le logo.';
                }
            }
        }
    }
}


/*
|--------------------------------------------------------------------------
| RÉCUPÉRATION DU LOGO ACTUEL
|--------------------------------------------------------------------------
*/

$currentLogo = getSetting(
    'site_logo',
    'assets/images/logo.png'
);

$currentLogo = ltrim($currentLogo, '/');

$logoUrl = SITE_URL . '/' . $currentLogo;


/*
|--------------------------------------------------------------------------
| RÉCUPÉRATION DE LA TAILLE DU LOGO
|--------------------------------------------------------------------------
*/

$logoWidth = (int) getSetting(
    'site_logo_width',
    '150'
);

if ($logoWidth < 50) {
    $logoWidth = 50;
}

if ($logoWidth > 400) {
    $logoWidth = 400;
}


/*
|--------------------------------------------------------------------------
| HEADER ADMIN
|--------------------------------------------------------------------------
|
| Ce fichier contient normalement la sidebar/menu admin.
|
*/

require_once 'includes/header.php';

?>


<!-- =========================================================
     EN-TÊTE DE LA PAGE
     ========================================================= -->

<div class="page-header">

    <div>

        <h1>
            <i class="fas fa-image"></i>
            Gestion du logo
        </h1>

        <p>
            Modifiez le logo du site et sa taille.
        </p>

    </div>

</div>


<!-- =========================================================
     MESSAGES
     ========================================================= -->

<?php if ($message): ?>

    <div class="alert alert-success">

        <i class="fas fa-check-circle"></i>

        <?= sanitize($message) ?>

    </div>

<?php endif; ?>


<?php if ($error): ?>

    <div class="alert alert-error">

        <i class="fas fa-exclamation-circle"></i>

        <?= sanitize($error) ?>

    </div>

<?php endif; ?>


<!-- =========================================================
     CONTENU
     ========================================================= -->

<div class="form-row">


    <!-- =====================================================
         APERÇU DU LOGO
         ===================================================== -->

    <div class="card">

        <div class="card-header">

            <h3>

                <i class="fas fa-eye"></i>

                Logo actuel

            </h3>

        </div>


        <div class="card-body">

            <div
                style="
                    min-height:250px;
                    display:flex;
                    align-items:center;
                    justify-content:center;
                    padding:30px;
                    background:#f8f9fa;
                    border-radius:12px;
                    border:1px dashed #ddd;
                    margin-bottom:20px;
                "
            >

                <img
                    src="<?= htmlspecialchars(
                        $logoUrl,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>"
                    alt="<?= htmlspecialchars(
                        SITE_NAME,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>"
                    style="
                        width:<?= $logoWidth ?>px;
                        max-width:100%;
                        height:auto;
                        object-fit:contain;
                    "
                >

            </div>


            <!-- Informations -->

            <div
                style="
                    display:grid;
                    grid-template-columns:1fr 1fr;
                    gap:15px;
                "
            >

                <div
                    style="
                        background:#f8f9fa;
                        padding:15px;
                        border-radius:10px;
                    "
                >

                    <small
                        style="
                            display:block;
                            color:#777;
                            margin-bottom:5px;
                        "
                    >
                        Largeur
                    </small>

                    <strong>

                        <?= $logoWidth ?> px

                    </strong>

                </div>


                <div
                    style="
                        background:#f8f9fa;
                        padding:15px;
                        border-radius:10px;
                    "
                >

                    <small
                        style="
                            display:block;
                            color:#777;
                            margin-bottom:5px;
                        "
                    >
                        Format
                    </small>

                    <strong>

                        <?= strtoupper(
                            pathinfo(
                                $currentLogo,
                                PATHINFO_EXTENSION
                            )
                        ) ?>

                    </strong>

                </div>

            </div>

        </div>

    </div>


    <!-- =====================================================
         MODIFICATION
         ===================================================== -->

    <div class="card">

        <div class="card-header">

            <h3>

                <i class="fas fa-sliders-h"></i>

                Modifier le logo

            </h3>

        </div>


        <div class="card-body">


            <form
                method="POST"
                enctype="multipart/form-data"
            >


                <!-- =========================================
                     NOUVEAU LOGO
                     ========================================= -->

                <div class="form-group">

                    <label for="logo">

                        <i class="fas fa-upload"></i>

                        Nouveau logo

                    </label>


                    <input
                        type="file"
                        name="logo"
                        id="logo"
                        accept=".jpg,.jpeg,.png,.webp,.svg"
                    >


                    <small>

                        Formats acceptés :
                        JPG, PNG, WEBP et SVG.

                    </small>

                </div>


                <!-- =========================================
                     LARGEUR
                     ========================================= -->

                <div class="form-group">

                    <label for="logo_width">

                        <i class="fas fa-arrows-left-right"></i>

                        Largeur du logo

                    </label>


                    <div
                        style="
                            display:flex;
                            align-items:center;
                            gap:10px;
                        "
                    >

                        <input
                            type="number"
                            name="logo_width"
                            id="logo_width"
                            value="<?= $logoWidth ?>"
                            min="50"
                            max="400"
                            required
                            style="flex:1;"
                        >

                        <strong>
                            px
                        </strong>

                    </div>


                    <small>

                        Minimum : 50 px.
                        Maximum : 400 px.

                    </small>

                </div>


                <!-- =========================================
                     BOUTON
                     ========================================= -->

                <button
                    type="submit"
                    class="btn btn-primary"
                >

                    <i class="fas fa-save"></i>

                    Enregistrer les modifications

                </button>


            </form>

        </div>

    </div>


</div>


<!-- =========================================================
     CONSEILS
     ========================================================= -->

<div
    class="card"
    style="margin-top:25px;"
>

    <div class="card-header">

        <h3>

            <i class="fas fa-lightbulb"></i>

            Conseils

        </h3>

    </div>


    <div class="card-body">

        <p>

            <strong>Format recommandé :</strong>
            PNG avec fond transparent.

        </p>

        <p>

            <strong>Taille recommandée :</strong>
            entre 120 px et 200 px de largeur
            pour l'affichage sur ordinateur.

        </p>

        <p style="margin-bottom:0;">

            La largeur définie ici sera automatiquement
            utilisée sur le site.

        </p>

    </div>

</div>


<?php

/*
|--------------------------------------------------------------------------
| FOOTER ADMIN
|--------------------------------------------------------------------------
*/

require_once 'includes/footer.php';

?>