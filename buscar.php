<?php
require_once 'config/db.php';
require_once 'uploads/helpers.php';

$q = trim($_GET['q'] ?? '');
$pageTitle = 'Resultados para: ' . e($q);
include 'includes/header.php';

$contactos = [];
if (!empty($q)) {
    $db = Database::getInstance();
    
    $search = "%$q%";
    $sql = "SELECT id, nombre, apellido, telefono, foto, email 
            FROM contactos 
            WHERE nombre LIKE :q1
               OR apellido LIKE :q2 
               OR telefono LIKE :q3
               OR email LIKE :q4
            ORDER BY apellido, nombre";
    
    $stmt = $db->prepare($sql);
    $stmt->execute([
    ':q1' => $search,
    ':q2' => $search,
    ':q3' => $search,
    ':q4' => $search
    ]);
    $contactos = $stmt->fetchAll();
}
?>

<h1>🔍 Resultados de búsqueda</h1>

<?php if (empty($q)): ?>
    <p>Ingresa un término para buscar contactos.</p>
<?php elseif (empty($contactos)): ?>
    <p>No se encontraron contactos para "<strong><?php echo e($q); ?></strong>".</p>
    <a href="index.php" class="btn btn-primary">Ver todos los contactos</a>
<?php else: ?>
    <p>Se encontraron <?php echo count($contactos); ?> resultado(s) para "<strong><?php echo e($q); ?></strong>".</p>
    
    <div class="contacts-grid">
        <?php foreach ($contactos as $contacto): ?>
            <article class="contact-card">
                <img src="<?php echo e($contacto['foto']); ?>" 
                     alt="Foto" class="contact-photo"
                     onerror="this.src='https://via.placeholder.com/80?text=👤'">
                
                <h3 class="contact-name">
                    <?php echo e($contacto['nombre'] . ' ' . $contacto['apellido']); ?>
                </h3>
                <p class="contact-phone">📱 <?php echo e($contacto['telefono']); ?></p>
                
                <div class="contact-actions">
                    <a href="ver.php?id=<?php echo (int)$contacto['id']; ?>" class="btn btn-primary">👁️ Ver</a>
                    <a href="editar.php?id=<?php echo (int)$contacto['id']; ?>" class="btn btn-warning">✏️ Editar</a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>