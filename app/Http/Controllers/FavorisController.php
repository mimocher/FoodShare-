<?php
declare(strict_types=1);
namespace App\Http\Controllers;
use App\Http\Requests\FoodShareRequest;
use PDO; use PDOException; use Throwable; use RuntimeException; use DomainException; use InvalidArgumentException; use LogicException; use DateTimeImmutable; use finfo; use Dompdf;

final class FavorisController extends Controller
{
 public function __invoke(FoodShareRequest $request)
 {
 $query=$request->query();$input=$request->post();$files=fs_uploaded_files($request);



$user=fsRequireRole('beneficiaire');$total=(int)fsOne('SELECT COUNT(*) n FROM fs_favoris WHERE user_id=?',[$user['id']])['n'];
$pages=max(1,(int)ceil($total/12));$page=max(1,min($pages,(int)($query['page']??1)));$offers=fsGetFavoriteListings((int)$user['id'],12,($page-1)*12);

 return view('beneficiaire.favoris',get_defined_vars());
 }
}
