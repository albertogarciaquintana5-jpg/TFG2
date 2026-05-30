<?php

declare(strict_types=1);

require_once __DIR__ . '/db_petslove/Database.php';
require_once __DIR__ . '/db_petslove/MascotaRepository.php';
require_once __DIR__ . '/db_petslove/CitaVeterinariaRepository.php';
require_once __DIR__ . '/api_helper.php';

$idUsuario = usuarioApiId();
$mascotaRepository = null;
$citaRepository = null;

try {
	$connection = Database::getConnection();
	$mascotaRepository = new MascotaRepository($connection);
	$citaRepository = new CitaVeterinariaRepository($connection);
} catch (Throwable $e) {
	responderJson(500, ['error' => 'No se pudo conectar con la base de datos']);
}

if (!$mascotaRepository instanceof MascotaRepository || !$citaRepository instanceof CitaVeterinariaRepository) {
	responderJson(500, ['error' => 'No se pudo conectar con la base de datos']);
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
	try {
		responderJson(200, [
			'mascotas' => $mascotaRepository->getOpcionesByUsuario($idUsuario),
			'citas' => $citaRepository->getByUsuario($idUsuario),
		]);
	} catch (Throwable $e) {
		responderJson(500, ['error' => 'No se pudieron cargar las citas']);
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

	$fechaCita = normalizarFechaHoraInput(obtenerPost('fecha_cita'));
	if ($fechaCita === '') {
		responderJson(422, ['error' => 'Debes indicar la fecha y hora de la cita.']);
	}

	$cita = new CitaVeterinaria();
	$cita->setIdMascota($idMascota);
	$cita->setFechaCita($fechaCita);
	$cita->setMotivo(obtenerPost('motivo'));
	$cita->setClinica(obtenerPost('clinica'));
	$cita->setObservaciones(obtenerPost('observaciones'));

	$citaRepository->registrar($cita);

	responderJson(200, [
		'success' => true,
		'message' => 'Cita veterinaria guardada correctamente.',
	]);
} catch (InvalidArgumentException $e) {
	responderJson(422, ['error' => $e->getMessage()]);
} catch (Throwable $e) {
	responderJson(500, ['error' => 'No se pudo guardar la cita']);
}