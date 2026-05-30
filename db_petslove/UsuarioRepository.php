<?php

declare(strict_types=1);

require_once __DIR__ . '/Usuario.php';

class UsuarioRepository
{
    public function __construct(private PDO $connection)
    {
    }

    public function registrar(Usuario $usuario): int
    {
        $nombre = trim($usuario->getNombre());
        $email = trim($usuario->getEmail());
        $password = trim($usuario->getPassword());
        $telefono = trim($usuario->getTelefono());
        $ciudad = trim($usuario->getCiudad());

        if ($nombre === '' || $email === '' || $password === '' || $telefono === '' || $ciudad === '') {
            throw new InvalidArgumentException('Todos los campos del registro son obligatorios.');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Debes escribir un email valido.');
        }

        if ($this->emailExiste($email)) {
            throw new DomainException('Ya existe una cuenta con ese email.');
        }

        $stmt = $this->connection->prepare(
            'INSERT INTO usuarios (nombre, email, password, telefono, ciudad)
             VALUES (:nombre, :email, :password, :telefono, :ciudad)'
        );

        $stmt->execute([
            ':nombre' => $nombre,
            ':email' => $email,
            ':password' => password_hash($password, PASSWORD_DEFAULT),
            ':telefono' => $telefono,
            ':ciudad' => $ciudad,
        ]);

        return (int)$this->connection->lastInsertId();
    }

    public function autenticar(string $email, string $password): ?array
    {
        $stmt = $this->connection->prepare(
            'SELECT id, nombre, email, password, telefono, ciudad
             FROM usuarios
             WHERE email = :email
             LIMIT 1'
        );

        $stmt->execute([':email' => trim($email)]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$usuario) {
            return null;
        }

        if (!password_verify($password, (string)$usuario['password'])) {
            return null;
        }

        unset($usuario['password']);

        return $usuario;
    }

    public function emailExiste(string $email): bool
    {
        $stmt = $this->connection->prepare(
            'SELECT 1 FROM usuarios WHERE email = :email LIMIT 1'
        );

        $stmt->execute([':email' => trim($email)]);

        return $stmt->fetchColumn() !== false;
    }

    public function getById(int $idUsuario): ?array
    {
        $stmt = $this->connection->prepare(
            'SELECT id, nombre, email, telefono, ciudad, fecha_registro
             FROM usuarios
             WHERE id = :id
             LIMIT 1'
        );

        $stmt->execute([':id' => $idUsuario]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        return $usuario ?: null;
    }
}