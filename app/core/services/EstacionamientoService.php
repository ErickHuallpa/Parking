<?php
namespace App\Core\Services;

use App\Core\Estacionamiento;
use App\Models\EstacionamientoModel;
use App\Core\Services\EstacionamientoValidator;

class EstacionamientoService
{
    public function add(Estacionamiento $estacionamiento)
    {
        EstacionamientoValidator::validate($estacionamiento);
        return EstacionamientoModel::create($estacionamiento->toArray());
    }

    public function getEstacionamientos()
    {
        return EstacionamientoModel::get();
    }

    public function edit(Estacionamiento $estacionamiento, $id)
    {
        EstacionamientoValidator::validate($estacionamiento);
        $estacionamientoModel = EstacionamientoModel::find($id);
        if (!$estacionamientoModel) {
            throw new \Exception("Estacionamiento no encontrado");
        }
        $estacionamientoModel->update($estacionamiento->toArray());
        return $estacionamientoModel;
    }

    public function delete($id)
    {
        $estacionamientoModel = EstacionamientoModel::find($id);
        if (!$estacionamientoModel) {
            throw new \Exception("Estacionamiento no encontrado");
        }
        return $estacionamientoModel->delete();
    }

    public function search($term)
    {
        return EstacionamientoModel::where('nombre', 'like', "%{$term}%")->get();
    }
}