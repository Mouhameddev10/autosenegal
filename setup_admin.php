<?php
/**
 * Script pour configurer l'utilisateur admin
 * Exécutez ce fichier une fois avant d'utiliser l'admin
 */

require_once 'config.php';

$db = getDB();

// Nouveau mot de passe
$newPassword = 'admin123';
$hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

echo "<!DOCTYPE html>
<html lang='fr'>
<head>
    <meta charset='UTF-8'>
    <title>Configuration Admin</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background: linear-gradient(135deg, #0A0A0A, #000000);
            color: white;
            min-height: 100vh;
        }
        .success { color: #4CAF50; }
        .info { color: #00D4FF; }
        .card {
            background: rgba(255,255,255,0.05);
            padding: 30px;
            border-radius: 15px;
            border: 1px solid rgba(255,255,255,0.1);
        }
        .btn {
            display: inline-block;
            padding: 12px 24px;
            background: #00D4FF;
            color: #0A0A0A;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class='card'>
        <h1 style='color: #00D4FF; text-align: center;'>Configuration Admin</h1>
        <hr style='border-color: rgba(255,255,255,0.1); margin: 20px 0;'>";

// Mettre à jour ou insérer l'utilisateur admin
$stmt = $db->prepare("SELECT id FROM users WHERE username = ?");
$stmt->execute(['admin']);
$existing = $stmt->fetch();

if ($existing) {
    $stmt = $db->prepare("UPDATE users SET password = ? WHERE username = ?");
    $stmt->execute([$hashedPassword, 'admin']);
    echo "<p class='success'><strong>✓ Mot de passe admin mis à jour avec succès!</strong></p>";
} else {
    $stmt = $db->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
    $stmt->execute(['admin', 'admin@luxeauto.sn', $hashedPassword, 'admin']);
    echo "<p class='success'><strong>✓ Utilisateur admin créé avec succès!</strong></p>";
}

echo "
        <hr style='border-color: rgba(255,255,255,0.1); margin: 20px 0;'>
        <h3 class='info'>Identifiants de connexion :</h3>
        <ul style='list-style: none; padding: 0;'>
            <li style='margin: 10px 0;'><strong>Nom d'utilisateur :</strong> admin</li>
            <li style='margin: 10px 0;'><strong>Mot de passe :</strong> " . htmlspecialchars($newPassword) . "</li>
        </ul>
        <a href='admin.php' class='btn'>Aller au panneau d'administration</a>
        <hr style='border-color: rgba(255,255,255,0.1); margin: 20px 0;'>
        <p style='color: #ff9800;'><strong>⚠️ Important :</strong> Supprimez ce fichier (setup_admin.php) après utilisation pour des raisons de sécurité.</p>
    </div>
</body>
</html>";
