<?php

namespace App\Controllers\Tienda;

require_once __DIR__ . '/../../models/Admin/Productos.php';

use App\Models\Admin\Productos;
use Core\Controller;

class HomeController extends Controller
{
    public function __construct()
    {
        parent::__construct();

    }

    public function index()
    {
        $productos = (new Productos())->buscar();

        $this->view('tienda/index', [
            'productos' => $productos,
            'isTienda'  => true,
            'pageTitle' => 'Sistema de Tienda',
            'module'    => 'tienda'
        ]);
    }
}
