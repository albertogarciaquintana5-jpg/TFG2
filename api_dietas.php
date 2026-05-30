<?php

declare(strict_types=1);

require_once __DIR__ . '/db_petslove/Database.php';
require_once __DIR__ . '/db_petslove/MascotaRepository.php';
require_once __DIR__ . '/db_petslove/DietaRepository.php';
require_once __DIR__ . '/api_helper.php';

$idUsuario = usuarioApiId();
$mascotaRepository = null;
$dietaRepository = null;

try {
	$connection = Database::getConnection();
	$mascotaRepository = new MascotaRepository($connection);
	$dietaRepository = new DietaRepository($connection);
} catch (Throwable $e) {
	responderJson(500, ['error' => 'No se pudo conectar con la base de datos']);
}

if (!$mascotaRepository instanceof MascotaRepository || !$dietaRepository instanceof DietaRepository) {
	responderJson(500, ['error' => 'No se pudo conectar con la base de datos']);
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
	try {
		responderJson(200, [
			'mascotas' => $mascotaRepository->getOpcionesByUsuario($idUsuario),
			'dietas' => $dietaRepository->getByUsuario($idUsuario),
		]);
	} catch (Throwable $e) {
		responderJson(500, ['error' => 'No se pudieron cargar las dietas']);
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

	$dieta = new Dieta();
	$dieta->setIdMascota($idMascota);
	$dieta->setFechaInicio(obtenerPost('fecha_inicio'));
	$dieta->setObjetivo(obtenerPost('objetivo'));
	$dieta->setTipoAlimento(obtenerPost('tipo_alimento'));
	$dieta->setRacionDiaria(obtenerPost('racion_diaria'));
	$dieta->setPremiosPermitidos(obtenerPost('premios_permitidos'));
	$dieta->setObservaciones(obtenerPost('observaciones'));

	$dietaRepository->registrar($dieta);

	responderJson(200, [
		'success' => true,
		'message' => 'Dieta guardada correctamente.',
	]);
} catch (InvalidArgumentException $e) {
	responderJson(422, ['error' => $e->getMessage()]);
} catch (Throwable $e) {
	responderJson(500, ['error' => 'No se pudo guardar la dieta']);
}