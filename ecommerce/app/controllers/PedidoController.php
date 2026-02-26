<?php
/**
 * Controlador de Pedidos
 */
class PedidoController extends Controller
{
    private Pedido $pedidoModel;
    private Carrito $carritoModel;

    public function __construct()
    {
        $this->pedidoModel = new Pedido();
        $this->carritoModel = new Carrito();
    }

    /**
     * Mostrar página de checkout
     */
    public function checkout(): void
    {
        $this->requireLogin();

        $carrito = $this->carritoModel->getOrCreate($this->getUserId());
        $items = $this->carritoModel->getItems($carrito['id']);
        $total = $this->carritoModel->getTotal($carrito['id']);

        if (empty($items)) {
            $this->flash('warning', 'Tu carrito está vacío');
            $this->redirect('/carrito');
            return;
        }

        $this->render('pedidos/checkout', [
            'items'     => $items,
            'total'     => $total,
            'carritoId' => $carrito['id'],
            'pageTitle' => 'Checkout',
        ]);
    }

    /**
     * Procesar pedido
     */
    public function crear(): void
    {
        $this->requireLogin();

        $direccion = trim($this->post('direccion', ''));

        if (empty($direccion)) {
            $this->flash('danger', 'La dirección de envío es obligatoria');
            $this->redirect('/checkout');
            return;
        }

        $carrito = $this->carritoModel->getOrCreate($this->getUserId());
        $pedidoId = $this->pedidoModel->crearDesdaCarrito(
            $this->getUserId(),
            $carrito['id'],
            $direccion
        );

        if ($pedidoId) {
            $this->flash('success', '¡Pedido #' . $pedidoId . ' creado exitosamente!');
            $this->redirect('/pedido/' . $pedidoId);
        } else {
            $this->flash('danger', 'Error al crear el pedido. Verifica el stock disponible.');
            $this->redirect('/checkout');
        }
    }

    /**
     * Ver detalle de un pedido
     */
    public function ver(int $id): void
    {
        $this->requireLogin();

        $pedido = $this->pedidoModel->getDetalle($id);

        if (!$pedido || ($pedido['usuario_id'] != $this->getUserId() && ($_SESSION['usuario_rol'] ?? '') !== 'admin')) {
            $this->flash('danger', 'Pedido no encontrado');
            $this->redirect('/pedidos');
            return;
        }

        $this->render('pedidos/ver', [
            'pedido'    => $pedido,
            'pageTitle' => 'Pedido #' . $id,
        ]);
    }

    /**
     * Historial de pedidos del usuario
     */
    public function historial(): void
    {
        $this->requireLogin();

        $pedidos = $this->pedidoModel->getPorUsuario($this->getUserId());

        $this->render('pedidos/historial', [
            'pedidos'   => $pedidos,
            'pageTitle' => 'Mis Pedidos',
        ]);
    }
}
