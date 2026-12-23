<?php
declare(strict_types=1);
namespace App\Http\Controllers;
use App\Http\Requests\FoodShareRequest;
use PDO; use PDOException; use Throwable; use RuntimeException; use DomainException; use InvalidArgumentException; use LogicException; use DateTimeImmutable; use finfo; use Dompdf;

final class ContactController extends Controller
{
 public function __invoke(FoodShareRequest $request)
 {
 $query=$request->query();$input=$request->post();$files=fs_uploaded_files($request);



$config=config('foodshare.contact');
$emailReady=$config['enabled'] && filter_var($config['to'], FILTER_VALIDATE_EMAIL) && filter_var($config['from'], FILTER_VALIDATE_EMAIL) && function_exists('mail');
$ready=fs_is_database_available();
$current=fs_current_user();
$values=['nom'=>$current?($current['prenom'].' '.$current['nom']):'','email'=>$current['email']??'','sujet'=>'','message'=>''];
$errors=[];
if($request->method()==='POST'){
 foreach($values as $key=>$default)$values[$key]=is_string($input[$key]??null)?trim($input[$key]):'';
 if(!fs_verify_csrf())$errors[]='Votre session a expiré. Réessayez.';
 if(!$ready)$errors[]=fs_database_help();
 if(strlen($values['nom'])<2||strlen($values['nom'])>100)$errors[]='Saisissez un nom entre 2 et 100 caractères.';
 if(!filter_var($values['email'],FILTER_VALIDATE_EMAIL)||strlen($values['email'])>190||preg_match('/[\r\n]/',$values['email']))$errors[]='Saisissez une adresse e-mail valide.';
 if(strlen($values['sujet'])<3||strlen($values['sujet'])>150||preg_match('/[\r\n]/',$values['sujet']))$errors[]='Saisissez un sujet entre 3 et 150 caractères.';
 if(strlen($values['message'])<10||strlen($values['message'])>5000)$errors[]='Saisissez un message entre 10 et 5000 caractères.';
 if(($input['website']??'')!=='')$errors[]='Le formulaire n’a pas pu être envoyé.';
 if(time()-(int)(fs_session()['contact_last_attempt']??0)<60)$errors[]='Patientez une minute avant un nouvel envoi.';
 if(!$errors){
  fs_session()['contact_last_attempt']=time();
  $subject='=?UTF-8?B?'.base64_encode('[FoodShare] '.$values['sujet']).'?=';
  $body=$values['nom']."\n".$values['email']."\n\n".$values['message'];
  $headers=['From'=>$config['from'],'Reply-To'=>$values['email'],'Content-Type'=>'text/plain; charset=UTF-8','MIME-Version'=>'1.0'];
  try{$request->assertValid();
   fsExec('INSERT INTO contact_messages(user_id,nom,email,sujet,message) VALUES(?,?,?,?,?)',[$current['id']??null,$values['nom'],$values['email'],$values['sujet'],$values['message']]);
   $messageId=(int)fsDb()->lastInsertId();
  }catch(\Illuminate\Http\Exceptions\HttpResponseException $response){throw $response;}catch(Throwable $e){$errors[]=fsPublicError($e);}
  $accepted=false;
  if(!$errors&&$emailReady)$accepted=@mail($config['to'],$subject,$body,$headers);
  if(!$errors){
   fsExec('UPDATE contact_messages SET mail_status=? WHERE id=?',[$accepted?'sent':($emailReady?'failed':'not_configured'),$messageId]);
   fs_flash('success',$accepted?'Message enregistré. Le serveur de messagerie a accepté l’envoi, sans garantie de livraison.':'Message enregistré dans FoodShare. Aucun envoi par e-mail n’est confirmé.');
   fs_redirect('contact.php');
  }
  if($accepted){fs_flash('success','Le serveur de messagerie a accepté votre message. Sa livraison ne peut pas être garantie.');fs_redirect('contact.php');}
  $errors[]='Le serveur de messagerie a refusé le message. Aucun envoi n’est confirmé.';
 }
}
$pageTitle='Nous contacter';$activePage='';
 return view('visiteur.contact',get_defined_vars());
 }
}
