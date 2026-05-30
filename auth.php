<?php

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function estaAutenticado(): bool
{
    return isset($_SESSION['usuario']);
}

function obtenerUsuarioSesion(): array
{
    return $_SESSION['usuario'] ?? [];
}

function guardarUsuarioSesion(array $usuario): void
{
    $_SESSION['usuario'] = [
        'id' => (int)($usuario['id'] ?? 0),
        'nombre' => (string)($usuario['nombre'] ?? ''),
        'email' => (string)($usuario['email'] ?? ''),
    ];
}

function cerrarSesionUsuario(): void
{
    unset($_SESSION['usuario']);
    session_regenerate_id(true);
}

function redireccionar(string $ruta): void
{
    header('Location: ' . $ruta);
    exit;
}

function protegerPagina(): void
{
    if (!estaAutenticado()) {
        redireccionar('index.html');
    }
}
