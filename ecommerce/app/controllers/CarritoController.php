<?php
/**
 * Controlador de Carrito de Compras
 */
class CarritoController extends Controller
{
    private Carrito $carritoModel;

    public function __construct()
    {
        $this->carritoModel = new Carrito();
    }

    /**
     * Ver carrito
     */
    public function index(): void
    {
        $this->requireLogin();

        $carrito = $this->carritoModel->getOrCreate($this->getUserId());
        $items = $this->carritoModel->getItems($carrito['id']);
        $total = $this->carritoModel->getTotal($carrito['id']);

        $this->render('carrito/index', [
            'items'     => $items,
            'total'     => $total,
            'carritoId' => $carrito['id'],
            'pageTitle' => 'Mi Carrito',
        ]);
    }

    /**
     * Agregar producto al carrito
     */
    public function agregar(): void
    {
        $this->requireLogin();

        $productoId = (int) $this->post('producto_id', 0);
        $cantidad = (int) $this->post('cantidad', 1);

        if ($productoId <= 0 || $cantidad <= 0) {
            $this->flash('danger', 'Datos inválidos');
            $this->redirect('/productos');
            return;
        }

        // Verificar que el producto existe y tiene stock
        $productoModel = new Producto();
        $producto = $productoModel->getById($productoId);

        if (!$producto || !$producto['activo']) {
            $this->flash('danger', 'Producto no disponible');
            $this->redirect('/productos');
            return;
        }

        if ($producto['stock'] < $cantidad) {
            $this->flash('warning', 'Stock insuficiente. Disponible: ' . $producto['stock']);
            $this->redirect('/producto/' . $productoId);
            return;
        }

        $carrito = $this->carritoModel->getOrCreate($this->getUserId());
        $this->carritoModel->agregarItem($carrito['id'], $productoId, $cantidad);

        $this->flash('success', 'Producto agregado al carrito');
        $this->redirect('/carrito');
    }

    /**
     * Actualizar cantidad
     */
    public function actualizar(): void
    {
        $this->requireLogin();

        $productoId = (int) $this->post('producto_id', 0);
        $cantidad = (int) $this->post('cantidad', 0);

        $carrito = $this->carritoModel->getOrCreate($this->getUserId());
        $this->carritoModel->actualizarCantidad($carrito['id'], $productoId, $cantidad);

        $this->flash('success', 'Carrito actualizado');
        $this->redirect('/carrito');
    }

    /**
     * Eliminar item del carrito
     */
    public function eliminar(): void
    {
        $this->requireLogin();

        $productoId = (int) $this->post('producto_id', 0);

        $carrito = $this->carritoModel->getOrCreate($this->getUserId());
        $this->carritoModel->eliminarItem($carrito['id'], $productoId);

        $this->flash('success', 'Producto eliminado del carrito');
        $this->redirect('/carrito');
    }
}
