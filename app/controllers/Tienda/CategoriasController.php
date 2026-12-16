<?php

namespace App\Controllers\Tienda;

require_once __DIR__ . '/../../models/Admin/Categorias.php';
require_once __DIR__ . '/../../models/Admin/Productos.php';

use App\Models\Admin\Categorias;
use App\Models\Admin\Productos;
use Core\Controller;

class CategoriasController extends Controller
{
    public function index()
    {
        $categorias = (new Categorias())->categorias_select();
        $this->view('tienda/categorias/index', [
            'categorias' => $categorias,
            'isTienda' => true,
            'module' => 'tienda',
            'pageTitle' => 'Categorías'
        ]);
        exit;
    }

    public function productos($id)
    {
        $categoriaId = filter_var($id, FILTER_VALIDATE_INT);
        $categoria = false;
        $productos = [];

        if ($categoriaId !== false && $categoriaId > 0) {
            $categoriasModel = new Categorias();
            $categoria = $categoriasModel->ver($categoriaId);

            if ($categoria && (int) $categoria['activo'] === 1) {
                $productos = (new Productos())->buscarPorCategoria($categoriaId);
            } else {
                $categoria = false;
            }
        }

        if (!$categoria) {
            http_response_code(404);
        }

        $this->view('tienda/categorias/productos', [
            'categoria' => $categoria,
            'productos' => $productos,
            'isTienda' => true,
            'module' => 'tienda',
            'pageTitle' => $categoria ? 'Productos: ' . $categoria['nombre'] : 'Categoría no encontrada'
        ]);
        exit;
    }
}
