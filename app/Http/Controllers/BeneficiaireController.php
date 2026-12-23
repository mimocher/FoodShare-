<?php
declare(strict_types=1);
namespace App\Http\Controllers;
use App\Http\Requests\FoodShareRequest;
use PDO; use PDOException; use Throwable; use RuntimeException; use DomainException; use InvalidArgumentException; use LogicException; use DateTimeImmutable; use finfo; use Dompdf;

final class BeneficiaireController extends Controller
{
 public function __invoke(FoodShareRequest $request)
 {
 $query=$request->query();$input=$request->post();$files=fs_uploaded_files($request);



$user=fsRequireRole('beneficiaire');
$profile=fsOne('SELECT * FROM fs_user_profiles WHERE user_id=?',[$user['id']])??[];
$favorites=fsGetFavoriteListings((int)$user['id'],6);
$recommended=fsGetAvailableListings(['location'=>$profile['ville']??'','sort'=>'popular'],1,6)['offers'];
$best=fsGetAvailableListings(['sort'=>'rating'],1,6)['offers'];
$recent=fsGetAvailableListings([],1,6)['offers'];
$offers=array_values(array_column([...$favorites,...$recommended,...$best,...$recent],null,'id'));

 return view('beneficiaire.beneficiaire',get_defined_vars());
 }
}
