<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Tienda') ?> - <?= STORE_NAME ?></title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <!-- Navegación principal -->
    <header class="navbar">
        <div class="container nav-container">
            <a href="<?= BASE_URL ?>/productos" class="logo"><?= STORE_NAME ?></a>

            <!-- Búsqueda -->
            <form action="<?= BASE_URL ?>/productos" method="GET" class="search-form">
                <input type="text" name="q" placeholder="Buscar productos..." 
                       value="<?= htmlspecialchars($busqueda ?? '') ?>">
                <button type="submit">🔍</button>
            </form>

            <nav class="nav-links">
                <a href="<?= BASE_URL ?>/productos">Tienda</a>
                <?php if (isset($_SESSION['usuario_id'])): ?>
                    <a href="<?= BASE_URL ?>/carrito">🛒 Carrito</a>
                    <a href="<?= BASE_URL ?>/pedidos">Mis Pedidos</a>
                    <a href="<?= BASE_URL ?>/perfil"><?= htmlspecialchars($_SESSION['usuario_nombre']) ?></a>
                    <?php if (($_SESSION['usuario_rol'] ?? '') === 'admin'): ?>
                        <a href="<?= BASE_URL ?>/admin/dashboard" class="btn btn-sm">Admin</a>
                    <?php endif; ?>
                    <a href="<?= BASE_URL ?>/logout" class="btn btn-outline btn-sm">Salir</a>
                <?php else: ?>
                    <a href="<?= BASE_URL ?>/login" class="btn btn-sm">Iniciar Sesión</a>
                    <a href="<?= BASE_URL ?>/registro" class="btn btn-primary btn-sm">Registrarse</a>
                <?php endif; ?>
            </nav>

            <!-- Menú hamburguesa (móvil) -->
            <button class="menu-toggle" onclick="document.querySelector('.nav-links').classList.toggle('active')">☰</button>
        </div>
    </header>

    <!-- Mensajes flash -->
    <?php if (isset($_SESSION['flash'])): ?>
        <div class="container">
            <div class="alert alert-<?= $_SESSION['flash']['type'] ?>">
                <?= htmlspecialchars($_SESSION['flash']['message']) ?>
                <button class="alert-close" onclick="this.parentElement.remove()">&times;</button>
            </div>
        </div>
        <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>

    <!-- Contenido principal -->
    <main class="container main-content">
        <?= $content ?>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div>
                    <h4><?= STORE_NAME ?></h4>
                    <p>Tu tienda online de confianza.</p>
                </div>
                <div>
                    <h4>Enlaces</h4>
                    <ul>
                        <li><a href="<?= BASE_URL ?>/productos">Tienda</a></li>
                        <li><a href="<?= BASE_URL ?>/login">Mi Cuenta</a></li>
                    </ul>
                </div>
                <div>
                    <h4>Contacto</h4>
                    <p><?= STORE_EMAIL ?></p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?= date('Y') ?> <?= STORE_NAME ?>. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>

    <script src="/js/app.js"></script>
</body>
</html>
