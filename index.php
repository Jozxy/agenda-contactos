<?php
require_once 'config/db.php';
$pageTitle = 'Lista de Contactos';
include 'includes/header.php';
require_once 'uploads/helpers.php';

$db = Database::getInstance();

// Paginación
$limit = 10;
$page = max(1, filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT) ?? 1);
$offset = ($page - 1) * $limit;

$stmt = $db->prepare("SELECT COUNT(*) as total FROM contactos");
$stmt->execute();
$total = $stmt->fetch()['total'];
$totalPages = ceil($total / $limit);

// Consulta principal con LIMIT
$sql = "SELECT id, nombre, apellido, telefono, foto, email 
        FROM contactos 
        ORDER BY apellido, nombre 
        LIMIT :limit OFFSET :offset";
$stmt = $db->prepare($sql);
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$contactos = $stmt->fetchAll();
?>

<h1>📇 Mis Contactos</h1>

<?php if (isset($_GET['msg']) && $_GET['msg'] === 'deleted'): ?>
    <div class="success">✅ Contacto eliminado correctamente</div>
<?php endif; ?>

<?php if (empty($contactos)): ?>
    <p>No hay contactos registrados. <a href="crear.php">¡Agrega uno!</a></p>
<?php else: ?>
    <div class="contacts-grid">
        <?php foreach ($contactos as $contacto): ?>
            <article class="contact-card">
                <img src="<?php echo e($contacto['foto']); ?>" 
                     alt="Foto de <?php echo e($contacto['nombre']); ?>" 
                     class="contact-photo"
                     onerror="this.src='https://via.placeholder.com/80?text=👤'">
                
                <h3 class="contact-name">
                    <?php echo e($contacto['nombre'] . ' ' . $contacto['apellido']); ?>
                </h3>
                <p class="contact-phone">📱 <?php echo e($contacto['telefono']); ?></p>
                <?php if ($contacto['email']): ?>
                    <p>✉️ <a href="mailto:<?php echo e($contacto['email']); ?>">
                        <?php echo e($contacto['email']); ?>
                    </a></p>
                <?php endif; ?>
                
                <div class="contact-actions">
                    <a href="ver.php?id=<?php echo (int)$contacto['id']; ?>" class="btn btn-primary">👁️ Ver</a>
                    <a href="editar.php?id=<?php echo (int)$contacto['id']; ?>" class="btn btn-warning">✏️ Editar</a>
                    <form action="eliminar.php" method="POST" style="display:inline;" 
                          onsubmit="return confirm('¿Eliminar este contacto?')">
                        <input type="hidden" name="id" value="<?php echo (int)$contacto['id']; ?>">
                        <button type="submit" class="btn btn-danger">🗑️</button>
                    </form>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
    
    <!-- Paginación -->
    <?php if ($totalPages > 1): ?>
        <nav class="pagination" style="margin-top:2rem; text-align:center;">
            <?php if ($page > 1): ?>
                <a href="?page=<?php echo $page - 1; ?>" class="btn btn-primary">« Anterior</a>
            <?php endif; ?>
            
            <span style="margin:0 1rem;">Página <?php echo $page; ?> de <?php echo $totalPages; ?></span>
            
            <?php if ($page < $totalPages): ?>
                <a href="?page=<?php echo $page + 1; ?>" class="btn btn-primary">Siguiente »</a>
            <?php endif; ?>
        </nav>
    <?php endif; ?>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>