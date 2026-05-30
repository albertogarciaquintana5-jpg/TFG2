<?php

declare(strict_types=1);

class SaludMascota
{
    private int $id = 0;
    private int $idMascota = 0;
    private string $fechaControl = '';
    private float $peso = 0.0;
    private string $estadoGeneral = '';
    private string $sintomas = '';
    private string $tratamiento = '';
    private string $observaciones = '';

    public function getId(): int
    {
        return $this->id;
    }

    public function getIdMascota(): int
    {
        return $this->idMascota;
    }

    public function getFechaControl(): string
    {
        return $this->fechaControl;
    }

    public function getPeso(): float
    {
        return $this->peso;
    }

    public function getEstadoGeneral(): string
    {
        return $this->estadoGeneral;
    }

    public function getSintomas(): string
    {
        return $this->sintomas;
    }

    public function getTratamiento(): string
    {
        return $this->tratamiento;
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

    public function setFechaControl(string $fechaControl): void
    {
        $this->fechaControl = $fechaControl;
    }

    public function setPeso(float $peso): void
    {
        $this->peso = $peso;
    }

    public function setEstadoGeneral(string $estadoGeneral): void
    {
        $this->estadoGeneral = $estadoGeneral;
    }

    public function setSintomas(string $sintomas): void
    {
        $this->sintomas = $sintomas;
    }

    public function setTratamiento(string $tratamiento): void
    {
        $this->tratamiento = $tratamiento;
    }

    public function setObservaciones(string $observaciones): void
    {
        $this->observaciones = $observaciones;
    }
}