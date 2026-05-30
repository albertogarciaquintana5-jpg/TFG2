<?php

declare(strict_types=1);

require_once __DIR__ . '/Multimedia.php';

class MultimediaRepository
{
    public function __construct(private PDO $connection)
    {
    }

    public function registrar(Multimedia $multimedia): void
    {
        if ($multimedia->getIdMascota() < 1) {
            throw new InvalidArgumentException('Debes seleccionar una mascota.');
        }

        if (trim($multimedia->getTitulo()) === '' || trim($multimedia->getTipoArchivo()) === '' || trim($multimedia->getArchivo()) === '') {
            throw new InvalidArgumentException('El titulo, el tipo de archivo y el archivo son obligatorios.');
        }

        $stmt = $this->connection->prepare(
            'INSERT INTO multimedia (
                id_mascota, titulo, tipo_archivo, archivo, descripcion
             ) VALUES (
                :id_mascota, :titulo, :tipo_archivo, :archivo, :descripcion
             )'
        );

        $stmt->execute([
            ':id_mascota' => $multimedia->getIdMascota(),
            ':titulo' => trim($multimedia->getTitulo()),
            ':tipo_archivo' => trim($multimedia->getTipoArchivo()),
            ':archivo' => trim($multimedia->getArchivo()),
            ':descripcion' => trim($multimedia->getDescripcion()),
        ]);
    }

    public function getByUsuario(int $idUsuario): array
    {
        $stmt = $this->connection->prepare(
            'SELECT mm.id,
                    m.nombre AS mascota,
                    mm.titulo,
                    mm.tipo_archivo,
                    mm.archivo,
                    mm.descripcion,
                    mm.fecha_subida
             FROM multimedia mm
             INNER JOIN mascotas m ON mm.id_mascota = m.id
             WHERE m.id_usuario = :id_usuario
             ORDER BY mm.fecha_subida DESC, mm.id DESC'
        );

        $stmt->execute([':id_usuario' => $idUsuario]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countByUsuario(int $idUsuario): int
    {
        $stmt = $this->connection->prepare(
            'SELECT COUNT(*)
             FROM multimedia mm
             INNER JOIN mascotas m ON mm.id_mascota = m.id
             WHERE m.id_usuario = :id_usuario'
        );

        $stmt->execute([':id_usuario' => $idUsuario]);

        return (int)$stmt->fetchColumn();
    }

    public function getArchivoByUsuario(int $idMultimedia, int $idUsuario): ?string
    {
        $stmt = $this->connection->prepare(
            'SELECT mm.archivo
             FROM multimedia mm
             INNER JOIN mascotas m ON mm.id_mascota = m.id
             WHERE mm.id = :id_multimedia
               AND m.id_usuario = :id_usuario
             LIMIT 1'
        );

        $stmt->execute([
            ':id_multimedia' => $idMultimedia,
            ':id_usuario' => $idUsuario,
        ]);

        $archivo = $stmt->fetchColumn();

        return $archivo === false ? null : (string)$archivo;
    }

    public function eliminarByUsuario(int $idMultimedia, int $idUsuario): bool
    {
        $stmt = $this->connection->prepare(
            'DELETE mm
             FROM multimedia mm
             INNER JOIN mascotas m ON mm.id_mascota = m.id
             WHERE mm.id = :id_multimedia
               AND m.id_usuario = :id_usuario'
        );

        $stmt->execute([
            ':id_multimedia' => $idMultimedia,
            ':id_usuario' => $idUsuario,
        ]);

        return $stmt->rowCount() > 0;
    }
}