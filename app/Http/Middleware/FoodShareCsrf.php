<?php
namespace App\Http\Middleware;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
class FoodShareCsrf extends PreventRequestForgery {
 protected function getTokenFromRequest($request){$legacy=$request->input('csrf_token');return is_string($legacy)?$legacy:parent::getTokenFromRequest($request);}
}