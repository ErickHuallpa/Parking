<?php 
namespace App\Core\Services;
use App\Core\Personal;
use App\Models\PersonalModel;
use App\Core\Services\PersonalValidator;

class PersonalService{
    
    public function add(Personal $personal){
        PersonalValidator::validate($personal);
        return PersonalModel::create($personal->toArray());
    }
    public function getPersonal(){
        return PersonalModel::get();
    }

    public function edit(Personal $personal, $id) {
        PersonalValidator::validate($personal);
        $personalModel = PersonalModel::find($id);
        if (!$personalModel) {
            throw new \Exception("Personal no encontrado");
        }
        $personalModel->update($personal->toArray());
        return $personalModel;
    }
    public function delete($id) {
        $personalModel = PersonalModel::find($id);
        if (!$personalModel) {
            throw new \Exception("Personal no encontrado");
        }
        return $personalModel->delete();
    }
    public function search($term) {
        return PersonalModel::where('apellidos', 'like', "%{$term}%")->get();
    }

}