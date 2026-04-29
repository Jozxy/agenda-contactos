<?php
$pageTitle = 'Nuevo Contacto';
include 'includes/header.php';
?>

<h1>➕ Nuevo Contacto</h1>

<form action="guardar.php" method="POST" enctype="multipart/form-data" class="contact-form">
    
    <div class="form-group">
        <label for="nombre">Nombre *</label>
        <input type="text" id="nombre" name="nombre" required 
               value="<?php echo e($_POST['nombre'] ?? ''); ?>"
               pattern="[A-Za-zÁ-ú\s]{2,50}" title="Solo letras y espacios">
    </div>
    
    <div class="form-group">
        <label for="apellido">Apellido *</label>
        <input type="text" id="apellido" name="apellido" required
               value="<?php echo e($_POST['apellido'] ?? ''); ?>"
               pattern="[A-Za-zÁ-ú\s]{2,50}" title="Solo letras y espacios">
    </div>
    
    <div class="form-group">
        <label for="telefono">Teléfono *</label>
        <input type="tel" id="telefono" name="telefono" required
               value="<?php echo e($_POST['telefono'] ?? ''); ?>"
               pattern="[\d\s\-\+\(\)]{7,20}" title="Formato de teléfono válido">
    </div>
    
    <div class="form-group">
        <label for="foto">Foto *</label>
        <input type="url" id="foto" name="foto" required
               value="<?php echo e($_POST['foto'] ?? ''); ?>"
               placeholder="https://ejemplo.com/foto.jpg"
               pattern="https?://.+">
        <small>URL de imagen (debe iniciar con http:// o https://)</small>
    </div>
    
    <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email"
               value="<?php echo e($_POST['email'] ?? ''); ?>">
    </div>
    
    <div class="form-group">
        <label for="direccion">Dirección</label>
        <input type="text" id="direccion" name="direccion"
               value="<?php echo e($_POST['direccion'] ?? ''); ?>">
    </div>
    
    <div class="form-group">
        <label for="notas">Notas</label>
        <textarea id="notas" name="notas" rows="4"><?php echo e($_POST['notas'] ?? ''); ?></textarea>
    </div>
    
    <div class="form-actions">
        <button type="submit" class="btn btn-success">💾 Guardar Contacto</button>
        <a href="index.php" class="btn btn-primary">↩️ Cancelar</a>
    </div>
</form>

<?php include 'includes/footer.php'; ?>