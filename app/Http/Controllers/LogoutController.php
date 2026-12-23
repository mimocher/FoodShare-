<?php
namespace App\Http\Controllers;
use App\Http\Requests\FoodShareRequest;
use Illuminate\Support\Facades\Auth;
final class LogoutController extends Controller {
 public function __invoke(FoodShareRequest $request){
  if($request->isMethod('POST')){Auth::logout();$request->session()->invalidate();$request->session()->regenerateToken();return redirect(fs_url('index.php'),303);}
  return view('auth.deconnexion',['pageTitle'=>'Déconnexion','query'=>$request->query(),'input'=>$request->post()]);
 }
}