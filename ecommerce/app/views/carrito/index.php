<div class="page-header">
    <h2>🛒 Mi Carrito</h2>
</div>

<?php if (empty($items)): ?>
    <div class="empty-state">
        <h3>Tu carrito está vacío</h3>
        <p>¡Explora nuestra tienda y encuentra productos increíbles!</p>
        <a href="<?= BASE_URL ?>/productos" class="btn btn-primary">Ir a la tienda</a>
    </div>
<?php else: ?>
    <div class="cart-layout">
        <div class="cart-items">
            <table class="table">
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Precio</th>
                        <th>Cantidad</th>
                        <th>Subtotal</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td class="cart-product">
                                <img src="<?= BASE_URL ?>/uploads/<?= htmlspecialchars($item['imagen']) ?>"
                                     alt="<?= htmlspecialchars($item['nombre']) ?>"
                                     onerror="this.src='<?= BASE_URL ?>/css/placeholder.svg'"
                                     class="cart-thumb">
                                <a href="<?= BASE_URL ?>/producto/<?= $item['producto_id'] ?>">
                                    <?= htmlspecialchars($item['nombre']) ?>
                                </a>
                            </td>
                            <td>$<?= number_format($item['precio'], 2) ?></td>
                            <td>
                                <form action="<?= BASE_URL ?>/carrito/actualizar" method="POST" class="cart-qty-form">
                                    <input type="hidden" name="producto_id" value="<?= $item['producto_id'] ?>">
                                    <input type="number" name="cantidad" value="<?= $item['cantidad'] ?>" 
                                           min="1" max="<?= $item['stock'] ?>" class="input-quantity">
                                    <button type="submit" class="btn btn-sm">✔</button>
                                </form>
                            </td>
                            <td class="cart-subtotal">$<?= number_format($item['subtotal'], 2) ?></td>
                            <td>
                                <form action="<?= BASE_URL ?>/carrito/eliminar" method="POST">
                                    <input type="hidden" name="producto_id" value="<?= $item['producto_id'] ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">🗑️</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="cart-summary">
            <div class="card">
                <h3>Resumen del Pedido</h3>
                <div class="summary-row">
                    <span>Subtotal:</span>
                    <span>$<?= number_format($total, 2) ?></span>
                </div>
                <div class="summary-row">
                    <span>Envío:</span>
                    <span>Gratis</span>
                </div>
                <hr>
                <div class="summary-row summary-total">
                    <span>Total:</span>
                    <span>$<?= number_format($total, 2) ?></span>
                </div>
                <a href="<?= BASE_URL ?>/checkout" class="btn btn-primary btn-block btn-lg">
                    Proceder al Checkout
                </a>
                <a href="<?= BASE_URL ?>/productos" class="btn btn-outline btn-block">
                    Seguir comprando
                </a>
            </div>
        </div>
    </div>
<?php endif; ?>
