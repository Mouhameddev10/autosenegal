<?php
/**
 * Installation automatique de la base de données
 */

// Configuration initiale (sans base de données)
$host = 'localhost';
$user = 'root';
$pass = '';

try {
    // Connexion sans base de données
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "<!DOCTYPE html>
<html lang='fr'>
<head>
    <meta charset='UTF-8'>
    <title>Installation - Luxe Auto</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 700px;
            margin: 50px auto;
            padding: 20px;
            background: linear-gradient(135deg, #0A0A0A, #000000);
            color: white;
            min-height: 100vh;
        }
        .success { color: #4CAF50; }
        .error { color: #f44336; }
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
        .step { margin: 15px 0; padding: 10px; border-left: 3px solid #00D4FF; padding-left: 15px; }
    </style>
</head>
<body>
    <div class='card'>
        <h1 style='color: #00D4FF; text-align: center;'>Installation Luxe Auto</h1>
        <hr style='border-color: rgba(255,255,255,0.1); margin: 20px 0;'>";

    // Étape 1: Créer la base de données
    echo "<div class='step'><strong>1/4</strong> Création de la base de données... ";
    $pdo->exec("CREATE DATABASE IF NOT EXISTS luxe_auto_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "<span class='success'>✓ OK</span></div>";

    // Étape 2: Sélectionner la base de données
    $pdo->exec("USE luxe_auto_db");
    echo "<div class='step'><strong>2/4</strong> Sélection de la base de données... <span class='success'>✓ OK</span></div>";

    // Étape 3: Créer les tables
    echo "<div class='step'><strong>3/4</strong> Création des tables... ";
    
    // Table users
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        email VARCHAR(100),
        password VARCHAR(255) NOT NULL,
        role ENUM('admin', 'client') DEFAULT 'client',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    // Table voitures
    $pdo->exec("CREATE TABLE IF NOT EXISTS voitures (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        price DECIMAL(15, 2) NOT NULL,
        description TEXT,
        category VARCHAR(50),
        image TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    // Table rendezvous
    $pdo->exec("CREATE TABLE IF NOT EXISTS rendezvous (
        id INT AUTO_INCREMENT PRIMARY KEY,
        voiture_id INT NOT NULL,
        customer_name VARCHAR(255) NOT NULL,
        customer_phone VARCHAR(50),
        customer_email VARCHAR(100),
        appointment_date DATE NOT NULL,
        appointment_time TIME NOT NULL,
        status ENUM('pending', 'confirmed', 'cancelled') DEFAULT 'pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (voiture_id) REFERENCES voitures(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    // Table commandes
    $pdo->exec("CREATE TABLE IF NOT EXISTS commandes (
        id INT AUTO_INCREMENT PRIMARY KEY,
        customer_name VARCHAR(255) NOT NULL,
        customer_phone VARCHAR(50),
        customer_email VARCHAR(100),
        items TEXT NOT NULL,
        total DECIMAL(15, 2) NOT NULL,
        status ENUM('pending', 'processed', 'cancelled') DEFAULT 'pending',
        session_id VARCHAR(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    echo "<span class='success'>✓ OK</span></div>";

    // Étape 4: Insérer les voitures initiales et l'admin
    echo "<div class='step'><strong>4/4</strong> Insertion des données initiales... ";

    // Vérifier si les voitures existent déjà
    $check = $pdo->query("SELECT COUNT(*) FROM voitures")->fetchColumn();
    if ($check == 0) {
        $voitures = [
            ['Mercedes-Benz G63 AMG', 85000000, 'SUV de luxe allemand avec moteur V8 biturbo de 5.5L, 577 chevaux, intérieur en cuir Nappa, système audio Burmester.', 'SUV', 'https://images.unsplash.com/photo-1617654112369-920fb567b0b6?w=800&q=80'],
            ['BMW M8 Competition', 92000000, 'Berline sportive haute performance avec moteur V8 biturbo de 4.4L, 625 chevaux, transmission automatique 8 vitesses.', 'Sport', 'https://images.unsplash.com/photo-1549924231-f129b911e442?w=800&q=80'],
            ['Audi RS7 Sportback', 78000000, 'Gran Turismo luxueux avec moteur V8 biturbo de 4.0L, 590 chevaux, design sportif et élégant.', 'GT', 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?w=800&q=80'],
            ['Porsche 911 Turbo S', 110000000, 'Sportive iconique avec moteur flat-6 biturbo de 3.8L, 650 chevaux, accélération 0-100 km/h en 2.8 secondes.', 'Sport', 'https://images.unsplash.com/photo-1583121274602-3e2820c69888?w=800&q=80'],
            ['McLaren 720S', 125000000, 'Supercar britannique à moteur V8 biturbo de 4.0L, 720 ch, châssis Monocage II, aérodynamique active et accélération 0-100 km/h en 2,9 s.', 'Sport', 'https://images.unsplash.com/photo-1544636331-e26879cd4d9b?w=800&q=80'],
            ['Mercedes-AMG SL 63', 98000000, 'Roadster V8 biturbo AMG, 585 ch, toit rigide repliable, habitacle numérique MBUX et sonorité sport signature AMG.', 'Sport', 'https://images.unsplash.com/photo-1618843479313-40f8afb4b4d8?w=800&q=80'],
            ['Tesla Model S Plaid', 72000000, 'Berline électrique tri-moteur, plus de 1000 ch cumulés, transmission intégrale, Autopilot et intérieur minimaliste premium.', 'Électrique', 'https://images.unsplash.com/photo-1560958089-b8a1929cea89?w=800&q=80'],
            ['Aston Martin DB11', 118000000, 'GT anglais au V8 biturbo AMG ou V12, design aluminium, habitacle cuir artisanal et sonorité distincte Aston Martin.', 'GT', 'https://images.unsplash.com/photo-1568605117036-5fe5e7bab0b7?w=800&q=80'],
            ['Range Rover Sport SVR', 92000000, 'SUV haute performance V8 suralimenté, suspension pneumatique, modes terrain avancés et finitions HSE.', 'SUV', 'https://images.unsplash.com/photo-1519641471654-76ce0107ad1b?w=800&q=80'],
            ['Chevrolet Corvette Stingray', 68000000, 'Sportive américaine mid-engine V8 6.2L, architecture monocoque, boîte robotisée à double embrayage et design agressif.', 'Sport', 'https://images.unsplash.com/photo-1494976388531-d1058494cdd8?w=800&q=80'],
            ['Bentley Flying Spur', 135000000, 'Berline de luxe W12 ou V8, quatre roues motrices, intérieur sur mesure Mulliner et confort de route exceptionnel.', 'GT', 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=800&q=80'],
            ['Porsche Taycan Turbo S', 105000000, 'Berline électrique sportive, 761 ch en overboost, charge rapide 800V, tenue de route Porsche et finition cuir partielle.', 'Électrique', 'https://images.unsplash.com/photo-1606664515524-ed2f786a0bd6?w=800&q=80']
        ];

        $stmt = $pdo->prepare("INSERT INTO voitures (name, price, description, category, image) VALUES (?, ?, ?, ?, ?)");
        foreach ($voitures as $v) {
            $stmt->execute($v);
        }
    }

    // Créer/mettre à jour l'admin
    $adminPassword = 'admin123';
    $hashedPassword = password_hash($adminPassword, PASSWORD_DEFAULT);
    
    $checkAdmin = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $checkAdmin->execute(['admin']);
    if ($checkAdmin->fetch()) {
        $updateAdmin = $pdo->prepare("UPDATE users SET password = ? WHERE username = ?");
        $updateAdmin->execute([$hashedPassword, 'admin']);
    } else {
        $insertAdmin = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
        $insertAdmin->execute(['admin', 'admin@luxeauto.sn', $hashedPassword, 'admin']);
    }

    echo "<span class='success'>✓ OK</span></div>";

    echo "
        <hr style='border-color: rgba(255,255,255,0.1); margin: 30px 0;'>
        <h3 class='info' style='text-align: center;'>Installation terminée avec succès !</h3>
        <div style='text-align: center; margin-top: 20px;'>
            <p><strong>Identifiants Admin :</strong></p>
            <p>Nom d'utilisateur: <code>admin</code></p>
            <p>Mot de passe: <code>$adminPassword</code></p>
            <a href='admin.php' class='btn'>Aller au Panneau d'Administration</a>
            <a href='index.php' class='btn' style='margin-left: 10px; background: #4CAF50;'>Aller au Site Principal</a>
        </div>
        <hr style='border-color: rgba(255,255,255,0.1); margin: 30px 0;'>
        <p style='color: #ff9800; text-align: center;'><strong>⚠️ Important :</strong> Supprimez les fichiers install.php et setup_admin.php après utilisation.</p>
    </div>
</body>
</html>";

} catch (PDOException $e) {
    die("<div style='background: #f44336; color: white; padding: 20px; max-width: 600px; margin: 50px auto; border-radius: 10px;'>
            <h2>Erreur d'installation</h2>
            <p><strong>Message :</strong> " . $e->getMessage() . "</p>
            <p><strong>Vérifiez que :</strong></p>
            <ul>
                <li>MySQL est démarré dans XAMPP/WAMP</li>
                <li>Le nom d'utilisateur est 'root' et le mot de passe est vide</li>
                <li>Si vous avez un mot de passe MySQL différent, modifiez config.php</li>
            </ul>
         </div>");
}
