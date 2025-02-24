<?php

namespace App\Models;
use App\Core\Administrador;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

use Illuminate\Database\Eloquent\Model;

class AdministradorModel extends Authenticatable
{
    use Notifiable;
    protected $table = 'Administrador';
    protected $primaryKey = 'id_admin';
    protected $fillable = ['nombre','apellidos','email','contrasena'];
    public function ConvertToAdministrador(){
        return new Administrador($this->nombre,$this->apellidos,$this->email,$this->contrasena);
    }
    public function isAdministrador()
    {
        return true;
    }
}
