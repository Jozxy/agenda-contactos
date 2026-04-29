<?php
require_once 'config/db.php';


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: index.php');
    exit;
}

try {
    $db = Database::getInstance();
    
    $stmt = $db->prepare("DELETE FROM contactos WHERE id = :id");
    $stmt->execute([':id' => $id]);
    
    // Redirigir con mensaje de éxito
    header('Location: index.php?msg=deleted');
    exit;
    
} catch (PDOException $e) {
    error_log($e->getMessage());
    header('Location: index.php?error=delete_failed');
    exit;
}
?>