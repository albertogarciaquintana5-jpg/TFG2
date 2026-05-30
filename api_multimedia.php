<?php

declare(strict_types=1);

require_once __DIR__ . '/db_petslove/Database.php';
require_once __DIR__ . '/db_petslove/MascotaRepository.php';
require_once __DIR__ . '/db_petslove/MultimediaRepository.php';
require_once __DIR__ . '/api_helper.php';

$idUsuario = usuarioApiId();
$mascotaRepository = null;
$multimediaRepository = null;

try {
	$connection = Database::getConnection();
	$mascotaRepository = new MascotaRepository($connection);
	$multimediaRepository = new MultimediaRepository($connection);
} catch (Throwable $e) {
	responderJson(500, ['error' => 'No se pudo conectar con la base de datos']);
}

if (!$mascotaRepository instanceof MascotaRepository || !$multimediaRepository instanceof MultimediaRepository) {
	responderJson(500, ['error' => 'No se pudo conectar con la base de datos']);
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
	try {
		responderJson(200, [
			'mascotas' => $mascotaRepository->getOpcionesByUsuario($idUsuario),
			'multimedia' => $multimediaRepository->getByUsuario($idUsuario),
		]);
	} catch (Throwable $e) {
		responderJson(500, ['error' => 'No se pudo cargar el contenido multimedia']);
	}
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
	responderJson(405, ['error' => 'Metodo no permitido']);
}

try {
	if (obtenerPost('accion') === 'delete') {
		$idMultimedia = validarEnteroPositivo(obtenerPost('id_multimedia'), 'Debes indicar el archivo a borrar.');
		$rutaRelativa = $multimediaRepository->getArchivoByUsuario($idMultimedia, $idUsuario);

		if ($rutaRelativa === null) {
			responderJson(404, ['error' => 'El archivo multimedia no existe en tu cuenta.']);
		}

		if (!$multimediaRepository->eliminarByUsuario($idMultimedia, $idUsuario)) {
			responderJson(404, ['error' => 'No se pudo borrar el archivo multimedia.']);
		}

		$rutaCompleta = __DIR__ . '/' . ltrim($rutaRelativa, '/\\');
		if (is_file($rutaCompleta)) {
			@unlink($rutaCompleta);
		}

		responderJson(200, [
			'success' => true,
			'message' => 'Archivo multimedia borrado correctamente.',
		]);
	}

	$idMascota = validarEnteroPositivo(obtenerPost('id_mascota'), 'Debes seleccionar una mascota.');
	if ($mascotaRepository->getMascotaUsuario($idMascota, $idUsuario) === null) {
		responderJson(404, ['error' => 'La mascota seleccionada no existe en tu cuenta.']);
	}

	if (!isset($_FILES['archivo']) || (int)($_FILES['archivo']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
		responderJson(422, ['error' => 'Debes subir un archivo multimedia.']);
	}

	if ((int)($_FILES['archivo']['size'] ?? 0) > 5 * 1024 * 1024) {
		responderJson(422, ['error' => 'El archivo supera el limite de 5 MB.']);
	}

	$titulo = obtenerPost('titulo');
	$tipoArchivo = obtenerPost('tipo_archivo');

	if ($titulo === '' || $tipoArchivo === '') {
		responderJson(422, ['error' => 'El titulo y el tipo de archivo son obligatorios.']);
	}

	$uploadDir = __DIR__ . '/uploads';
	if (!is_dir($uploadDir) && !mkdir($uploadDir, 0777, true) && !is_dir($uploadDir)) {
		responderJson(500, ['error' => 'No se pudo preparar la carpeta de archivos']);
	}

	$nombreArchivo = nombreSeguroArchivo((string)$_FILES['archivo']['name']);
	$rutaRelativa = 'uploads/' . $nombreArchivo;
	$rutaCompleta = $uploadDir . '/' . $nombreArchivo;

	if (!move_uploaded_file((string)$_FILES['archivo']['tmp_name'], $rutaCompleta)) {
		responderJson(500, ['error' => 'No se pudo guardar el archivo subido']);
	}

	$multimedia = new Multimedia();
	$multimedia->setIdMascota($idMascota);
	$multimedia->setTitulo($titulo);
	$multimedia->setTipoArchivo($tipoArchivo);
	$multimedia->setArchivo($rutaRelativa);
	$multimedia->setDescripcion(obtenerPost('descripcion'));

	$multimediaRepository->registrar($multimedia);

	responderJson(200, [
		'success' => true,
		'message' => 'Archivo multimedia guardado correctamente.',
	]);
} catch (InvalidArgumentException $e) {
	responderJson(422, ['error' => $e->getMessage()]);
} catch (Throwable $e) {
	responderJson(500, ['error' => 'No se pudo guardar el archivo multimedia']);
}