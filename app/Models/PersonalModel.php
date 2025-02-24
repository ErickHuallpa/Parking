<?php

namespace App\Models;
use App\Core\Personal;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

use Illuminate\Database\Eloquent\Model;

class PersonalModel extends Authenticatable
{
    use Notifiable;
    protected $table = 'Personal';
    protected $primaryKey = 'id_per';
    protected $fillable = ['nombre','apellidos','email','contrasena','id_est'];
    public function ConvertToPersonal(){
        return new Personal($this->nombre,$this->apellidos,$this->email,$this->contrasena,$this->id_est);
    }
    public function estacionamiento()
    {
        return $this->belongsTo(EstacionamientoModel::class, 'id_est', 'id_est');
    }
    public function isPersonal()
    {
        return true;
    }
}
