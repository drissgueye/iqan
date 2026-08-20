<?php
session_start();
require_once __DIR__ . '/../config/database.php';
requireLogin();

$db = getDB();

$stats = [
    'messages' => $db->query("SELECT COUNT(*) FROM messages WHERE read_status = 0")->fetchColumn(),
    'admissions' => $db->query("SELECT COUNT(*) FROM admissions WHERE status = 'pending'")->fetchColumn(),
    'news' => $db->query("SELECT COUNT(*) FROM news")->fetchColumn(),
    'gallery' => $db->query("SELECT COUNT(*) FROM gallery")->fetchColumn(),
];

$recentMessages = $db->query("SELECT * FROM messages ORDER BY created_at DESC LIMIT 5")->fetchAll();
$recentAdmissions = $db->query("SELECT * FROM admissions ORDER BY created_at DESC LIMIT 5")->fetchAll();

$pageTitle = 'Tableau de bord';
require_once 'includes/header.php';
?>

<div class="dashboard">
    <h1>Tableau de bord</h1>
    <p class="dashboard-sub">Bienvenue, <?= sanitize($_SESSION['admin_name']) ?> !</p>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon messages"><i class="fas fa-envelope"></i></div>
            <div class="stat-info">
                <span class="stat-number"><?= $stats['messages'] ?></span>
                <span class="stat-label">Messages non lus</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon admissions"><i class="fas fa-user-plus"></i></div>
            <div class="stat-info">
                <span class="stat-number"><?= $stats['admissions'] ?></span>
                <span class="stat-label">Inscriptions en attente</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon news"><i class="fas fa-newspaper"></i></div>
            <div class="stat-info">
                <span class="stat-number"><?= $stats['news'] ?></span>
                <span class="stat-label">Actualités</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon gallery"><i class="fas fa-images"></i></div>
            <div class="stat-info">
                <span class="stat-number"><?= $stats['gallery'] ?></span>
                <span class="stat-label">Photos galerie</span>
            </div>
        </div>
    </div>

    <div class="dashboard-grid">
        <div class="dashboard-card">
            <div class="card-header">
                <h3><i class="fas fa-envelope"></i> Messages récents</h3>
                <a href="messages.php" class="btn-sm">Voir tout</a>
            </div>
            <div class="card-body">
                <?php if (empty($recentMessages)): ?>
                <p class="empty">Aucun message</p>
                <?php else: ?>
                <table class="table">
                    <thead><tr><th>Nom</th><th>Sujet</th><th>Date</th></tr></thead>
                    <tbody>
                    <?php foreach ($recentMessages as $msg): ?>
                    <tr class="<?= !$msg['read_status'] ? 'unread' : '' ?>">
                        <td><?= sanitize($msg['name']) ?></td>
                        <td><?= sanitize($msg['subject']) ?></td>
                        <td><?= formatDate($msg['created_at']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
                <?php endif; ?>
            </div>
        </div>

        <div class="dashboard-card">
            <div class="card-header">
                <h3><i class="fas fa-user-plus"></i> Inscriptions récentes</h3>
                <a href="admissions.php" class="btn-sm">Voir tout</a>
            </div>
            <div class="card-body">
                <?php if (empty($recentAdmissions)): ?>
                <p class="empty">Aucune inscription</p>
                <?php else: ?>
                <table class="table">
                    <thead><tr><th>Enfant</th><th>Programme</th><th>Statut</th></tr></thead>
                    <tbody>
                    <?php foreach ($recentAdmissions as $adm): ?>
                    <tr>
                        <td><?= sanitize($adm['child_name']) ?></td>
                        <td><?= sanitize($adm['program']) ?></td>
                        <td><span class="badge badge-<?= $adm['status'] ?>"><?= $adm['status'] ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
