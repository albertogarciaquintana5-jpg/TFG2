<?php

declare(strict_types=1);

class Mascota
{
    private int $id = 0;
    private int $idUsuario = 0;
    private string $nombre = '';
    private string $especie = '';
    private string $raza = '';
    private string $sexo = '';
    private string $fechaNacimiento = '';
    private float $peso = 0.0;
    private bool $esterilizada = false;
    private string $notas = '';
    private string $fechaRegistro = '';

    public function getId(): int
    {
        return $this->id;
    }

    public function getIdUsuario(): int
    {
        return $this->idUsuario;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function getEspecie(): string
    {
        return $this->especie;
    }

    public function getRaza(): string
    {
        return $this->raza;
    }

    public function getSexo(): string
    {
        return $this->sexo;
    }

    public function getFechaNacimiento(): string
    {
        return $this->fechaNacimiento;
    }

    public function getPeso(): float
    {
        return $this->peso;
    }

    public function isEsterilizada(): bool
    {
        return $this->esterilizada;
    }

    public function getNotas(): string
    {
        return $this->notas;
    }

    public function getFechaRegistro(): string
    {
        return $this->fechaRegistro;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setIdUsuario(int $idUsuario): void
    {
        $this->idUsuario = $idUsuario;
    }

    public function setNombre(string $nombre): void
    {
        $this->nombre = $nombre;
    }

    public function setEspecie(string $especie): void
    {
        $this->especie = $especie;
    }

    public function setRaza(string $raza): void
    {
        $this->raza = $raza;
    }

    public function setSexo(string $sexo): void
    {
        $this->sexo = $sexo;
    }

    public function setFechaNacimiento(string $fechaNacimiento): void
    {
        $this->fechaNacimiento = $fechaNacimiento;
    }

    public function setPeso(float $peso): void
    {
        $this->peso = $peso;
    }

    public function setEsterilizada(bool $esterilizada): void
    {
        $this->esterilizada = $esterilizada;
    }

    public function setNotas(string $notas): void
    {
        $this->notas = $notas;
    }

    public function setFechaRegistro(string $fechaRegistro): void
    {
        $this->fechaRegistro = $fechaRegistro;
    }
}