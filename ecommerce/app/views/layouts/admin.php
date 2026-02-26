<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Admin') ?> - <?= STORE_NAME ?> Admin</title>
    <link rel="stylesheet" href="/css/style.css">
    <link rel="stylesheet" href="/css/admin.css">
</head>
<body class="admin-body">
    <!-- Sidebar Admin -->
    <aside class="admin-sidebar" id="sidebar">
        <div class="sidebar-header">
            <a href="<?= BASE_URL ?>/admin/dashboard" class="logo">⚙️ Admin</a>
        </div>
        <nav class="sidebar-nav">
            <a href="<?= BASE_URL ?>/admin/dashboard" class="sidebar-link">📊 Dashboard</a>
            <a href="<?= BASE_URL ?>/admin/productos" class="sidebar-link">📦 Productos</a>
            <a href="<?= BASE_URL ?>/admin/categorias" class="sidebar-link">🏷️ Categorías</a>
            <a href="<?= BASE_URL ?>/admin/pedidos" class="sidebar-link">📋 Pedidos</a>
            <hr>
            <a href="<?= BASE_URL ?>/productos" class="sidebar-link">🏪 Ver Tienda</a>
            <a href="<?= BASE_URL ?>/logout" class="sidebar-link">🚪 Cerrar Sesión</a>
        </nav>
    </aside>

    <!-- Contenido Admin -->
    <div class="admin-main">
        <header class="admin-header">
            <button class="menu-toggle" onclick="document.getElementById('sidebar').classList.toggle('active')">☰</button>
            <h1><?= htmlspecialchars($pageTitle ?? 'Admin') ?></h1>
            <span>Hola, <?= htmlspecialchars($_SESSION['usuario_nombre'] ?? 'Admin') ?></span>
        </header>

        <!-- Mensajes flash -->
        <?php if (isset($_SESSION['flash'])): ?>
            <div class="alert alert-<?= $_SESSION['flash']['type'] ?>">
                <?= htmlspecialchars($_SESSION['flash']['message']) ?>
                <button class="alert-close" onclick="this.parentElement.remove()">&times;</button>
            </div>
            <?php unset($_SESSION['flash']); ?>
        <?php endif; ?>

        <div class="admin-content">
            <?= $content ?>
        </div>
    </div>

    <script src="/js/app.js"></script>
</body>
</html>
