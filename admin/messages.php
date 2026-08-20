<?php
session_start();
require_once __DIR__ . '/../config/database.php';
requireLogin();

$db = getDB();
$pageTitle = 'Messages';

if (isset($_GET['read']) && is_numeric($_GET['read'])) {
    $db->prepare("UPDATE messages SET read_status = 1 WHERE id = ?")->execute([$_GET['read']]);
    flashMessage('success', 'Message marqué comme lu');
    redirect(SITE_URL . '/admin/messages.php');
}

if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $db->prepare("DELETE FROM messages WHERE id = ?")->execute([$_GET['delete']]);
    flashMessage('success', 'Message supprimé');
    redirect(SITE_URL . '/admin/messages.php');
}

$messages = $db->query("SELECT * FROM messages ORDER BY created_at DESC")->fetchAll();
require_once 'includes/header.php';
?>

<div class="page-header">
    <h1><i class="fas fa-envelope"></i> Messages</h1>
</div>

<?php $flash = getFlashMessage(); if ($flash): ?>
<div class="alert alert-<?= $flash['type'] ?>"><?= sanitize($flash['message']) ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <?php if (empty($messages)): ?>
        <p class="empty">Aucun message reçu</p>
        <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Statut</th>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Sujet</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($messages as $msg): ?>
            <tr class="<?= !$msg['read_status'] ? 'unread' : '' ?>">
                <td><?= $msg['read_status'] ? '<i class="fas fa-envelope-open text-muted"></i>' : '<i class="fas fa-envelope text-primary"></i>' ?></td>
                <td><strong><?= sanitize($msg['name']) ?></strong></td>
                <td><?= sanitize($msg['email']) ?></td>
                <td><?= sanitize($msg['subject']) ?></td>
                <td><?= formatDate($msg['created_at']) ?></td>
                <td class="actions">
                    <button class="btn-icon" onclick="showMessage(<?= htmlspecialchars(json_encode($msg), ENT_QUOTES) ?>)" title="Voir">
                        <i class="fas fa-eye"></i>
                    </button>
                    <?php if (!$msg['read_status']): ?>
                    <a href="?read=<?= $msg['id'] ?>" class="btn-icon" title="Marquer lu"><i class="fas fa-check"></i></a>
                    <?php endif; ?>
                    <a href="?delete=<?= $msg['id'] ?>" class="btn-icon btn-danger" onclick="return confirm('Supprimer ce message ?')" title="Supprimer">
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

<div class="modal" id="messageModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="modalSubject"></h3>
            <button class="modal-close" onclick="closeModal()">&times;</button>
        </div>
        <div class="modal-body">
            <p><strong>De :</strong> <span id="modalFrom"></span></p>
            <p><strong>Email :</strong> <span id="modalEmail"></span></p>
            <p><strong>Téléphone :</strong> <span id="modalPhone"></span></p>
            <hr>
            <div id="modalMessage"></div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
