<?php
declare(strict_types=1);
namespace App\Http\Controllers;
use App\Http\Requests\FoodShareRequest;
use PDO; use PDOException; use Throwable; use RuntimeException; use DomainException; use InvalidArgumentException; use LogicException; use DateTimeImmutable; use finfo; use Dompdf;

final class DonneursProchesActionController extends Controller { public function __invoke(FoodShareRequest $request) { $query=$request->query();$input=$request->post();



$u=fsRequireRole('beneficiaire');
try{
 $lat=$query['lat']??'';$lng=$query['lng']??'';
 if($lat!==''||$lng!=='')[$lat,$lng]=fsCoordinates($lat,$lng,true);else $lat=$lng=null;
 $radius=filter_var($query['radius']??5,FILTER_VALIDATE_FLOAT);
 $city=is_string($query['city']??null)?mb_substr(trim($query['city']),0,100):'';
 fs_json(['donors'=>fsGetNearbyDonors($lat,$lng,$radius===false?0:$radius,$city)]);
}catch(\Illuminate\Http\Exceptions\HttpResponseException $response){throw $response;}catch(Throwable $e){fs_json(['error'=>fsPublicError($e)],422);}

}}
