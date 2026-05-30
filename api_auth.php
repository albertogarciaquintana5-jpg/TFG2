<?php

declare(strict_types=1);

require_once __DIR__ . '/api_helper.php';

function crearUsuarioRepository(): UsuarioRepository
{
	require_once __DIR__ . '/db_petslove/Database.php';
	require_once __DIR__ . '/db_petslove/UsuarioRepository.php';

	try {
		return new UsuarioRepository(Database::getConnection());
	} catch (Throwable $e) {
		responderJson(500, ['error' => 'No se pudo conectar con la base de datos']);
	}

	throw new RuntimeException('No se pudo crear el repositorio de usuarios');
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
	responderJson(200, [
		'autenticado' => estaAutenticado(),
		'usuario' => obtenerUsuarioSesion(),
	]);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
	responderJson(405, ['error' => 'Metodo no permitido']);
}

$accion = obtenerPost('accion');

try {
	if ($accion === 'logout') {
		cerrarSesionUsuario();
		redireccionar('index.html');
	}

	if ($accion === 'register') {
		$usuarioRepository = crearUsuarioRepository();

		$password = obtenerPost('password');
		if (strlen($password) < 6) {
			responderJson(422, ['error' => 'La contraseña debe tener al menos 6 caracteres.']);
		}

		$usuario = new Usuario();
		$usuario->setNombre(obtenerPost('nombre'));
		$usuario->setEmail(obtenerPost('email'));
		$usuario->setPassword($password);
		$usuario->setTelefono(obtenerPost('telefono'));
		$usuario->setCiudad(obtenerPost('ciudad'));

		$usuarioRepository->registrar($usuario);

		responderJson(200, [
			'success' => true,
			'message' => 'Cuenta creada correctamente. Ya puedes iniciar sesión.',
		]);
	}

	if ($accion === 'login') {
		$usuarioRepository = crearUsuarioRepository();

		$usuario = $usuarioRepository->autenticar(obtenerPost('email'), obtenerPost('password'));

		if ($usuario === null) {
			responderJson(422, ['error' => 'Email o contraseña incorrectos.']);
		}

		session_regenerate_id(true);
		guardarUsuarioSesion($usuario);

		responderJson(200, [
			'success' => true,
			'message' => 'Bienvenido a PetsLove.',
			'redirect' => 'dashboard.html',
		]);
	}

	responderJson(422, ['error' => 'Accion no valida.']);
} catch (DomainException $e) {
	responderJson(409, ['error' => $e->getMessage()]);
} catch (InvalidArgumentException $e) {
	responderJson(422, ['error' => $e->getMessage()]);
} catch (Throwable $e) {
	responderJson(500, ['error' => 'Ha ocurrido un error al procesar la solicitud']);
}