
<?php fsPageStart('Mon espace bénéficiaire','beneficiaire');echo view('components.member-presentation', get_defined_vars())->render();
?>
<section class="member-welcome"><div><h2><?= fs_text('Moins de gaspillage, plus de partage') ?></h2><p><?= fs_text('Bienvenue') ?>, <?= fs_e($user['prenom']) ?>. <?= fs_text('Retrouvez vos favoris, vos retraits et les aliments à partager près de vous.') ?></p></div><img src="<?= fs_e(fs_url('assets/images/illustrations/community.svg')) ?>" alt="" aria-hidden="true" width="200" height="130"></section>
<?php $nbFavoris=fsOne("SELECT COUNT(*) AS n FROM fs_favoris WHERE user_id=?",[$user['id']]); $nbActives=fsOne("SELECT COUNT(*) AS n FROM fs_commandes WHERE beneficiaire_id=? AND statut IN ('en_attente','confirmee')",[$user['id']]); ?>
<section class="space-card" style="margin:1rem 0">
<h2>Mon résumé</h2>
<p><strong><?= (int)$nbFavoris['n'] ?></strong> favori(s) · <strong><?= (int)$nbActives['n'] ?></strong> réservation(s) en cours sur 3</p>
<a class="button button-outline" href="<?= fs_e(fs_url('offres.php')) ?>">Explorer les offres</a>
</section>
<div class="member-links"><a href="<?= fs_e(fs_url('favoris.php')) ?>"><?= fs_text('Tous mes favoris') ?></a><a href="<?= fs_e(fs_url('commandes.php')) ?>"><?= fs_text('Mes réservations et mon historique') ?></a><a href="<?= fs_e(fs_url('profil.php')) ?>"><?= fs_text('Mon profil') ?></a><a href="<?= fs_e(fs_url('contact.php')) ?>"><?= fs_text('Contacter l’équipe') ?></a></div>
<div class="member-import"><button class="button button-outline" type="button" data-sync-favorites><?= fs_text('Importer les favoris de ce navigateur') ?></button><span role="status" data-sync-status></span></div>
<div class="member-personal-grid"><?php fsOfferSection('Mes favoris',$favorites); ?>
<section class="space-card"><h2><?= fs_text('Mes réservations en cours') ?></h2><?php $current=fsRows("SELECT c.id,c.statut,c.quantite,c.retrait_debut,c.retrait_fin,o.titre FROM fs_commandes c JOIN fs_offres o ON o.id=c.offre_id WHERE c.beneficiaire_id=? AND c.statut IN ('en_attente','confirmee') ORDER BY c.retrait_debut LIMIT 3",[$user['id']]);foreach($current as $r): ?><p><a class="text-link" href="<?= fs_e(fs_url('commandes.php#reservation-'.(int)$r['id'])) ?>">FS-<?= (int)$r['id'] ?> · <?= fs_e($r['titre'].' · '.fs_e($r['titre'].' · '.($r['statut']==='confirmee'?'Confirmée':'En attente').' · Retrait le '.date('d/m/Y à H:i',strtotime($r['retrait_debut']))) ?></a></p><?php endforeach; ?><?php if(!$current): ?><p><?= fs_text('Aucune réservation en cours.') ?></p><?php endif; ?></section>
</div>
<?php fsOfferSection('Recommandées près de votre ville',$recommended);fsOfferSection('Donneurs les mieux notés',$best);fsOfferSection('Offres récemment publiées',$recent);$mapCity=$profile['ville']??'';echo view('components.map-panel', get_defined_vars())->render(); ?>
<script type="application/json" id="offers-data"><?= fs_json_html($offers) ?></script>
<?php fsPageEnd(); ?>
 