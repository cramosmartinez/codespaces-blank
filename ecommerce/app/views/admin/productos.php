<!-- Admin: Lista de productos -->
<div class="admin-toolbar">
    <a href="<?= BASE_URL ?>/admin/producto/crear" class="btn btn-primary">➕ Nuevo Producto</a>
</div>

<div class="card">
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Imagen</th>
                <th>Nombre</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Activo</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($productos)): ?>
                <tr><td colspan="7" class="text-center">No hay productos</td></tr>
            <?php else: ?>
                <?php foreach ($productos as $prod): ?>
                    <tr>
                        <td><?= $prod['id'] ?></td>
                        <td>
                            <img src="<?= BASE_URL ?>/uploads/<?= htmlspecialchars($prod['imagen']) ?>"
                                 alt="" class="admin-thumb"
                                 onerror="this.src='<?= BASE_URL ?>/css/placeholder.svg'">
                        </td>
                        <td><?= htmlspecialchars($prod['nombre']) ?></td>
                        <td>$<?= number_format($prod['precio'], 2) ?></td>
                        <td><?= $prod['stock'] ?></td>
                        <td>
                            <span class="badge badge-<?= $prod['activo'] ? 'success' : 'danger' ?>">
                                <?= $prod['activo'] ? 'Sí' : 'No' ?>
                            </span>
                        </td>
                        <td class="actions">
                            <a href="<?= BASE_URL ?>/admin/producto/editar/<?= $prod['id'] ?>" 
                               class="btn btn-sm">✏️ Editar</a>
                            <form action="<?= BASE_URL ?>/admin/producto/eliminar/<?= $prod['id'] ?>" 
                                  method="POST" class="inline-form"
                                  onsubmit="return confirm('¿Eliminar este producto?')">
                                <button type="submit" class="btn btn-danger btn-sm">🗑️</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- Paginación -->
    <?php if (($paginacion['totalPages'] ?? 1) > 1): ?>
        <div class="pagination">
            <?php for ($i = 1; $i <= $paginacion['totalPages']; $i++): ?>
                <a href="<?= BASE_URL ?>/admin/productos?page=<?= $i ?>" 
                   class="page-link <?= $i == ($paginacion['page'] ?? 1) ? 'active' : '' ?>">
                    <?= $i ?>
                </a>
            <?php endfor; ?>
        </div>
    <?php endif; ?>
</div>
