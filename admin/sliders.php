<?php

session_start();

require_once __DIR__ . '/../config/database.php';

requireLogin();

$db = getDB();

$sliders = $db->query("
    SELECT *
    FROM sliders
    ORDER BY sort_order ASC, id ASC
")->fetchAll();

$pageTitle = 'Gestion du Slider';

require_once __DIR__ . '/includes/header.php';

?>

<div class="admin-page">

    <div class="page-header">

        <div>
            <h1>
                <i class="fas fa-images"></i>
                Gestion du Slider
            </h1>

            <p>
                Gérez les images et contenus du slider de la page d'accueil.
            </p>
        </div>

        <a
            href="<?= SITE_URL ?>/admin/slider-add.php"
            class="btn btn-primary"
        >
            <i class="fas fa-plus"></i>
            Ajouter une slide
        </a>

    </div>


    <?php if (isset($_GET['success'])): ?>

        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i>
            Opération effectuée avec succès.
        </div>

    <?php endif; ?>


    <?php if (isset($_GET['error'])): ?>

        <div class="alert alert-error">
            <i class="fas fa-exclamation-circle"></i>
            <?= sanitize($_GET['error']) ?>
        </div>

    <?php endif; ?>


    <div class="admin-card">

        <div class="table-responsive">

            <table class="admin-table">

                <thead>

                    <tr>

                        <th>Image</th>

                        <th>Titre</th>

                        <th>Ordre</th>

                        <th>Durée</th>

                        <th>Statut</th>

                        <th>Actions</th>

                    </tr>

                </thead>


                <tbody>

                <?php if (empty($sliders)): ?>

                    <tr>

                        <td colspan="6" class="text-center">

                            Aucune slide disponible.

                        </td>

                    </tr>

                <?php else: ?>

                    <?php foreach ($sliders as $slide): ?>

                        <tr>

                            <td>

                                <img
                                    src="<?= SITE_URL . '/' . sanitize($slide['image']) ?>"
                                    alt="<?= sanitize($slide['title']) ?>"
                                    style="
                                        width:140px;
                                        height:80px;
                                        object-fit:cover;
                                        border-radius:8px;
                                    "
                                >

                            </td>


                            <td>

                                <strong>
                                    <?= sanitize($slide['title']) ?>
                                </strong>

                                <?php if (!empty($slide['subtitle'])): ?>

                                    <br>

                                    <small>

                                        <?= sanitize(
                                            mb_substr(
                                                $slide['subtitle'],
                                                0,
                                                100
                                            )
                                        ) ?>

                                        <?php if (mb_strlen($slide['subtitle']) > 100): ?>
                                            ...
                                        <?php endif; ?>

                                    </small>

                                <?php endif; ?>

                            </td>


                            <td>

                                <?= (int) $slide['sort_order'] ?>

                            </td>


                            <td>

                                <?= ((int) $slide['duration']) / 1000 ?>
                                secondes

                            </td>


                            <td>

                                <?php if ((int) $slide['published'] === 1): ?>

                                    <span class="badge badge-success">
                                        Publié
                                    </span>

                                <?php else: ?>

                                    <span class="badge badge-danger">
                                        Désactivé
                                    </span>

                                <?php endif; ?>

                            </td>


                            <td>

                                <div
                                    style="
                                        display:flex;
                                        gap:8px;
                                        flex-wrap:wrap;
                                    "
                                >

                                    <a
                                        href="<?= SITE_URL ?>/admin/slider-edit.php?id=<?= (int) $slide['id'] ?>"
                                        class="btn btn-sm btn-primary"
                                    >

                                        <i class="fas fa-edit"></i>

                                        Modifier

                                    </a>


                                    <a
                                        href="<?= SITE_URL ?>/admin/slider-delete.php?id=<?= (int) $slide['id'] ?>"
                                        class="btn btn-sm btn-danger"
                                        onclick="return confirm('Voulez-vous vraiment supprimer cette slide ?');"
                                    >

                                        <i class="fas fa-trash"></i>

                                        Supprimer

                                    </a>

                                </div>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>


<?php require_once __DIR__ . '/includes/footer.php'; ?>