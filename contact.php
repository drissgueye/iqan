<?php
$pageTitle = 'Contact';
require_once 'includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    $errors = [];
    if (empty($name)) $errors[] = 'Le nom est requis';
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email invalide';
    if (empty($subject)) $errors[] = 'Le sujet est requis';
    if (empty($message)) $errors[] = 'Le message est requis';

    if (empty($errors)) {
        try {
            $db = getDB();
            $stmt = $db->prepare("INSERT INTO messages (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$name, $email, $phone, $subject, $message]);
            flashMessage('success', 'Votre message a été envoyé avec succès ! Nous vous répondrons dans les plus brefs délais.');
            redirect(SITE_URL . '/contact.php');
        } catch (PDOException $e) {
            flashMessage('error', 'Une erreur est survenue. Veuillez réessayer.');
        }
    } else {
        flashMessage('error', implode('. ', $errors));
    }
}
?>

<section class="page-hero">
    <div class="container">
        <h1>Contactez-nous</h1>
        <nav class="breadcrumb">
            <a href="<?= SITE_URL ?>">Accueil</a> / <span>Contact</span>
        </nav>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="contact-grid">
            <div class="contact-info">
                <span class="section-tag">Restons en contact</span>
                <h2>Nous sommes à votre <span class="highlight">écoute</span></h2>
                <p>N'hésitez pas à nous contacter pour toute question concernant nos programmes, les inscriptions ou pour planifier une visite de notre établissement.</p>

                <div class="contact-cards">
                    <div class="contact-card">
                        <div class="contact-icon"><i class="fas fa-map-marker-alt"></i></div>
                        <div>
                            <h4>Adresse</h4>
                            <p><?= SITE_ADDRESS ?></p>
                        </div>
                    </div>
                    <div class="contact-card">
                        <div class="contact-icon"><i class="fas fa-phone"></i></div>
                        <div>
                            <h4>Téléphone</h4>
                            <p><?= SITE_PHONE ?></p>
                        </div>
                    </div>
                    <div class="contact-card">
                        <div class="contact-icon"><i class="fas fa-envelope"></i></div>
                        <div>
                            <h4>Email</h4>
                            <p><?= SITE_EMAIL ?></p>
                        </div>
                    </div>
                    <div class="contact-card">
                        <div class="contact-icon"><i class="fas fa-clock"></i></div>
                        <div>
                            <h4>Horaires</h4>
                            <p>Lun - Ven : 7h30 - 17h30<br>Sam : 9h - 12h (Portes ouvertes)</p>
                        </div>
                    </div>
                </div>

                <div class="contact-social">
                    <h4>Suivez-nous</h4>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-whatsapp"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>

            <div class="contact-form-wrapper">
                <form method="POST" class="contact-form">
                    <h3>Envoyez-nous un message</h3>
                    <div class="form-group">
                        <label for="name">Nom complet *</label>
                        <input type="text" id="name" name="name" required placeholder="Votre nom">
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="email">Email *</label>
                            <input type="email" id="email" name="email" required placeholder="votre@email.com">
                        </div>
                        <div class="form-group">
                            <label for="phone">Téléphone</label>
                            <input type="tel" id="phone" name="phone" placeholder="+221 XX XXX XX XX">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="subject">Sujet *</label>
                        <select id="subject" name="subject" required>
                            <option value="">Choisir un sujet</option>
                            <option value="Inscription">Demande d'inscription</option>
                            <option value="Visite">Planifier une visite</option>
                            <option value="Information">Demande d'information</option>
                            <option value="Autre">Autre</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="message">Message *</label>
                        <textarea id="message" name="message" rows="5" required placeholder="Votre message..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">
                        <i class="fas fa-paper-plane"></i> Envoyer le message
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<section class="map-section">
    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3859.8099999999997!2d-17.467686!3d14.716677!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMTQuNzE2Njc3LC0xNy40Njc2ODY!5e0!3m2!1sfr!2ssn!4v1234567890" width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
</section>

<?php require_once 'includes/footer.php'; ?>
