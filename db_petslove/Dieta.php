<?php

declare(strict_types=1);

class Dieta
{
    private int $id = 0;
    private int $idMascota = 0;
    private string $fechaInicio = '';
    private string $objetivo = '';
    private string $tipoAlimento = '';
    private string $racionDiaria = '';
    private string $premiosPermitidos = '';
    private string $observaciones = '';

    public function getId(): int
    {
        return $this->id;
    }

    public function getIdMascota(): int
    {
        return $this->idMascota;
    }

    public function getFechaInicio(): string
    {
        return $this->fechaInicio;
    }

    public function getObjetivo(): string
    {
        return $this->objetivo;
    }

    public function getTipoAlimento(): string
    {
        return $this->tipoAlimento;
    }

    public function getRacionDiaria(): string
    {
        return $this->racionDiaria;
    }

    public function getPremiosPermitidos(): string
    {
        return $this->premiosPermitidos;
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

    public function setFechaInicio(string $fechaInicio): void
    {
        $this->fechaInicio = $fechaInicio;
    }

    public function setObjetivo(string $objetivo): void
    {
        $this->objetivo = $objetivo;
    }

    public function setTipoAlimento(string $tipoAlimento): void
    {
        $this->tipoAlimento = $tipoAlimento;
    }

    public function setRacionDiaria(string $racionDiaria): void
    {
        $this->racionDiaria = $racionDiaria;
    }

    public function setPremiosPermitidos(string $premiosPermitidos): void
    {
        $this->premiosPermitidos = $premiosPermitidos;
    }

    public function setObservaciones(string $observaciones): void
    {
        $this->observaciones = $observaciones;
    }
}