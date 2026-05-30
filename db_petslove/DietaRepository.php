<?php

declare(strict_types=1);

require_once __DIR__ . '/Dieta.php';

class DietaRepository
{
    public function __construct(private PDO $connection)
    {
    }

    public function registrar(Dieta $dieta): void
    {
        if ($dieta->getIdMascota() < 1) {
            throw new InvalidArgumentException('Debes seleccionar una mascota.');
        }

        if (trim($dieta->getFechaInicio()) === '' || trim($dieta->getObjetivo()) === '' || trim($dieta->getTipoAlimento()) === '') {
            throw new InvalidArgumentException('La fecha, el objetivo y el tipo de alimento son obligatorios.');
        }

        $stmt = $this->connection->prepare(
            'INSERT INTO dietas (
                id_mascota, fecha_inicio, objetivo, tipo_alimento, racion_diaria, premios_permitidos, observaciones
             ) VALUES (
                :id_mascota, :fecha_inicio, :objetivo, :tipo_alimento, :racion_diaria, :premios_permitidos, :observaciones
             )'
        );

        $stmt->execute([
            ':id_mascota' => $dieta->getIdMascota(),
            ':fecha_inicio' => trim($dieta->getFechaInicio()),
            ':objetivo' => trim($dieta->getObjetivo()),
            ':tipo_alimento' => trim($dieta->getTipoAlimento()),
            ':racion_diaria' => trim($dieta->getRacionDiaria()),
            ':premios_permitidos' => trim($dieta->getPremiosPermitidos()),
            ':observaciones' => trim($dieta->getObservaciones()),
        ]);
    }

    public function getByUsuario(int $idUsuario): array
    {
        $stmt = $this->connection->prepare(
            'SELECT d.id,
                    m.nombre AS mascota,
                    d.fecha_inicio,
                    d.objetivo,
                    d.tipo_alimento,
                    d.racion_diaria,
                    d.premios_permitidos,
                    d.observaciones
             FROM dietas d
             INNER JOIN mascotas m ON d.id_mascota = m.id
             WHERE m.id_usuario = :id_usuario
             ORDER BY d.fecha_inicio DESC, d.id DESC'
        );

        $stmt->execute([':id_usuario' => $idUsuario]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getUltimaDieta(int $idUsuario): ?array
    {
        $stmt = $this->connection->prepare(
            'SELECT m.nombre AS mascota, d.objetivo, d.tipo_alimento, d.racion_diaria
             FROM dietas d
             INNER JOIN mascotas m ON d.id_mascota = m.id
             WHERE m.id_usuario = :id_usuario
             ORDER BY d.fecha_inicio DESC, d.id DESC
             LIMIT 1'
        );

        $stmt->execute([':id_usuario' => $idUsuario]);
        $dieta = $stmt->fetch(PDO::FETCH_ASSOC);

        return $dieta ?: null;
    }

    public function countByUsuario(int $idUsuario): int
    {
        $stmt = $this->connection->prepare(
            'SELECT COUNT(*)
             FROM dietas d
             INNER JOIN mascotas m ON d.id_mascota = m.id
             WHERE m.id_usuario = :id_usuario'
        );

        $stmt->execute([':id_usuario' => $idUsuario]);

        return (int)$stmt->fetchColumn();
    }
}