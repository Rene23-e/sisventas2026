<?php

namespace app\models\Admin;

use core\Model;
use PDO;

class Productos extends Model
{
    protected $table = 'productos';

    public function registar($data)
    {
        $sql = "INSERT INTO {$this->table} (categoria_id,codigo_sku,nombre,descripcion,precio_venta,stock_actual) VALUES (:categoria_id,:codigo_sku,:nombre,:descripcion,:precio_venta,:stock_actual)";
        $params = [
            ':categoria_id' => $data['categoria'],
            ':codigo_sku' => $data['codigo'],
            ':nombre' => $data['nombre'],
            ':descripcion' => $data['descripcion'],
            ':precio_venta' => $data['precio'],
            ':stock_actual' => $data['stock']
        ];
        $preparado = self::$db->prepare($sql);
        return $preparado->execute($params);
    }
    public function buscar(){  
        $sql = "SELECT p.*, c.nombre AS categoria_nombre,
                       EXISTS (
                           SELECT 1 FROM detalle_ventas dv WHERE dv.producto_id = p.id
                       ) AS tiene_ventas
                FROM {$this->table} p
                INNER JOIN categorias c ON p.categoria_id = c.id
                WHERE p.activo = 1";
        $preparado = self::$db->prepare($sql);
        $preparado->execute();
        return $preparado->fetchAll(PDO::FETCH_ASSOC);
        
    }

    public function buscarPorCategoria(int $categoriaId)
    {
        $sql = "SELECT p.id, p.codigo_sku, p.nombre, p.descripcion, p.precio_venta, p.stock_actual
                FROM {$this->table} p
                INNER JOIN categorias c ON p.categoria_id = c.id
                WHERE p.categoria_id = :categoria_id AND p.activo = 1 AND c.activo = 1
                ORDER BY (p.stock_actual > 0) DESC, p.nombre ASC";
        $stmt = self::$db->prepare($sql);
        $stmt->bindValue(':categoria_id', $categoriaId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function ver(Int $id){
        $params = [':id' => $id];
        $sql = "SELECT * FROM {$this->table} WHERE id=:id";
        $preparado = self::$db->prepare($sql);
        $preparado->execute($params);
        return $preparado->fetch(PDO::FETCH_ASSOC);
    }
   
    
  public function actualizar($data){
        $params = [
            ':categoria_id' => $data['categoria'],
            ':codigo_sku' => $data['codigo'],
            ':nombre' => $data['nombre'],
            ':descripcion' => $data['descripcion'],
            ':precio_venta' => $data['precio'],
            ':stock_actual' => $data['stock'],
            ':activo' => $data['estado'],
            ':id' => $data['id']
        ];
        $sql="UPDATE {$this->table} SET categoria_id=:categoria_id, codigo_sku=:codigo_sku, nombre=:nombre, descripcion=:descripcion, precio_venta=:precio_venta, stock_actual=:stock_actual, activo=:activo WHERE id=:id";
        $preparado = self::$db->prepare($sql);
        return $preparado->execute($params);
    }
public function eliminar(int $id): string
    {
        self::$db->beginTransaction();

        try {
            $stmt = self::$db->prepare(
                "SELECT id FROM {$this->table} WHERE id = :id AND activo = 1 FOR UPDATE"
            );
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            if (!$stmt->fetchColumn()) {
                self::$db->rollBack();
                return 'not_found';
            }

            $stmt = self::$db->prepare(
                'SELECT 1 FROM detalle_ventas WHERE producto_id = :id LIMIT 1'
            );
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            if ($stmt->fetchColumn() !== false) {
                self::$db->rollBack();
                return 'has_sales';
            }

            $stmt = self::$db->prepare(
                "UPDATE {$this->table} SET activo = 0 WHERE id = :id AND activo = 1"
            );
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            if ($stmt->rowCount() === 0) {
                self::$db->rollBack();
                return 'not_found';
            }

            self::$db->commit();

            return 'deleted';
        } catch (\Throwable $exception) {
            if (self::$db->inTransaction()) {
                self::$db->rollBack();
            }
            throw $exception;
        }
    }
}