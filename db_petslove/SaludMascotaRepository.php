<?php

declare(strict_types=1);

require_once __DIR__ . '/SaludMascota.php';

class SaludMascotaRepository
{
    public function __construct(private PDO $connection)
    {
    }

    public function registrar(SaludMascota $saludMascota): void
    {
        if ($saludMascota->getIdMascota() < 1) {
            throw new InvalidArgumentException('Debes seleccionar una mascota.');
        }

        if (trim($saludMascota->getFechaControl()) === '' || trim($saludMascota->getEstadoGeneral()) === '') {
            throw new InvalidArgumentException('La fecha y el estado general son obligatorios.');
        }

        $stmt = $this->connection->prepare(
            'INSERT INTO salud_mascotas (
                id_mascota, fecha_control, peso, estado_general, sintomas, tratamiento, observaciones
             ) VALUES (
                :id_mascota, :fecha_control, :peso, :estado_general, :sintomas, :tratamiento, :observaciones
             )'
        );

        $stmt->execute([
            ':id_mascota' => $saludMascota->getIdMascota(),
            ':fecha_control' => $saludMascota->getFechaControl(),
            ':peso' => $saludMascota->getPeso(),
            ':estado_general' => trim($saludMascota->getEstadoGeneral()),
            ':sintomas' => trim($saludMascota->getSintomas()),
            ':tratamiento' => trim($saludMascota->getTratamiento()),
            ':observaciones' => trim($saludMascota->getObservaciones()),
        ]);
    }

    public function getByUsuario(int $idUsuario): array
    {
        $stmt = $this->connection->prepare(
            'SELECT sm.id,
                    m.nombre AS mascota,
                    sm.fecha_control,
                    sm.peso,
                    sm.estado_general,
                    sm.sintomas,
                    sm.tratamiento,
                    sm.observaciones
             FROM salud_mascotas sm
             INNER JOIN mascotas m ON sm.id_mascota = m.id
             WHERE m.id_usuario = :id_usuario
             ORDER BY sm.fecha_control DESC, sm.id DESC'
        );

        $stmt->execute([':id_usuario' => $idUsuario]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countByUsuario(int $idUsuario): int
    {
        $stmt = $this->connection->prepare(
            'SELECT COUNT(*)
             FROM salud_mascotas sm
             INNER JOIN mascotas m ON sm.id_mascota = m.id
             WHERE m.id_usuario = :id_usuario'
        );

        $stmt->execute([':id_usuario' => $idUsuario]);

        return (int)$stmt->fetchColumn();
    }
}