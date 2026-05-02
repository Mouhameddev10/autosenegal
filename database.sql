-- ===========================================
-- BASE DE DONNÉES : luxe_auto_db
-- PROJET : Vente Voitures de Luxe Sénégal
-- ===========================================

-- Création de la base de données
CREATE DATABASE IF NOT EXISTS luxe_auto_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE luxe_auto_db;

-- ===========================================
-- TABLE : users (Utilisateurs admin & clients)
-- ===========================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100),
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'client') DEFAULT 'client',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insertion de l'utilisateur admin par défaut
-- Mot de passe : admin123
-- Note : Générez un vrai hash avec password_hash() en PHP
INSERT INTO users (username, email, password, role) VALUES
('admin', 'admin@luxeauto.sn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin')
ON DUPLICATE KEY UPDATE username=username;

-- ===========================================
-- TABLE : voitures (Catalogue de voitures)
-- ===========================================
CREATE TABLE IF NOT EXISTS voitures (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    price DECIMAL(15, 2) NOT NULL,
    description TEXT,
    category VARCHAR(50),
    image TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insertion des voitures initiales
INSERT INTO voitures (name, price, description, category, image) VALUES
('Mercedes-Benz G63 AMG', 85000000, 'SUV de luxe allemand avec moteur V8 biturbo de 5.5L, 577 chevaux, intérieur en cuir Nappa, système audio Burmester.', 'SUV', 'https://images.unsplash.com/photo-1617654112369-920fb567b0b6?w=800&q=80'),
('BMW M8 Competition', 92000000, 'Berline sportive haute performance avec moteur V8 biturbo de 4.4L, 625 chevaux, transmission automatique 8 vitesses.', 'Sport', 'https://images.unsplash.com/photo-1549924231-f129b911e442?w=800&q=80'),
('Audi RS7 Sportback', 78000000, 'Gran Turismo luxueux avec moteur V8 biturbo de 4.0L, 590 chevaux, design sportif et élégant.', 'GT', 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?w=800&q=80'),
('Porsche 911 Turbo S', 110000000, 'Sportive iconique avec moteur flat-6 biturbo de 3.8L, 650 chevaux, accélération 0-100 km/h en 2.8 secondes.', 'Sport', 'https://images.unsplash.com/photo-1583121274602-3e2820c69888?w=800&q=80'),
('McLaren 720S', 125000000, 'Supercar britannique à moteur V8 biturbo de 4.0L, 720 ch, châssis Monocage II, aérodynamique active et accélération 0-100 km/h en 2,9 s.', 'Sport', 'https://images.unsplash.com/photo-1544636331-e26879cd4d9b?w=800&q=80'),
('Mercedes-AMG SL 63', 98000000, 'Roadster V8 biturbo AMG, 585 ch, toit rigide repliable, habitacle numérique MBUX et sonorité sport signature AMG.', 'Sport', 'https://images.unsplash.com/photo-1618843479313-40f8afb4b4d8?w=800&q=80'),
('Tesla Model S Plaid', 72000000, 'Berline électrique tri-moteur, plus de 1000 ch cumulés, transmission intégrale, Autopilot et intérieur minimaliste premium.', 'Électrique', 'https://images.unsplash.com/photo-1560958089-b8a1929cea89?w=800&q=80'),
('Aston Martin DB11', 118000000, 'GT anglais au V8 biturbo AMG ou V12, design aluminium, habitacle cuir artisanal et sonorité distincte Aston Martin.', 'GT', 'https://images.unsplash.com/photo-1568605117036-5fe5e7bab0b7?w=800&q=80'),
('Range Rover Sport SVR', 92000000, 'SUV haute performance V8 suralimenté, suspension pneumatique, modes terrain avancés et finitions HSE.', 'SUV', 'https://images.unsplash.com/photo-1519641471654-76ce0107ad1b?w=800&q=80'),
('Chevrolet Corvette Stingray', 68000000, 'Sportive américaine mid-engine V8 6.2L, architecture monocoque, boîte robotisée à double embrayage et design agressif.', 'Sport', 'https://images.unsplash.com/photo-1494976388531-d1058494cdd8?w=800&q=80'),
('Bentley Flying Spur', 135000000, 'Berline de luxe W12 ou V8, quatre roues motrices, intérieur sur mesure Mulliner et confort de route exceptionnel.', 'GT', 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=800&q=80'),
('Porsche Taycan Turbo S', 105000000, 'Berline électrique sportive, 761 ch en overboost, charge rapide 800V, tenue de route Porsche et finition cuir partielle.', 'Électrique', 'https://images.unsplash.com/photo-1606664515524-ed2f786a0bd6?w=800&q=80');

-- ===========================================
-- TABLE : rendezvous (Réservations d'essais)
-- ===========================================
CREATE TABLE IF NOT EXISTS rendezvous (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===========================================
-- TABLE : commandes (Commandes clients)
-- ===========================================
CREATE TABLE IF NOT EXISTS commandes (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
