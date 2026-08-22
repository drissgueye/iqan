<?php

require_once __DIR__ . '/config/database.php';

$db = getDB();

$password = 'Iqan@2026';
$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $db->prepare("UPDATE admins SET password = ? WHERE username = 'admin'");
$stmt->execute([$hash]);

echo "Mot de passe réinitialisé.";