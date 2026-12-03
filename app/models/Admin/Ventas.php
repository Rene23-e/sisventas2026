<?php
namespace App\Models\Admin;
use Core\Model;
use PDO;

class Ventas extends Model{
    protected $table = 'ventas';
    protected $table_detalle = 'detalle_ventas';

    public function buscar(){
        $sql = "SELECT v.*, CONCAT(u.nombre, ' ', u.apellidos) AS usuario_nombre
                FROM {$this->table} v
                INNER JOIN usuarios u ON u.id = v.usuario_id
                ORDER BY v.fecha_venta DESC";
        $preparado = self::$db->prepare($sql);
        $preparado->execute();
        return $preparado->fetchAll(PDO::FETCH_ASSOC);
    }

    public function usuariosActivos(){
        $sql = "SELECT id, CONCAT(nombre, ' ', apellidos) AS nombre
                FROM usuarios
                WHERE activo = 1
                ORDER BY nombre, apellidos";
        $preparado = self::$db->prepare($sql);
        $preparado->execute();
        return $preparado->fetchAll(PDO::FETCH_ASSOC);
    }

    public function productosDisponibles(){
        $sql = "SELECT id, codigo_sku, nombre, precio_venta, stock_actual
                FROM productos
                WHERE activo = 1 AND stock_actual > 0
                ORDER BY nombre";
        $preparado = self::$db->prepare($sql);
        $preparado->execute();
        return $preparado->fetchAll(PDO::FETCH_ASSOC);
    }

    public function ver(int $id){
        $sql = "SELECT v.*, CONCAT(u.nombre, ' ', u.apellidos) AS usuario_nombre
                FROM {$this->table} v
                INNER JOIN usuarios u ON u.id = v.usuario_id
                WHERE v.id = :id";
        $preparado = self::$db->prepare($sql);
        $preparado->execute([':id' => $id]);
        return $preparado->fetch(PDO::FETCH_ASSOC);
    }

    public function detalle(int $ventaId){
        $sql = "SELECT dv.*, p.codigo_sku, p.nombre AS producto_nombre
                FROM {$this->table_detalle} dv
                INNER JOIN productos p ON p.id = dv.producto_id
                WHERE dv.venta_id = :venta_id";
        $preparado = self::$db->prepare($sql);
        $preparado->execute([':venta_id' => $ventaId]);
        return $preparado->fetchAll(PDO::FETCH_ASSOC);
    }

    public function registrar(array $data){
        self::$db->beginTransaction();

        try {
            $sqlVenta = "INSERT INTO {$this->table}
                         (usuario_id, total_venta, estado, metodo_pago)
                         VALUES (:usuario_id, 0, :estado, :metodo_pago)";
            $stmtVenta = self::$db->prepare($sqlVenta);
            $stmtVenta->execute([
                ':usuario_id' => $data['usuario_id'],
                ':estado' => $data['estado'],
                ':metodo_pago' => $data['metodo_pago']
            ]);

            $ventaId = (int) self::$db->lastInsertId();
            $totalVenta = 0;

            $stmtProducto = self::$db->prepare(
                "SELECT id, precio_venta, stock_actual
                 FROM productos
                 WHERE id = :id AND activo = 1
                 FOR UPDATE"
            );
            $stmtDetalle = self::$db->prepare(
                "INSERT INTO {$this->table_detalle}
                 (venta_id, producto_id, cantidad, precio_unitario, subtotal)
                 VALUES (:venta_id, :producto_id, :cantidad, :precio_unitario, :subtotal)"
            );
            $stmtStock = self::$db->prepare(
                "UPDATE productos SET stock_actual = stock_actual - :cantidad
                 WHERE id = :id"
            );

            foreach ($data['items'] as $item) {
                $productoId = (int) $item['producto_id'];
                $cantidad = (int) $item['cantidad'];

                if ($productoId <= 0 || $cantidad <= 0) {
                    throw new \InvalidArgumentException('Datos de producto inválidos.');
                }

                $stmtProducto->execute([':id' => $productoId]);
                $producto = $stmtProducto->fetch(PDO::FETCH_ASSOC);

                if (!$producto) {
                    throw new \RuntimeException('El producto no existe o está inactivo.');
                }
                if ($cantidad > (int) $producto['stock_actual']) {
                    throw new \RuntimeException('Stock insuficiente para el producto seleccionado.');
                }

                $precio = (float) $producto['precio_venta'];
                $subtotal = $precio * $cantidad;
                $totalVenta += $subtotal;

                $stmtDetalle->execute([
                    ':venta_id' => $ventaId,
                    ':producto_id' => $productoId,
                    ':cantidad' => $cantidad,
                    ':precio_unitario' => $precio,
                    ':subtotal' => $subtotal
                ]);
                if ($data['estado'] !== 'Cancelado') {
                    $stmtStock->execute([
                        ':cantidad' => $cantidad,
                        ':id' => $productoId
                    ]);
                }
            }

            $stmtTotal = self::$db->prepare(
                "UPDATE {$this->table} SET total_venta = :total WHERE id = :id"
            );
            $stmtTotal->execute([
                ':total' => $totalVenta,
                ':id' => $ventaId
            ]);

            self::$db->commit();
            return $ventaId;
        } catch (\Throwable $exception) {
            if (self::$db->inTransaction()) {
                self::$db->rollBack();
            }
            throw $exception;
        }
    }

    public function ver_detalle_ventas_Id_producto(Int $id){
        $sql ="SELECT * FROM {$this->table_detalle} WHERE producto_id = :id";
        $params = [':id' => $id];
        $preparado = self::$db->prepare($sql);
        $preparado->execute($params);
        return $preparado->fetchAll(PDO::FETCH_ASSOC);
    }
    
}