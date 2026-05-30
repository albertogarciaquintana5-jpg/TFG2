<?php

declare(strict_types=1);

class Vacuna
{
    private int $id = 0;
    private int $idMascota = 0;
    private string $nombreVacuna = '';
    private string $fechaAplicacion = '';
    private ?string $proximoRefuerzo = null;
    private string $veterinario = '';
    private string $observaciones = '';

    public function getId(): int
    {
        return $this->id;
    }

    public function getIdMascota(): int
    {
        return $this->idMascota;
    }

    public function getNombreVacuna(): string
    {
        return $this->nombreVacuna;
    }

    public function getFechaAplicacion(): string
    {
        return $this->fechaAplicacion;
    }

    public function getProximoRefuerzo(): ?string
    {
        return $this->proximoRefuerzo;
    }

    public function getVeterinario(): string
    {
        return $this->veterinario;
    }

    public function getObservaciones(): string
    {
        return $this->observaciones;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setIdMascota(int $idMascota): void
    {
        $this->idMascota = $idMascota;
    }

    public function setNombreVacuna(string $nombreVacuna): void
    {
        $this->nombreVacuna = $nombreVacuna;
    }

    public function setFechaAplicacion(string $fechaAplicacion): void
    {
        $this->fechaAplicacion = $fechaAplicacion;
    }

    public function setProximoRefuerzo(?string $proximoRefuerzo): void
    {
        $this->proximoRefuerzo = $proximoRefuerzo;
    }

    public function setVeterinario(string $veterinario): void
    {
        $this->veterinario = $veterinario;
    }

    public function setObservaciones(string $observaciones): void
    {
        $this->observaciones = $observaciones;
    }
}