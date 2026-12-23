<?php
declare(strict_types=1);
namespace App\Http\Controllers;
use App\Http\Requests\FoodShareRequest;
use PDO; use PDOException; use Throwable; use RuntimeException; use DomainException; use InvalidArgumentException; use LogicException; use DateTimeImmutable; use finfo; use Dompdf;

final class ReserverActionController extends Controller { public function __invoke(FoodShareRequest $request) { $query=$request->query();$input=$request->post();



$json=str_contains($request->header('Accept','')??'','application/json');
try{$request->assertValid();
 if($request->method()!=='POST'){if($json)fs_json(['error'=>'Méthode non autorisée.'],405);fs_abort(405);}
 if(!fs_verify_csrf()){if($json)fs_json(['error'=>'Session expirée.'],403);throw new DomainException('Session expirée.');}
 $u=fs_current_user();
 if(!$u){if($json)fs_json(['error'=>'Connectez-vous ou créez un compte bénéficiaire pour réserver cette offre.','login_url'=>fs_url('connexion.php')],401);fs_redirect('connexion.php');}
 if($u['role']!=='beneficiaire'){if($json)fs_json(['error'=>'Réservation réservée aux bénéficiaires.'],403);fs_abort(403);}
 $id=filter_var($input['offre_id']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
 $q=filter_var($input['quantite']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1,'max_range'=>99]]);
 if(!$id||!$q)throw new InvalidArgumentException('Offre ou quantité invalide.');
 $r=fsCreateReservation((int)$u['id'],$id,$q);
 if($json)fs_json($r+['success'=>true,'redirect'=>fs_url('commandes.php'),'message'=>$r['statut']==='en_attente'?'Demande enregistrée. Le donneur doit la confirmer.':'Votre réservation est confirmée. Retrouvez votre code de retrait dans Mes réservations.'],201);
 fs_flash('success',$r['statut']==='en_attente'?'Demande enregistrée, en attente de confirmation.':'Réservation confirmée. Votre code de retrait est disponible.');fs_redirect('commandes.php');
}catch(\Illuminate\Http\Exceptions\HttpResponseException $response){throw $response;}catch(Throwable $e){
 $status=$e instanceof DomainException?409:($e instanceof InvalidArgumentException?422:503);
 if($json)fs_json(['error'=>fsPublicError($e)],$status);
 fs_flash('error',fsPublicError($e));fs_redirect('offres.php');
}

}}
