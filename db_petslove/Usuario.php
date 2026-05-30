<?php

declare(strict_types=1);

class Usuario
{
    private int $id = 0;
    private string $nombre = '';
    private string $email = '';
    private string $password = '';
    private string $telefono = '';
    private string $ciudad = '';
    private string $fechaRegistro = '';

    public function getId(): int
    {
        return $this->id;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    public function getTelefono(): string
    {
        return $this->telefono;
    }

    public function getCiudad(): string
    {
        return $this->ciudad;
    }

    public function getFechaRegistro(): string
    {
        return $this->fechaRegistro;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setNombre(string $nombre): void
    {
        $this->nombre = $nombre;
    }

    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    public function setPassword(string $password): void
    {
        $this->password = $password;
    }

    public function setTelefono(string $telefono): void
    {
        $this->telefono = $telefono;
    }

    public function setCiudad(string $ciudad): void
    {
        $this->ciudad = $ciudad;
    }

    public function setFechaRegistro(string $fechaRegistro): void
    {
        $this->fechaRegistro = $fechaRegistro;
    }
}