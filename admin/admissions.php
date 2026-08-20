<?php
session_start();
require_once __DIR__ . '/../config/database.php';
requireLogin();

$db = getDB();
$pageTitle = 'Inscriptions';

if (isset($_GET['status']) && isset($_GET['id']) && is_numeric($_GET['id'])) {
    $allowed = ['pending', 'reviewed', 'accepted', 'rejected'];
    if (in_array($_GET['status'], $allowed)) {
        $db->prepare("UPDATE admissions SET status = ? WHERE id = ?")->execute([$_GET['status'], $_GET['id']]);
        flashMessage('success', 'Statut mis à jour');
        redirect(SITE_URL . '/admin/admissions.php');
    }
}

if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $db->prepare("DELETE FROM admissions WHERE id = ?")->execute([$_GET['delete']]);
    flashMessage('success', 'Inscription supprimée');
    redirect(SITE_URL . '/admin/admissions.php');
}

$admissions = $db->query("SELECT * FROM admissions ORDER BY created_at DESC")->fetchAll();
$programs = ['creche' => 'Crèche', 'petite' => 'Petite Section', 'moyenne' => 'Moyenne Section', 'grande' => 'Grande Section'];
require_once 'includes/header.php';
?>

<div class="page-header">
    <h1><i class="fas fa-user-plus"></i> Inscriptions</h1>
</div>

<?php $flash = getFlashMessage(); if ($flash): ?>
<div class="alert alert-<?= $flash['type'] ?>"><?= sanitize($flash['message']) ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <?php if (empty($admissions)): ?>
        <p class="empty">Aucune demande d'inscription</p>
        <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Enfant</th>
                    <th>Naissance</th>
                    <th>Programme</th>
                    <th>Parent</th>
                    <th>Téléphone</th>
                    <th>Statut</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($admissions as $adm): ?>
            <tr>
                <td><strong><?= sanitize($adm['child_name']) ?></strong></td>
                <td><?= formatDate($adm['child_birthdate']) ?></td>
                <td><?= $programs[$adm['program']] ?? $adm['program'] ?></td>
                <td><?= sanitize($adm['parent_name']) ?></td>
                <td><?= sanitize($adm['parent_phone']) ?></td>
                <td><span class="badge badge-<?= $adm['status'] ?>"><?= $adm['status'] ?></span></td>
                <td><?= formatDate($adm['created_at']) ?></td>
                <td class="actions">
                    <select onchange="updateStatus(<?= $adm['id'] ?>, this.value)" class="status-select">
                        <option value="pending" <?= $adm['status'] === 'pending' ? 'selected' : '' ?>>En attente</option>
                        <option value="reviewed" <?= $adm['status'] === 'reviewed' ? 'selected' : '' ?>>Examiné</option>
                        <option value="accepted" <?= $adm['status'] === 'accepted' ? 'selected' : '' ?>>Accepté</option>
                        <option value="rejected" <?= $adm['status'] === 'rejected' ? 'selected' : '' ?>>Refusé</option>
                    </select>
                    <a href="?delete=<?= $adm['id'] ?>" class="btn-icon btn-danger" onclick="return confirm('Supprimer ?')">
                        <i class="fas fa-trash"></i>
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

<script>
function updateStatus(id, status) {
    window.location.href = '?status=' + status + '&id=' + id;
}
</script>

<?php require_once 'includes/footer.php'; ?>
