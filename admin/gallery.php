<?php
session_start();
require_once __DIR__ . '/../config/database.php';
requireLogin();

$db = getDB();
$pageTitle = 'Galerie';

if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $db->prepare("DELETE FROM gallery WHERE id = ?")->execute([$_GET['delete']]);
    flashMessage('success', 'Photo supprimée');
    redirect(SITE_URL . '/admin/gallery.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $image = trim($_POST['image'] ?? '');
    $category = $_POST['category'] ?? 'activites';
    $id = $_POST['id'] ?? null;

    if (!empty($title) && !empty($image)) {
        if ($id) {
            $db->prepare("UPDATE gallery SET title=?, description=?, image=?, category=? WHERE id=?")
               ->execute([$title, $description, $image, $category, $id]);
            flashMessage('success', 'Photo modifiée');
        } else {
            $db->prepare("INSERT INTO gallery (title, description, image, category) VALUES (?,?,?,?)")
               ->execute([$title, $description, $image, $category]);
            flashMessage('success', 'Photo ajoutée');
        }
        redirect(SITE_URL . '/admin/gallery.php');
    }
}

$editItem = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $stmt = $db->prepare("SELECT * FROM gallery WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $editItem = $stmt->fetch();
}

$photos = $db->query("SELECT * FROM gallery ORDER BY sort_order ASC")->fetchAll();
require_once 'includes/header.php';
?>

<div class="page-header">
    <h1><i class="fas fa-images"></i> Galerie</h1>
    <button class="btn btn-primary" onclick="toggleForm()"><i class="fas fa-plus"></i> Ajouter</button>
</div>

<?php $flash = getFlashMessage(); if ($flash): ?>
<div class="alert alert-<?= $flash['type'] ?>"><?= sanitize($flash['message']) ?></div>
<?php endif; ?>

<div class="card" id="galleryForm" style="<?= $editItem ? '' : 'display:none' ?>">
    <div class="card-header"><h3><?= $editItem ? 'Modifier' : 'Nouvelle' ?> photo</h3></div>
    <div class="card-body">
        <form method="POST">
            <?php if ($editItem): ?><input type="hidden" name="id" value="<?= $editItem['id'] ?>"><?php endif; ?>
            <div class="form-row">
                <div class="form-group">
                    <label>Titre *</label>
                    <input type="text" name="title" required value="<?= sanitize($editItem['title'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Catégorie</label>
                    <select name="category">
                        <option value="activites">Activités</option>
                        <option value="classes">Classes</option>
                        <option value="evenements">Événements</option>
                        <option value="installations">Installations</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label>Description</label>
                <input type="text" name="description" value="<?= sanitize($editItem['description'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>URL de l'image *</label>
                <input type="url" name="image" required value="<?= sanitize($editItem['image'] ?? '') ?>" placeholder="https://...">
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Enregistrer</button>
        </form>
    </div>
</div>

<div class="gallery-admin-grid">
    <?php foreach ($photos as $photo): ?>
    <div class="gallery-admin-item">
        <img src="<?= sanitize($photo['image']) ?>" alt="<?= sanitize($photo['title']) ?>">
        <div class="gallery-admin-info">
            <h4><?= sanitize($photo['title']) ?></h4>
            <span class="badge"><?= sanitize($photo['category']) ?></span>
            <div class="actions">
                <a href="?edit=<?= $photo['id'] ?>" class="btn-icon"><i class="fas fa-edit"></i></a>
                <a href="?delete=<?= $photo['id'] ?>" class="btn-icon btn-danger" onclick="return confirm('Supprimer ?')"><i class="fas fa-trash"></i></a>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<script>function toggleForm() { document.getElementById('galleryForm').style.display = document.getElementById('galleryForm').style.display === 'none' ? 'block' : 'none'; }</script>

<?php require_once 'includes/footer.php'; ?>
