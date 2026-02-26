<div class="page-header">
    <h2>Pedido #<?= $pedido['id'] ?></h2>
</div>

<div class="order-detail">
    <div class="card">
        <div class="order-header">
            <div>
                <p><strong>Fecha:</strong> <?= date('d/m/Y H:i', strtotime($pedido['fecha'])) ?></p>
                <p><strong>Estado:</strong> 
                    <span class="badge badge-<?= $pedido['estado'] === 'entregado' ? 'success' : ($pedido['estado'] === 'cancelado' ? 'danger' : 'warning') ?>">
                        <?= ucfirst($pedido['estado']) ?>
                    </span>
                </p>
            </div>
            <div>
                <p><strong>Total:</strong> <span class="order-total">$<?= number_format($pedido['total'], 2) ?></span></p>
            </div>
        </div>

        <?php if (!empty($pedido['direccion'])): ?>
            <div class="order-address">
                <h4>Dirección de envío</h4>
                <p><?= nl2br(htmlspecialchars($pedido['direccion'])) ?></p>
            </div>
        <?php endif; ?>

        <h3>Productos del pedido</h3>
        <table class="table">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Precio unitario</th>
                    <th>Cantidad</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pedido['items'] as $item): ?>
                    <tr>
                        <td>
                            <a href="<?= BASE_URL ?>/producto/<?= $item['producto_id'] ?>">
                                <?= htmlspecialchars($item['nombre']) ?>
                            </a>
                        </td>
                        <td>$<?= number_format($item['precio'], 2) ?></td>
                        <td><?= $item['cantidad'] ?></td>
                        <td>$<?= number_format($item['precio'] * $item['cantidad'], 2) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3"><strong>Total</strong></td>
                    <td><strong>$<?= number_format($pedido['total'], 2) ?></strong></td>
                </tr>
            </tfoot>
        </table>
    </div>

    <a href="<?= BASE_URL ?>/pedidos" class="btn btn-outline">← Volver a mis pedidos</a>
</div>
