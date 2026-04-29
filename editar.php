<?php
require_once 'config/db.php';
require_once 'uploads/helpers.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: index.php');
    exit;
}

$db = Database::getInstance();
$stmt = $db->prepare("SELECT * FROM contactos WHERE id = :id");
$stmt->execute([':id' => $id]);
$contacto = $stmt->fetch();

if (!$contacto) {
    header('Location: index.php?error=not_found');
    exit;
}

$pageTitle = 'Editar: ' . e($contacto['nombre']);
include 'includes/header.php';
?>

<h1>✏️ Editar Contacto</h1>

<form action="actualizar.php" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?php echo (int)$contacto['id']; ?>">
    
    <div class="form-group">
        <label for="nombre">Nombre *</label>
        <input type="text" id="nombre" name="nombre" required 
               value="<?php echo e($contacto['nombre']); ?>"
               pattern="[A-Za-zÁ-ú\s]{2,50}">
    </div>
    
    <div class="form-group">
        <label for="apellido">Apellido *</label>
        <input type="text" id="apellido" name="apellido" required
               value="<?php echo e($contacto['apellido']); ?>"
               pattern="[A-Za-zÁ-ú\s]{2,50}">
    </div>
    
    <div class="form-group">
        <label for="telefono">Teléfono *</label>
        <input type="tel" id="telefono" name="telefono" required
               value="<?php echo e($contacto['telefono']); ?>"
               pattern="[\d\s\-\+\(\)]{7,20}">
    </div>
    
    <div class="form-group">
        <label for="foto">Foto *</label>
        <input type="url" id="foto" name="foto" required
               value="<?php echo e($contacto['foto']); ?>"
               pattern="https?://.+">
    </div>
    
    <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email"
               value="<?php echo e($contacto['email']); ?>">
    </div>
    
    <div class="form-group">
        <label for="direccion">Dirección</label>
        <input type="text" id="direccion" name="direccion"
               value="<?php echo e($contacto['direccion']); ?>">
    </div>
    
    <div class="form-group">
        <label for="notas">Notas</label>
        <textarea id="notas" name="notas" rows="4"><?php echo e($contacto['notas']); ?></textarea>
    </div>
    
    <div class="form-actions">
        <button type="submit" class="btn btn-success">💾 Actualizar</button>
        <a href="ver.php?id=<?php echo (int)$contacto['id']; ?>" class="btn btn-primary">↩️ Cancelar</a>
    </div>
</form>

<?php include 'includes/footer.php'; ?>