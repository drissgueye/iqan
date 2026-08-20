<?php
$pageTitle = 'Actualités';
require_once 'includes/header.php';

try {
    $db = getDB();
    $articles = $db->query("SELECT * FROM news WHERE published = 1 ORDER BY created_at DESC")->fetchAll();
} catch (PDOException $e) {
    $articles = [];
}
?>

<section class="page-hero">
    <div class="container">
        <h1>Actualités & Événements</h1>
        <nav class="breadcrumb">
            <a href="<?= SITE_URL ?>">Accueil</a> / <span>Actualités</span>
        </nav>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php if (!empty($articles)): ?>
        <div class="news-grid news-full">
            <?php foreach ($articles as $article): ?>
            <article class="news-card">
                <div class="news-image">
                    <img src="<?= sanitize($article['image']) ?>" alt="<?= sanitize($article['title']) ?>" loading="lazy">
                    <span class="news-category"><?= sanitize($article['category']) ?></span>
                </div>
                <div class="news-content">
                    <time><i class="far fa-calendar"></i> <?= formatDate($article['created_at']) ?></time>
                    <h3><a href="<?= SITE_URL ?>/news-detail.php?slug=<?= sanitize($article['slug']) ?>"><?= sanitize($article['title']) ?></a></h3>
                    <p><?= sanitize($article['excerpt']) ?></p>
                    <a href="<?= SITE_URL ?>/news-detail.php?slug=<?= sanitize($article['slug']) ?>" class="read-more">
                        Lire la suite <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="empty-state">
            <i class="fas fa-newspaper"></i>
            <p>Aucune actualité pour le moment. Revenez bientôt !</p>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
