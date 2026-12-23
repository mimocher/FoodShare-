<?php
declare(strict_types=1);
namespace App\Http\Controllers;
use App\Http\Requests\FoodShareRequest;
use PDO; use PDOException; use Throwable; use RuntimeException; use DomainException; use InvalidArgumentException; use LogicException; use DateTimeImmutable; use finfo; use Dompdf;

final class ToggleFavoriActionController extends Controller { public function __invoke(FoodShareRequest $request) { $query=$request->query();$input=$request->post();



if($request->method()!=='POST')fs_json(['error'=>'Méthode non autorisée.'],405);
if(!fs_verify_csrf())fs_json(['error'=>'Session expirée.'],403);
$u=fs_current_user();if(!$u)fs_json(['error'=>'Connexion requise.'],401);
if($u['role']!=='beneficiaire')fs_json(['error'=>'Les favoris de compte sont réservés aux bénéficiaires.'],403);
$id=filter_var($input['offre_id']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
if(!$id)fs_json(['error'=>'Offre invalide.'],422);
try{$request->assertValid();
 $active=fsTransaction(function()use($u,$id): bool{
  fsOne('SELECT id FROM fs_users WHERE id=? FOR UPDATE',[$u['id']]);
  $exists=fsOne('SELECT id FROM fs_favoris WHERE user_id=? AND offre_id=?',[$u['id'],$id]);
  if($exists)fsRemoveFavorite((int)$u['id'],$id);else fsAddFavorite((int)$u['id'],$id);return !$exists;
 });
 fs_json(['favorite'=>$active,'offre_id'=>$id]);
}catch(\Illuminate\Http\Exceptions\HttpResponseException $response){throw $response;}catch(Throwable $e){fs_json(['error'=>fsPublicError($e)],422);}

}}
