<?php 
namespace App\Core;
class Estacionamiento{
    private $nombre='';
    private $direccion='';
    private $hora_apertura='';
    private $hora_cierre='';
    private $latitud='';
    private $longitud='';
    private $capacidad_automoviles='';
    private $ocupado_automoviles='';
    private $capacidad_colectivos='';
    private $ocupado_colectivos='';
    private $tarifa_automovil='';
    private $tarifa_colectivo='';
    private $estado='';
    public function __construct($nombre, $direccion, $hora_apertura, $hora_cierre, $latitud, $longitud, $capacidad_automoviles, $ocupado_automoviles, $capacidad_colectivos, $ocupado_colectivos, $tarifa_automovil, $tarifa_colectivo, $estado){
        $this->nombre = $nombre;
        $this->direccion = $direccion;
        $this->hora_apertura = $hora_apertura;
        $this->hora_cierre = $hora_cierre;
        $this->latitud = $latitud;
        $this->longitud = $longitud;
        $this->capacidad_automoviles = $capacidad_automoviles;
        $this->ocupado_automoviles = $ocupado_automoviles;
        $this->capacidad_colectivos = $capacidad_colectivos;
        $this->ocupado_colectivos = $ocupado_colectivos;
        $this->tarifa_automovil = $tarifa_automovil;
        $this->tarifa_colectivo = $tarifa_colectivo;
        $this->estado = $estado;
    }

    public function show(){
        return $this->nombre . ' ' . $this->direccion . ' ' . $this->hora_apertura . ' ' . $this->hora_cierre . ' ' . $this->latitud . ' ' . $this->longitud . ' ' . $this->capacidad_automoviles . ' ' . $this->ocupado_automoviles . ' ' . $this->capacidad_colectivos . ' ' . $this->ocupado_colectivos . ' ' . $this->tarifa_automovil . ' ' . $this->tarifa_colectivo . ' ' . $this->estado;
    }

    public function toArray(){
        return [
            'nombre' => $this->nombre,
            'direccion' => $this->direccion,
            'hora_apertura' => $this->hora_apertura,
            'hora_cierre' => $this->hora_cierre,
            'latitud' => $this->latitud,
            'longitud' => $this->longitud,
            'capacidad_automoviles' => $this->capacidad_automoviles,
            'ocupado_automoviles' => $this->ocupado_automoviles,
            'capacidad_colectivos' => $this->capacidad_colectivos,
            'ocupado_colectivos' => $this->ocupado_colectivos,
            'tarifa_automovil' => $this->tarifa_automovil,
            'tarifa_colectivo' => $this->tarifa_colectivo,
            'estado' => $this->estado
        ];
    }
}