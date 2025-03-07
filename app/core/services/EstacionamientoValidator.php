<?php
namespace App\Core\Services;

use App\Core\Estacionamiento;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Validator;

class EstacionamientoValidator
{
    public static function validate(Estacionamiento $estacionamiento)
    {
        $validator = Validator::make($estacionamiento->toArray(), [
            'nombre' => 'required',
            'direccion' => 'required',
            'hora_apertura' => 'required',
            'hora_cierre' => 'required',
            'latitud' => 'required',
            'longitud' => 'required',
            'capacidad_automoviles' => 'required|int|min:0',
            'ocupado_automoviles' => 'required|int|min:0',
            'capacidad_colectivos' => 'required|int|min:0',
            'ocupado_colectivos' => 'required|int|min:0',
            'tarifa_automovil' => 'required|numeric|min:0',
            'tarifa_colectivo' => 'required|numeric|min:0',
            'estado' => 'required'
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }
    }
}