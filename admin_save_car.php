<?php
require_once 'config.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db = getDB();
    
    $id = isset($_POST['id']) ? (int)$_POST['id'] : null;
    $name = cleanInput($_POST['name']);
    $price = (float)$_POST['price'];
    $category = cleanInput($_POST['category']);
    $description = cleanInput($_POST['description']);
    $image = cleanInput($_POST['image'] ?? '');

    if ($id) {
        $stmt = $db->prepare("UPDATE voitures SET name = ?, price = ?, category = ?, description = ?, image = ? WHERE id = ?");
        $stmt->execute([$name, $price, $category, $description, $image, $id]);
    } else {
        $stmt = $db->prepare("INSERT INTO voitures (name, price, category, description, image) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$name, $price, $category, $description, $image]);
    }
}

header('Location: admin.php');
exit;
