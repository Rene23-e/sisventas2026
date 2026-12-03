<?php

namespace App\Controllers\Admin;

use Core\Controller;
use App\Models\Admin\Ventas;

require_once __DIR__ . '/../../models/Admin/Ventas.php';

class VentasController extends Controller
{
    private function requiereAdmin()
    {
        if (!\Core\Auth::esAdmin()) {
            http_response_code(403);
            exit('Acceso denegado');
        }
    }

    public function index()
    {
        $this->requiereAdmin();

        $ventasModel = new Ventas();
        $ventas = $ventasModel->buscar();

        $this->view('admin/ventas/index', [
            'isAdmin'   => true,
            'module'    => 'admin',
            'pageTitle' => 'Ventas',
            'ventas'    => $ventas
        ]);
        exit;
    }

    public function nuevo()
    {
        $this->requiereAdmin();

        $ventasModel = new Ventas();
        $usuarios = $ventasModel->usuariosActivos();
        $productos = $ventasModel->productosDisponibles();

        $this->view('admin/ventas/nuevo', [
            'isAdmin'   => true,
            'module'    => 'admin',
            'pageTitle' => 'Nueva Venta',
            'usuarios'  => $usuarios,
            'productos' => $productos
        ]);
        exit;
    }

    public function guardar()
    {
        $this->requiereAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/admin/ventas');
            exit;
        }

        $usuarioId = filter_input(INPUT_POST, 'usuario_id', FILTER_VALIDATE_INT);
        $estado = $_POST['estado'] ?? 'Pendiente';
        $metodoPago = trim($_POST['metodo_pago'] ?? '');
        $productos = $_POST['producto_id'] ?? [];
        $cantidades = $_POST['cantidad'] ?? [];
        $items = [];

        if (is_array($productos) && is_array($cantidades)) {
            foreach ($productos as $indice => $productoId) {
                $items[] = [
                    'producto_id' => (int) $productoId,
                    'cantidad' => (int) ($cantidades[$indice] ?? 0)
                ];
            }
        }

        $estadosValidos = ['Pendiente', 'Pagado', 'Enviado', 'Entregado', 'Cancelado'];
        if (!$usuarioId || $metodoPago === '' || empty($items) || !in_array($estado, $estadosValidos, true)) {
            $_SESSION['flash_error'] = 'Completa el cliente, el método de pago y al menos un producto.';
            header('Location: ' . BASE_URL . '/admin/ventas/nuevo');
            exit;
        }

        try {
            $ventasModel = new Ventas();
            $ventaId = $ventasModel->registrar([
                'usuario_id' => $usuarioId,
                'estado' => $estado,
                'metodo_pago' => $metodoPago,
                'items' => $items
            ]);

            $_SESSION['flash_success'] = 'Venta registrada correctamente.';
            header('Location: ' . BASE_URL . '/admin/ventas/ver/' . $ventaId);
        } catch (\Throwable $exception) {
            $_SESSION['flash_error'] = $exception->getMessage();
            header('Location: ' . BASE_URL . '/admin/ventas/nuevo');
        }
        exit;
    }

    public function ver($id)
    {
        $this->requiereAdmin();

        $id = filter_var($id, FILTER_VALIDATE_INT);
        if (!$id) {
            header('Location: ' . BASE_URL . '/admin/ventas');
            exit;
        }

        $ventasModel = new Ventas();
        $venta = $ventasModel->ver($id);

        if (!$venta) {
            $_SESSION['flash_error'] = 'No se encontró la venta.';
            header('Location: ' . BASE_URL . '/admin/ventas');
            exit;
        }

        $detalle = $ventasModel->detalle($id);
        $this->view('admin/ventas/ver', [
            'isAdmin'   => true,
            'module'    => 'admin',
            'pageTitle' => 'Detalle de Venta',
            'venta'     => $venta,
            'detalle'   => $detalle
        ]);
        exit;
    }
}