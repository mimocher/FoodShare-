<?php fsPageStart('Valider un retrait','recues');echo view('components.member-presentation', get_defined_vars())->render();fsErrors($errors);
?>
<p><?= fs_text('Demandez le code au bénéficiaire au moment de la remise. Un code est utilisable une seule fois pendant le créneau prévu.') ?></p>
<section class="space-card member-pickup-panel"><form class="space-form" method="post"><?php fsCsrfField();fsField('Code de retrait (6 caractères)','code','','text',true,'maxlength="6" pattern="[A-Fa-f0-9]{6}" autocomplete="off"'); ?>
<label class="form-checkbox"><input type="checkbox" name="remise" value="1" required><span><?= fs_text('Je confirme avoir réellement remis les aliments au bénéficiaire.') ?></span></label>
<?php if(config('foodshare.allow_paid')==='1'): ?><label><input type="checkbox" name="especes" value="1"> <?= fs_text('Pour une offre payante autorisée : les espèces ont réellement été reçues.') ?></label><?php endif; ?>
<button class="button button-primary"><?= fs_text('Confirmer le retrait') ?></button></form></section><?php fsPageEnd(); ?>
