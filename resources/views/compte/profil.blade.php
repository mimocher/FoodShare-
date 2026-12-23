<?php fsPageStart('Mon profil personnel','profil');echo view('components.member-presentation', get_defined_vars())->render();fsErrors($errors);
?>
<p><?= fs_text('Inscrit depuis le') ?> <?= fs_e(fsOne('SELECT created_at FROM fs_users WHERE id=?',[$user['id']])['created_at']) ?> · <?= (int)$count['picked'] ?> <?= fs_text('retraits réalisés') ?></p>
<section class="space-card"><form method="post" enctype="multipart/form-data" class="space-form"><?php fsCsrfField();echo '<fieldset><legend>'.fs_text('Mon profil').'</legend>';
if(!empty($values['photo']))echo '<img class="profile-photo" alt="Votre photo" src="'.fs_e(fs_url($values['photo'])).'">';
fsField('Photo de profil','photo','','file',false,'accept="image/jpeg,image/png,image/webp"');
echo '<div class="form-row">';fsField('Prénom','prenom',$values['prenom'],'text',true,'maxlength="100"');fsField('Nom','nom',$values['nom'],'text',true,'maxlength="100"');echo '</div>';
fsField('Adresse e-mail','email',$values['email'],'email',true,'maxlength="190"');
echo '<div class="form-row">';fsField('Ville','ville',$values['ville']??'','text',true,'maxlength="100"');fsField('Téléphone (facultatif)','telephone',$values['telephone']??'','tel',false,'maxlength="30"');echo '</div>';
fsField('Préférences alimentaires','preferences',$values['preferences']??'','textarea',false,'maxlength="1000"');fsField('Allergènes à éviter','allergenes',$values['allergenes']??'','textarea',false,'maxlength="1000"');
echo '</fieldset><fieldset><legend>'.fs_text('Mot de passe').'</legend>';
fsField('Mot de passe actuel (pour modifier l’e-mail ou le mot de passe)','current_password','','password',false,'autocomplete="current-password"');
fsField('Nouveau mot de passe (facultatif)','new_password','','password',false,'minlength="10" maxlength="72" autocomplete="new-password"');
fsField('Confirmation du nouveau mot de passe','password_confirmation','','password',false,'maxlength="72" autocomplete="new-password"');
?></fieldset><button class="button button-primary"><?= fs_text('Enregistrer mes informations') ?></button></form></section>
<?php if($user['role']==='offreur'): ?><a class="button button-outline" href="<?= fs_e(fs_url('profil-donneur.php')) ?>"><?= fs_text('Profil de mon activité et localisation') ?></a><?php else: ?><div class="member-links"><a href="<?= fs_e(fs_url('favoris.php')) ?>"><?= fs_text('Mes favoris') ?></a><a href="<?= fs_e(fs_url('commandes.php')) ?>"><?= fs_text('Mes réservations et historique') ?></a></div><?php endif; ?>
<?php fsPageEnd(); ?>
