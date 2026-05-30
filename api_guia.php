<?php

declare(strict_types=1);

require_once __DIR__ . '/db_petslove/Database.php';
require_once __DIR__ . '/db_petslove/MascotaRepository.php';
require_once __DIR__ . '/db_petslove/GuiaCuidadoRepository.php';
require_once __DIR__ . '/api_helper.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
	responderJson(405, ['error' => 'Método no permitido']);
}

$idUsuario = usuarioApiId();
$mascotaRepository = null;
$guiaRepository = null;

try {
	$connection = Database::getConnection();
	$mascotaRepository = new MascotaRepository($connection);
	$guiaRepository = new GuiaCuidadoRepository($connection);
} catch (Throwable $e) {
	responderJson(500, ['error' => 'No se pudo conectar con la base de datos']);
}

if (!$mascotaRepository instanceof MascotaRepository || !$guiaRepository instanceof GuiaCuidadoRepository) {
	responderJson(500, ['error' => 'No se pudo conectar con la base de datos']);
}

try {
	$mascotas = $mascotaRepository->getOpcionesByUsuario($idUsuario);
	$idMascota = trim((string)($_GET['id_mascota'] ?? ''));
	$especie = trim((string)($_GET['especie'] ?? ''));
	$raza = trim((string)($_GET['raza'] ?? ''));
	$filtroActivo = ['id_mascota' => $idMascota, 'especie' => $especie, 'raza' => $raza];

	if ($idMascota !== '') {
		if (!ctype_digit($idMascota) || (int)$idMascota < 1) {
			responderJson(422, ['error' => 'La mascota seleccionada no es válida.']);
		}

		$mascota = $mascotaRepository->getMascotaUsuario((int)$idMascota, $idUsuario);
		if ($mascota === null) {
			responderJson(404, ['error' => 'La mascota seleccionada no existe en tu cuenta.']);
		}

		$especie = (string)$mascota['especie'];
		$raza = (string)$mascota['raza'];
		$filtroActivo['especie'] = $especie;
		$filtroActivo['raza'] = $raza;
	}

	responderJson(200, [
		'mascotas' => $mascotas,
		'guias' => $guiaRepository->getByEspecieYRaza($especie, $raza),
		'filtro' => $filtroActivo,
	]);
} catch (Throwable $e) {
	responderJson(500, ['error' => 'No se pudo cargar la guía de cuidados']);
}