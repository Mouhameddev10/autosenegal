<?php
require_once '../config.php';

header('Content-Type: application/json');

$db = getDB();
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        requireAdmin();
        $stmt = $db->query("SELECT * FROM commandes ORDER BY created_at DESC");
        $carts = $stmt->fetchAll();
        echo json_encode($carts);
        break;

    case 'POST':
        $data = json_decode(file_get_contents('php://input'), true);
        
        $stmt = $db->prepare("INSERT INTO commandes (customer_name, customer_phone, customer_email, items, total, session_id, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $data['customerName'] ?? 'Client site web',
            $data['customerPhone'] ?? '',
            $data['customerEmail'] ?? '',
            json_encode($data['items'] ?? []),
            $data['total'] ?? 0,
            $data['sessionId'] ?? uniqid(),
            'pending'
        ]);
        
        $newId = $db->lastInsertId();
        $stmt = $db->prepare("SELECT * FROM commandes WHERE id = ?");
        $stmt->execute([$newId]);
        echo json_encode($stmt->fetch());
        break;

    case 'PUT':
        requireAdmin();
        $id = $_GET['id'] ?? null;
        $data = json_decode(file_get_contents('php://input'), true);
        
        if ($id) {
            $stmt = $db->prepare("UPDATE commandes SET status = ?, updated_at = NOW() WHERE id = ?");
            $stmt->execute([$data['status'] ?? 'processed', $id]);
            
            $stmt = $db->prepare("SELECT * FROM commandes WHERE id = ?");
            $stmt->execute([$id]);
            echo json_encode($stmt->fetch());
        }
        break;

    case 'DELETE':
        requireAdmin();
        $id = $_GET['id'] ?? null;
        if ($id) {
            $stmt = $db->prepare("DELETE FROM commandes WHERE id = ?");
            $stmt->execute([$id]);
            echo json_encode(['success' => true]);
        }
        break;
}
