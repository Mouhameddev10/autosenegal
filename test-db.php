<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<!DOCTYPE html>
<html lang='fr'>
<head>
    <meta charset='UTF-8'>
    <title>Test Connexion DB</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 700px; margin: 50px auto; padding: 20px; }
        .success { color: #4CAF50; font-weight: bold; }
        .error { color: #f44336; font-weight: bold; }
        .info { color: #2196F3; }
    </style>
</head>
<body>
    <h1>Test de Connexion à MySQL</h1>
    <hr>";

// Test 1: Connexion sans base de données
echo "<h3>1/3 - Connexion à MySQL...</h3>";
try {
    $pdo = new PDO("mysql:host=localhost;charset=utf8mb4", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<p class='success'>✓ Connexion MySQL réussie !</p>";
} catch (PDOException $e) {
    echo "<p class='error'>✗ Erreur de connexion à MySQL : " . $e->getMessage() . "</p>";
    echo "<p class='info'>Vérifiez que MySQL est bien démarré dans XAMPP Control Panel !</p>";
    exit;
}

// Test 2: Vérifier si la base existe
echo "<h3>2/3 - Vérification de la base de données...</h3>";
try {
    $check = $pdo->query("SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = 'luxe_auto_db'");
    if ($check->rowCount() > 0) {
        echo "<p class='success'>✓ La base de données 'luxe_auto_db' existe !</p>";
        echo "<p><a href='admin.php'>Aller à l'admin</a> | <a href='index.php'>Aller au site</a></p>";
    } else {
        echo "<p class='info'>✗ La base de données n'existe pas.</p>";
        echo "<p><a href='install.php'>Cliquez ici pour créer la base de données</a></p>";
    }
} catch (PDOException $e) {
    echo "<p class='error'>✗ Erreur : " . $e->getMessage() . "</p>";
}

echo "</body></html>";
