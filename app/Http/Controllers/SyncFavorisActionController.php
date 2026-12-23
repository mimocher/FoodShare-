<?php
declare(strict_types=1);
namespace App\Http\Controllers;
use App\Http\Requests\FoodShareRequest;
use PDO; use PDOException; use Throwable; use RuntimeException; use DomainException; use InvalidArgumentException; use LogicException; use DateTimeImmutable; use finfo; use Dompdf;

final class SyncFavorisActionController extends Controller { public function __invoke(FoodShareRequest $request) { $query=$request->query();$input=$request->post();



if($request->method()!=='POST')fs_json(['error'=>'Méthode non autorisée.'],405);
if(!fs_verify_csrf())fs_json(['error'=>'Session expirée.'],403);
$u=fs_current_user();if(!$u||$u['role']!=='beneficiaire')fs_json(['error'=>'Compte bénéficiaire requis.'],403);
$ids=$input['ids']??[];if(!is_array($ids)||count($ids)>100)fs_json(['error'=>'100 favoris maximum par import.'],422);
try{$request->assertValid();
 fsTransaction(function()use($u,$ids): void{
  fsOne('SELECT id FROM fs_users WHERE id=? FOR UPDATE',[$u['id']]);
  foreach(array_unique(array_map('intval',$ids)) as $id)if($id>0&&fsOne('SELECT id FROM fs_offres WHERE id=?',[$id]))fsAddFavorite((int)$u['id'],$id);
 });fs_json(['success'=>true,'favorites'=>fs_favorite_ids()]);
}catch(\Illuminate\Http\Exceptions\HttpResponseException $response){throw $response;}catch(Throwable $e){fs_json(['error'=>fsPublicError($e)],422);}

}}
