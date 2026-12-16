<?php

namespace App\Controllers\Tienda;

use Core\Controller;

class OfertasController extends Controller
{
    public function index()
    {
        $this->view('tienda/ofertas/index', [
            'ofertas' => [
                [
                    'categoria' => 'Computadoras',
                    'nombre' => 'Laptop Lenovo IdeaPad Slim 3',
                    'descripcion' => 'Rendimiento para estudiar, trabajar y disfrutar tu contenido.',
                    'precio' => 2299.00,
                    'precio_anterior' => 2799.00,
                    'icono' => 'mdi-laptop',
                    'etiqueta' => 'Lo más buscado',
                ],
                [
                    'categoria' => 'Monitores',
                    'nombre' => 'Monitor IPS Full HD de 24 pulgadas',
                    'descripcion' => 'Imágenes nítidas y colores vivos para tu espacio de trabajo.',
                    'precio' => 499.00,
                    'precio_anterior' => 599.00,
                    'icono' => 'mdi-monitor',
                    'etiqueta' => 'Para tu setup',
                ],
                [
                    'categoria' => 'Almacenamiento',
                    'nombre' => 'SSD NVMe de 1 TB',
                    'descripcion' => 'Más espacio y velocidad para tus archivos y aplicaciones.',
                    'precio' => 299.00,
                    'precio_anterior' => 379.00,
                    'icono' => 'mdi-harddisk',
                    'etiqueta' => 'Mejora tu PC',
                ],
                [
                    'categoria' => 'Audio',
                    'nombre' => 'Audífonos gaming con micrófono',
                    'descripcion' => 'Comodidad y sonido envolvente para jugar o hacer videollamadas.',
                    'precio' => 249.00,
                    'precio_anterior' => 299.00,
                    'icono' => 'mdi-headphones',
                    'etiqueta' => 'Sonido inmersivo',
                ],
                [
                    'categoria' => 'Accesorios',
                    'nombre' => 'Teclado mecánico RGB',
                    'descripcion' => 'Respuesta precisa y retroiluminación para completar tu setup.',
                    'precio' => 169.00,
                    'precio_anterior' => 219.00,
                    'icono' => 'mdi-keyboard',
                    'etiqueta' => 'Para gamers',
                ],
                [
                    'categoria' => 'Accesorios',
                    'nombre' => 'Mouse inalámbrico ergonómico',
                    'descripcion' => 'Control cómodo y preciso para el día a día.',
                    'precio' => 89.00,
                    'precio_anterior' => 119.00,
                    'icono' => 'mdi-mouse',
                    'etiqueta' => 'Esencial',
                ],
            ],
            'isTienda' => true,
            'module' => 'tienda',
            'pageTitle' => 'Ofertas tecnológicas'
        ]);
        exit;
    }
}
