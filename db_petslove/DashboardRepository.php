<?php

declare(strict_types=1);

class DashboardRepository
{
    public function __construct(private PDO $connection)
    {
    }

    public function getResumenUsuario(int $idUsuario): array
    {
        $stmt = $this->connection->prepare(
            'SELECT
                (SELECT COUNT(*) FROM mascotas WHERE id_usuario = :id_usuario_1) AS total_mascotas,
                (SELECT COUNT(*)
                 FROM salud_mascotas sm
                 INNER JOIN mascotas m1 ON sm.id_mascota = m1.id
                 WHERE m1.id_usuario = :id_usuario_2) AS total_controles,
                (SELECT COUNT(*)
                 FROM vacunas v
                 INNER JOIN mascotas m2 ON v.id_mascota = m2.id
                 WHERE m2.id_usuario = :id_usuario_3) AS total_vacunas,
                (SELECT COUNT(*)
                 FROM citas_veterinarias c
                 INNER JOIN mascotas m3 ON c.id_mascota = m3.id
                 WHERE m3.id_usuario = :id_usuario_4) AS total_citas,
                (SELECT COUNT(*)
                 FROM dietas d
                 INNER JOIN mascotas m4 ON d.id_mascota = m4.id
                 WHERE m4.id_usuario = :id_usuario_5) AS total_dietas,
                (SELECT COUNT(*)
                 FROM multimedia mm
                 INNER JOIN mascotas m5 ON mm.id_mascota = m5.id
                 WHERE m5.id_usuario = :id_usuario_6) AS total_multimedia'
        );

        $stmt->execute([
            ':id_usuario_1' => $idUsuario,
            ':id_usuario_2' => $idUsuario,
            ':id_usuario_3' => $idUsuario,
            ':id_usuario_4' => $idUsuario,
            ':id_usuario_5' => $idUsuario,
            ':id_usuario_6' => $idUsuario,
        ]);

        $resumen = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];

        return [
            'totales' => $resumen,
            'mascota_reciente' => $this->getMascotaReciente($idUsuario),
            'proxima_vacuna' => $this->getProximaVacuna($idUsuario),
            'proxima_cita' => $this->getProximaCita($idUsuario),
            'ultima_dieta' => $this->getUltimaDieta($idUsuario),
        ];
    }

    private function getMascotaReciente(int $idUsuario): ?array
    {
        $stmt = $this->connection->prepare(
            'SELECT nombre, especie, raza, fecha_registro
             FROM mascotas
             WHERE id_usuario = :id_usuario
             ORDER BY fecha_registro DESC
             LIMIT 1'
        );

        $stmt->execute([':id_usuario' => $idUsuario]);
        $mascota = $stmt->fetch(PDO::FETCH_ASSOC);

        return $mascota ?: null;
    }

    private function getProximaVacuna(int $idUsuario): ?array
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

    private function getProximaCita(int $idUsuario): ?array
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

    private function getUltimaDieta(int $idUsuario): ?array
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
}