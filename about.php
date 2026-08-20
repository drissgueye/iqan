<?php
$pageTitle = 'À propos';
require_once 'includes/header.php';

try {
    $db = getDB();
    $team = $db->query("SELECT * FROM team ORDER BY sort_order ASC")->fetchAll();
} catch (PDOException $e) {
    $team = [];
}
?>

<section class="page-hero">
    <div class="container">
        <h1>À propos de IQAN Academy</h1>
        <nav class="breadcrumb">
            <a href="<?= SITE_URL ?>">Accueil</a> / <span>À propos</span>
        </nav>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="about-grid">
            <div class="about-text">
                <span class="section-tag">Notre histoire</span>
                <h2>Une vision née de la <span class="highlight">passion</span> pour l'éducation</h2>
                <p>Fondée en 2010 à Dakar, IQAN Academy est née de la volonté de Mme Aminata Diop de créer un espace d'éducation où chaque enfant sénégalais pourrait s'épanouir pleinement, en combinant les standards internationaux de la pédagogie maternelle avec les riches traditions culturelles du Sénégal.</p>
                <p>Le nom "IQAN" signifie "excellence" en arabe, reflétant notre engagement envers une éducation de qualité accessible à tous. Depuis plus de 15 ans, nous avons accueilli et formé des centaines d'enfants qui sont aujourd'hui des élèves brillants dans les meilleures écoles primaires de Dakar.</p>
            </div>
            <div class="about-images">
                <div class="about-img-main">
                    <img src="<?= SITE_URL ?>/assets/images/histoire-ecole-africaine.jpg" alt="Enfants africains sur le chemin de l'école">
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section values-section">
    <div class="container">
        <div class="section-header text-center">
            <span class="section-tag">Nos valeurs</span>
            <h2>Les piliers de notre <span class="highlight">pédagogie</span></h2>
        </div>
        <div class="values-grid">
            <div class="value-card">
                <div class="value-icon"><i class="fas fa-heart"></i></div>
                <h3>Bienveillance</h3>
                <p>Chaque enfant est unique. Nous l'accueillons avec amour et respect, en valorisant ses forces et en l'accompagnant dans ses défis.</p>
            </div>
            <div class="value-card">
                <div class="value-icon"><i class="fas fa-lightbulb"></i></div>
                <h3>Curiosité</h3>
                <p>Nous encourageons l'exploration, le questionnement et la découverte. L'apprentissage doit être une aventure joyeuse.</p>
            </div>
            <div class="value-card">
                <div class="value-icon"><i class="fas fa-hands-helping"></i></div>
                <h3>Coopération</h3>
                <p>Travailler ensemble, partager, aider l'autre. Nos activités favorisent le travail en groupe et l'entraide.</p>
            </div>
            <div class="value-card">
                <div class="value-icon"><i class="fas fa-globe-africa"></i></div>
                <h3>Identité culturelle</h3>
                <p>Fiers de nos racines sénégalaises, nous transmettons la langue wolof, les contes traditionnels et les valeurs de "Teranga".</p>
            </div>
        </div>
    </div>
</section>

<section class="section mission-section">
    <div class="container">
        <div class="mission-grid">
            <div class="mission-card">
                <i class="fas fa-bullseye"></i>
                <h3>Notre Mission</h3>
                <p>Offrir une éducation préscolaire d'excellence qui prépare les enfants à devenir des citoyens confiants, curieux et ouverts sur le monde, tout en préservant leur identité culturelle sénégalaise.</p>
            </div>
            <div class="mission-card">
                <i class="fas fa-eye"></i>
                <h3>Notre Vision</h3>
                <p>Devenir la référence en matière d'éducation maternelle au Sénégal, reconnue pour la qualité de son enseignement, l'épanouissement de ses élèves et son ancrage dans la culture locale.</p>
            </div>
        </div>
    </div>
</section>

<section class="section facilities-section">
    <div class="container">
        <div class="section-header text-center">
            <span class="section-tag">Nos installations</span>
            <h2>Un environnement <span class="highlight">idéal</span> pour apprendre</h2>
        </div>
        <div class="facilities-grid">
            <div class="facility-card">
                <img src="<?= SITE_URL ?>/assets/images/classe-maternelle.jpg" alt="Enfants africains dans une salle de classe maternelle">
                <div class="facility-info">
                    <h4>Salles de classe lumineuses</h4>
                    <p>Espaces colorés et équipés de matériel pédagogique moderne</p>
                </div>
            </div>
            <div class="facility-card">
                <img src="<?= SITE_URL ?>/assets/images/recreation-enfants-africains.jpg" alt="Enfants africains jouant dans la cour de récréation">
                <div class="facility-info">
                    <h4>Cour de récréation</h4>
                    <p>Espace extérieur sécurisé avec jeux adaptés à chaque âge</p>
                </div>
            </div>
            <div class="facility-card">
                <img src="<?= SITE_URL ?>/assets/images/bibliotheque-enfants.jpg" alt="Écolières africaines avec leurs livres">
                <div class="facility-info">
                    <h4>Bibliothèque</h4>
                    <p>Coin lecture avec des centaines de livres en français et wolof</p>
                </div>
            </div>
            <div class="facility-card">
                <img src="<?= SITE_URL ?>/assets/images/motricite-enfants.jpg" alt="Enfants africains pendant une activité de motricité">
                <div class="facility-info">
                    <h4>Salle de motricité</h4>
                    <p>Espace dédié aux activités physiques et sensorielles</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section team-section">
    <div class="container">
        <div class="section-header text-center">
            <span class="section-tag">Notre équipe</span>
            <h2>Des professionnels <span class="highlight">passionnés</span></h2>
            <p>Une équipe qualifiée et dévouée à l'épanouissement de vos enfants</p>
        </div>
        <div class="team-grid">
            <?php foreach ($team as $member): ?>
            <div class="team-card">
                <div class="team-photo">
                    <img src="<?= sanitize($member['photo']) ?>" alt="<?= sanitize($member['name']) ?>">
                </div>
                <h4><?= sanitize($member['name']) ?></h4>
                <span class="team-role"><?= sanitize($member['role']) ?></span>
                <p><?= sanitize($member['bio']) ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="cta-section">
    <div class="container">
        <div class="cta-content">
            <h2>Venez nous rencontrer !</h2>
            <p>Portes ouvertes chaque samedi de 9h à 12h. Nous serons ravis de vous accueillir.</p>
            <a href="<?= SITE_URL ?>/contact.php" class="btn btn-white">
                <i class="fas fa-calendar"></i> Prendre rendez-vous
            </a>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
