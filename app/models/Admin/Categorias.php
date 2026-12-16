<?php
namespace App\Models\Admin;

use Core\Model;
use PDO;

class Categorias extends Model{
    protected $table = 'categorias';

    public function guardar($data){
        $sql = "INSERT INTO {$this->table} (nombre, descripcion) VALUES (:nombre, :descripcion)";
        $params = [
            ':nombre' => $data['nombre'],
            ':descripcion' => $data['descripcion']
        ];
        $stmt = self::$db->prepare($sql);
        return $stmt->execute($params);
    }

    public function ver($id)
    {
        $stmt = self::$db->prepare("SELECT id, nombre, descripcion, activo FROM {$this->table} WHERE id = :id");
        $stmt->bindValue(':id', (int) $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function actualizar($data)
    {
        $sql = "UPDATE {$this->table} SET nombre = :nombre, descripcion = :descripcion, activo = :activo WHERE id = :id";
        $stmt = self::$db->prepare($sql);
        $stmt->bindValue(':nombre', $data['nombre']);
        $stmt->bindValue(':descripcion', $data['descripcion']);
        $stmt->bindValue(':activo', (int) $data['activo'], PDO::PARAM_INT);
        $stmt->bindValue(':id', (int) $data['id'], PDO::PARAM_INT);
        if (!$stmt->execute()) {
            return false;
        }
        return $stmt->rowCount() > 0 || $this->ver($data['id']) !== false;
    }

    public function eliminar($id)
    {
        $sql = "UPDATE {$this->table} SET activo = 0 WHERE id = :id AND activo = 1";
        $stmt = self::$db->prepare($sql);
        $stmt->bindValue(':id', (int) $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }

    public function obtenerCategorias($start, $length, $orderColumnIndex, $orderDir, $filters){
        $columns = [1 => 'nombre', 2 => 'descripcion', 3 => 'activo'];
        $orderColumn = $columns[$orderColumnIndex] ?? 'nombre';
        $orderDir = strtolower($orderDir) === 'desc' ? 'DESC' : 'ASC';
        $total = (int) self::$db->query("SELECT COUNT(*) FROM {$this->table}")->fetchColumn();
        $sql = "SELECT id, nombre, descripcion,
                       CASE WHEN activo = 1 THEN 'Activo' ELSE 'Inactivo' END AS estado_text
                FROM {$this->table}
                ORDER BY {$orderColumn} {$orderDir}";
        if ($length !== -1) {
            $sql .= " LIMIT :start, :length";
        }
        $stmt = self::$db->prepare($sql);
        if ($length !== -1) {
            $stmt->bindValue(':start', (int)$start, PDO::PARAM_INT);
            $stmt->bindValue(':length', (int)$length, PDO::PARAM_INT);
        }
        $stmt->execute();
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return ['data' => $data, 'total' => $total];
    }
    public function categorias_select(){
       $sql = "SELECT id, nombre FROM {$this->table} WHERE activo = 1";
         $stmt = self::$db->prepare($sql);
       $stmt->execute();
       return $stmt->fetchAll(PDO::FETCH_ASSOC);   
    }
}