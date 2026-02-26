<!-- Admin: Gestión de categorías -->
<div class="card">
    <div class="card-header">
        <h3>Nueva Categoría</h3>
    </div>
    <form action="<?= BASE_URL ?>/admin/categoria/guardar" method="POST" class="inline-form-row">
        <input type="hidden" name="id" value="0">
        <div class="form-group">
            <input type="text" name="nombre" class="form-control" placeholder="Nombre de la categoría" required>
        </div>
        <div class="form-group">
            <input type="text" name="descripcion" class="form-control" placeholder="Descripción (opcional)">
        </div>
        <button type="submit" class="btn btn-primary">➕ Agregar</button>
    </form>
</div>

<div class="card">
    <div class="card-header">
        <h3>Categorías</h3>
    </div>
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Activa</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($categorias)): ?>
                <tr><td colspan="5" class="text-center">No hay categorías</td></tr>
            <?php else: ?>
                <?php foreach ($categorias as $cat): ?>
                    <tr>
                        <td><?= $cat['id'] ?></td>
                        <td>
                            <form action="<?= BASE_URL ?>/admin/categoria/guardar" method="POST" class="inline-form-row">
                                <input type="hidden" name="id" value="<?= $cat['id'] ?>">
                                <input type="text" name="nombre" class="form-control form-control-sm" 
                                       value="<?= htmlspecialchars($cat['nombre']) ?>" required>
                        </td>
                        <td>
                                <input type="text" name="descripcion" class="form-control form-control-sm"
                                       value="<?= htmlspecialchars($cat['descripcion'] ?? '') ?>">
                        </td>
                        <td>
                                <label class="checkbox-label">
                                    <input type="checkbox" name="activo" value="1" <?= ($cat['activo'] ?? true) ? 'checked' : '' ?>>
                                </label>
                        </td>
                        <td class="actions">
                                <button type="submit" class="btn btn-sm">💾</button>
                            </form>
                            <form action="<?= BASE_URL ?>/admin/categoria/eliminar/<?= $cat['id'] ?>" method="POST" 
                                  class="inline-form" onsubmit="return confirm('¿Eliminar esta categoría?')">
                                <button type="submit" class="btn btn-danger btn-sm">🗑️</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
