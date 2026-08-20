<?php
session_start();
require_once __DIR__ . '/../config/database.php';
requireLogin();

$db = getDB();
$pageTitle = 'Actualités';

if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $db->prepare("DELETE FROM news WHERE id = ?")->execute([$_GET['delete']]);
    flashMessage('success', 'Actualité supprimée');
    redirect(SITE_URL . '/admin/news.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $excerpt = trim($_POST['excerpt'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $image = trim($_POST['image'] ?? '');
    $category = $_POST['category'] ?? 'actualite';
    $published = isset($_POST['published']) ? 1 : 0;
    $id = $_POST['id'] ?? null;

    $slug = strtolower(preg_replace('/[^a-z0-9]+/i', '-', $title));
    $slug = trim($slug, '-');

    if (!empty($title) && !empty($content)) {
        if ($id) {
            $db->prepare("UPDATE news SET title=?, slug=?, excerpt=?, content=?, image=?, category=?, published=? WHERE id=?")
               ->execute([$title, $slug, $excerpt, $content, $image, $category, $published, $id]);
            flashMessage('success', 'Actualité modifiée');
        } else {
            $db->prepare("INSERT INTO news (title, slug, excerpt, content, image, category, published) VALUES (?,?,?,?,?,?,?)")
               ->execute([$title, $slug, $excerpt, $content, $image, $category, $published]);
            flashMessage('success', 'Actualité ajoutée');
        }
        redirect(SITE_URL . '/admin/news.php');
    }
}

$editItem = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $stmt = $db->prepare("SELECT * FROM news WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $editItem = $stmt->fetch();
}

$news = $db->query("SELECT * FROM news ORDER BY created_at DESC")->fetchAll();
require_once 'includes/header.php';
?>

<div class="page-header">
    <h1><i class="fas fa-newspaper"></i> Actualités</h1>
    <button class="btn btn-primary" onclick="toggleForm()"><i class="fas fa-plus"></i> Ajouter</button>
</div>

<?php $flash = getFlashMessage(); if ($flash): ?>
<div class="alert alert-<?= $flash['type'] ?>"><?= sanitize($flash['message']) ?></div>
<?php endif; ?>

<div class="card" id="newsForm" style="<?= $editItem ? '' : 'display:none' ?>">
    <div class="card-header"><h3><?= $editItem ? 'Modifier' : 'Nouvelle' ?> actualité</h3></div>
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
                        <option value="actualite" <?= ($editItem['category'] ?? '') === 'actualite' ? 'selected' : '' ?>>Actualité</option>
                        <option value="evenement" <?= ($editItem['category'] ?? '') === 'evenement' ? 'selected' : '' ?>>Événement</option>
                        <option value="annonce" <?= ($editItem['category'] ?? '') === 'annonce' ? 'selected' : '' ?>>Annonce</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label>Extrait</label>
                <input type="text" name="excerpt" value="<?= sanitize($editItem['excerpt'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Contenu *</label>
                <textarea name="content" rows="6" required><?= sanitize($editItem['content'] ?? '') ?></textarea>
            </div>
            <div class="form-group">
                <label>URL de l'image</label>
                <input type="url" name="image" value="<?= sanitize($editItem['image'] ?? '') ?>" placeholder="https://...">
            </div>
            <div class="form-group">
                <label class="checkbox-label">
                    <input type="checkbox" name="published" <?= ($editItem['published'] ?? 1) ? 'checked' : '' ?>> Publié
                </label>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Enregistrer</button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <table class="table">
            <thead><tr><th>Titre</th><th>Catégorie</th><th>Statut</th><th>Date</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($news as $item): ?>
            <tr>
                <td><strong><?= sanitize($item['title']) ?></strong></td>
                <td><?= sanitize($item['category']) ?></td>
                <td><?= $item['published'] ? '<span class="badge badge-accepted">Publié</span>' : '<span class="badge badge-pending">Brouillon</span>' ?></td>
                <td><?= formatDate($item['created_at']) ?></td>
                <td class="actions">
                    <a href="?edit=<?= $item['id'] ?>" class="btn-icon"><i class="fas fa-edit"></i></a>
                    <a href="?delete=<?= $item['id'] ?>" class="btn-icon btn-danger" onclick="return confirm('Supprimer ?')"><i class="fas fa-trash"></i></a>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>function toggleForm() { document.getElementById('newsForm').style.display = document.getElementById('newsForm').style.display === 'none' ? 'block' : 'none'; }</script>

<?php require_once 'includes/footer.php'; ?>
