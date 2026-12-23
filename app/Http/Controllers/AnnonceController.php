<?php
declare(strict_types=1);
namespace App\Http\Controllers;
use App\Http\Requests\FoodShareRequest;
use PDO; use PDOException; use Throwable; use RuntimeException; use DomainException; use InvalidArgumentException; use LogicException; use DateTimeImmutable; use finfo; use Dompdf;

final class AnnonceController extends Controller
{
 public function __invoke(FoodShareRequest $request)
 {
 $query=$request->query();$input=$request->post();$files=fs_uploaded_files($request);



$user=fsRequireRole('offreur');$profile=fsDonorProfile($user);$errors=[];
$id=filter_var($query['id']??0,FILTER_VALIDATE_INT,['options'=>['min_range'=>0]]);
if($id===false){fs_abort(404,'Annonce introuvable.');}
$old=$id?fsOne('SELECT * FROM fs_offres WHERE id=? AND offreur_id=?',[$id,$user['id']]):null;
if($id&&!$old){fs_abort(404,'Annonce introuvable.');}if($id)\Illuminate\Support\Facades\Gate::authorize('update',\App\Models\Listing::findOrFail($id));
$values=$old??['titre'=>'','description'=>'','categorie_id'=>'','quantite_totale'=>10,'unite'=>'portions','max_reservations'=>'','prix'=>'0','date_preparation'=>date('Y-m-d'),'date_limite'=>'','disponible_debut'=>date('Y-m-d\TH:i'),'disponible_fin'=>'','retrait_debut'=>'','retrait_fin'=>'','adresse'=>$profile['adresse'],'regime'=>'','conservation'=>'','instructions'=>'','conformite'=>0,'statut'=>'active','validation_manuelle'=>0];
$chosen=$id?array_column(fsRows('SELECT allergen_id FROM fs_listing_allergens WHERE offre_id=?',[$id]),'allergen_id'):[];
if($request->method()==='POST'){
 $values=array_merge($values,array_intersect_key($input,$values));$chosen=is_array($input['allergens']??null)?$input['allergens']:[];
 try{$request->assertValid();
  if(!fs_verify_csrf())throw new DomainException('Session expirée.');
  $photos=fsUploadedPhotos($files['photos']??[]);
  $saved=$id?fsUpdateListing($id,(int)$user['id'],$input,$photos):fsCreateListing((int)$user['id'],$input,$photos);
  fs_flash('success','Annonce enregistrée. Une publication disponible est visible dans le catalogue commun.');fs_redirect('annonces.php');
 }catch(\Illuminate\Http\Exceptions\HttpResponseException $response){throw $response;}catch(Throwable $e){$errors[]=fsPublicError($e);}
}
$categories=[];foreach(fsRows('SELECT id,nom FROM categories ORDER BY nom') as $c)$categories[$c['id']]=$c['nom'];

 return view('donneur.annonce',get_defined_vars());
 }
}
