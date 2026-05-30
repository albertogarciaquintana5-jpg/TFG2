<?php

declare(strict_types=1);

require_once __DIR__ . '/db_petslove/Database.php';
require_once __DIR__ . '/db_petslove/MascotaRepository.php';
require_once __DIR__ . '/db_petslove/SaludMascotaRepository.php';
require_once __DIR__ . '/api_helper.php';

$idUsuario = usuarioApiId();
$mascotaRepository = null;
$saludRepository = null;

try {
	$connection = Database::getConnection();
	$mascotaRepository = new MascotaRepository($connection);
	$saludRepository = new SaludMascotaRepository($connection);
} catch (Throwable $e) {
	responderJson(500, ['error' => 'No se pudo conectar con la base de datos']);
}

if (!$mascotaRepository instanceof MascotaRepository || !$saludRepository instanceof SaludMascotaRepository) {
	responderJson(500, ['error' => 'No se pudo conectar con la base de datos']);
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
	try {
		responderJson(200, [
			'mascotas' => $mascotaRepository->getOpcionesByUsuario($idUsuario),
			'controles' => $saludRepository->getByUsuario($idUsuario),
		]);
	} catch (Throwable $e) {
		responderJson(500, ['error' => 'No se pudo cargar el historial de salud']);
	}
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
	responderJson(405, ['error' => 'Metodo no permitido']);
}

try {
	$idMascota = validarEnteroPositivo(obtenerPost('id_mascota'), 'Debes seleccionar una mascota.');
	if ($mascotaRepository->getMascotaUsuario($idMascota, $idUsuario) === null) {
		responderJson(404, ['error' => 'La mascota seleccionada no existe en tu cuenta.']);
	}

	$saludMascota = new SaludMascota();
	$saludMascota->setIdMascota($idMascota);
	$saludMascota->setFechaControl(obtenerPost('fecha_control'));
	$saludMascota->setPeso(validarDecimal(obtenerPost('peso'), 'Debes indicar un peso valido.'));
	$saludMascota->setEstadoGeneral(obtenerPost('estado_general'));
	$saludMascota->setSintomas(obtenerPost('sintomas'));
	$saludMascota->setTratamiento(obtenerPost('tratamiento'));
	$saludMascota->setObservaciones(obtenerPost('observaciones'));

	$saludRepository->registrar($saludMascota);

	responderJson(200, [
		'success' => true,
		'message' => 'Control de salud guardado correctamente.',
	]);
} catch (InvalidArgumentException $e) {
	responderJson(422, ['error' => $e->getMessage()]);
} catch (Throwable $e) {
	responderJson(500, ['error' => 'No se pudo guardar el control de salud']);
}