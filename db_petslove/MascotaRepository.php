<?php

declare(strict_types=1);

require_once __DIR__ . '/Mascota.php';

class MascotaRepository
{
    public function __construct(private PDO $connection)
    {
    }

    public function registrar(Mascota $mascota): void
    {
        if ($mascota->getIdUsuario() < 1) {
            throw new InvalidArgumentException('El usuario es obligatorio.');
        }

        if (
            trim($mascota->getNombre()) === '' ||
            trim($mascota->getEspecie()) === '' ||
            trim($mascota->getRaza()) === '' ||
            trim($mascota->getSexo()) === '' ||
            trim($mascota->getFechaNacimiento()) === ''
        ) {
            throw new InvalidArgumentException('Debes completar los campos principales de la mascota.');
        }

        $stmt = $this->connection->prepare(
            'INSERT INTO mascotas (
                id_usuario, nombre, especie, raza, sexo, fecha_nacimiento, peso, esterilizada, notas
             ) VALUES (
                :id_usuario, :nombre, :especie, :raza, :sexo, :fecha_nacimiento, :peso, :esterilizada, :notas
             )'
        );

        $stmt->execute([
            ':id_usuario' => $mascota->getIdUsuario(),
            ':nombre' => trim($mascota->getNombre()),
            ':especie' => trim($mascota->getEspecie()),
            ':raza' => trim($mascota->getRaza()),
            ':sexo' => trim($mascota->getSexo()),
            ':fecha_nacimiento' => trim($mascota->getFechaNacimiento()),
            ':peso' => $mascota->getPeso(),
            ':esterilizada' => $mascota->isEsterilizada() ? 1 : 0,
            ':notas' => trim($mascota->getNotas()),
        ]);
    }

    public function getByUsuario(int $idUsuario): array
    {
        $stmt = $this->connection->prepare(
            'SELECT id,
                    nombre,
                    especie,
                    raza,
                    sexo,
                    fecha_nacimiento,
                    peso,
                    esterilizada,
                    notas,
                    fecha_registro
             FROM mascotas
             WHERE id_usuario = :id_usuario
             ORDER BY fecha_registro DESC, nombre ASC'
        );

        $stmt->execute([':id_usuario' => $idUsuario]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getOpcionesByUsuario(int $idUsuario): array
    {
        $stmt = $this->connection->prepare(
            'SELECT id, nombre, especie, raza
             FROM mascotas
             WHERE id_usuario = :id_usuario
             ORDER BY nombre ASC'
        );

        $stmt->execute([':id_usuario' => $idUsuario]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getMascotaUsuario(int $idMascota, int $idUsuario): ?array
    {
        $stmt = $this->connection->prepare(
            'SELECT *
             FROM mascotas
             WHERE id = :id AND id_usuario = :id_usuario
             LIMIT 1'
        );

        $stmt->execute([
            ':id' => $idMascota,
            ':id_usuario' => $idUsuario,
        ]);

        $mascota = $stmt->fetch(PDO::FETCH_ASSOC);

        return $mascota ?: null;
    }

    public function countByUsuario(int $idUsuario): int
    {
        $stmt = $this->connection->prepare(
            'SELECT COUNT(*) FROM mascotas WHERE id_usuario = :id_usuario'
        );

        $stmt->execute([':id_usuario' => $idUsuario]);

        return (int)$stmt->fetchColumn();
    }
}