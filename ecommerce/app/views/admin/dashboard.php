<!-- Dashboard Admin -->
<div class="dashboard-stats">
    <div class="stat-card">
        <div class="stat-icon">💰</div>
        <div class="stat-info">
            <h3>$<?= number_format($stats['total_ventas'], 2) ?></h3>
            <p>Ventas Totales</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">📋</div>
        <div class="stat-info">
            <h3><?= $stats['total_pedidos'] ?></h3>
            <p>Total Pedidos</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">⏳</div>
        <div class="stat-info">
            <h3><?= $stats['pedidos_pendientes'] ?></h3>
            <p>Pedidos Pendientes</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">👥</div>
        <div class="stat-info">
            <h3><?= $stats['total_usuarios'] ?></h3>
            <p>Clientes</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">📦</div>
        <div class="stat-info">
            <h3><?= $stats['total_productos'] ?></h3>
            <p>Productos Activos</p>
        </div>
    </div>
</div>

<!-- Pedidos recientes -->
<div class="card">
    <div class="card-header">
        <h3>Pedidos Recientes</h3>
        <a href="<?= BASE_URL ?>/admin/pedidos" class="btn btn-sm">Ver todos</a>
    </div>
    <?php if (empty($pedidosRecientes)): ?>
        <p class="text-muted">No hay pedidos aún.</p>
    <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Pedido</th>
                    <th>Cliente</th>
                    <th>Total</th>
                    <th>Estado</th>
                    <th>Fecha</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pedidosRecientes as $pedido): ?>
                    <tr>
                        <td><a href="<?= BASE_URL ?>/pedido/<?= $pedido['id'] ?>">#<?= $pedido['id'] ?></a></td>
                        <td><?= htmlspecialchars($pedido['usuario_nombre'] ?? 'N/A') ?></td>
                        <td>$<?= number_format($pedido['total'], 2) ?></td>
                        <td>
                            <span class="badge badge-<?= $pedido['estado'] === 'entregado' ? 'success' : ($pedido['estado'] === 'cancelado' ? 'danger' : 'warning') ?>">
                                <?= ucfirst($pedido['estado']) ?>
                            </span>
                        </td>
                        <td><?= date('d/m/Y H:i', strtotime($pedido['fecha'])) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<!-- Accesos rápidos -->
<div class="quick-actions-grid">
    <a href="<?= BASE_URL ?>/admin/producto/crear" class="action-card">
        <span class="action-icon">➕</span>
        <span>Nuevo Producto</span>
    </a>
    <a href="<?= BASE_URL ?>/admin/categorias" class="action-card">
        <span class="action-icon">🏷️</span>
        <span>Categorías</span>
    </a>
    <a href="<?= BASE_URL ?>/admin/pedidos" class="action-card">
        <span class="action-icon">📋</span>
        <span>Pedidos</span>
    </a>
    <a href="<?= BASE_URL ?>/productos" class="action-card">
        <span class="action-icon">🏪</span>
        <span>Ver Tienda</span>
    </a>
</div>
