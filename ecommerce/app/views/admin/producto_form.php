<!-- Admin: Formulario de producto (crear/editar) -->
<div class="card">
    <form action="<?= $producto ? BASE_URL . '/admin/producto/actualizar/' . $producto['id'] : BASE_URL . '/admin/producto/guardar' ?>" 
          method="POST" enctype="multipart/form-data">

        <div class="form-grid">
            <div class="form-group">
                <label for="nombre">Nombre del Producto *</label>
                <input type="text" name="nombre" id="nombre" class="form-control" required
                       value="<?= htmlspecialchars($producto['nombre'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label for="precio">Precio ($) *</label>
                <input type="number" name="precio" id="precio" class="form-control" required
                       step="0.01" min="0" value="<?= $producto['precio'] ?? '' ?>">
            </div>

            <div class="form-group">
                <label for="stock">Stock</label>
                <input type="number" name="stock" id="stock" class="form-control"
                       min="0" value="<?= $producto['stock'] ?? 0 ?>">
            </div>

            <div class="form-group">
                <label for="imagen">Imagen</label>
                <input type="file" name="imagen" id="imagen" class="form-control" accept="image/*">
                <?php if ($producto && $producto['imagen'] !== 'default.jpg'): ?>
                    <p class="form-text">Actual: <?= htmlspecialchars($producto['imagen']) ?></p>
                <?php endif; ?>
            </div>
        </div>

        <div class="form-group">
            <label for="descripcion">Descripción</label>
            <textarea name="descripcion" id="descripcion" rows="4" class="form-control"><?= htmlspecialchars($producto['descripcion'] ?? '') ?></textarea>
        </div>

        <!-- Categorías -->
        <div class="form-group">
            <label>Categorías</label>
            <div class="checkbox-group">
                <?php foreach ($categorias as $cat): ?>
                    <label class="checkbox-label">
                        <input type="checkbox" name="categorias[]" value="<?= $cat['id'] ?>"
                               <?= in_array($cat['id'], $categoriasAsignadas ?? []) ? 'checked' : '' ?>>
                        <?= htmlspecialchars($cat['nombre']) ?>
                    </label>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="form-group">
            <label class="checkbox-label">
                <input type="checkbox" name="activo" value="1"
                       <?= ($producto === null || ($producto['activo'] ?? true)) ? 'checked' : '' ?>>
                Producto activo
            </label>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                <?= $producto ? '💾 Actualizar' : '➕ Crear Producto' ?>
            </button>
            <a href="<?= BASE_URL ?>/admin/productos" class="btn btn-outline">Cancelar</a>
        </div>
    </form>
</div>
