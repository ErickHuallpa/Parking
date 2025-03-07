<?php

namespace App\Models;
use App\Core\Estacionamiento;

use Illuminate\Database\Eloquent\Model;

class EstacionamientoModel extends Model
{
    protected $table = 'Estacionamiento';
    protected $primaryKey = 'id_est';
    protected $fillable = ['nombre','direccion','hora_apertura','hora_cierre','latitud','longitud','capacidad_automoviles','ocupado_automoviles','capacidad_colectivos','ocupado_colectivos','tarifa_automovil','tarifa_colectivo','estado'];
    public function ConvertToEstacionamiento(){
        return new Estacionamiento(
            $this->nombre, 
            $this->direccion, 
            $this->hora_apertura, 
            $this->hora_cierre, 
            $this->latitud, 
            $this->longitud, 
            $this->capacidad_automoviles, 
            $this->ocupado_automoviles, 
            $this->capacidad_colectivos, 
            $this->ocupado_colectivos, 
            $this->tarifa_automovil, 
            $this->tarifa_colectivo, 
            $this->estado
        );
    }
    public function personales()
    {
        return $this->hasMany(PersonalModel::class, 'id_est', 'id_est');
    }
    public function parkings()
    {
        return $this->hasMany(ParkingModel::class, 'id_est', 'id_est');
    }
    
}
