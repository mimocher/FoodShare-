# Publication GitHub

Ce dépôt distribue le code Laravel, les ressources graphiques du site, les dépendances verrouillées, le schéma sans données et la documentation technique.

## Contenus conservés uniquement en local

- `.env`, `.env.testing` et toutes les variantes ; seul `.env.example` générique est autorisé.
- `vendor` et `node_modules`, réinstallables depuis les fichiers de verrouillage.
- Uploads utilisateurs, justificatifs, sauvegardes, sessions, clés, caches et logs.
- `storage/app/migration` : référence PHP privée, sauvegardes SQL, comptes et cookies de test, profils navigateur et captures.
- `tests/original` et `docs/legacy-database` : anciennes suites et scripts du projet PHP.
- Générateurs et patchs historiques de `tools`, inventaires complets du projet original et empreintes des copies de données.
- Squelettes front et migrations Laravel archivés, non utilisés par cette application.

Ces exclusions ne suppriment aucun fichier local. Le manifeste public `docs/audit/assets.json` contient uniquement les empreintes des 39 ressources nécessaires au build.

## Contrôles de publication

```powershell
git status --short
git check-ignore .env .env.testing vendor public/uploads storage/app/private storage/app/migration tests/original
git add .
git ls-files --cached --ignored --exclude-standard
node tools/audit-publication.mjs --index
git diff --cached --stat
# Après le commit et après toute intégration distante :
node tools/audit-publication.mjs --history
```

L’audit contrôle les chemins interdits, les formats courants de secrets, les valeurs sensibles présentes dans les fichiers `.env` locaux, les emails concrets inhabituels et les mots de passe littéraux. Il inspecte les blobs de l’index ou de tous les commits référencés et n’affiche jamais une valeur détectée. C’est un contrôle ciblé à compléter par une revue humaine, sans garantie de détection de tout secret possible.

Si une valeur sensible apparaît dans le contenu à publier : interrompre le push, retirer cette valeur du code/de la documentation et, si elle a déjà quitté la machine, la révoquer. Retirer seulement le fichier actuel ne suffit pas si un ancien commit le contient. Ne pas réécrire ou forcer l’historique distant sans décision explicite.

La préparation de cette publication n’exécute ni initialisation, ni migration, ni test d’écriture MySQL. Les tests de migration décrits dans les rapports correspondent à la validation antérieure.

Le hash factice fixe de la branche d’authentification « utilisateur absent » est autorisé par une empreinte exacte dans le scanner. Il a été vérifié distinct des hashes des comptes locaux ; le comportement de l’authentification reste inchangé.
