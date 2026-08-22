<?php

$pageTitle = 'Accueil';

require_once 'includes/header.php';

try {

    $db = getDB();

    // Slides du Hero
    $sliders = $db->query("
        SELECT *
        FROM sliders
        WHERE published = 1
        ORDER BY sort_order ASC, id ASC
    ")->fetchAll();

    // Actualités
    $news = $db->query("
        SELECT *
        FROM news
        WHERE published = 1
        ORDER BY created_at DESC
        LIMIT 3
    ")->fetchAll();

    // Témoignages
    $testimonials = $db->query("
        SELECT *
        FROM testimonials
        WHERE published = 1
        ORDER BY created_at DESC
        LIMIT 3
    ")->fetchAll();

    // Galerie
    $gallery = $db->query("
        SELECT *
        FROM gallery
        ORDER BY sort_order ASC
        LIMIT 6
    ")->fetchAll();

} catch (PDOException $e) {

    $sliders = [];
    $news = [];
    $testimonials = [];
    $gallery = [];

}
?>

<!-- Hero Section -->
<!-- Hero Slider -->
<!-- Hero Slider -->
<section class="hero hero-slider">

    <?php if (!empty($sliders)): ?>

        <div class="hero-slides">

            <?php foreach ($sliders as $index => $slide): ?>

                <?php
                // Chemin de l'image locale
                $imagePath = SITE_URL . '/' . ltrim($slide['image'], '/');
                ?>

                <div
                    class="hero-slide <?= $index === 0 ? 'active' : '' ?>"
                    data-duration="<?= (int)($slide['duration'] ?? 5000) ?>"
                    style="background-image: url('<?= htmlspecialchars($imagePath, ENT_QUOTES, 'UTF-8') ?>');"
                >

                    <!-- Voile avec la couleur primaire -->
                    <div class="hero-overlay"></div>

                    <!-- Contenu du slide -->
                    <div class="container hero-content">

                        <div class="hero-badge">
                            <i class="fas fa-star"></i>
                            Maternelle d'excellence au Sénégal
                        </div>

                        <?php if (!empty($slide['title'])): ?>
                            <h1>
                                <?= sanitize($slide['title']) ?>
                            </h1>
                        <?php endif; ?>

                        <?php if (!empty($slide['subtitle'])): ?>
                            <p class="hero-subtitle">
                                <?= sanitize($slide['subtitle']) ?>
                            </p>
                        <?php endif; ?>

                        <div class="hero-buttons">

                            <?php if (!empty($slide['button_text'])): ?>
                                <a
                                    href="<?= sanitize($slide['button_link'] ?? '#') ?>"
                                    class="btn btn-primary"
                                >
                                    <i class="fas fa-arrow-right"></i>
                                    <?= sanitize($slide['button_text']) ?>
                                </a>
                            <?php endif; ?>

                            <a
                                href="<?= SITE_URL ?>/about.php"
                                class="btn btn-outline"
                            >
                                <i class="fas fa-play-circle"></i>
                                Découvrir notre école
                            </a>

                        </div>

                        <!-- Statistiques -->
                        <div class="hero-stats">

                            <div class="stat">
                                <span class="stat-number">150+</span>
                                <span class="stat-label">
                                    Enfants accueillis
                                </span>
                            </div>

                            <div class="stat">
                                <span class="stat-number">15+</span>
                                <span class="stat-label">
                                    Années d'expérience
                                </span>
                            </div>

                            <div class="stat">
                                <span class="stat-number">12</span>
                                <span class="stat-label">
                                    Enseignants qualifiés
                                </span>
                            </div>

                            <div class="stat">
                                <span class="stat-number">4</span>
                                <span class="stat-label">
                                    Niveaux d'âge
                                </span>
                            </div>

                        </div>

                    </div>

                    <!-- Formes décoratives -->
                    <div class="hero-shapes">
                        <div class="shape shape-1"></div>
                        <div class="shape shape-2"></div>
                        <div class="shape shape-3"></div>
                    </div>

                </div>

            <?php endforeach; ?>

        </div>

        <?php if (count($sliders) > 1): ?>

            <!-- Bouton précédent -->
            <button
                class="hero-prev"
                type="button"
                aria-label="Slide précédente"
            >
                <i class="fas fa-chevron-left"></i>
            </button>

            <!-- Bouton suivant -->
            <button
                class="hero-next"
                type="button"
                aria-label="Slide suivante"
            >
                <i class="fas fa-chevron-right"></i>
            </button>

            <!-- Indicateurs -->
            <div class="hero-dots">

                <?php foreach ($sliders as $index => $slide): ?>

                    <button
                        type="button"
                        class="hero-dot <?= $index === 0 ? 'active' : '' ?>"
                        data-slide="<?= $index ?>"
                        aria-label="Aller au slide <?= $index + 1 ?>"
                    ></button>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    <?php else: ?>

        <!-- Aucun slider -->
        <div
            class="hero-slide active"
            style="background-image: url('<?= SITE_URL ?>/assets/images/hero-default.jpg');"
        >

            <div class="hero-overlay"></div>

            <div class="container hero-content">

                <div class="hero-badge">
                    <i class="fas fa-star"></i>
                    Maternelle d'excellence au Sénégal
                </div>

                <h1>
                    Bienvenue à
                    <span class="highlight">IQAN Academy</span>
                </h1>

                <p class="hero-subtitle">
                    Un jardin d'enfants où chaque petit champion
                    grandit, apprend et s'épanouit dans la joie et la bienveillance.
                </p>

                <div class="hero-buttons">

                    <a
                        href="<?= SITE_URL ?>/admissions.php"
                        class="btn btn-primary"
                    >
                        <i class="fas fa-pencil-alt"></i>
                        Inscrire mon enfant
                    </a>

                    <a
                        href="<?= SITE_URL ?>/about.php"
                        class="btn btn-outline"
                    >
                        <i class="fas fa-play-circle"></i>
                        Découvrir notre école
                    </a>

                </div>

            </div>

        </div>

    <?php endif; ?>

</section>

<!-- About Preview -->
<section class="section about-preview">
    <div class="container">
        <div class="about-grid">
            <div class="about-images">
                <div class="about-img-main">
                    <img src="https://images.unsplash.com/photo-1587654780291-39c9404d746b?w=600" alt="Activités à IQAN Academy">
                </div>
                <div class="about-img-secondary">
                    <img src="https://images.unsplash.com/photo-1516627145497-ae6968895b74?w=400" alt="Atelier créatif">
                </div>
                <div class="about-experience">
                    <span class="exp-number">15+</span>
                    <span class="exp-text">Ans d'excellence</span>
                </div>
            </div>
            <div class="about-text">
                <span class="section-tag">Qui sommes-nous ?</span>
                <h2>Éduquer avec <span class="highlight">amour</span> et <span class="highlight">passion</span></h2>
                <p>IQAN Academy est une maternelle privée située à Dakar, dédiée à l'épanouissement des enfants de 0 à 6 ans. Notre approche pédagogique allie les meilleures pratiques internationales aux valeurs culturelles sénégalaises.</p>
                <div class="about-features">
                    <div class="feature-item">
                        <div class="feature-icon"><i class="fas fa-heart"></i></div>
                        <div>
                            <h4>Environnement bienveillant</h4>
                            <p>Un cadre chaleureux et sécurisé pour chaque enfant</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon"><i class="fas fa-book-open"></i></div>
                        <div>
                            <h4>Pédagogie active</h4>
                            <p>Apprendre par le jeu, l'expérimentation et la découverte</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon"><i class="fas fa-globe-africa"></i></div>
                        <div>
                            <h4>Racines sénégalaises</h4>
                            <p>Valorisation de la culture wolof, français bilingue</p>
                        </div>
                    </div>
                </div>
                <a href="<?= SITE_URL ?>/about.php" class="btn btn-primary">En savoir plus</a>
            </div>
        </div>
    </div>
</section>

<!-- Programs Section -->
<section class="section programs-section">
    <div class="container">
        <div class="section-header text-center">
            <span class="section-tag">Nos Programmes</span>
            <h2>Un parcours adapté à chaque <span class="highlight">âge</span></h2>
            <p>De la crèche à la grande section, nous accompagnons chaque enfant dans son développement</p>
        </div>
        <div class="programs-grid">
            <div class="program-card" data-aos="fade-up">
                <div class="program-icon creche"><i class="fas fa-baby"></i></div>
                <h3>Crèche</h3>
                <span class="program-age">0 - 2 ans</span>
                <p>Accueil bienveillant des tout-petits avec activités d'éveil sensoriel et motricité.</p>
                <ul>
                    <li><i class="fas fa-check"></i> Éveil sensoriel</li>
                    <li><i class="fas fa-check"></i> Motricité fine</li>
                    <li><i class="fas fa-check"></i> Socialisation</li>
                </ul>
                <a href="<?= SITE_URL ?>/programs.php#creche" class="program-link">En savoir plus <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="program-card featured" data-aos="fade-up" data-aos-delay="100">
                <div class="program-badge">Populaire</div>
                <div class="program-icon petite"><i class="fas fa-child"></i></div>
                <h3>Petite Section</h3>
                <span class="program-age">3 - 4 ans</span>
                <p>Premiers pas vers l'autonomie avec langage, arts plastiques et jeux éducatifs.</p>
                <ul>
                    <li><i class="fas fa-check"></i> Langage oral</li>
                    <li><i class="fas fa-check"></i> Arts plastiques</li>
                    <li><i class="fas fa-check"></i> Jeux éducatifs</li>
                </ul>
                <a href="<?= SITE_URL ?>/programs.php#petite" class="program-link">En savoir plus <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="program-card" data-aos="fade-up" data-aos-delay="200">
                <div class="program-icon moyenne"><i class="fas fa-puzzle-piece"></i></div>
                <h3>Moyenne Section</h3>
                <span class="program-age">4 - 5 ans</span>
                <p>Développement logique, sciences naturelles et initiation à la lecture.</p>
                <ul>
                    <li><i class="fas fa-check"></i> Logique & maths</li>
                    <li><i class="fas fa-check"></i> Sciences nature</li>
                    <li><i class="fas fa-check"></i> Initiation lecture</li>
                </ul>
                <a href="<?= SITE_URL ?>/programs.php#moyenne" class="program-link">En savoir plus <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="program-card" data-aos="fade-up" data-aos-delay="300">
                <div class="program-icon grande"><i class="fas fa-graduation-cap"></i></div>
                <h3>Grande Section</h3>
                <span class="program-age">5 - 6 ans</span>
                <p>Préparation complète à l'entrée en primaire : lecture, écriture, calcul.</p>
                <ul>
                    <li><i class="fas fa-check"></i> Lecture-écriture</li>
                    <li><i class="fas fa-check"></i> Calcul</li>
                    <li><i class="fas fa-check"></i> Préparation CP</li>
                </ul>
                <a href="<?= SITE_URL ?>/programs.php#grande" class="program-link">En savoir plus <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="section why-section">
    <div class="container">
        <div class="section-header text-center">
            <span class="section-tag">Pourquoi nous choisir ?</span>
            <h2>Ce qui rend IQAN Academy <span class="highlight">unique</span></h2>
        </div>
        <div class="why-grid">
            <div class="why-card">
                <div class="why-icon"><i class="fas fa-shield-alt"></i></div>
                <h4>Sécurité maximale</h4>
                <p>Installations sécurisées, personnel formé aux premiers secours</p>
            </div>
            <div class="why-card">
                <div class="why-icon"><i class="fas fa-utensils"></i></div>
                <h4>Repas équilibrés</h4>
                <p>Menus préparés sur place avec produits locaux frais</p>
            </div>
            <div class="why-card">
                <div class="why-icon"><i class="fas fa-users"></i></div>
                <h4>Petits groupes</h4>
                <p>Maximum 20 enfants par classe pour un suivi personnalisé</p>
            </div>
            <div class="why-card">
                <div class="why-icon"><i class="fas fa-music"></i></div>
                <h4>Activités variées</h4>
                <p>Musique, danse, théâtre, sports et arts plastiques</p>
            </div>
            <div class="why-card">
                <div class="why-icon"><i class="fas fa-language"></i></div>
                <h4>Bilinguisme</h4>
                <p>Français et wolof pour une ouverture culturelle</p>
            </div>
            <div class="why-card">
                <div class="why-icon"><i class="fas fa-bus"></i></div>
                <h4>Transport scolaire</h4>
                <p>Service de navette disponible dans Dakar</p>
            </div>
        </div>
    </div>
</section>

<!-- Gallery Preview -->
<section class="section gallery-preview">
    <div class="container">
        <div class="section-header text-center">
            <span class="section-tag">Galerie</span>
            <h2>La vie à <span class="highlight">IQAN Academy</span></h2>
        </div>
        <div class="gallery-grid">
            <?php foreach ($gallery as $i => $item): ?>
            <div class="gallery-item" data-aos="zoom-in" data-aos-delay="<?= $i * 100 ?>">
                <img src="<?= sanitize($item['image']) ?>" alt="<?= sanitize($item['title']) ?>" loading="lazy">
                <div class="gallery-overlay">
                    <h4><?= sanitize($item['title']) ?></h4>
                    <span><?= sanitize($item['category']) ?></span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center" style="margin-top: 2rem;">
            <a href="<?= SITE_URL ?>/gallery.php" class="btn btn-primary">Voir toute la galerie</a>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="section testimonials-section">
    <div class="container">
        <div class="section-header text-center">
            <span class="section-tag">Témoignages</span>
            <h2>Ce que disent les <span class="highlight">parents</span></h2>
        </div>
        <div class="testimonials-slider">
            <?php foreach ($testimonials as $t): ?>
            <div class="testimonial-card">
                <div class="testimonial-stars">
                    <?php for ($i = 0; $i < $t['rating']; $i++): ?>
                    <i class="fas fa-star"></i>
                    <?php endfor; ?>
                </div>
                <p class="testimonial-text">"<?= sanitize($t['content']) ?>"</p>
                <div class="testimonial-author">
                    <div class="author-avatar"><i class="fas fa-user"></i></div>
                    <span><?= sanitize($t['parent_name']) ?></span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- News Section -->
<section class="section news-section">
    <div class="container">
        <div class="section-header text-center">
            <span class="section-tag">Actualités</span>
            <h2>Dernières <span class="highlight">nouvelles</span></h2>
        </div>
        <div class="news-grid">
            <?php foreach ($news as $article): ?>
            <article class="news-card">
                <div class="news-image">
                    <img src="<?= sanitize($article['image']) ?>" alt="<?= sanitize($article['title']) ?>" loading="lazy">
                    <span class="news-category"><?= sanitize($article['category']) ?></span>
                </div>
                <div class="news-content">
                    <time><?= formatDate($article['created_at']) ?></time>
                    <h3><a href="<?= SITE_URL ?>/news-detail.php?slug=<?= sanitize($article['slug']) ?>"><?= sanitize($article['title']) ?></a></h3>
                    <p><?= sanitize($article['excerpt']) ?></p>
                    <a href="<?= SITE_URL ?>/news-detail.php?slug=<?= sanitize($article['slug']) ?>" class="read-more">Lire la suite <i class="fas fa-arrow-right"></i></a>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
        <div class="text-center" style="margin-top: 2rem;">
            <a href="<?= SITE_URL ?>/news.php" class="btn btn-outline">Toutes les actualités</a>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container">
        <div class="cta-content">
            <h2>Prêt à inscrire votre enfant ?</h2>
            <p>Les inscriptions pour l'année scolaire 2025-2026 sont ouvertes. Places limitées !</p>
            <div class="cta-buttons">
                <a href="<?= SITE_URL ?>/admissions.php" class="btn btn-white">
                    <i class="fas fa-pencil-alt"></i> Demande d'inscription
                </a>
                <a href="<?= SITE_URL ?>/contact.php" class="btn btn-outline-white">
                    <i class="fas fa-phone"></i> Nous contacter
                </a>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
