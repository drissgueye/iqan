<?php
/**
 * IQAN Academy - Script d'installation
 * Exécutez ce fichier une seule fois pour créer la base de données
 * Accédez à : http://localhost/sites/iqan/install.php
 */

require_once __DIR__ . '/config/database.php';

$success = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' || isset($_GET['auto'])) {
    try {
        $pdo = new PDO(
            'mysql:host=' . DB_HOST . ';charset=' . DB_CHARSET,
            DB_USER,
            DB_PASS,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );

        $sql = file_get_contents(__DIR__ . '/database/schema.sql');
        $statements = array_filter(array_map('trim', explode(';', $sql)));

        foreach ($statements as $statement) {
            if (!empty($statement)) {
                $pdo->exec($statement);
            }
        }

        $success = true;
    } catch (PDOException $e) {
        $error = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Installation | IQAN Academy</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Nunito', sans-serif;
            min-height: 100vh;
            display: flex; align-items: center; justify-content: center;
            background: linear-gradient(135deg, #2D3436, #E8734A);
            color: #2D3436;
        }
        .install-card {
            background: white; border-radius: 16px;
            padding: 48px; max-width: 500px; width: 90%;
            box-shadow: 0 20px 60px rgba(0,0,0,0.2);
            text-align: center;
        }
        h1 { font-size: 1.8rem; margin-bottom: 8px; }
        .subtitle { color: #636E72; margin-bottom: 32px; }
        .icon { font-size: 3rem; margin-bottom: 16px; }
        .success { color: #4CAF7A; }
        .error { color: #E74C3C; }
        .btn {
            display: inline-block; padding: 14px 32px;
            background: #E8734A; color: white;
            border: none; border-radius: 30px;
            font-family: inherit; font-size: 1rem; font-weight: 700;
            cursor: pointer; text-decoration: none; margin-top: 16px;
        }
        .btn:hover { background: #D05A32; }
        .info { background: #F8F9FA; padding: 16px; border-radius: 8px; margin: 20px 0; text-align: left; font-size: 0.9rem; }
        .info strong { display: block; margin-bottom: 4px; }
    </style>
</head>
<body>
    <div class="install-card">
        <?php if ($success): ?>
            <div class="icon success">&#10004;</div>
            <h1>Installation réussie !</h1>
            <p class="subtitle">La base de données IQAN Academy a été créée avec succès.</p>
            <div class="info">
                <strong>Accès administration :</strong>
                URL : <?= SITE_URL ?>/admin/<br>
                Utilisateur : admin<br>
                Mot de passe : password
            </div>
            <a href="<?= SITE_URL ?>" class="btn">Visiter le site</a>
            <a href="<?= SITE_URL ?>/admin/" class="btn" style="background:#4CAF7A;margin-left:8px;">Administration</a>
        <?php elseif ($error): ?>
            <div class="icon error">&#10008;</div>
            <h1>Erreur d'installation</h1>
            <p class="subtitle"><?= htmlspecialchars($error) ?></p>
            <p style="font-size:0.9rem;color:#636E72;margin-top:12px;">Vérifiez que WAMP/MySQL est démarré et que les identifiants dans config/database.php sont corrects.</p>
            <form method="POST"><button type="submit" class="btn">Réessayer</button></form>
        <?php else: ?>
            <div class="icon">&#127793;</div>
            <h1>IQAN Academy</h1>
            <p class="subtitle">Installation de la base de données</p>
            <p style="margin-bottom:24px;color:#636E72;">Cliquez ci-dessous pour créer la base de données et insérer les données de démonstration.</p>
            <form method="POST">
                <button type="submit" class="btn">Installer maintenant</button>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>
