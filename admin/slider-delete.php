<?php

session_start();

require_once __DIR__ . '/../config/database.php';

requireLogin();

$db = getDB();

$id = (int) ($_GET['id'] ?? 0);


if ($id <= 0) {

    redirect(
        SITE_URL .
        '/admin/sliders.php?error=Slide invalide'
    );

}


/*
=========================================================
RÉCUPÉRER LA SLIDE
=========================================================
*/

$stmt = $db->prepare("
    SELECT *
    FROM sliders
    WHERE id = ?
");

$stmt->execute([$id]);

$slide = $stmt->fetch();


if (!$slide) {

    redirect(
        SITE_URL .
        '/admin/sliders.php?error=Slide introuvable'
    );

}


/*
=========================================================
SUPPRIMER DE LA BASE
=========================================================
*/

$stmt = $db->prepare("
    DELETE FROM sliders
    WHERE id = ?
");

$stmt->execute([$id]);


/*
=========================================================
SUPPRIMER L'IMAGE DU SERVEUR
=========================================================
*/

if (!empty($slide['image'])) {

    $imagePath =
        __DIR__ .
        '/../' .
        $slide['image'];


    if (
        file_exists($imagePath) &&
        is_file($imagePath)
    ) {

        unlink($imagePath);

    }

}


/*
=========================================================
REDIRECTION
=========================================================
*/

redirect(
    SITE_URL .
    '/admin/sliders.php?success=1'
);