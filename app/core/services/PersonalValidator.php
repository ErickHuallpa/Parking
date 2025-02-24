<?php
namespace App\Core\Services;

use App\Core\Personal;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Validator;

class PersonalValidator {
    public static function validate(Personal $personal) {
        $validator = Validator::make($personal->toArray(), [
            'nombre' => 'required',
            'apellidos' => 'required',
            'email' => 'required|email',
            'contrasena' => 'required|min:3',
            'id_est' => 'required'
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }
    }
}
