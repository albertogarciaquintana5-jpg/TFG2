<?php

declare(strict_types=1);

require_once __DIR__ . '/auth.php';

function responderJson(int $status, array $payload): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=UTF-8');

    try {
        echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR);
    } catch (JsonException) {
        http_response_code(500);
        echo '{"error":"No se pudo generar la respuesta del servidor"}';
    }

    exit;
}

function usuarioApiId(): int
{
    if (!estaAutenticado()) {
        responderJson(401, ['error' => 'Debes iniciar sesión para continuar']);
    }

    return (int)(obtenerUsuarioSesion()['id'] ?? 0);
}

function limpiarCadena(string $valor): string
{
    return trim($valor);
}

function obtenerPost(string $clave): string
{
    return limpiarCadena((string)($_POST[$clave] ?? ''));
}

function validarEnteroPositivo(string $valor, string $mensaje): int
{
    if ($valor === '' || !ctype_digit($valor) || (int)$valor < 1) {
        responderJson(422, ['error' => $mensaje]);
    }

    return (int)$valor;
}

function validarDecimal(string $valor, string $mensaje): float
{
    if ($valor === '' || !is_numeric($valor) || (float)$valor < 0) {
        responderJson(422, ['error' => $mensaje]);
    }

    return (float)$valor;
}

function normalizarFechaHoraInput(string $valor): string
{
    $valor = str_replace('T', ' ', trim($valor));

    if ($valor !== '' && strlen($valor) === 16) {
        $valor .= ':00';
    }

    return $valor;
}

function nombreSeguroArchivo(string $nombreOriginal): string
{
    $extension = strtolower(pathinfo($nombreOriginal, PATHINFO_EXTENSION));
    $nombreBase = pathinfo($nombreOriginal, PATHINFO_FILENAME);
    $nombreBase = preg_replace('/[^a-zA-Z0-9_-]/', '_', $nombreBase) ?: 'archivo';

    if ($extension === '') {
        return uniqid($nombreBase . '_', true);
    }

    return uniqid($nombreBase . '_', true) . '.' . $extension;
}
