<?php 
namespace App\Core;
class Vehiculo{
    private $placa='';
    private $tipo_vehiculo='';
    private $id_con='';
    public function __construct($placa,$tipo_vehiculo,$id_con){
        $this->placa=$placa;
        $this->tipo_vehiculo=$tipo_vehiculo;
        $this->id_con=$id_con;

    }
    public function Show(){
        return $this->placa.' '.$this->tipo_vehiculo.' '.$this->id_con;
    }
    public function toArray(){
        return [
            'placa'=>$this->placa,
            'tipo_vehiculo'=>$this->tipo_vehiculo,
            'id_con'=>$this->id_con
        ];
    }
}