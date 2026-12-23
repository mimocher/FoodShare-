@include('components.header')

<main id="main-content" class="auth-page"><section class="auth-card"><h1><?= fs_text('Se déconnecter') ?></h1><form method="post"><input type="hidden" name="csrf_token" value="<?= fs_e(fs_csrf_token()) ?>"><button class="button button-primary"><?= fs_text('Confirmer la déconnexion') ?></button></form></section></main>
<?php echo view('components.footer',get_defined_vars())->render(); ?>
