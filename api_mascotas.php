<?php

declare(strict_types=1);

require_once __DIR__ . '/db_petslove/Database.php';
require_once __DIR__ . '/db_petslove/MascotaRepository.php';
require_once __DIR__ . '/api_helper.php';

$idUsuario = usuarioApiId();

try {
	$mascotaRepository = new MascotaRepository(Database::getConnection());
} catch (Throwable $e) {
	responderJson(500, ['error' => 'No se pudo conectar con la base de datos']);
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
	try {
		responderJson(200, [
			'mascotas' => $mascotaRepository->getByUsuario($idUsuario),
			'total' => $mascotaRepository->countByUsuario($idUsuario),
		]);
	} catch (Throwable $e) {
		responderJson(500, ['error' => 'No se pudieron cargar las mascotas']);
	}
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
	responderJson(405, ['error' => 'Metodo no permitido']);
}

try {
	$mascota = new Mascota();
	$mascota->setIdUsuario($idUsuario);
	$mascota->setNombre(obtenerPost('nombre'));
	$mascota->setEspecie(obtenerPost('especie'));
	$mascota->setRaza(obtenerPost('raza'));
	$mascota->setSexo(obtenerPost('sexo'));
	$mascota->setFechaNacimiento(obtenerPost('fecha_nacimiento'));
	$mascota->setPeso(validarDecimal(obtenerPost('peso'), 'Debes indicar un peso valido.'));
	$mascota->setEsterilizada(obtenerPost('esterilizada') === '1');
	$mascota->setNotas(obtenerPost('notas'));

	$mascotaRepository->registrar($mascota);

	responderJson(200, [
		'success' => true,
		'message' => 'Mascota registrada correctamente.',
	]);
} catch (InvalidArgumentException $e) {
	responderJson(422, ['error' => $e->getMessage()]);
} catch (Throwable $e) {
	responderJson(500, ['error' => 'No se pudo guardar la mascota']);
}