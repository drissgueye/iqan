<?php
$pageTitle = 'Inscription';
require_once 'includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $childName = trim($_POST['child_name'] ?? '');
    $childBirthdate = trim($_POST['child_birthdate'] ?? '');
    $childGender = $_POST['child_gender'] ?? '';
    $parentName = trim($_POST['parent_name'] ?? '');
    $parentEmail = trim($_POST['parent_email'] ?? '');
    $parentPhone = trim($_POST['parent_phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $program = $_POST['program'] ?? '';
    $startDate = trim($_POST['start_date'] ?? '');
    $notes = trim($_POST['notes'] ?? '');

    $errors = [];
    if (empty($childName)) $errors[] = 'Le nom de l\'enfant est requis';
    if (empty($childBirthdate)) $errors[] = 'La date de naissance est requise';
    if (!in_array($childGender, ['M', 'F'])) $errors[] = 'Le genre est requis';
    if (empty($parentName)) $errors[] = 'Le nom du parent est requis';
    if (empty($parentEmail) || !filter_var($parentEmail, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email invalide';
    if (empty($parentPhone)) $errors[] = 'Le téléphone est requis';
    if (!in_array($program, ['creche', 'petite', 'moyenne', 'grande'])) $errors[] = 'Le programme est requis';

    if (empty($errors)) {
        try {
            $db = getDB();
            $stmt = $db->prepare("INSERT INTO admissions (child_name, child_birthdate, child_gender, parent_name, parent_email, parent_phone, address, program, start_date, notes) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$childName, $childBirthdate, $childGender, $parentName, $parentEmail, $parentPhone, $address, $program, $startDate ?: null, $notes]);
            flashMessage('success', 'Votre demande d\'inscription a été envoyée avec succès ! Nous vous contacterons sous 48h.');
            redirect(SITE_URL . '/admissions.php');
        } catch (PDOException $e) {
            flashMessage('error', 'Une erreur est survenue. Veuillez réessayer.');
        }
    } else {
        flashMessage('error', implode('. ', $errors));
    }
}

$programs = [
    'creche' => 'Crèche (0-2 ans)',
    'petite' => 'Petite Section (3-4 ans)',
    'moyenne' => 'Moyenne Section (4-5 ans)',
    'grande' => 'Grande Section (5-6 ans)'
];
?>

<section class="page-hero">
    <div class="container">
        <h1>Inscription</h1>
        <nav class="breadcrumb">
            <a href="<?= SITE_URL ?>">Accueil</a> / <span>Inscription</span>
        </nav>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="admission-layout">
            <div class="admission-info">
                <span class="section-tag">Rejoignez-nous</span>
                <h2>Inscrivez votre <span class="highlight">enfant</span></h2>
                <p>Les inscriptions pour l'année scolaire 2025-2026 sont ouvertes. Remplissez le formulaire ci-contre et notre équipe vous contactera pour finaliser l'inscription.</p>

                <div class="admission-steps">
                    <h4>Processus d'inscription</h4>
                    <div class="step">
                        <div class="step-number">1</div>
                        <div>
                            <h5>Formulaire en ligne</h5>
                            <p>Remplissez le formulaire avec les informations de votre enfant</p>
                        </div>
                    </div>
                    <div class="step">
                        <div class="step-number">2</div>
                        <div>
                            <h5>Prise de contact</h5>
                            <p>Notre équipe vous contacte sous 48h pour un entretien</p>
                        </div>
                    </div>
                    <div class="step">
                        <div class="step-number">3</div>
                        <div>
                            <h5>Visite de l'école</h5>
                            <p>Venez découvrir nos installations et rencontrer l'équipe</p>
                        </div>
                    </div>
                    <div class="step">
                        <div class="step-number">4</div>
                        <div>
                            <h5>Finalisation</h5>
                            <p>Signature du contrat et paiement des frais d'inscription</p>
                        </div>
                    </div>
                </div>

                <div class="admission-docs">
                    <h4>Documents requis</h4>
                    <ul>
                        <li><i class="fas fa-file"></i> Acte de naissance de l'enfant</li>
                        <li><i class="fas fa-file"></i> Carnet de vaccination</li>
                        <li><i class="fas fa-file"></i> Certificat médical</li>
                        <li><i class="fas fa-file"></i> 2 photos d'identité</li>
                        <li><i class="fas fa-file"></i> Pièce d'identité du parent</li>
                    </ul>
                </div>
            </div>

            <div class="admission-form-wrapper">
                <form method="POST" class="admission-form">
                    <h3><i class="fas fa-child"></i> Informations de l'enfant</h3>
                    <div class="form-group">
                        <label for="child_name">Nom complet de l'enfant *</label>
                        <input type="text" id="child_name" name="child_name" required placeholder="Prénom et nom">
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="child_birthdate">Date de naissance *</label>
                            <input type="date" id="child_birthdate" name="child_birthdate" required>
                        </div>
                        <div class="form-group">
                            <label>Genre *</label>
                            <div class="radio-group">
                                <label class="radio-label">
                                    <input type="radio" name="child_gender" value="M" required> Garçon
                                </label>
                                <label class="radio-label">
                                    <input type="radio" name="child_gender" value="F"> Fille
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="program">Programme souhaité *</label>
                        <select id="program" name="program" required>
                            <option value="">Choisir un programme</option>
                            <?php foreach ($programs as $key => $label): ?>
                            <option value="<?= $key ?>"><?= $label ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="start_date">Date d'entrée souhaitée</label>
                        <input type="date" id="start_date" name="start_date">
                    </div>

                    <h3><i class="fas fa-user"></i> Informations du parent</h3>
                    <div class="form-group">
                        <label for="parent_name">Nom complet du parent *</label>
                        <input type="text" id="parent_name" name="parent_name" required placeholder="Prénom et nom">
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="parent_email">Email *</label>
                            <input type="email" id="parent_email" name="parent_email" required placeholder="votre@email.com">
                        </div>
                        <div class="form-group">
                            <label for="parent_phone">Téléphone *</label>
                            <input type="tel" id="parent_phone" name="parent_phone" required placeholder="+221 XX XXX XX XX">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="address">Adresse</label>
                        <textarea id="address" name="address" rows="2" placeholder="Votre adresse à Dakar"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="notes">Message / Remarques</label>
                        <textarea id="notes" name="notes" rows="3" placeholder="Informations complémentaires..."></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block">
                        <i class="fas fa-paper-plane"></i> Envoyer la demande d'inscription
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
