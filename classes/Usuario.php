<?php

class Usuario
{

    protected $id;
    protected $nombre;
    protected $correo;
    protected $password;

    public function __construct($id, $nombre, $correo, $password)
    {

        $this->id = $id;
        $this->nombre = $nombre;
        $this->correo = $correo;
        $this->password = $password;
    }

    public function getNombre()
    {
        return $this->nombre;
    }
}
