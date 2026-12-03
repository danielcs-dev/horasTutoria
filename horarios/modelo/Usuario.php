<?php  // abre el bloque de código PHP

// =====================================================================
// Usuario.php
// ESTRUCTURA: 1) propiedades  2) getters y setters  3) métodos extra
// Esta clase representa UNA FILA de la tabla "usuarios".
// =====================================================================

class Usuario {  // define una clase llamada Usuario (una plantilla para crear objetos)

    // ---------- 1) PROPIEDADES ----------
    // Una por cada columna de la tabla. Deben llamarse IGUAL que las columnas,
    // porque fetchObject('Usuario') rellena cada propiedad con la columna del mismo
    // nombre.
    // propiedad privada (solo accesible desde dentro de la clase): el id
    private $id;
    private $apellidos;  // propiedad privada: los apellidos
    private $nombre;     // propiedad privada: el nombre
    private $dni;        // propiedad privada: el dni
    private $email;      // propiedad privada: el email
    private $password;   // contraseña en formato hash\n    private $rol;        // tipo de usuario: alumno o profesor

    // ---------- 2) GETTERS Y SETTERS ----------
    // getX = DEVUELVE el valor, setX = CAMBIA el valor.

    // método público (se puede llamar desde fuera) que devuelve el id
    public function getId()
    {
        // return devuelve un valor; $this = este objeto; ->id = su propiedad id
        return $this->id;
    }

    // método público que recibe un id; ": void" = no devuelve nada
    public function setId($id): void
    {
        $this->id = $id;  // guarda el valor recibido en la propiedad id de este objeto
    }

    public function getApellidos()  // devuelve los apellidos
    {
        return $this->apellidos;  // devuelve la propiedad apellidos
    }

    public function setApellidos($apellidos): void  // cambia los apellidos
    {
        // guarda el valor recibido en la propiedad apellidos
        $this->apellidos = $apellidos;
    }

    public function getDni()  // devuelve el dni
    {
        return $this->dni;  // devuelve la propiedad dni
    }

    public function setDni($dni): void  // cambia el dni
    {
        $this->dni = $dni;  // guarda el valor recibido en la propiedad dni
    }

    public function getEmail()  // devuelve el email
    {
        return $this->email;  // devuelve la propiedad email
    }

    public function setEmail($email): void  // cambia el email
    {
        $this->email = $email;  // guarda el valor recibido en la propiedad email
    }

    public function getNombre()  // devuelve el nombre
    {
        return $this->nombre;  // devuelve la propiedad nombre
    }

    public function setNombre($nombre): void  // cambia el nombre
    {
        $this->nombre = $nombre;  // guarda el valor recibido en la propiedad nombre
    }

    public function getPassword()  // devuelve el password (el hash)
    {
        return $this->password;  // devuelve la propiedad password
    }

    public function setPassword($password): void  // cambia el password
    {
        $this->password = $password;  // guarda el valor recibido en la propiedad password
    }


    public function getRol()
    {
        return $this->rol;
    }

    public function setRol($rol): void
    {
        $this->rol = $rol;
    }

    // ---------- 3) MÉTODOS EXTRA ----------

    // Imprime los datos del usuario en una línea (no se usa en la práctica, sirve para
    // probar)
    public function mostrar() {  // método público sin parámetros
        // echo escribe texto en la página; el punto (.) une textos
        echo "Usuario: " . $this->id .
            " | Nombre: " . $this->nombre .  // une el texto con el nombre del usuario
            " | Apellidos: " . $this->apellidos .  // une el texto con los apellidos
            " | DNI: " . $this->dni .  // une el texto con el dni
            // une el email y añade un salto de línea HTML
            " | Email: " . $this->email . "<br>";
    }  // cierra el método mostrar
}  // cierra la clase Usuario
