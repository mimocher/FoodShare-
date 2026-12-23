<?php fsPageStart('Mes favoris','favoris');echo view('components.member-presentation', get_defined_vars())->render();
?>
<p><?= fs_text('Les favoris de votre compte sont conservés après déconnexion. Une offre expirée reste dans cette liste avec sa disponibilité.') ?></p>
<div class="member-import"><button type="button" class="button button-outline" data-sync-favorites><?= fs_text('Importer les favoris de ce navigateur') ?></button><span role="status" data-sync-status></span></div>
<?php fsOfferSection('Vos offres sauvegardées',$offers);fsPagination($page,$pages,'favoris.php'); ?>
<script type="application/json" id="offers-data"><?= fs_json_html($offers) ?></script><?php fsPageEnd(); ?>
