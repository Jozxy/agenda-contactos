<nav class="navbar">
    <div class="nav-brand">
        <a href="index.php">📇 Agenda de Contactos</a>
    </div>
    <ul class="nav-menu">
        <li><a href="index.php">🏠 Inicio</a></li>
        <li><a href="crear.php">➕ Nuevo Contacto</a></li>
        <li>
            <form action="buscar.php" method="GET" class="search-form">
                <input type="search" name="q" placeholder="Buscar..." 
                       value="<?php echo e($_GET['q'] ?? ''); ?>" required>
                <button type="submit">🔍</button>
            </form>
        </li>
    </ul>
</nav>