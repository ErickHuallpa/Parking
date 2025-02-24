<?php
namespace App\Core\Services;

use App\Core\Administrador;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Validator;

class AdministradorValidator {
    public static function validate(Administrador $administrador) {
        $validator = Validator::make($administrador->toArray(), [
            'nombre' => 'required',
            'apellidos' => 'required',
            'email' => 'required|email',
            'contrasena' => 'required|min:3'
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }
    }
}
