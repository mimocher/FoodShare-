<?php
namespace App\Models;
class Category extends \Illuminate\Database\Eloquent\Model {protected $table='categories';protected $primaryKey='id';public $timestamps=false;protected $casts=array (
  'id' => 'integer',
);protected $guarded=['id'];
public function listings(){return $this->hasMany(Listing::class,'category_id');}
}
