<?php

session_start();

require_once __DIR__ . '/../config/database.php';

requireLogin();

$db = getDB();

$error = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');

    $subtitle = trim($_POST['subtitle'] ?? '');

    $button_text = trim($_POST['button_text'] ?? '');

    $button_link = trim($_POST['button_link'] ?? '');

    $sort_order = (int) ($_POST['sort_order'] ?? 0);

    $duration = (int) ($_POST['duration'] ?? 5000);

    $published = isset($_POST['published']) ? 1 : 0;


    /*
    =====================================================
    VALIDATION
    =====================================================
    */

    if ($title === '') {

        $error = 'Le titre est obligatoire.';

    } elseif (
        !isset($_FILES['image']) ||
        $_FILES['image']['error'] === UPLOAD_ERR_NO_FILE
    ) {

        $error = 'Veuillez sélectionner une image.';

    } else {


        /*
        =================================================
        INFORMATIONS DU FICHIER
        =================================================
        */

        $file = $_FILES['image'];

        $allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        $maxSize = 5 * 1024 * 1024;


        /*
        =================================================
        ERREUR UPLOAD
        =================================================
        */

        if ($file['error'] !== UPLOAD_ERR_OK) {

            $error = 'Une erreur est survenue lors de l’envoi de l’image.';

        } elseif ($file['size'] > $maxSize) {

            $error = 'L’image ne doit pas dépasser 5 Mo.';

        } else {


            /*
            =============================================
            VERIFICATION DU TYPE REEL
            =============================================
            */

            $finfo = finfo_open(FILEINFO_MIME_TYPE);

            $mimeType = finfo_file(
                $finfo,
                $file['tmp_name']
            );

            finfo_close($finfo);


            if (!in_array($mimeType, $allowedTypes, true)) {

                $error = 'Format non autorisé. Utilisez JPG, PNG ou WEBP.';

            } else {


                /*
                =========================================
                CREATION DU DOSSIER
                =========================================
                */

                $uploadDir = __DIR__ . '/../uploads/sliders/';


                if (!is_dir($uploadDir)) {

                    mkdir(
                        $uploadDir,
                        0755,
                        true
                    );

                }


                /*
                =========================================
                EXTENSION
                =========================================
                */

                $extensions = [
                    'image/jpeg' => 'jpg',
                    'image/png' => 'png',
                    'image/webp' => 'webp'
                ];

                $extension = $extensions[$mimeType];


                /*
                =========================================
                NOM UNIQUE
                =========================================
                */

                $fileName =
                    'slide-' .
                    date('YmdHis') .
                    '-' .
                    bin2hex(random_bytes(5)) .
                    '.' .
                    $extension;


                $destination =
                    $uploadDir .
                    $fileName;


                /*
                =========================================
                DEPLACER L'IMAGE
                =========================================
                */

                if (!move_uploaded_file(
                    $file['tmp_name'],
                    $destination
                )) {

                    $error =
                        'Impossible d’enregistrer l’image sur le serveur.';

                } else {


                    /*
                    =====================================
                    CHEMIN EN BASE
                    =====================================
                    */

                    $imagePath =
                        'uploads/sliders/' .
                        $fileName;


                    /*
                    =====================================
                    ENREGISTRER EN BASE
                    =====================================
                    */

                    try {

                        $stmt = $db->prepare("
                            INSERT INTO sliders
                            (
                                title,
                                subtitle,
                                image,
                                button_text,
                                button_link,
                                sort_order,
                                published,
                                duration
                            )
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                        ");


                        $stmt->execute([
                            $title,
                            $subtitle,
                            $imagePath,
                            $button_text,
                            $button_link,
                            $sort_order,
                            $published,
                            $duration
                        ]);


                        redirect(
                            SITE_URL .
                            '/admin/sliders.php?success=1'
                        );


                    } catch (PDOException $e) {


                        /*
                        SUPPRIMER L'IMAGE SI ERREUR BDD
                        */

                        if (file_exists($destination)) {

                            unlink($destination);

                        }


                        $error =
                            'Erreur lors de l’enregistrement dans la base de données.';

                    }

                }

            }

        }

    }

}


$pageTitle = 'Ajouter une slide';

require_once __DIR__ . '/includes/header.php';

?>


<div class="admin-page">


    <div class="page-header">

        <div>

            <h1>

                <i class="fas fa-plus"></i>

                Ajouter une slide

            </h1>

            <p>

                Ajoutez une nouvelle slide à la page d'accueil.

            </p>

        </div>


        <a
            href="<?= SITE_URL ?>/admin/sliders.php"
            class="btn btn-outline"
        >

            <i class="fas fa-arrow-left"></i>

            Retour

        </a>

    </div>


    <?php if ($error): ?>

        <div class="alert alert-error">

            <i class="fas fa-exclamation-circle"></i>

            <?= sanitize($error) ?>

        </div>

    <?php endif; ?>


    <div class="admin-card">


        <form
            method="POST"
            enctype="multipart/form-data"
        >


            <div class="form-group">

                <label for="title">

                    Titre de la slide *

                </label>


                <input
                    type="text"
                    id="title"
                    name="title"
                    required
                    value="<?= sanitize($_POST['title'] ?? '') ?>"
                    placeholder="Bienvenue à IQAN Academy"
                >

            </div>


            <div class="form-group">

                <label for="subtitle">

                    Description

                </label>


                <textarea
                    id="subtitle"
                    name="subtitle"
                    rows="5"
                    placeholder="Un jardin d'enfants où chaque petit champion grandit..."
                ><?= sanitize($_POST['subtitle'] ?? '') ?></textarea>

            </div>


            <!-- IMAGE -->

            <div class="form-group">

                <label for="image">

                    Image de la slide *

                </label>


                <input
                    type="file"
                    id="image"
                    name="image"
                    accept="image/jpeg,image/png,image/webp"
                    required
                >


                <small>

                    Formats acceptés : JPG, PNG, WEBP.
                    Taille maximale : 5 Mo.

                </small>


                <div
                    id="imagePreview"
                    style="
                        margin-top:15px;
                        display:none;
                    "
                >

                    <img
                        id="preview"
                        src=""
                        alt="Aperçu"
                        style="
                            max-width:500px;
                            width:100%;
                            max-height:280px;
                            object-fit:cover;
                            border-radius:10px;
                        "
                    >

                </div>

            </div>


            <div class="form-group">

                <label for="button_text">

                    Texte du bouton

                </label>


                <input
                    type="text"
                    id="button_text"
                    name="button_text"
                    value="<?= sanitize(
                        $_POST['button_text']
                        ?? 'Inscrire mon enfant'
                    ) ?>"
                >

            </div>


            <div class="form-group">

                <label for="button_link">

                    Lien du bouton

                </label>


                <input
                    type="text"
                    id="button_link"
                    name="button_link"
                    value="<?= sanitize(
                        $_POST['button_link']
                        ?? '/admissions.php'
                    ) ?>"
                    placeholder="/admissions.php"
                >

            </div>


            <div class="form-row">


                <div class="form-group">

                    <label for="sort_order">

                        Ordre

                    </label>


                    <input
                        type="number"
                        id="sort_order"
                        name="sort_order"
                        min="0"
                        value="<?= (int) (
                            $_POST['sort_order'] ?? 0
                        ) ?>"
                    >

                </div>


                <div class="form-group">

                    <label for="duration">

                        Durée d'affichage

                    </label>


                    <select
                        id="duration"
                        name="duration"
                    >

                        <option
                            value="3000"
                            <?= (
                                ($_POST['duration'] ?? '') == '3000'
                            ) ? 'selected' : '' ?>
                        >
                            3 secondes
                        </option>


                        <option
                            value="5000"
                            <?= (
                                ($_POST['duration'] ?? '5000') == '5000'
                            ) ? 'selected' : '' ?>
                        >
                            5 secondes
                        </option>


                        <option
                            value="7000"
                            <?= (
                                ($_POST['duration'] ?? '') == '7000'
                            ) ? 'selected' : '' ?>
                        >
                            7 secondes
                        </option>


                        <option
                            value="10000"
                            <?= (
                                ($_POST['duration'] ?? '') == '10000'
                            ) ? 'selected' : '' ?>
                        >
                            10 secondes
                        </option>

                    </select>

                </div>

            </div>


            <div class="form-group">

                <label>

                    <input
                        type="checkbox"
                        name="published"
                        value="1"
                        checked
                    >

                    Publier cette slide

                </label>

            </div>


            <div class="form-actions">

                <a
                    href="<?= SITE_URL ?>/admin/sliders.php"
                    class="btn btn-outline"
                >

                    Annuler

                </a>


                <button
                    type="submit"
                    class="btn btn-primary"
                >

                    <i class="fas fa-save"></i>

                    Enregistrer

                </button>

            </div>


        </form>

    </div>

</div>


<script>

document.getElementById('image').addEventListener(
    'change',
    function(event) {

        const file = event.target.files[0];

        const previewContainer =
            document.getElementById('imagePreview');

        const preview =
            document.getElementById('preview');


        if (!file) {

            previewContainer.style.display = 'none';

            return;

        }


        const reader = new FileReader();


        reader.onload = function(e) {

            preview.src = e.target.result;

            previewContainer.style.display = 'block';

        };


        reader.readAsDataURL(file);

    }
);

</script>


<?php require_once __DIR__ . '/includes/footer.php'; ?>