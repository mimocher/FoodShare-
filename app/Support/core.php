<?php
declare(strict_types=1);
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Exceptions\HttpResponseException;
function fs_e(mixed $value): string {return !is_scalar($value)&&$value!==null?'':htmlspecialchars((string)$value,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
function fs_url(string $path=''):string{return rtrim(request()->getBasePath(),'/').'/'.ltrim($path,'/');}
function fs_csrf_token():string{return csrf_token();}
function fs_verify_csrf():bool{$token=request()->post('csrf_token')??request()->header('X-CSRF-TOKEN')??request()->post('_token');return is_string($token)&&hash_equals(csrf_token(),$token);}
function fs_current_user():?array{
 $user=Auth::user();if(!$user)return null;
 if($user->statut!=='actif'){Auth::logout();return null;}
 $row=DB::table('fs_users')->where('id',$user->getAuthIdentifier())->first(['id','prenom','nom','email','role','type_offreur','statut']);return $row?(array)$row:null;
}
function fs_login_user(array $user):void{
 $model=\App\Models\User::findOrFail($user['id']);if($model->statut!=='actif')throw new DomainException('Compte non autorisé.');
 Auth::login($model);session()->regenerate();session()->forget('foodshare.login_attempts');session()->regenerateToken();
}
function fs_flash(string $type,string $message):void{session()->push('foodshare.flashes',['type'=>$type,'message'=>$message]);}
function fs_flashes():array{return session()->pull('foodshare.flashes',[]);}
function fs_redirect(string $path):never{throw new HttpResponseException(redirect(fs_url($path),303));}
function fs_json(array $payload,int $status=200):never{throw new HttpResponseException(response()->json($payload,$status,['Cache-Control'=>'no-store'],JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR));}
function fs_abort(int $status,string $message=''):never{throw new HttpResponseException(response($message,$status,['Content-Type'=>'text/plain; charset=utf-8']));}
function fs_database():?PDO{try{return DB::connection()->getPdo();}catch(Throwable $e){return null;}}
function fs_is_database_available():bool{try{return DB::table('schema_migrations')->where('version','20261127_native_schema_v2')->exists();}catch(Throwable $e){return false;}}
function fs_database_help():string{return fs_t('Base MySQL indisponible ou structure incomplète. Vérifiez .env et exécutez php database/install.php. Aucune action n’a été simulée.');}
function fs_session():\App\Support\FoodShareSession{return app(\App\Support\FoodShareSession::class);}
function fs_storage_path(string $relative):string{
 if(str_starts_with($relative,'uploads/'))return public_path($relative);
 if(str_starts_with($relative,'storage/verification'))return storage_path('app/private/verification').substr($relative,strlen('storage/verification'));
 throw new InvalidArgumentException('Chemin de stockage invalide.');
}
function fs_public_navigation():array{return ['accueil'=>['index.php','Accueil'],'offres'=>['offres.php','Offres'],'apropos'=>['a-propos.php','À propos'],'fonctionnement'=>['comment-ca-marche.php','Comment ça marche']];}
function fs_uploaded_files(\Illuminate\Http\Request $request):array{
 $out=[];foreach($request->allFiles() as $name=>$file){if(is_array($file)){foreach($file as $i=>$f)foreach(['name'=>$f->getClientOriginalName(),'tmp_name'=>$f->getPathname(),'error'=>$f->getError(),'size'=>$f->getSize(),'type'=>$f->getClientMimeType()] as $k=>$v)$out[$name][$k][$i]=$v;}else $out[$name]=['name'=>$file->getClientOriginalName(),'tmp_name'=>$file->getPathname(),'error'=>$file->getError(),'size'=>$file->getSize(),'type'=>$file->getClientMimeType()];}return $out;
}