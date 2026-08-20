<?php
$pageTitle = 'Galerie';
require_once 'includes/header.php';

$category = $_GET['category'] ?? 'all';

try {
    $db = getDB();
    if ($category === 'all') {
        $photos = $db->query("SELECT * FROM gallery ORDER BY sort_order ASC")->fetchAll();
    } else {
        $stmt = $db->prepare("SELECT * FROM gallery WHERE category = ? ORDER BY sort_order ASC");
        $stmt->execute([$category]);
        $photos = $stmt->fetchAll();
    }
} catch (PDOException $e) {
    $photos = [];
}

$categories = [
    'all' => 'Toutes',
    'activites' => 'Activités',
    'classes' => 'Classes',
    'evenements' => 'Événements',
    'installations' => 'Installations'
];
?>

<section class="page-hero">
    <div class="container">
        <h1>Galerie Photos</h1>
        <nav class="breadcrumb">
            <a href="<?= SITE_URL ?>">Accueil</a> / <span>Galerie</span>
        </nav>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="gallery-filters">
            <?php foreach ($categories as $key => $label): ?>
            <a href="?category=<?= $key ?>" class="filter-btn <?= $category === $key ? 'active' : '' ?>">
                <?= $label ?>
            </a>
            <?php endforeach; ?>
        </div>

        <div class="gallery-grid gallery-full">
            <?php foreach ($photos as $i => $photo): ?>
            <div class="gallery-item" data-aos="zoom-in" data-aos-delay="<?= ($i % 4) * 100 ?>">
                <img src="<?= sanitize($photo['image']) ?>" alt="<?= sanitize($photo['title']) ?>" loading="lazy" data-lightbox="<?= sanitize($photo['image']) ?>">
                <div class="gallery-overlay">
                    <h4><?= sanitize($photo['title']) ?></h4>
                    <p><?= sanitize($photo['description']) ?></p>
                    <button class="gallery-zoom" data-src="<?= sanitize($photo['image']) ?>">
                        <i class="fas fa-search-plus"></i>
                    </button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <?php if (empty($photos)): ?>
        <div class="empty-state">
            <i class="fas fa-images"></i>
            <p>Aucune photo dans cette catégorie pour le moment.</p>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- Lightbox -->
<div class="lightbox" id="lightbox">
    <button class="lightbox-close">&times;</button>
    <img src="" alt="" id="lightbox-img">
</div>

<?php require_once 'includes/footer.php'; ?>
