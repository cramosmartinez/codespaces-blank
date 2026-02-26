<div class="page-header">
    <h2>👤 Mi Perfil</h2>
</div>

<div class="profile-layout">
    <div class="card">
        <h3>Información Personal</h3>
        <form action="<?= BASE_URL ?>/perfil" method="POST">
            <div class="form-group">
                <label for="nombre">Nombre</label>
                <input type="text" name="nombre" id="nombre" class="form-control" 
                       value="<?= htmlspecialchars($usuario['nombre']) ?>" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" class="form-control" 
                       value="<?= htmlspecialchars($usuario['email']) ?>" required>
            </div>
            <div class="form-group">
                <label>Miembro desde</label>
                <p class="form-text"><?= date('d/m/Y', strtotime($usuario['fecha_registro'])) ?></p>
            </div>
            <button type="submit" class="btn btn-primary">Actualizar Perfil</button>
        </form>
    </div>

    <div class="card">
        <h3>Acciones Rápidas</h3>
        <div class="quick-actions">
            <a href="<?= BASE_URL ?>/pedidos" class="btn btn-outline btn-block">📋 Mis Pedidos</a>
            <a href="<?= BASE_URL ?>/carrito" class="btn btn-outline btn-block">🛒 Mi Carrito</a>
            <a href="<?= BASE_URL ?>/productos" class="btn btn-outline btn-block">🏪 Ir a la Tienda</a>
        </div>
    </div>
</div>
