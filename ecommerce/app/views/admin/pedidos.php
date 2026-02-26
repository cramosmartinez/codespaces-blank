<!-- Admin: Gestión de pedidos -->
<div class="card">
    <table class="table">
        <thead>
            <tr>
                <th>Pedido</th>
                <th>Cliente</th>
                <th>Email</th>
                <th>Total</th>
                <th>Estado</th>
                <th>Fecha</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($pedidos)): ?>
                <tr><td colspan="7" class="text-center">No hay pedidos</td></tr>
            <?php else: ?>
                <?php foreach ($pedidos as $pedido): ?>
                    <tr>
                        <td><a href="<?= BASE_URL ?>/pedido/<?= $pedido['id'] ?>">#<?= $pedido['id'] ?></a></td>
                        <td><?= htmlspecialchars($pedido['usuario_nombre'] ?? 'N/A') ?></td>
                        <td><?= htmlspecialchars($pedido['usuario_email'] ?? 'N/A') ?></td>
                        <td>$<?= number_format($pedido['total'], 2) ?></td>
                        <td>
                            <span class="badge badge-<?= $pedido['estado'] === 'entregado' ? 'success' : ($pedido['estado'] === 'cancelado' ? 'danger' : 'warning') ?>">
                                <?= ucfirst($pedido['estado']) ?>
                            </span>
                        </td>
                        <td><?= date('d/m/Y H:i', strtotime($pedido['fecha'])) ?></td>
                        <td>
                            <form action="<?= BASE_URL ?>/admin/pedido/estado/<?= $pedido['id'] ?>" method="POST" class="inline-form-row">
                                <select name="estado" class="form-control form-control-sm">
                                    <?php foreach (['pendiente', 'procesando', 'enviado', 'entregado', 'cancelado'] as $estado): ?>
                                        <option value="<?= $estado ?>" <?= $pedido['estado'] === $estado ? 'selected' : '' ?>>
                                            <?= ucfirst($estado) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="submit" class="btn btn-sm">✔</button>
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
                <a href="<?= BASE_URL ?>/admin/pedidos?page=<?= $i ?>" 
                   class="page-link <?= $i == ($paginacion['page'] ?? 1) ? 'active' : '' ?>">
                    <?= $i ?>
                </a>
            <?php endfor; ?>
        </div>
    <?php endif; ?>
</div>
