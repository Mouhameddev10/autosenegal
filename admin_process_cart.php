<?php
require_once 'config.php';
requireAdmin();

if (isset($_GET['id'])) {
    $db = getDB();
    $stmt = $db->prepare("UPDATE commandes SET status = 'processed' WHERE id = ?");
    $stmt->execute([(int)$_GET['id']]);
}

header('Location: admin.php');
exit;
