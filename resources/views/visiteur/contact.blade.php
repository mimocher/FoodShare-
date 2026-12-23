<?php echo view('components.header', get_defined_vars())->render();
?>
<main id="main-content" class="page-content"><div class="contact-layout"><div><span class="eyebrow"><?= fs_text('Besoin d’un coup de main ?') ?></span><h1 class="page-title"><?= fs_text('Nous contacter') ?></h1><p class="page-lead"><?= fs_text('Une question sur FoodShare ? Commencez par la FAQ ou envoyez un message à l’équipe depuis ce formulaire.') ?></p><a class="button button-outline" href="<?= fs_e(fs_url('comment-ca-marche.php#faq')) ?>"><?= fs_text('Les questions fréquentes') ?> →</a><p class="contact-note"><?= fs_text('Ne communiquez jamais votre mot de passe ou des données sensibles dans un message.') ?></p></div>
<section class="feature-card"><?php if(!$ready): ?><div class="notice notice-info" role="status"><?= fs_e(fs_database_help()) ?></div><?php endif; ?>
<?php if($errors): ?><div class="notice notice-error" role="alert"><ul><?php foreach($errors as $error): ?><li><?= fs_text($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form class="contact-form" method="post" action="<?= fs_e(fs_url('contact.php')) ?>"><input type="hidden" name="csrf_token" value="<?= fs_e(fs_csrf_token()) ?>">
<div class="honeypot" aria-hidden="true"><label for="website">Website</label><input id="website" name="website" tabindex="-1" autocomplete="off"></div>
<?php foreach(['nom'=>'Nom','email'=>'Adresse e-mail','sujet'=>'Sujet'] as $key=>$label): ?><div class="form-field"><label for="<?= $key ?>"><?= fs_text($label) ?></label><input id="<?= $key ?>" name="<?= $key ?>" type="<?= $key==='email'?'email':'text' ?>" value="<?= fs_e($values[$key]) ?>" maxlength="<?= $key==='email'?190:($key==='nom'?100:150) ?>" required></div><?php endforeach; ?>
<div class="form-field"><label for="message"><?= fs_text('Message') ?></label><textarea id="message" name="message" minlength="10" maxlength="5000" rows="6" required><?= fs_e($values['message']) ?></textarea></div>
<button class="button button-primary" type="submit" <?= !$ready?'disabled':'' ?>><?= fs_text('Envoyer') ?></button>
</form></section></div></main><?php echo view('components.footer', get_defined_vars())->render(); ?>
