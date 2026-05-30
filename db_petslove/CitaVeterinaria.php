<?php

declare(strict_types=1);

class CitaVeterinaria
{
    private int $id = 0;
    private int $idMascota = 0;
    private string $fechaCita = '';
    private string $motivo = '';
    private string $clinica = '';
    private string $observaciones = '';

    public function getId(): int
    {
        return $this->id;
    }

    public function getIdMascota(): int
    {
        return $this->idMascota;
    }

    public function getFechaCita(): string
    {
        return $this->fechaCita;
    }

    public function getMotivo(): string
    {
        return $this->motivo;
    }

    public function getClinica(): string
    {
        return $this->clinica;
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

    public function setFechaCita(string $fechaCita): void
    {
        $this->fechaCita = $fechaCita;
    }

    public function setMotivo(string $motivo): void
    {
        $this->motivo = $motivo;
    }

    public function setClinica(string $clinica): void
    {
        $this->clinica = $clinica;
    }

    public function setObservaciones(string $observaciones): void
    {
        $this->observaciones = $observaciones;
    }
}