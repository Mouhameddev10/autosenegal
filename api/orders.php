<?php
require_once '../config.php';

header('Content-Type: application/json');

$db = getDB();
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        $stmt = $db->query("SELECT * FROM commandes ORDER BY created_at DESC");
        $orders = $stmt->fetchAll();
        echo json_encode($orders);
        break;

    case 'POST':
        $data = json_decode(file_get_contents('php://input'), true);
        
        $stmt = $db->prepare("INSERT INTO commandes (customer_name, items, total, status) VALUES (?, ?, ?, ?)");
        $stmt->execute([
            $data['customerName'] ?? 'Client Web',
            json_encode($data['items'] ?? []),
            $data['total'] ?? 0,
            'pending'
        ]);
        
        $newId = $db->lastInsertId();
        $stmt = $db->prepare("SELECT * FROM commandes WHERE id = ?");
        $stmt->execute([$newId]);
        echo json_encode($stmt->fetch());
        break;
}
