<?php
declare(strict_types=1);
namespace App\Http\Controllers;
use App\Http\Requests\FoodShareRequest;
use PDO; use PDOException; use Throwable; use RuntimeException; use DomainException; use InvalidArgumentException; use LogicException; use DateTimeImmutable; use finfo; use Dompdf;

final class VueActionController extends Controller { public function __invoke(FoodShareRequest $request) { $query=$request->query();$input=$request->post();



if($request->method()!=='POST')fs_json(['error'=>'Méthode non autorisée.'],405);
if(!fs_verify_csrf())fs_json(['error'=>'Session expirée.'],403);
try{$request->assertValid();fsRecordView((int)($input['offre_id']??0));fs_json(['success'=>true]);}
catch(\Illuminate\Http\Exceptions\HttpResponseException $response){throw $response;}catch(Throwable $e){fs_json(['error'=>fsPublicError($e)],503);}

}}
