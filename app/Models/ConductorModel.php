<?php

namespace App\Models;
use App\Core\Conductor;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

use Illuminate\Database\Eloquent\Model;

class ConductorModel extends Authenticatable
{
    use Notifiable;
    protected $table = 'Conductor';
    protected $primaryKey = 'id_con';
    protected $fillable = ['email', 'contrasena'];
    public function ConvertToConductor()
    {
        return new Conductor($this->email,$this->contrasena);
    }
    public function isConductor()
    {
        return true;
    }
}
