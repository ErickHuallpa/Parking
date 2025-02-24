<?php 
namespace App\Core;
class Personal{
    private $nombre='';
    private $apellidos='';
    private $email='';
    private $contrasena='';
    private $id_est='';
    public function __construct($nombre, $apellidos, $email, $contrasena, $id_est){
        $this->nombre = $nombre;
        $this->apellidos = $apellidos;
        $this->email = $email;
        $this->contrasena = $contrasena;
        $this->id_est = $id_est;
    }

    public function show(){
        return $this->nombre . ' ' . $this->apellidos . ' ' . $this->email . ' ' . $this->contrasena . ' ' . $this->id_est;
    }

    public function toArray(){
        return [
            'nombre' => $this->nombre,
            'apellidos' => $this->apellidos,
            'email' => $this->email,
            'contrasena' => $this->contrasena,
            'id_est' => $this->id_est
        ];
    }
}