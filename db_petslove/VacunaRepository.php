<?php

declare(strict_types=1);

require_once __DIR__ . '/Vacuna.php';

class VacunaRepository
{
    public function __construct(private PDO $connection)
    {
    }

    public function registrar(Vacuna $vacuna): void
    {
        if ($vacuna->getIdMascota() < 1) {
            throw new InvalidArgumentException('Debes seleccionar una mascota.');
        }

        if (trim($vacuna->getNombreVacuna()) === '' || trim($vacuna->getFechaAplicacion()) === '' || trim($vacuna->getVeterinario()) === '') {
            throw new InvalidArgumentException('La vacuna, la fecha y el veterinario son obligatorios.');
        }

        $stmt = $this->connection->prepare(
            'INSERT INTO vacunas (
                id_mascota, nombre_vacuna, fecha_aplicacion, proximo_refuerzo, veterinario, observaciones
             ) VALUES (
                :id_mascota, :nombre_vacuna, :fecha_aplicacion, :proximo_refuerzo, :veterinario, :observaciones
             )'
        );

        $stmt->execute([
            ':id_mascota' => $vacuna->getIdMascota(),
            ':nombre_vacuna' => trim($vacuna->getNombreVacuna()),
            ':fecha_aplicacion' => trim($vacuna->getFechaAplicacion()),
            ':proximo_refuerzo' => $vacuna->getProximoRefuerzo(),
            ':veterinario' => trim($vacuna->getVeterinario()),
            ':observaciones' => trim($vacuna->getObservaciones()),
        ]);
    }

    public function getByUsuario(int $idUsuario): array
    {
        $stmt = $this->connection->prepare(
            'SELECT v.id,
                    m.nombre AS mascota,
                    v.nombre_vacuna,
                    v.fecha_aplicacion,
                    v.proximo_refuerzo,
                    v.veterinario,
                    v.observaciones
             FROM vacunas v
             INNER JOIN mascotas m ON v.id_mascota = m.id
             WHERE m.id_usuario = :id_usuario
             ORDER BY v.fecha_aplicacion DESC, v.id DESC'
        );

        $stmt->execute([':id_usuario' => $idUsuario]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getProximaVacuna(int $idUsuario): ?array
    {
        $stmt = $this->connection->prepare(
            'SELECT m.nombre AS mascota, v.nombre_vacuna, v.proximo_refuerzo
             FROM vacunas v
             INNER JOIN mascotas m ON v.id_mascota = m.id
             WHERE m.id_usuario = :id_usuario
               AND v.proximo_refuerzo IS NOT NULL
               AND v.proximo_refuerzo >= CURDATE()
             ORDER BY v.proximo_refuerzo ASC
             LIMIT 1'
        );

        $stmt->execute([':id_usuario' => $idUsuario]);
        $vacuna = $stmt->fetch(PDO::FETCH_ASSOC);

        return $vacuna ?: null;
    }

    public function countByUsuario(int $idUsuario): int
    {
        $stmt = $this->connection->prepare(
            'SELECT COUNT(*)
             FROM vacunas v
             INNER JOIN mascotas m ON v.id_mascota = m.id
             WHERE m.id_usuario = :id_usuario'
        );

        $stmt->execute([':id_usuario' => $idUsuario]);

        return (int)$stmt->fetchColumn();
    }
}