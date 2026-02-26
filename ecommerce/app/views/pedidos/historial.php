<div class="page-header">
    <h2>📋 Mis Pedidos</h2>
</div>

<?php if (empty($pedidos)): ?>
    <div class="empty-state">
        <h3>No tienes pedidos aún</h3>
        <p>¡Explora nuestra tienda y haz tu primer pedido!</p>
        <a href="<?= BASE_URL ?>/productos" class="btn btn-primary">Ir a la tienda</a>
    </div>
<?php else: ?>
    <table class="table">
        <thead>
            <tr>
                <th>Pedido #</th>
                <th>Fecha</th>
                <th>Total</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($pedidos as $pedido): ?>
                <tr>
                    <td>#<?= $pedido['id'] ?></td>
                    <td><?= date('d/m/Y H:i', strtotime($pedido['fecha'])) ?></td>
                    <td>$<?= number_format($pedido['total'], 2) ?></td>
                    <td>
                        <span class="badge badge-<?= $pedido['estado'] === 'entregado' ? 'success' : ($pedido['estado'] === 'cancelado' ? 'danger' : 'warning') ?>">
                            <?= ucfirst($pedido['estado']) ?>
                        </span>
                    </td>
                    <td>
                        <a href="<?= BASE_URL ?>/pedido/<?= $pedido['id'] ?>" class="btn btn-sm">Ver detalle</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
