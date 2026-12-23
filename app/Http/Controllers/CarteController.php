<?php
declare(strict_types=1);
namespace App\Http\Controllers;
use App\Http\Requests\FoodShareRequest;
use PDO; use PDOException; use Throwable; use RuntimeException; use DomainException; use InvalidArgumentException; use LogicException; use DateTimeImmutable; use finfo; use Dompdf;

final class CarteController extends Controller
{
 public function __invoke(FoodShareRequest $request)
 {
 $query=$request->query();$input=$request->post();$files=fs_uploaded_files($request);



$user=fsRequireRole('beneficiaire');$mapCity=fsOne('SELECT ville FROM fs_user_profiles WHERE user_id=?',[$user['id']])['ville']??'';

 return view('beneficiaire.carte',get_defined_vars());
 }
}
