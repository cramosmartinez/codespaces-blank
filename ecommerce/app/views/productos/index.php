<div class="page-header">
    <h2><?= htmlspecialchars($titulo ?? 'Productos') ?></h2>
</div>

<div class="shop-layout">
    <!-- Sidebar de categorías -->
    <aside class="shop-sidebar">
        <h3>Categorías</h3>
        <ul class="category-list">
            <li>
                <a href="<?= BASE_URL ?>/productos" 
                   class="<?= empty($categoriaId) ? 'active' : '' ?>">Todas</a>
            </li>
            <?php foreach ($categorias as $cat): ?>
                <li>
                    <a href="<?= BASE_URL ?>/productos?categoria=<?= $cat['id'] ?>"
                       class="<?= ($categoriaId ?? '') == $cat['id'] ? 'active' : '' ?>">
                        <?= htmlspecialchars($cat['nombre']) ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </aside>

    <!-- Grid de productos -->
    <div class="products-area">
        <?php if (empty($productos)): ?>
            <div class="empty-state">
                <p>No se encontraron productos.</p>
                <a href="<?= BASE_URL ?>/productos" class="btn btn-primary">Ver todos los productos</a>
            </div>
        <?php else: ?>
            <div class="product-grid">
                <?php foreach ($productos as $prod): ?>
                    <div class="product-card">
                        <div class="product-image">
                            <img src="<?= BASE_URL ?>/uploads/<?= htmlspecialchars($prod['imagen']) ?>" 
                                 alt="<?= htmlspecialchars($prod['nombre']) ?>"
                                 onerror="this.src='<?= BASE_URL ?>/css/placeholder.svg'">
                        </div>
                        <div class="product-info">
                            <h3 class="product-name">
                                <a href="<?= BASE_URL ?>/producto/<?= $prod['id'] ?>">
                                    <?= htmlspecialchars($prod['nombre']) ?>
                                </a>
                            </h3>
                            <p class="product-price">$<?= number_format($prod['precio'], 2) ?></p>
                            <p class="product-stock">
                                <?php if ($prod['stock'] > 0): ?>
                                    <span class="badge badge-success">En stock (<?= $prod['stock'] ?>)</span>
                                <?php else: ?>
                                    <span class="badge badge-danger">Agotado</span>
                                <?php endif; ?>
                            </p>
                            <?php if ($prod['stock'] > 0 && isset($_SESSION['usuario_id'])): ?>
                                <form action="<?= BASE_URL ?>/carrito/agregar" method="POST">
                                    <input type="hidden" name="producto_id" value="<?= $prod['id'] ?>">
                                    <input type="hidden" name="cantidad" value="1">
                                    <button type="submit" class="btn btn-primary btn-block">
                                        🛒 Agregar al carrito
                                    </button>
                                </form>
                            <?php elseif (!isset($_SESSION['usuario_id'])): ?>
                                <a href="<?= BASE_URL ?>/login" class="btn btn-outline btn-block">
                                    Inicia sesión para comprar
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Paginación -->
            <?php if (($paginacion['totalPages'] ?? 1) > 1): ?>
                <div class="pagination">
                    <?php for ($i = 1; $i <= $paginacion['totalPages']; $i++): ?>
                        <?php
                        $params = [];
                        if (!empty($busqueda)) $params['q'] = $busqueda;
                        if (!empty($categoriaId)) $params['categoria'] = $categoriaId;
                        $params['page'] = $i;
                        $url = BASE_URL . '/productos?' . http_build_query($params);
                        ?>
                        <a href="<?= $url ?>" 
                           class="page-link <?= $i == ($paginacion['page'] ?? 1) ? 'active' : '' ?>">
                            <?= $i ?>
                        </a>
                    <?php endfor; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>
