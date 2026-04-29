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

$pageTitle = e($contacto['nombre'] . ' ' . $contacto['apellido']);
include 'includes/header.php';
?>

<div class="contact-detail">
    <a href="index.php" class="btn btn-primary">← Volver</a>
    
    <article class="contact-card" style="margin-top:1rem; max-width:600px;">
        <img src="<?php echo e($contacto['foto']); ?>" 
             alt="Foto de <?php echo e($contacto['nombre']); ?>" 
             class="contact-photo" style="width:150px; height:150px;"
             onerror="this.src='https://via.placeholder.com/150?text=👤'">
        
        <h2><?php echo e($contacto['nombre'] . ' ' . $contacto['apellido']); ?></h2>
        
        <dl style="margin-top:1rem; line-height:2;">
            <dt>📱 Teléfono</dt>
            <dd><?php echo e($contacto['telefono']); ?></dd>
            
            <?php if ($contacto['email']): ?>
                <dt>✉️ Email</dt>
                <dd><a href="mailto:<?php echo e($contacto['email']); ?>">
                    <?php echo e($contacto['email']); ?></a></dd>
            <?php endif; ?>
            
            <?php if ($contacto['direccion']): ?>
                <dt>📍 Dirección</dt>
                <dd><?php echo e($contacto['direccion']); ?></dd>
            <?php endif; ?>
            
            <?php if ($contacto['notas']): ?>
                <dt>📝 Notas</dt>
                <dd><?php echo nl2br(e($contacto['notas'])); ?></dd>
            <?php endif; ?>
            
            <dt>📅 Registrado</dt>
            <dd><?php echo e(date('d/m/Y H:i', strtotime($contacto['fecha_creacion']))); ?></dd>
        </dl>
        
        <div class="contact-actions" style="margin-top:1.5rem;">
            <a href="editar.php?id=<?php echo (int)$contacto['id']; ?>" class="btn btn-warning">✏️ Editar</a>
            <form action="eliminar.php" method="POST" style="display:inline;"
                  onsubmit="return confirm('¿Eliminar permanentemente?')">
                <input type="hidden" name="id" value="<?php echo (int)$contacto['id']; ?>">
                <button type="submit" class="btn btn-danger">🗑️ Eliminar</button>
            </form>
        </div>
    </article>
</div>

<?php include 'includes/footer.php'; ?>