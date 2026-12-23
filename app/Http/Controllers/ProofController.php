<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\BusinessProfile;
use Illuminate\Support\Facades\Gate;
final class ProofController extends Controller {
 public function __invoke(Request $request){$profile=BusinessProfile::where('user_id',(int)$request->query('id',0))->firstOrFail();Gate::authorize('downloadProof',$profile);$path=$profile->justificatif_path??'';if(!preg_match('~^storage/verification/[a-f0-9]{40}\.(pdf|jpg|png|webp)$~',$path))abort(404);$file=fs_storage_path($path);if(!is_file($file))abort(404);return response()->download($file,'justificatif.'.pathinfo($file,PATHINFO_EXTENSION),['Content-Type'=>'application/octet-stream','Cache-Control'=>'no-store, private','X-Content-Type-Options'=>'nosniff']);}
}