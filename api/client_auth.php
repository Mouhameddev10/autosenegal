<?php
require_once '../config.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

try {
    $db = getDB();
    $input = json_decode(file_get_contents('php://input'), true);
    $action = $_GET['action'] ?? '';

    if ($action === 'login') {
        if (!isset($input['name']) || !isset($input['password'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Nom d\'utilisateur et mot de passe requis']);
            exit;
        }

        $stmt = $db->prepare("SELECT * FROM users WHERE username = ? AND role = 'client'");
        $stmt->execute([$input['name']]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user || !password_verify($input['password'], $user['password'])) {
            http_response_code(401);
            echo json_encode(['error' => 'Identifiants incorrects']);
            exit;
        }

        $token = bin2hex(random_bytes(32));
        echo json_encode(['token' => $token, 'name' => $user['username']]);
        exit;
    }

    if ($action === 'register') {
        if (!isset($input['name']) || !isset($input['password'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Nom d\'utilisateur et mot de passe requis']);
            exit;
        }

        $checkStmt = $db->prepare("SELECT id FROM users WHERE username = ?");
        $checkStmt->execute([$input['name']]);
        if ($checkStmt->fetch()) {
            http_response_code(409);
            echo json_encode(['error' => 'Ce nom d\'utilisateur est déjà pris']);
            exit;
        }

        $hashedPassword = password_hash($input['password'], PASSWORD_DEFAULT);
        $insertStmt = $db->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'client')");
        $insertStmt->execute([$input['name'], $hashedPassword]);

        $token = bin2hex(random_bytes(32));
        echo json_encode(['token' => $token, 'name' => $input['name']]);
        exit;
    }

    if ($action === 'me') {
        $authHeader = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
        if (empty($authHeader) || !str_starts_with($authHeader, 'Bearer ')) {
            http_response_code(401);
            echo json_encode(['error' => 'Non autorisé']);
            exit;
        }
        echo json_encode(['name' => 'Client']);
        exit;
    }

    http_response_code(404);
    echo json_encode(['error' => 'Action non trouvée']);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Erreur serveur: ' . $e->getMessage()]);
}
