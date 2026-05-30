<?php

declare(strict_types=1);

require_once __DIR__ . '/db_petslove/Database.php';
require_once __DIR__ . '/db_petslove/MascotaRepository.php';
require_once __DIR__ . '/db_petslove/VacunaRepository.php';
require_once __DIR__ . '/api_helper.php';

$idUsuario = usuarioApiId();
$mascotaRepository = null;
$vacunaRepository = null;

try {
	$connection = Database::getConnection();
	$mascotaRepository = new MascotaRepository($connection);
	$vacunaRepository = new VacunaRepository($connection);
} catch (Throwable $e) {
	responderJson(500, ['error' => 'No se pudo conectar con la base de datos']);
}

if (!$mascotaRepository instanceof MascotaRepository || !$vacunaRepository instanceof VacunaRepository) {
	responderJson(500, ['error' => 'No se pudo conectar con la base de datos']);
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
	try {
		responderJson(200, [
			'mascotas' => $mascotaRepository->getOpcionesByUsuario($idUsuario),
			'vacunas' => $vacunaRepository->getByUsuario($idUsuario),
		]);
	} catch (Throwable $e) {
		responderJson(500, ['error' => 'No se pudieron cargar las vacunas']);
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

	$vacuna = new Vacuna();
	$vacuna->setIdMascota($idMascota);
	$vacuna->setNombreVacuna(obtenerPost('nombre_vacuna'));
	$vacuna->setFechaAplicacion(obtenerPost('fecha_aplicacion'));

	$proximoRefuerzo = obtenerPost('proximo_refuerzo');
	$vacuna->setProximoRefuerzo($proximoRefuerzo === '' ? null : $proximoRefuerzo);

	$vacuna->setVeterinario(obtenerPost('veterinario'));
	$vacuna->setObservaciones(obtenerPost('observaciones'));

	$vacunaRepository->registrar($vacuna);

	responderJson(200, [
		'success' => true,
		'message' => 'Vacuna guardada correctamente.',
	]);
} catch (InvalidArgumentException $e) {
	responderJson(422, ['error' => $e->getMessage()]);
} catch (Throwable $e) {
	responderJson(500, ['error' => 'No se pudo guardar la vacuna']);
}