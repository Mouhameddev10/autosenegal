<?php
require_once 'config.php';

// Vérifier si déjà connecté
if (isAdminLoggedIn()) {
    $isLoggedIn = true;
} else {
    $isLoggedIn = false;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Vente Voitures de Luxe</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #00D4FF;
            --dark: #0A0A0A;
            --darker: #000000;
            --light: #FFFFFF;
            --gray: #B0B0B0;
            --border: rgba(255, 255, 255, 0.1);
            --card: rgba(255, 255, 255, 0.05);
        }

        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #0A0A0A, #000000);
            color: var(--light);
            min-height: 100vh;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h1 {
            color: var(--primary);
            font-size: 2rem;
            animation: blink 1.5s infinite;
        }

        @keyframes blink {
            0%, 50% { opacity: 1; }
            51%, 100% { opacity: 0.3; }
        }

        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background: var(--primary);
            color: var(--dark);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(0, 212, 255, 0.7); }
            70% { box-shadow: 0 0 0 10px rgba(0, 212, 255, 0); }
            100% { box-shadow: 0 0 0 0 rgba(0, 212, 255, 0); }
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 212, 255, 0.3);
        }

        .btn-secondary {
            background: var(--card);
            color: var(--light);
            border: 1px solid var(--border);
        }

        .btn-danger {
            background: #f44336;
            color: white;
        }

        .btn-warning {
            background: #ff9800;
            color: white;
        }

        .login-form {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 15px;
            padding: 40px;
            max-width: 400px;
            margin: 100px auto;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--primary);
            font-weight: bold;
            animation: blink 2s infinite;
        }

        .form-group input, .form-group textarea, .form-group select {
            width: 100%;
            padding: 12px;
            background: var(--darker);
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--light);
            font-size: 16px;
        }

        .section {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
        }

        .section h2 {
            color: var(--primary);
            margin-bottom: 20px;
            font-size: 1.5rem;
            animation: blink 1.5s infinite;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }

        .card {
            background: var(--darker);
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
            transition: transform 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            background: #000;
        }

        .card-content {
            padding: 20px;
        }

        .card-title {
            color: var(--primary);
            font-size: 1.2rem;
            margin-bottom: 10px;
            animation: blink 2s infinite;
        }

        .card-price {
            color: var(--light);
            font-size: 1.1rem;
            margin-bottom: 10px;
        }

        .card-actions {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 15px;
            padding: 30px;
            max-width: 600px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .modal-header h3 {
            color: var(--primary);
            animation: blink 1.5s infinite;
        }

        .close {
            background: none;
            border: none;
            color: var(--gray);
            font-size: 24px;
            cursor: pointer;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 20px;
            border-radius: 8px;
            color: white;
            display: none;
            z-index: 2000;
        }

        .notification.success {
            background: #4CAF50;
        }

        .notification.error {
            background: #f44336;
        }

        .notification.show {
            display: block;
        }

        .hidden {
            display: none !important;
        }

        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <?php if (!$isLoggedIn): ?>
    <!-- Login Screen -->
    <div id="login-screen">
        <div class="login-form">
            <h2 style="color: var(--primary); margin-bottom: 30px; text-align: center; animation: blink 1s infinite;">
                <i class="fas fa-shield-alt"></i> Connexion Admin
            </h2>
            <form id="login-form" method="POST" action="admin_login_process.php">
                <div class="form-group">
                    <label>Nom d'utilisateur</label>
                    <input type="text" id="username" name="username" required>
                </div>
                <div class="form-group">
                    <label>Mot de passe</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    <i class="fas fa-sign-in-alt"></i> Se connecter
                </button>
                <?php if (isset($_GET['error'])): ?>
                    <p style="color: #f44336; margin-top: 15px; text-align: center;">Identifiants incorrects</p>
                <?php endif; ?>
            </form>
        </div>
    </div>
    <?php else: ?>
    <!-- Admin Dashboard -->
    <div id="admin-dashboard">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-car-side"></i> Admin Panel</h1>
                <div>
                    <button class="btn btn-primary" onclick="openModal()">
                        <i class="fas fa-plus"></i> Ajouter
                    </button>
                    <a href="admin_logout.php" class="btn btn-secondary">
                        <i class="fas fa-sign-out-alt"></i> Déconnexion
                    </a>
                </div>
            </div>

            <!-- Cars Section -->
            <div class="section">
                <h2><i class="fas fa-car"></i> Voitures</h2>
                <div id="cars-grid" class="grid">
                    <?php
                    $db = getDB();
                    $stmt = $db->query("SELECT * FROM voitures ORDER BY id DESC");
                    $voitures = $stmt->fetchAll();
                    
                    foreach ($voitures as $voiture):
                    ?>
                    <div class="card">
                        <img src="<?php echo htmlspecialchars($voiture['image']); ?>" onerror="this.src='https://via.placeholder.com/300x150/333/fff?text=Image'">
                        <div class="card-content">
                            <div class="card-title"><?php echo htmlspecialchars($voiture['name']); ?></div>
                            <div class="card-price"><?php echo number_format($voiture['price'], 0, ',', ' '); ?> FCFA</div>
                            <div><?php echo htmlspecialchars($voiture['category']); ?></div>
                            <p><?php echo substr(htmlspecialchars($voiture['description']), 0, 100); ?>...</p>
                            <div class="card-actions">
                                <button class="btn btn-warning" onclick="editCar(<?php echo $voiture['id']; ?>)">
                                    <i class="fas fa-edit"></i> Modifier
                                </button>
                                <a href="admin_delete_car.php?id=<?php echo $voiture['id']; ?>" class="btn btn-danger" onclick="return confirm('Supprimer cette voiture ?')">
                                    <i class="fas fa-trash"></i> Supprimer
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Carts Section -->
            <div class="section">
                <h2><i class="fas fa-shopping-cart"></i> Paniers Clients</h2>
                <div id="carts-grid" class="grid">
                    <?php
                    $stmt = $db->query("SELECT * FROM commandes ORDER BY created_at DESC");
                    $carts = $stmt->fetchAll();
                    
                    if (empty($carts)):
                        echo '<p>Aucun panier trouvé</p>';
                    else:
                        foreach ($carts as $cart):
                    ?>
                    <div class="card">
                        <div class="card-content">
                            <div class="card-title"><?php echo htmlspecialchars($cart['customer_name']); ?></div>
                            <div class="card-price"><?php echo number_format($cart['total'], 0, ',', ' '); ?> FCFA</div>
                            <div><?php echo $cart['status'] === 'pending' ? 'En attente' : 'Traité'; ?></div>
                            <p style="color: var(--gray); font-size: 0.9rem; margin-top: 10px;">
                                Date: <?php echo date('d/m/Y', strtotime($cart['created_at'])); ?>
                            </p>
                            <div class="card-actions">
                                <a href="admin_process_cart.php?id=<?php echo $cart['id']; ?>" class="btn btn-warning">
                                    <i class="fas fa-check"></i> Traité
                                </a>
                                <a href="admin_delete_cart.php?id=<?php echo $cart['id']; ?>" class="btn btn-danger" onclick="return confirm('Supprimer ce panier ?')">
                                    <i class="fas fa-trash"></i> Supprimer
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php 
                        endforeach;
                    endif;
                    ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Add/Edit Modal -->
    <div id="modal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="modal-title">Ajouter une Voiture</h3>
                <button class="close" onclick="closeModal()">&times;</button>
            </div>
            <form id="car-form" method="POST" action="admin_save_car.php">
                <input type="hidden" id="car-id" name="id">
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Nom:</label>
                        <input type="text" id="car-name" name="name" required>
                    </div>
                    <div class="form-group">
                        <label>Prix (FCFA):</label>
                        <input type="number" id="car-price" name="price" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Catégorie:</label>
                        <select id="car-category" name="category" required>
                            <option value="">Sélectionner</option>
                            <option value="SUV">SUV</option>
                            <option value="Sport">Sport</option>
                            <option value="GT">GT</option>
                            <option value="Électrique">Électrique</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Image:</label>
                        <input type="hidden" id="car-image" name="image">
                        <input type="file" id="image-upload" accept="image/*" style="display: none;" onchange="handleImageSelect(event)">
                        <div id="image-preview-container" style="margin-top: 10px; margin-bottom: 10px; background: rgba(0,0,0,0.3); border-radius: 8px; display: flex; justify-content: center; align-items: center; min-height: 200px;">
                            <img id="image-preview" src="" style="max-width: 100%; max-height: 300px; object-fit: contain; border-radius: 8px; display: none;">
                        </div>
                        <button type="button" class="btn btn-secondary" onclick="document.getElementById('image-upload').click()">
                            <i class="fas fa-images"></i> Choisir Image
                        </button>
                    </div>
                </div>

                <div class="form-group">
                    <label>Description:</label>
                    <textarea id="car-description" name="description" rows="4" required></textarea>
                </div>

                <div style="display: flex; gap: 10px;">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Enregistrer
                    </button>
                    <button type="button" class="btn btn-secondary" onclick="closeModal()">
                        <i class="fas fa-times"></i> Annuler
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div id="notification" class="notification"></div>

    <script>
        let cars = <?php echo json_encode($voitures); ?>;

        function openModal() {
            editingId = null;
            document.getElementById('modal-title').textContent = 'Ajouter une Voiture';
            document.getElementById('car-form').reset();
            const preview = document.getElementById('image-preview');
            preview.style.display = 'none';
            preview.src = '';
            document.getElementById('modal').classList.add('active');
        }

        function closeModal() {
            document.getElementById('modal').classList.remove('active');
        }

        function editCar(id) {
            const car = cars.find(c => c.id == id);
            if (!car) return;
            
            document.getElementById('modal-title').textContent = 'Modifier la Voiture';
            document.getElementById('car-id').value = car.id;
            document.getElementById('car-name').value = car.name;
            document.getElementById('car-price').value = car.price;
            document.getElementById('car-category').value = car.category;
            document.getElementById('car-description').value = car.description;
            document.getElementById('car-image').value = car.image;
            
            const preview = document.getElementById('image-preview');
            if (car.image) {
                preview.src = car.image;
                preview.style.display = 'block';
            } else {
                preview.style.display = 'none';
            }
            
            document.getElementById('modal').classList.add('active');
        }

        function handleImageSelect(event) {
            const file = event.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('car-image').value = e.target.result;
                const preview = document.getElementById('image-preview');
                preview.src = e.target.result;
                preview.style.display = 'block';
            };
            reader.readAsDataURL(file);
        }

        // Close modal on outside click
        window.onclick = function(event) {
            const modal = document.getElementById('modal');
            if (event.target === modal) {
                closeModal();
            }
        }
    </script>
    <?php endif; ?>
</body>
</html>
