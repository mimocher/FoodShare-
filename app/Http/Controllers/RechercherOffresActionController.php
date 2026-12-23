<?php
declare(strict_types=1);
namespace App\Http\Controllers;
use App\Http\Requests\FoodShareRequest;
use PDO; use PDOException; use Throwable; use RuntimeException; use DomainException; use InvalidArgumentException; use LogicException; use DateTimeImmutable; use finfo; use Dompdf;

final class RechercherOffresActionController extends Controller { public function __invoke(FoodShareRequest $request) { $query=$request->query();$input=$request->post();



$filters=[];
foreach(['q','location','location2','category','sort','donor','lat','lng'] as $k)$filters[$k]=is_string($query[$k]??null)?mb_substr($query[$k],0,200):'';
foreach(['availability','provider'] as $k)$filters[$k]=array_values(array_filter((array)($query[$k]??[]),'is_string'));
if(($query['favorites']??'')==='1'){
 $u=fs_current_user();
 if($u&&$u['role']==='beneficiaire')$filters['favorite_user']=$u['id'];
 else $filters['ids']=is_array($query['ids']??null)?array_slice($query['ids'],0,100):[];
}
try{fs_json(fsGetAvailableListings($filters,max(1,(int)($query['page']??1)),6));}
catch(\Illuminate\Http\Exceptions\HttpResponseException $response){throw $response;}catch(Throwable $e){fs_json(['error'=>fsPublicError($e),'offers'=>[],'total'=>0],503);}

}}
