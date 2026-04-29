<?php
require_once 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: crear.php');
    exit;
}

$errors = [];

// Validar campos obligatorios
$nombre = trim($_POST['nombre'] ?? '');
$apellido = trim($_POST['apellido'] ?? '');
$telefono = trim($_POST['telefono'] ?? '');
$foto = trim($_POST['foto'] ?? '');
$email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
$direccion = trim($_POST['direccion'] ?? '');
$notas = trim($_POST['notas'] ?? '');

if (empty($nombre) || strlen($nombre) < 2) {
    $errors[] = "El nombre es obligatorio (mínimo 2 caracteres)";
}
if (empty($apellido) || strlen($apellido) < 2) {
    $errors[] = "El apellido es obligatorio (mínimo 2 caracteres)";
}
if (empty($telefono) || !preg_match('/^[\d\s\-\+\(\)]{7,20}$/', $telefono)) {
    $errors[] = "Teléfono inválido";
}
if (empty($foto) || !filter_var($foto, FILTER_VALIDATE_URL)) {
    $errors[] = "URL de foto inválida";
}
if (!empty($_POST['email']) && $email === false) {
    $errors[] = "Formato de email inválido";
}

if (!empty($errors)) {
    // Guardar datos en sesión para repoblar formulario
    session_start();
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = $_POST;
    header('Location: crear.php');
    exit;
}

try {
    $db = Database::getInstance();
    
    $sql = "INSERT INTO contactos (nombre, apellido, telefono, foto, email, direccion, notas) 
            VALUES (:nombre, :apellido, :telefono, :foto, :email, :direccion, :notas)";
    
    $stmt = $db->prepare($sql);
    $stmt->execute([
        ':nombre' => $nombre,
        ':apellido' => $apellido,
        ':telefono' => $telefono,
        ':foto' => $foto,
        ':email' => $email ?: null,
        ':direccion' => $direccion ?: null,
        ':notas' => $notas ?: null
    ]);
    
    header('Location: index.php?msg=created');
    exit;
    
} catch (PDOException $e) {
    error_log($e->getMessage());
    header('Location: crear.php?error=database');
    exit;
}
?>