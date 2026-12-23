<?php
namespace App\Support;
use ArrayAccess;
/** Les anciennes clés sont conservées dans la session Laravel chiffrée. */
final class FoodShareSession implements ArrayAccess {
 public function offsetExists(mixed $key):bool{return session()->has('foodshare.'.$key);}
 public function offsetGet(mixed $key):mixed{return session()->get('foodshare.'.$key);}
 public function offsetSet(mixed $key,mixed $value):void{session()->put('foodshare.'.$key,$value);}
 public function offsetUnset(mixed $key):void{session()->forget('foodshare.'.$key);}
}