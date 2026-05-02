<?php
require_once '../config.php';

header('Content-Type: application/json');

$db = getDB();
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        requireAdmin();
        $stmt = $db->query("SELECT id, username, email, role, created_at FROM users WHERE role = 'client' ORDER BY created_at DESC");
        $clients = $stmt->fetchAll();
        echo json_encode($clients);
        break;
}
