<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoPagoModel extends Model
{
    protected $table = 'Tipo_pago';
    protected $fillable = ['nombre'];
    protected $primaryKey = 'id_pago';

    public function parking()
    {
        return $this->hasMany(ParkingModel::class, 'id_pago', 'id_pago');
    }
}
