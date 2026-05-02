<?php
require_once '../config.php';

header('Content-Type: application/json');

$db = getDB();
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        $stmt = $db->query("SELECT * FROM voitures ORDER BY id DESC");
        $voitures = $stmt->fetchAll();
        echo json_encode($voitures);
        break;

    case 'POST':
        requireAdmin();
        $data = json_decode(file_get_contents('php://input'), true);
        
        $stmt = $db->prepare("INSERT INTO voitures (name, price, description, category, image) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
            $data['name'],
            $data['price'],
            $data['description'],
            $data['category'],
            $data['image']
        ]);
        
        $newId = $db->lastInsertId();
        $stmt = $db->prepare("SELECT * FROM voitures WHERE id = ?");
        $stmt->execute([$newId]);
        echo json_encode($stmt->fetch());
        break;

    case 'PUT':
        requireAdmin();
        $data = json_decode(file_get_contents('php://input'), true);
        $id = isset($_GET['id']) ? $_GET['id'] : (isset($data['id']) ? $data['id'] : null);
        
        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'ID manquant']);
            exit;
        }
        
        $stmt = $db->prepare("UPDATE voitures SET name = ?, price = ?, description = ?, category = ?, image = ? WHERE id = ?");
        $stmt->execute([
            $data['name'],
            $data['price'],
            $data['description'],
            $data['category'],
            $data['image'],
            $id
        ]);
        
        $stmt = $db->prepare("SELECT * FROM voitures WHERE id = ?");
        $stmt->execute([$id]);
        echo json_encode($stmt->fetch());
        break;

    case 'DELETE':
        requireAdmin();
        $id = $_GET['id'] ?? null;
        if ($id) {
            $stmt = $db->prepare("DELETE FROM voitures WHERE id = ?");
            $stmt->execute([$id]);
            echo json_encode(['success' => true]);
        }
        break;
}
