<?php

namespace App\Models;
use App\Core\Parking;

use Illuminate\Database\Eloquent\Model;

class ParkingModel extends Model
{
    protected $table = 'Parking';
    protected $primaryKey = 'id_parking';
    protected $fillable = ['ingreso','salida','reserva','id_est','id_vehi','total_pagar','id_pago'];

    public function ConvertToParking()
    {
        return new Parking($this->ingreso,$this->salida,$this->reserva,$this->id_est,$this->id_vehi,$this->total_pagar,$this->id_pago);
    }
    public function estacionamiento()
    {
        return $this->belongsTo(EstacionamientoModel::class, 'id_est', 'id_est');
    }
    public function vehiculo()
    {
        return $this->belongsTo(VehiculoModel::class, 'id_vehi', 'id_vehi');
    }
    
    public function tipoPago()
    {
        return $this->belongsTo(TipoPagoModel::class, 'id_pago', 'id_pago');
    }
}