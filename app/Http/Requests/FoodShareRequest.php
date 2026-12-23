<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use InvalidArgumentException;
/** Validation du transport ; les règles métier historiques restent dans les services. */
class FoodShareRequest extends FormRequest {
 private array $inputErrors=[];
 public function authorize():bool{return true;}
 public function rules():array {
  if(!$this->isMethod('POST'))return [];
  $rules=[];foreach(['nom','prenom','email','ville','telephone','titre','description','adresse','conservation','instructions','regime','preferences','allergenes','nom_public','etablissement','identifiant_pro','motif'] as $name)if($this->exists($name))$rules[$name]=['sometimes','string'];return $rules;
 }
 public function messages():array{$messages=[];foreach(array_keys($this->rules()) as $key)$messages[$key.'.string']='Champ invalide : '.$key;return $messages;}
 protected function failedValidation(Validator $validator):void{$this->inputErrors=$validator->errors()->all();}
 public function assertValid():void{if($this->inputErrors)throw new InvalidArgumentException($this->inputErrors[0]);}
}