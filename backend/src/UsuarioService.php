<?php

class UsuarioService
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function listar(): array
    {
        $stmt = $this->pdo->query(
            'SELECT id, nombre, apePaterno, apeMaterno, user, estado, creado_en FROM usuarios ORDER BY id DESC'
        );
        return $stmt->fetchAll();
    }

    public function obtenerPorId(int $id): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, nombre, apePaterno, apeMaterno, user, estado, creado_en FROM usuarios WHERE id = ?'
        );
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function crear(array $data): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO usuarios (nombre, apePaterno, apeMaterno, user, password, estado) VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            trim($data['nombre']),
            trim($data['apePaterno']),
            trim($data['apeMaterno']),
            trim($data['user']),
            password_hash($data['password'], PASSWORD_BCRYPT),
            isset($data['estado']) ? (int)$data['estado'] : 1
        ]);
        return (int)$this->pdo->lastInsertId();
    }

    public function actualizar(array $data): int
    {
        $stmt = $this->pdo->prepare(
            'UPDATE usuarios SET nombre = ?, apePaterno = ?, apeMaterno = ?, user = ?, estado = ? WHERE id = ?'
        );
        $stmt->execute([
            trim($data['nombre'] ?? ''),
            trim($data['apePaterno'] ?? ''),
            trim($data['apeMaterno'] ?? ''),
            trim($data['user'] ?? ''),
            isset($data['estado']) ? (int)$data['estado'] : 1,
            (int)$data['id']
        ]);
        return $stmt->rowCount();
    }

    public function eliminar(int $id): int
    {
        $stmt = $this->pdo->prepare('DELETE FROM usuarios WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->rowCount();
    }
}