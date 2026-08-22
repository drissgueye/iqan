<?php

session_start();

require_once __DIR__ . '/../config/database.php';

requireLogin();

$db = getDB();

$id = (int) ($_GET['id'] ?? 0);


if ($id <= 0) {

    redirect(SITE_URL . '/admin/sliders.php');

}


$stmt = $db->prepare("
    SELECT *
    FROM sliders
    WHERE id = ?
");

$stmt->execute([$id]);

$slide = $stmt->fetch();


if (!$slide) {

    redirect(SITE_URL . '/admin/sliders.php');

}


$error = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');

    $subtitle = trim($_POST['subtitle'] ?? '');

    $button_text = trim($_POST['button_text'] ?? '');

    $button_link = trim($_POST['button_link'] ?? '');

    $sort_order = (int) ($_POST['sort_order'] ?? 0);

    $duration = (int) ($_POST['duration'] ?? 5000);

    $published = isset($_POST['published']) ? 1 : 0;


    if ($title === '') {

        $error = 'Le titre est obligatoire.';

    } else {


        /*
        =================================================
        ON CONSERVE L'ANCIENNE IMAGE
        =================================================
        */

        $imagePath = $slide['image'];

        $newImageUploaded = false;

        $newImageFullPath = null;


        /*
        =================================================
        SI UNE NOUVELLE IMAGE EST CHOISIE
        =================================================
        */

        if (
            isset($_FILES['image']) &&
            $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE
        ) {

            $file = $_FILES['image'];

            $allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/webp'
            ];

            $maxSize = 5 * 1024 * 1024;


            if ($file['error'] !== UPLOAD_ERR_OK) {

                $error =
                    'Une erreur est survenue lors de l’envoi de l’image.';

            } elseif ($file['size'] > $maxSize) {

                $error =
                    'L’image ne doit pas dépasser 5 Mo.';

            } else {


                $finfo = finfo_open(FILEINFO_MIME_TYPE);

                $mimeType = finfo_file(
                    $finfo,
                    $file['tmp_name']
                );

                finfo_close($finfo);


                if (!in_array(
                    $mimeType,
                    $allowedTypes,
                    true
                )) {

                    $error =
                        'Format non autorisé. Utilisez JPG, PNG ou WEBP.';

                } else {


                    $uploadDir =
                        __DIR__ .
                        '/../uploads/sliders/';


                    if (!is_dir($uploadDir)) {

                        mkdir(
                            $uploadDir,
                            0755,
                            true
                        );

                    }


                    $extensions = [
                        'image/jpeg' => 'jpg',
                        'image/png' => 'png',
                        'image/webp' => 'webp'
                    ];


                    $extension =
                        $extensions[$mimeType];


                    $fileName =
                        'slide-' .
                        date('YmdHis') .
                        '-' .
                        bin2hex(random_bytes(5)) .
                        '.' .
                        $extension;


                    $newImageFullPath =
                        $uploadDir .
                        $fileName;


                    if (!move_uploaded_file(
                        $file['tmp_name'],
                        $newImageFullPath
                    )) {

                        $error =
                            'Impossible d’enregistrer la nouvelle image.';

                    } else {

                        $imagePath =
                            'uploads/sliders/' .
                            $fileName;

                        $newImageUploaded = true;

                    }

                }

            }

        }


        /*
        =================================================
        ENREGISTRER LES MODIFICATIONS
        =================================================
        */

        if ($error === '') {

            try {

                $stmt = $db->prepare("
                    UPDATE sliders
                    SET
                        title = ?,
                        subtitle = ?,
                        image = ?,
                        button_text = ?,
                        button_link = ?,
                        sort_order = ?,
                        published = ?,
                        duration = ?
                    WHERE id = ?
                ");


                $stmt->execute([

                    $title,

                    $subtitle,

                    $imagePath,

                    $button_text,

                    $button_link,

                    $sort_order,

                    $published,

                    $duration,

                    $id

                ]);


                /*
                =========================================
                SUPPRIMER L'ANCIENNE IMAGE
                SI UNE NOUVELLE A ÉTÉ UPLOADÉE
                =========================================
                */

                if ($newImageUploaded) {

                    $oldImage =
                        __DIR__ .
                        '/../' .
                        $slide['image'];


                    if (
                        file_exists($oldImage) &&
                        is_file($oldImage)
                    ) {

                        unlink($oldImage);

                    }

                }


                redirect(
                    SITE_URL .
                    '/admin/sliders.php?success=1'
                );


            } catch (PDOException $e) {


                /*
                SUPPRIMER LA NOUVELLE IMAGE
                SI LA BDD A ÉCHOUÉ
                */

                if (
                    $newImageUploaded &&
                    $newImageFullPath &&
                    file_exists($newImageFullPath)
                ) {

                    unlink($newImageFullPath);

                }


                $error =
                    'Erreur lors de la modification.';

            }

        }

    }

}


$pageTitle = 'Modifier la slide';

require_once __DIR__ . '/includes/header.php';

?>


<div class="admin-page">


    <div class="page-header">

        <div>

            <h1>

                <i class="fas fa-edit"></i>

                Modifier la slide

            </h1>

            <p>

                Modifiez le contenu de cette slide.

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

                    Titre *

                </label>


                <input
                    type="text"
                    id="title"
                    name="title"
                    required
                    value="<?= sanitize($slide['title']) ?>"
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
                ><?= sanitize($slide['subtitle']) ?></textarea>

            </div>


            <!-- IMAGE -->

            <div class="form-group">

                <label>

                    Image actuelle

                </label>


                <div style="margin-bottom:15px;">

                    <img
                        src="<?= SITE_URL . '/' . sanitize($slide['image']) ?>"
                        alt="<?= sanitize($slide['title']) ?>"
                        style="
                            max-width:500px;
                            width:100%;
                            max-height:280px;
                            object-fit:cover;
                            border-radius:10px;
                        "
                    >

                </div>


                <label for="image">

                    Remplacer l'image

                </label>


                <input
                    type="file"
                    id="image"
                    name="image"
                    accept="image/jpeg,image/png,image/webp"
                >


                <small>

                    Laissez vide si vous souhaitez conserver
                    l'image actuelle.

                    <br>

                    Formats : JPG, PNG, WEBP.
                    Taille maximale : 5 Mo.

                </small>


                <div
                    id="imagePreview"
                    style="
                        margin-top:15px;
                        display:none;
                    "
                >

                    <p>
                        Aperçu de la nouvelle image :
                    </p>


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
                    value="<?= sanitize($slide['button_text']) ?>"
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
                    value="<?= sanitize($slide['button_link']) ?>"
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
                        value="<?= (int) $slide['sort_order'] ?>"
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
                            <?= $slide['duration'] == 3000 ? 'selected' : '' ?>
                        >
                            3 secondes
                        </option>


                        <option
                            value="5000"
                            <?= $slide['duration'] == 5000 ? 'selected' : '' ?>
                        >
                            5 secondes
                        </option>


                        <option
                            value="7000"
                            <?= $slide['duration'] == 7000 ? 'selected' : '' ?>
                        >
                            7 secondes
                        </option>


                        <option
                            value="10000"
                            <?= $slide['duration'] == 10000 ? 'selected' : '' ?>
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
                        <?= $slide['published'] ? 'checked' : '' ?>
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

                    Enregistrer les modifications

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

        const container =
            document.getElementById('imagePreview');

        const preview =
            document.getElementById('preview');


        if (!file) {

            container.style.display = 'none';

            return;

        }


        const reader = new FileReader();


        reader.onload = function(e) {

            preview.src = e.target.result;

            container.style.display = 'block';

        };


        reader.readAsDataURL(file);

    }
);

</script>


<?php require_once __DIR__ . '/includes/footer.php'; ?>