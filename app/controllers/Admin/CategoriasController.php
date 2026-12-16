<?php
namespace App\Controllers\Admin;

use Core\Controller;

//Inluir los modelos necesarios
require_once __DIR__ . '/../../models/Admin/Categorias.php';

use App\Models\Admin\Categorias;

class CategoriasController extends Controller
{
    protected $categoriaModel;

    public function __construct()
    {
        parent::__construct();
        $this->categoriaModel = new Categorias();
    }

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
        $this->view('admin/categorias/index', [
            'isAdmin'  => true,
            'module'    => 'admin',
            'pageTitle' => 'Categorías'
        ]);
        exit;
    }
    public function datatable(){
        $this->requiereAdmin();
        header('Content-Type: application/json; charset=utf-8');
        $draw = filter_var($_GET['draw'] ?? 1, FILTER_VALIDATE_INT);
        $start = filter_var($_GET['start'] ?? 0, FILTER_VALIDATE_INT);
        $length = filter_var($_GET['length'] ?? 10, FILTER_VALIDATE_INT);
        $orderColumnIndex = filter_var($_GET['order'][0]['column'] ?? 1, FILTER_VALIDATE_INT);
        $orderDir = $_GET['order'][0]['dir'] ?? 'asc';
        $draw = $draw === false ? 1 : max(1, $draw);
        $start = $start === false ? 0 : max(0, $start);
        $length = $length === false ? 10 : ($length === -1 ? -1 : min(100, max(1, $length)));
        $orderColumnIndex = $orderColumnIndex === false ? 1 : $orderColumnIndex;
        $orderDir = is_string($orderDir) ? $orderDir : 'asc';

        $filters = [];
        $resultado = $this->categoriaModel->obtenerCategorias($start, $length, $orderColumnIndex, $orderDir, $filters);

        echo json_encode([
            'draw' => $draw,
            'recordsTotal' => $resultado['total'],
            'recordsFiltered' => $resultado['total'],
            'data' => $resultado['data']
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    public function nuevo()
    {
        $this->requiereAdmin();
        $this->view('admin/categorias/nuevo', [
            'isAdmin'  => true,
            'module'    => 'admin',
            'pageTitle' => 'Nueva Categoría'
        ]);
        exit;
    }

    public function editar($id)
    {
        $this->requiereAdmin();
        $id = filter_var($id, FILTER_VALIDATE_INT);
        $categoria = $id ? $this->categoriaModel->ver($id) : false;

        if (!$categoria) {
            $_SESSION['flash_error'] = 'No se encontró la categoría.';
            header('Location: ' . BASE_URL . '/admin/categorias');
            exit;
        }

        $this->view('admin/categorias/editar', [
            'isAdmin'    => true,
            'module'     => 'admin',
            'pageTitle'  => 'Editar Categoría',
            'categoria'  => $categoria
        ]);
        exit;
    }

    public function guardar()
    {
        $this->requiereAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/admin/categorias/nuevo');
            exit;
        }

        $nombre = $_POST['nombre'] ?? '';
        $descripcion = $_POST['descripcion'] ?? '';
        $data = [
            'nombre' => trim(is_string($nombre) ? $nombre : ''),
            'descripcion' => trim(is_string($descripcion) ? $descripcion : '')
        ];

        if ($data['nombre'] === '') {
            $_SESSION['flash_error'] = 'El nombre de la categoría es obligatorio.';
            header('Location: ' . BASE_URL . '/admin/categorias/nuevo');
            exit;
        }

        if ($this->categoriaModel->guardar($data)) {
            $_SESSION['flash_success'] = 'Categoría registrada correctamente.';
        } else {
            $_SESSION['flash_error'] = 'No se pudo registrar la categoría.';
        }
        header('Location: ' . BASE_URL . '/admin/categorias');
        exit;
    }

    public function actualizar()
    {
        $this->requiereAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/admin/categorias');
            exit;
        }

        $nombre = $_POST['nombre'] ?? '';
        $descripcion = $_POST['descripcion'] ?? '';
        $data = [
            'id' => filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT),
            'nombre' => trim(is_string($nombre) ? $nombre : ''),
            'descripcion' => trim(is_string($descripcion) ? $descripcion : ''),
            'activo' => isset($_POST['activo']) && $_POST['activo'] === '0' ? 0 : 1
        ];

        if (!$data['id'] || $data['nombre'] === '') {
            $_SESSION['flash_error'] = 'Completa el nombre de la categoría.';
            header('Location: ' . BASE_URL . '/admin/categorias');
            exit;
        }

        if ($this->categoriaModel->actualizar($data)) {
            $_SESSION['flash_success'] = 'Categoría actualizada correctamente.';
        } else {
            $_SESSION['flash_error'] = 'No se pudo actualizar la categoría.';
        }
        header('Location: ' . BASE_URL . '/admin/categorias');
        exit;
    }

    public function eliminar($id)
    {
        $this->requiereAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/admin/categorias');
            exit;
        }

        $id = filter_var($id, FILTER_VALIDATE_INT);

        if ($id && $this->categoriaModel->eliminar($id)) {
            $_SESSION['flash_success'] = 'Categoría desactivada correctamente.';
        } else {
            $_SESSION['flash_error'] = 'No se pudo desactivar la categoría.';
        }
        header('Location: ' . BASE_URL . '/admin/categorias');
        exit;
    }
}