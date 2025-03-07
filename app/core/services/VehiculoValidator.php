<?php
namespace App\Core\Services;

use App\Core\Vehiculo;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Validator;

class VehiculoValidator {
    public static function validate(Vehiculo $vehiculo) {
        $validator = Validator::make($vehiculo->toArray(), [
            'placa' => 'required',
            'tipo_vehiculo' => 'required',
            'id_con' => 'nullable',
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }
    }
}
