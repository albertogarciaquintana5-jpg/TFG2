<?php

declare(strict_types=1);

require_once __DIR__ . '/CitaVeterinaria.php';

class CitaVeterinariaRepository
{
    public function __construct(private PDO $connection)
    {
    }

    public function registrar(CitaVeterinaria $cita): void
    {
        if ($cita->getIdMascota() < 1) {
            throw new InvalidArgumentException('Debes seleccionar una mascota.');
        }

        if (trim($cita->getFechaCita()) === '' || trim($cita->getMotivo()) === '' || trim($cita->getClinica()) === '') {
            throw new InvalidArgumentException('La fecha, el motivo y la clínica son obligatorios.');
        }

        $stmt = $this->connection->prepare(
            'INSERT INTO citas_veterinarias (
                id_mascota, fecha_cita, motivo, clinica, observaciones
             ) VALUES (
                :id_mascota, :fecha_cita, :motivo, :clinica, :observaciones
             )'
        );

        $stmt->execute([
            ':id_mascota' => $cita->getIdMascota(),
            ':fecha_cita' => trim($cita->getFechaCita()),
            ':motivo' => trim($cita->getMotivo()),
            ':clinica' => trim($cita->getClinica()),
            ':observaciones' => trim($cita->getObservaciones()),
        ]);
    }

    public function getByUsuario(int $idUsuario): array
    {
        $stmt = $this->connection->prepare(
            'SELECT c.id,
                    m.nombre AS mascota,
                    c.fecha_cita,
                    c.motivo,
                    c.clinica,
                    c.observaciones
             FROM citas_veterinarias c
             INNER JOIN mascotas m ON c.id_mascota = m.id
             WHERE m.id_usuario = :id_usuario
             ORDER BY c.fecha_cita ASC, c.id DESC'
        );

        $stmt->execute([':id_usuario' => $idUsuario]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getProximaCita(int $idUsuario): ?array
    {
        $stmt = $this->connection->prepare(
            'SELECT m.nombre AS mascota, c.fecha_cita, c.motivo, c.clinica
             FROM citas_veterinarias c
             INNER JOIN mascotas m ON c.id_mascota = m.id
             WHERE m.id_usuario = :id_usuario
               AND c.fecha_cita >= NOW()
             ORDER BY c.fecha_cita ASC
             LIMIT 1'
        );

        $stmt->execute([':id_usuario' => $idUsuario]);
        $cita = $stmt->fetch(PDO::FETCH_ASSOC);

        return $cita ?: null;
    }

    public function countByUsuario(int $idUsuario): int
    {
        $stmt = $this->connection->prepare(
            'SELECT COUNT(*)
             FROM citas_veterinarias c
             INNER JOIN mascotas m ON c.id_mascota = m.id
             WHERE m.id_usuario = :id_usuario'
        );

        $stmt->execute([':id_usuario' => $idUsuario]);

        return (int)$stmt->fetchColumn();
    }
}