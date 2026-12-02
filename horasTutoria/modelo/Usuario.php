<?php
class Usuario {

    private $id;
    private $apellidos;
    private $nombre;
    private $dni;
    private $email;
    private $password;

    public function getId() {
        return $this->id;
    }

    public function setId($id): void {
        $this->id = $id;
    }

    public function getApellidos() {
        return $this->apellidos;
    }

    public function setApellidos($apellidos): void {
        $this->apellidos = $apellidos;
    }

    public function getNombre() {
        return $this->nombre;
    }

    public function setNombre($nombre): void {
        $this->nombre = $nombre;
    }

    public function getDni() {
        return $this->dni;
    }

    public function setDni($dni): void {
        $this->dni = $dni;
    }

    public function getEmail() {
        return $this->email;
    }

    public function setEmail($email): void {
        $this->email = $email;
    }

    public function getPassword() {
        return $this->password;
    }

    public function setPassword($password): void {
        $this->password = $password;
    }
}
