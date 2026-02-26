<div class="product-detail">
    <div class="product-detail-grid">
        <!-- Imagen -->
        <div class="product-detail-image">
            <img src="<?= BASE_URL ?>/uploads/<?= htmlspecialchars($producto['imagen']) ?>" 
                 alt="<?= htmlspecialchars($producto['nombre']) ?>"
                 onerror="this.src='<?= BASE_URL ?>/css/placeholder.svg'">
        </div>

        <!-- Info -->
        <div class="product-detail-info">
            <h1><?= htmlspecialchars($producto['nombre']) ?></h1>
            
            <p class="product-detail-price">$<?= number_format($producto['precio'], 2) ?></p>

            <!-- Categorías -->
            <?php if (!empty($categorias)): ?>
                <div class="product-categories">
                    <?php foreach ($categorias as $cat): ?>
                        <a href="<?= BASE_URL ?>/productos?categoria=<?= $cat['id'] ?>" class="badge">
                            <?= htmlspecialchars($cat['nombre']) ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div class="product-detail-desc">
                <h3>Descripción</h3>
                <p><?= nl2br(htmlspecialchars($producto['descripcion'])) ?></p>
            </div>

            <div class="product-detail-stock">
                <?php if ($producto['stock'] > 0): ?>
                    <span class="badge badge-success">En stock: <?= $producto['stock'] ?> unidades</span>
                <?php else: ?>
                    <span class="badge badge-danger">Producto agotado</span>
                <?php endif; ?>
            </div>

            <?php if ($producto['stock'] > 0 && isset($_SESSION['usuario_id'])): ?>
                <form action="<?= BASE_URL ?>/carrito/agregar" method="POST" class="add-to-cart-form">
                    <input type="hidden" name="producto_id" value="<?= $producto['id'] ?>">
                    <div class="quantity-selector">
                        <label for="cantidad">Cantidad:</label>
                        <input type="number" name="cantidad" id="cantidad" value="1" 
                               min="1" max="<?= $producto['stock'] ?>" class="input-quantity">
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg">
                        🛒 Agregar al Carrito
                    </button>
                </form>
            <?php elseif (!isset($_SESSION['usuario_id'])): ?>
                <a href="<?= BASE_URL ?>/login" class="btn btn-primary btn-lg">
                    Inicia sesión para comprar
                </a>
            <?php endif; ?>

            <a href="<?= BASE_URL ?>/productos" class="btn btn-outline">← Volver a la tienda</a>
        </div>
    </div>
</div>
