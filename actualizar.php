<?php
/**
 * Procesa la actualización de contacto
 */
require_once 'config/db.php';
require_once 'uploads/helpers.php';


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: index.php');
    exit;
}

// Validaciones 
$errors = [];
$nombre = trim($_POST['nombre'] ?? '');
$apellido = trim($_POST['apellido'] ?? '');
$telefono = trim($_POST['telefono'] ?? '');
$foto = trim($_POST['foto'] ?? '');
$email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
$direccion = trim($_POST['direccion'] ?? '');
$notas = trim($_POST['notas'] ?? '');

if (empty($nombre) || strlen($nombre) < 2) $errors[] = "Nombre inválido";
if (empty($apellido) || strlen($apellido) < 2) $errors[] = "Apellido inválido";
if (empty($telefono) || !preg_match('/^[\d\s\-\+\(\)]{7,20}$/', $telefono)) $errors[] = "Teléfono inválido";
if (empty($foto) || !filter_var($foto, FILTER_VALIDATE_URL)) $errors[] = "URL de foto inválida";
if (!empty($_POST['email']) && $email === false) $errors[] = "Email inválido";

if (!empty($errors)) {
    session_start();
    $_SESSION['errors'] = $errors;
    header("Location: editar.php?id=$id");
    exit;
}

try {
    $db = Database::getInstance();
    $sql = "UPDATE contactos SET 
            nombre = :nombre, 
            apellido = :apellido, 
            telefono = :telefono, 
            foto = :foto, 
            email = :email, 
            direccion = :direccion, 
            notas = :notas 
            WHERE id = :id";
    
    $stmt = $db->prepare($sql);
    $stmt->execute([
        ':id' => $id,
        ':nombre' => $nombre,
        ':apellido' => $apellido,
        ':telefono' => $telefono,
        ':foto' => $foto,
        ':email' => $email ?: null,
        ':direccion' => $direccion ?: null,
        ':notas' => $notas ?: null
    ]);
    
    header("Location: ver.php?id=$id&msg=updated");
    exit;
    
} catch (PDOException $e) {
    error_log($e->getMessage());
    header("Location: editar.php?id=$id&error=database");
    exit;
}
?>