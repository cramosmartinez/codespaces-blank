<div class="page-header">
    <h2>Finalizar Compra</h2>
</div>

<div class="checkout-layout">
    <!-- Resumen del pedido -->
    <div class="checkout-items">
        <h3>Resumen de tu pedido</h3>
        <table class="table">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Cant.</th>
                    <th>Precio</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?= htmlspecialchars($item['nombre']) ?></td>
                        <td><?= $item['cantidad'] ?></td>
                        <td>$<?= number_format($item['precio'], 2) ?></td>
                        <td>$<?= number_format($item['subtotal'], 2) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3"><strong>Total</strong></td>
                    <td><strong>$<?= number_format($total, 2) ?></strong></td>
                </tr>
            </tfoot>
        </table>
    </div>

    <!-- Formulario de envío -->
    <div class="checkout-form">
        <div class="card">
            <h3>Datos de Envío</h3>
            <form action="<?= BASE_URL ?>/pedido/crear" method="POST">
                <div class="form-group">
                    <label for="nombre">Nombre completo</label>
                    <input type="text" id="nombre" value="<?= htmlspecialchars($_SESSION['usuario_nombre'] ?? '') ?>" 
                           class="form-control" disabled>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" value="<?= htmlspecialchars($_SESSION['usuario_email'] ?? '') ?>" 
                           class="form-control" disabled>
                </div>
                <div class="form-group">
                    <label for="direccion">Dirección de envío *</label>
                    <textarea name="direccion" id="direccion" rows="3" class="form-control" 
                              required placeholder="Calle, número, colonia, ciudad, estado, CP"></textarea>
                </div>

                <div class="checkout-total">
                    <p>Total a pagar: <strong>$<?= number_format($total, 2) ?></strong></p>
                </div>

                <button type="submit" class="btn btn-primary btn-block btn-lg">
                    ✅ Confirmar Pedido
                </button>
                <a href="<?= BASE_URL ?>/carrito" class="btn btn-outline btn-block">
                    ← Volver al carrito
                </a>
            </form>
        </div>
    </div>
</div>
