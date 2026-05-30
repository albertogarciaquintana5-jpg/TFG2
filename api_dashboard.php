<?php

declare(strict_types=1);

require_once __DIR__ . '/db_petslove/Database.php';
require_once __DIR__ . '/db_petslove/DashboardRepository.php';
require_once __DIR__ . '/api_helper.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
	responderJson(405, ['error' => 'Metodo no permitido']);
}

$idUsuario = usuarioApiId();

try {
	$dashboardRepository = new DashboardRepository(Database::getConnection());
	$resumen = $dashboardRepository->getResumenUsuario($idUsuario);
	$resumen['usuario'] = obtenerUsuarioSesion();

	responderJson(200, $resumen);
} catch (Throwable $e) {
	responderJson(500, ['error' => 'No se pudo cargar el panel principal']);
}