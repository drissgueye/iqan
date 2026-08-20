<?php
require_once 'includes/header.php';

$slug = $_GET['slug'] ?? '';

if (empty($slug)) {
    redirect(SITE_URL . '/news.php');
}

try {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM news WHERE slug = ? AND published = 1");
    $stmt->execute([$slug]);
    $article = $stmt->fetch();

    if (!$article) {
        redirect(SITE_URL . '/news.php');
    }

    $recent = $db->prepare("SELECT * FROM news WHERE published = 1 AND slug != ? ORDER BY created_at DESC LIMIT 3");
    $recent->execute([$slug]);
    $recentArticles = $recent->fetchAll();
} catch (PDOException $e) {
    redirect(SITE_URL . '/news.php');
}

$pageTitle = $article['title'];
?>

<section class="page-hero small">
    <div class="container">
        <span class="news-category-hero"><?= sanitize($article['category']) ?></span>
        <h1><?= sanitize($article['title']) ?></h1>
        <div class="article-meta">
            <time><i class="far fa-calendar"></i> <?= formatDate($article['created_at']) ?></time>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="article-layout">
            <article class="article-content">
                <?php if ($article['image']): ?>
                <div class="article-image">
                    <img src="<?= sanitize($article['image']) ?>" alt="<?= sanitize($article['title']) ?>">
                </div>
                <?php endif; ?>
                <div class="article-body">
                    <?= nl2br(sanitize($article['content'])) ?>
                </div>
                <div class="article-share">
                    <span>Partager :</span>
                    <a href="#" class="share-btn facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="share-btn whatsapp"><i class="fab fa-whatsapp"></i></a>
                    <a href="#" class="share-btn twitter"><i class="fab fa-twitter"></i></a>
                </div>
            </article>
            <aside class="article-sidebar">
                <h4>Articles récents</h4>
                <?php foreach ($recentArticles as $recent): ?>
                <a href="<?= SITE_URL ?>/news-detail.php?slug=<?= sanitize($recent['slug']) ?>" class="sidebar-article">
                    <img src="<?= sanitize($recent['image']) ?>" alt="">
                    <div>
                        <h5><?= sanitize($recent['title']) ?></h5>
                        <time><?= formatDate($recent['created_at']) ?></time>
                    </div>
                </a>
                <?php endforeach; ?>
            </aside>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
