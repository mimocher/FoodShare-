<?php
namespace App\Http\Controllers;
use App\Http\Requests\FoodShareRequest;
use Illuminate\Support\Facades\Cookie;
final class LanguageController extends Controller {
 public function __invoke(FoodShareRequest $request){$language=$request->post('language');if(!is_string($language)||!in_array($language,['fr','en','ar'],true))return response('',422);session()->put('foodshare.language',$language);Cookie::queue('foodshare_laravel_language',$language,525600,fs_url(),null,$request->isSecure(),true,false,'lax');$allowed=['index.php','offres.php','a-propos.php','comment-ca-marche.php','connexion.php','inscription.php','commandes.php','contact.php','conditions.php','confidentialite.php','sources.php','status.php','equipe.php','donneur.php','beneficiaire.php','annonces.php','annonce.php','profil-donneur.php','reservations-donneur.php','statistiques.php','favoris.php','carte.php','profil.php','admin.php'];$return=$request->post('return');return redirect(fs_url(is_string($return)&&in_array($return,$allowed,true)?$return:'index.php'),303);}
}