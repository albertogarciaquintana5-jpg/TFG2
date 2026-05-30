<?php

declare(strict_types=1);

class GuiaCuidadoRepository
{
    public function __construct(private PDO $connection)
    {
    }

    public function getAll(): array
    {
        $stmt = $this->connection->query(
            'SELECT id, especie, raza, cuidados, comportamiento, enfermedades, dieta
             FROM guia_cuidados
             ORDER BY especie ASC,
                      CASE WHEN raza = "General" THEN 1 ELSE 0 END,
                      raza ASC'
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getByEspecieYRaza(string $especie, string $raza): array
    {
        $especie = trim($especie);
        $raza = trim($raza);

        if ($especie === '') {
            return $this->getAll();
        }

        $stmt = $this->connection->prepare(
            'SELECT id, especie, raza, cuidados, comportamiento, enfermedades, dieta
             FROM guia_cuidados
             WHERE especie = :especie
               AND (raza = :raza OR raza = "General")
             ORDER BY CASE WHEN raza = :raza_orden THEN 0 ELSE 1 END, raza ASC'
        );

        $stmt->execute([
            ':especie' => $especie,
            ':raza' => $raza,
            ':raza_orden' => $raza,
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}