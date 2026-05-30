<?php

declare(strict_types=1);

class Multimedia
{
    private int $id = 0;
    private int $idMascota = 0;
    private string $titulo = '';
    private string $tipoArchivo = '';
    private string $archivo = '';
    private string $descripcion = '';
    private string $fechaSubida = '';

    public function getId(): int
    {
        return $this->id;
    }

    public function getIdMascota(): int
    {
        return $this->idMascota;
    }

    public function getTitulo(): string
    {
        return $this->titulo;
    }

    public function getTipoArchivo(): string
    {
        return $this->tipoArchivo;
    }

    public function getArchivo(): string
    {
        return $this->archivo;
    }

    public function getDescripcion(): string
    {
        return $this->descripcion;
    }

    public function getFechaSubida(): string
    {
        return $this->fechaSubida;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setIdMascota(int $idMascota): void
    {
        $this->idMascota = $idMascota;
    }

    public function setTitulo(string $titulo): void
    {
        $this->titulo = $titulo;
    }

    public function setTipoArchivo(string $tipoArchivo): void
    {
        $this->tipoArchivo = $tipoArchivo;
    }

    public function setArchivo(string $archivo): void
    {
        $this->archivo = $archivo;
    }

    public function setDescripcion(string $descripcion): void
    {
        $this->descripcion = $descripcion;
    }

    public function setFechaSubida(string $fechaSubida): void
    {
        $this->fechaSubida = $fechaSubida;
    }
}