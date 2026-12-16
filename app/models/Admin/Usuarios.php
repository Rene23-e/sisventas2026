<?php

namespace App\Models\Admin;

use Core\Model;
use PDO;

class Usuarios extends Model
{
    protected $table = 'usuarios';

    public function registrar($data)
    {
        $sql = "INSERT INTO {$this->table} (rol_id, nombre, apellidos, email, password_hash, telefono, activo) VALUES (:rol_id, :nombre, :apellidos, :email, :password_hash, :telefono, :activo)";
        $params = [
            ':rol_id'        => $data['rol_id'],
            ':nombre'        => $data['nombre'],
            ':apellidos'     => $data['apellidos'],
            ':email'         => $data['email'],
            ':password_hash' => password_hash($data['password'], PASSWORD_DEFAULT),
            ':telefono'      => !empty($data['telefono']) ? $data['telefono'] : null,
            ':activo'        => $data['activo']
        ];
        $preparado = self::$db->prepare($sql);
        return $preparado->execute($params);
    }

    public function existePorCorreo(string $email): bool
    {
        $stmt = self::$db->prepare("SELECT 1 FROM {$this->table} WHERE email = :email LIMIT 1");
        $stmt->execute([':email' => $email]);
        return (bool) $stmt->fetchColumn();
    }

    public function registrarCliente(array $data): int
    {
        $registrado = $this->registrar([
            'rol_id' => 2,
            'nombre' => $data['nombre'],
            'apellidos' => $data['apellidos'],
            'email' => $data['email'],
            'password' => bin2hex(random_bytes(32)),
            'telefono' => $data['telefono'],
            'activo' => 1
        ]);

        if (!$registrado) {
            throw new \RuntimeException('No se pudo registrar el cliente.');
        }

        return (int) self::$db->lastInsertId();
    }

    public function buscar()
    {
        $sql = "SELECT u.*, r.nombre AS rol_nombre
                FROM {$this->table} u
                INNER JOIN roles r ON u.rol_id = r.id
                ORDER BY u.id ASC";
        $preparado = self::$db->prepare($sql);
        $preparado->execute();
        return $preparado->fetchAll(PDO::FETCH_ASSOC);
    }

    public function ver(int $id)
    {
        $params = [':id' => $id];
        $sql = "SELECT * FROM {$this->table} WHERE id = :id";
        $preparado = self::$db->prepare($sql);
        $preparado->execute($params);
        return $preparado->fetch(PDO::FETCH_ASSOC);
    }

    public function buscarActivoPorCorreo(string $email)
    {
        $sql = "SELECT id, nombre, apellidos, email
                FROM {$this->table}
                WHERE email = :email AND activo = 1
                LIMIT 1";
        $stmt = self::$db->prepare($sql);
        $stmt->execute([':email' => $email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function buscarActivoPorTelefono(string $telefono)
    {
        $digits = preg_replace('/\D+/', '', $telefono);
        if (!is_string($digits) || !preg_match('/^519\d{8}$/', $digits)) {
            return false;
        }

        $nationalNumber = substr($digits, 2);
        $normalizedPhone = "REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(COALESCE(telefono, ''), '+', ''), ' ', ''), '-', ''), '(', ''), ')', ''), '.', '')";
        $sql = "SELECT id, nombre, apellidos, email, telefono
                FROM {$this->table}
                WHERE activo = 1
                  AND {$normalizedPhone} IN (:international, :national)
                LIMIT 1";
        $stmt = self::$db->prepare($sql);
        $stmt->execute([
            ':international' => $digits,
            ':national' => $nationalNumber
        ]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function guardarTokenRecuperacion(int $id, string $token): bool
    {
        $sql = "UPDATE {$this->table}
                SET reset_password = 1, token_password = :token
                WHERE id = :id AND activo = 1";
        $stmt = self::$db->prepare($sql);
        $stmt->execute([':token' => $token, ':id' => $id]);
        return $stmt->rowCount() === 1;
    }

    public function buscarPorTokenRecuperacion(string $token)
    {
        $sql = "SELECT id, nombre, apellidos, email
                FROM {$this->table}
                WHERE token_password = :token
                  AND reset_password = 1
                  AND activo = 1
                LIMIT 1";
        $stmt = self::$db->prepare($sql);
        $stmt->execute([':token' => $token]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function invalidarTokenRecuperacion(string $token): void
    {
        $sql = "UPDATE {$this->table}
                SET reset_password = 0, token_password = ''
                WHERE token_password = :token";
        $stmt = self::$db->prepare($sql);
        $stmt->execute([':token' => $token]);
    }

    public function actualizarPasswordConToken(string $token, string $passwordHash): bool
    {
        $sql = "UPDATE {$this->table}
                SET password_hash = :password_hash,
                    reset_password = 0,
                    token_password = ''
                WHERE token_password = :token
                  AND reset_password = 1
                  AND activo = 1";
        $stmt = self::$db->prepare($sql);
        $stmt->execute([
            ':password_hash' => $passwordHash,
            ':token' => $token
        ]);
        return $stmt->rowCount() === 1;
    }

    public function actualizarPassword(int $id, string $passwordHash): bool
    {
        $sql = "UPDATE {$this->table}
                SET password_hash = :password_hash
                WHERE id = :id AND activo = 1";
        $stmt = self::$db->prepare($sql);
        $stmt->execute([
            ':password_hash' => $passwordHash,
            ':id' => $id
        ]);
        return $stmt->rowCount() === 1;
    }

    public function actualizar($data)
    {
        $params = [
            ':rol_id'    => $data['rol_id'],
            ':nombre'    => $data['nombre'],
            ':apellidos' => $data['apellidos'],
            ':email'     => $data['email'],
            ':telefono'  => !empty($data['telefono']) ? $data['telefono'] : null,
            ':activo'    => $data['activo'],
            ':id'        => $data['id']
        ];

        $sql = "UPDATE {$this->table} SET rol_id = :rol_id, nombre = :nombre, apellidos = :apellidos, email = :email, telefono = :telefono, activo = :activo";

        if (!empty($data['password'])) {$params[':password_hash'] = password_hash($data['password'], PASSWORD_DEFAULT); $sql .= ", password_hash = :password_hash";
        } 
        $sql .= " WHERE id = :id";

        $preparado = self::$db->prepare($sql);
        return $preparado->execute($params);
    }
public function eliminar($id)
{
    self::$db->beginTransaction();

    try {
        // 1. Eliminar sesiones asociadas primero (por clave foránea)
        $stmtSesiones = self::$db->prepare(
            'DELETE FROM sesiones WHERE usuario_id = :id'
        );
        $stmtSesiones->bindValue(':id', (int) $id, PDO::PARAM_INT);
        $stmtSesiones->execute();

        // 2. Eliminar el usuario de la tabla principal
        $sql = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = self::$db->prepare($sql);
        $stmt->bindValue(':id', (int) $id, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() === 0) {
            self::$db->rollBack();
            return false;
        }

        self::$db->commit();
        return true;
        } catch (\Throwable $exception) {
        if (self::$db->inTransaction()) {
            self::$db->rollBack();
        }
        throw $exception;
        }
}
}