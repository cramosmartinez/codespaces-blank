<?php
/**
 * Controlador de Administración
 */
class AdminController extends Controller
{
    private Producto $productoModel;
    private Categoria $categoriaModel;
    private Pedido $pedidoModel;

    public function __construct()
    {
        $this->productoModel = new Producto();
        $this->categoriaModel = new Categoria();
        $this->pedidoModel = new Pedido();
    }

    /**
     * Dashboard principal del admin
     */
    public function dashboard(): void
    {
        $this->requireAdmin();

        $stats = $this->pedidoModel->getEstadisticas();
        $pedidosRecientes = $this->pedidoModel->getTodos(1, 5);

        $this->render('admin/dashboard', [
            'stats'            => $stats,
            'pedidosRecientes' => $pedidosRecientes['data'],
            'pageTitle'        => 'Dashboard Admin',
        ], 'admin');
    }

    // =========================================
    // CRUD PRODUCTOS
    // =========================================

    /**
     * Listar productos (admin)
     */
    public function productos(): void
    {
        $this->requireAdmin();

        $page = (int) $this->get('page', 1);
        $productos = $this->productoModel->paginate($page, 20);

        $this->render('admin/productos', [
            'productos'  => $productos['data'],
            'paginacion' => $productos,
            'pageTitle'  => 'Gestión de Productos',
        ], 'admin');
    }

    /**
     * Formulario crear producto
     */
    public function productoCrear(): void
    {
        $this->requireAdmin();

        $categorias = $this->categoriaModel->getActivas();

        $this->render('admin/producto_form', [
            'producto'   => null,
            'categorias' => $categorias,
            'pageTitle'  => 'Nuevo Producto',
        ], 'admin');
    }

    /**
     * Guardar nuevo producto
     */
    public function productoGuardar(): void
    {
        $this->requireAdmin();

        $data = [
            'nombre'      => trim($this->post('nombre', '')),
            'descripcion' => trim($this->post('descripcion', '')),
            'precio'      => (float) $this->post('precio', 0),
            'stock'       => (int) $this->post('stock', 0),
            'imagen'      => 'default.jpg',
            'activo'      => $this->post('activo') ? true : false,
        ];

        if (empty($data['nombre']) || $data['precio'] <= 0) {
            $this->flash('danger', 'Nombre y precio son obligatorios');
            $this->redirect('/admin/producto/crear');
            return;
        }

        // Manejar upload de imagen
        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
            $data['imagen'] = $this->subirImagen($_FILES['imagen']);
        }

        $id = $this->productoModel->crear($data);

        if ($id) {
            // Asignar categorías
            $categorias = $this->post('categorias', []);
            if (!empty($categorias)) {
                $this->productoModel->asignarCategorias($id, $categorias);
            }
            $this->flash('success', 'Producto creado exitosamente');
        } else {
            $this->flash('danger', 'Error al crear el producto');
        }

        $this->redirect('/admin/productos');
    }

    /**
     * Formulario editar producto
     */
    public function productoEditar(int $id): void
    {
        $this->requireAdmin();

        $producto = $this->productoModel->getById($id);
        if (!$producto) {
            $this->flash('danger', 'Producto no encontrado');
            $this->redirect('/admin/productos');
            return;
        }

        $categorias = $this->categoriaModel->getActivas();
        $productoCategorias = $this->productoModel->getCategorias($id);
        $catIds = array_column($productoCategorias, 'id');

        $this->render('admin/producto_form', [
            'producto'            => $producto,
            'categorias'          => $categorias,
            'categoriasAsignadas' => $catIds,
            'pageTitle'           => 'Editar Producto',
        ], 'admin');
    }

    /**
     * Actualizar producto
     */
    public function productoActualizar(int $id): void
    {
        $this->requireAdmin();

        $data = [
            'nombre'      => trim($this->post('nombre', '')),
            'descripcion' => trim($this->post('descripcion', '')),
            'precio'      => (float) $this->post('precio', 0),
            'stock'       => (int) $this->post('stock', 0),
            'activo'      => $this->post('activo') ? true : false,
        ];

        // Mantener imagen actual si no se sube una nueva
        $producto = $this->productoModel->getById($id);
        $data['imagen'] = $producto['imagen'] ?? 'default.jpg';

        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
            $data['imagen'] = $this->subirImagen($_FILES['imagen']);
        }

        $this->productoModel->actualizar($id, $data);

        // Actualizar categorías
        $categorias = $this->post('categorias', []);
        $this->productoModel->asignarCategorias($id, is_array($categorias) ? $categorias : []);

        $this->flash('success', 'Producto actualizado');
        $this->redirect('/admin/productos');
    }

    /**
     * Eliminar producto
     */
    public function productoEliminar(int $id): void
    {
        $this->requireAdmin();

        $this->productoModel->delete($id);
        $this->flash('success', 'Producto eliminado');
        $this->redirect('/admin/productos');
    }

    // =========================================
    // CRUD CATEGORÍAS
    // =========================================

    /**
     * Listar categorías
     */
    public function categorias(): void
    {
        $this->requireAdmin();

        $categorias = $this->categoriaModel->getAll('nombre', 'ASC');

        $this->render('admin/categorias', [
            'categorias' => $categorias,
            'pageTitle'  => 'Gestión de Categorías',
        ], 'admin');
    }

    /**
     * Guardar categoría (crear o actualizar)
     */
    public function categoriaGuardar(): void
    {
        $this->requireAdmin();

        $id = (int) $this->post('id', 0);
        $nombre = trim($this->post('nombre', ''));
        $descripcion = trim($this->post('descripcion', ''));

        if (empty($nombre)) {
            $this->flash('danger', 'El nombre es obligatorio');
            $this->redirect('/admin/categorias');
            return;
        }

        if ($id > 0) {
            $activo = $this->post('activo') ? true : false;
            $this->categoriaModel->actualizar($id, $nombre, $descripcion, $activo);
            $this->flash('success', 'Categoría actualizada');
        } else {
            $this->categoriaModel->crear($nombre, $descripcion);
            $this->flash('success', 'Categoría creada');
        }

        $this->redirect('/admin/categorias');
    }

    /**
     * Eliminar categoría
     */
    public function categoriaEliminar(int $id): void
    {
        $this->requireAdmin();

        $this->categoriaModel->delete($id);
        $this->flash('success', 'Categoría eliminada');
        $this->redirect('/admin/categorias');
    }

    // =========================================
    // PEDIDOS (Admin)
    // =========================================

    /**
     * Ver pedidos (admin)
     */
    public function pedidos(): void
    {
        $this->requireAdmin();

        $page = (int) $this->get('page', 1);
        $pedidos = $this->pedidoModel->getTodos($page);

        $this->render('admin/pedidos', [
            'pedidos'    => $pedidos['data'],
            'paginacion' => $pedidos,
            'pageTitle'  => 'Gestión de Pedidos',
        ], 'admin');
    }

    /**
     * Cambiar estado del pedido
     */
    public function pedidoEstado(int $id): void
    {
        $this->requireAdmin();

        $estado = $this->post('estado', '');
        $this->pedidoModel->actualizarEstado($id, $estado);

        $this->flash('success', 'Estado del pedido actualizado');
        $this->redirect('/admin/pedidos');
    }

    // =========================================
    // UTILIDADES
    // =========================================

    /**
     * Subir imagen de producto
     */
    private function subirImagen(array $file): string
    {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];

        if (!in_array($file['type'], $allowedTypes)) {
            return 'default.jpg';
        }

        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = 'producto_' . time() . '_' . uniqid() . '.' . $ext;
        $destination = UPLOAD_PATH . '/' . $filename;

        if (move_uploaded_file($file['tmp_name'], $destination)) {
            return $filename;
        }

        return 'default.jpg';
    }
}
