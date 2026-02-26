<?php
/**
 * Controlador de Productos (tienda pública)
 */
class ProductoController extends Controller
{
    private Producto $productoModel;
    private Categoria $categoriaModel;

    public function __construct()
    {
        $this->productoModel = new Producto();
        $this->categoriaModel = new Categoria();
    }

    /**
     * Listado de productos (página principal de tienda)
     */
    public function index(): void
    {
        $page = (int) ($this->get('page', 1));
        $categoriaId = $this->get('categoria');
        $busqueda = $this->get('q');

        $categorias = $this->categoriaModel->getActivas();

        if ($busqueda) {
            $productos = $this->productoModel->buscar($busqueda, $page);
            $titulo = "Resultados para: " . htmlspecialchars($busqueda);
        } elseif ($categoriaId) {
            $productos = $this->productoModel->getPorCategoria((int) $categoriaId, $page);
            $cat = $this->categoriaModel->getById((int) $categoriaId);
            $titulo = $cat ? "Categoría: " . $cat['nombre'] : "Productos";
        } else {
            $productos = $this->productoModel->getActivos($page);
            $titulo = "Todos los Productos";
        }

        $this->render('productos/index', [
            'productos'   => $productos['data'],
            'categorias'  => $categorias,
            'titulo'      => $titulo,
            'paginacion'  => $productos,
            'busqueda'    => $busqueda,
            'categoriaId' => $categoriaId,
            'pageTitle'   => 'Tienda',
        ]);
    }

    /**
     * Ver detalle de un producto
     */
    public function ver(int $id): void
    {
        $producto = $this->productoModel->getById($id);

        if (!$producto || !$producto['activo']) {
            $this->flash('danger', 'Producto no encontrado');
            $this->redirect('/productos');
            return;
        }

        $categorias = $this->productoModel->getCategorias($id);

        $this->render('productos/ver', [
            'producto'   => $producto,
            'categorias' => $categorias,
            'pageTitle'  => $producto['nombre'],
        ]);
    }
}
