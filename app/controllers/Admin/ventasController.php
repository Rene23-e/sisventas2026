<?php

namespace App\Controllers\Admin;

use Core\Controller;
use App\Models\Admin\Ventas;
use App\Models\Admin\Usuarios;

require_once __DIR__ . '/../../models/Admin/Ventas.php';
require_once __DIR__ . '/../../models/Admin/Usuarios.php';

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

    public function crearCliente()
    {
        header('Content-Type: application/json; charset=utf-8');

        if (!\Core\Auth::esAdmin()) {
            http_response_code(403);
            echo json_encode(['message' => 'Acceso denegado.']);
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['message' => 'Método no permitido.']);
            exit;
        }

        if (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') !== 'XMLHttpRequest') {
            http_response_code(400);
            echo json_encode(['message' => 'Solicitud no válida.']);
            exit;
        }

        $valorTexto = function ($campo) {
            $valor = $_POST[$campo] ?? '';
            return is_string($valor) ? trim($valor) : '';
        };
        $datos = [
            'nombre' => $valorTexto('nombre'),
            'apellidos' => $valorTexto('apellidos'),
            'email' => $valorTexto('email'),
            'telefono' => $valorTexto('telefono')
        ];
        $longitud = function ($valor) {
            return function_exists('mb_strlen') ? mb_strlen($valor, 'UTF-8') : strlen($valor);
        };

        if (
            $datos['nombre'] === '' ||
            $datos['apellidos'] === '' ||
            !filter_var($datos['email'], FILTER_VALIDATE_EMAIL) ||
            $longitud($datos['nombre']) > 100 ||
            $longitud($datos['apellidos']) > 100 ||
            $longitud($datos['email']) > 150 ||
            $longitud($datos['telefono']) > 20
        ) {
            http_response_code(422);
            echo json_encode(['message' => 'Revisa el nombre, los apellidos, el correo y el teléfono.']);
            exit;
        }

        try {
            $usuariosModel = new Usuarios();
            if ($usuariosModel->existePorCorreo($datos['email'])) {
                http_response_code(409);
                echo json_encode(['message' => 'Ya existe un usuario registrado con ese correo.']);
                exit;
            }

            $id = $usuariosModel->registrarCliente($datos);
            echo json_encode([
                'id' => $id,
                'nombre' => $datos['nombre'] . ' ' . $datos['apellidos']
            ]);
        } catch (\PDOException $exception) {
            if (isset($exception->errorInfo[1]) && (int) $exception->errorInfo[1] === 1062) {
                http_response_code(409);
                echo json_encode(['message' => 'Ya existe un usuario registrado con ese correo.']);
            } else {
                error_log('Error al registrar cliente desde ventas: ' . $exception->getMessage());
                http_response_code(500);
                echo json_encode(['message' => 'No se pudo registrar el cliente. Intenta nuevamente.']);
            }
        } catch (\Throwable $exception) {
            error_log('Error al registrar cliente desde ventas: ' . $exception->getMessage());
            http_response_code(500);
            echo json_encode(['message' => 'No se pudo registrar el cliente. Intenta nuevamente.']);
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