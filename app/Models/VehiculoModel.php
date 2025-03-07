<?php

namespace App\Models;
use App\Core\Vehiculo;

use Illuminate\Database\Eloquent\Model;

class VehiculoModel extends Model
{
    protected $table = 'Vehiculo';
    protected $primaryKey = 'id_vehi';
    protected $fillable = ['placa','tipo_vehiculo','id_con'];
    public function ConvertToVehiculo(){
        return new Vehiculo($this->placa, $this->tipo_vehiculo, $this->id_con);
    }
    
    public function conductor()
    {
        return $this->belongsTo(ConductorModel::class, 'id_con', 'id_con');
    }
    public function parkings()
    {
        return $this->hasMany(ParkingModel::class, 'id_vehi', 'id_vehi');
    }
}
