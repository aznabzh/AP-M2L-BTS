# Exemples de sujets M2L RH

## Resume

Chaque sujet se traite avec le meme plan :
BDD, DTO, DAO, controleur, vue RH, vue personnelle, tests, phrase orale.

## Recompenses des intervenants

### BDD

Table `recompense` avec `intervenant_id`, `libelle`, `description`, `date_attribution`.

### DTO

`Recompense`

### DAO

`RecompenseDao` avec `findAll`, `findByIntervenant`, `save`, `delete`.

### `controleurIntervenants.php`

Ajouter le DAO, les actions `saveRecompense` et `deleteRecompense`, puis charger les recompenses.

### Vue RH

`vue/intervenants/rhRecompenses.php`

### Vue personnelle

Section `Mes recompenses`.

### Tests

RH ajoute, salarie consulte, autre utilisateur ne voit pas.

### Phrase orale

"Une recompense est liee a un intervenant et l'espace personnel filtre sur l'utilisateur connecte."

## Absences / conges

### BDD

Table `absence` avec `intervenant_id`, `date_debut`, `date_fin`, `motif`, `statut`.

### DTO

`Absence`

### DAO

`AbsenceDao` avec `findAll`, `findByIntervenant`, `save`, `delete`, `changerStatut`.

### `controleurIntervenants.php`

L'intervenant peut declarer une absence. Le RH peut accepter ou refuser.

### Vue RH

Bloc `rhAbsences.php` avec liste des demandes et boutons accepter/refuser.

### Vue personnelle

Section `Mes absences`.

### Tests

Salarie declare, RH accepte/refuse, salarie voit le statut.

### Phrase orale

"L'absence a un statut pour suivre le traitement par le responsable RH."

## Documents RH

### BDD

Table `document_rh` avec `intervenant_id`, `type_document`, `nom_original`, `chemin_stockage`, `date_upload`.

### DTO

`DocumentRh`

### DAO

`DocumentRhDao` avec `findAll`, `findByIntervenant`, `save`, `delete`.

### `controleurIntervenants.php`

Le RH depose et supprime les documents.

### Vue RH

Bloc `rhDocuments.php` avec formulaire d'upload.

### Vue personnelle

Section `Mes documents`.

### Tests

RH depose, salarie telecharge son document, autre utilisateur refuse.

### Phrase orale

"Les documents sont lies a un intervenant et l'acces passe par un controle de droits."

## Contacts d'urgence

### BDD

Table `contact_urgence` avec `intervenant_id`, `nom`, `telephone`, `lien`.

### DTO

`ContactUrgence`

### DAO

`ContactUrgenceDao` avec `findAll`, `findByIntervenant`, `save`, `delete`.

### `controleurIntervenants.php`

Le RH ajoute, modifie ou supprime un contact.

### Vue RH

Bloc `rhContactsUrgence.php`.

### Vue personnelle

Section `Mon contact d'urgence`.

### Tests

RH enregistre, intervenant consulte.

### Phrase orale

"Le contact d'urgence est une information personnelle rattachee a un intervenant."

## Historique des fonctions

### BDD

Table `historique_fonction` avec `intervenant_id`, `fonction_id`, `date_debut`, `date_fin`.

### DTO

`HistoriqueFonction`

### DAO

`HistoriqueFonctionDao` avec `findAll`, `findByIntervenant`, `save`, `delete`.

### `controleurIntervenants.php`

Le RH ajoute une fonction passee avec dates.

### Vue RH

Bloc `rhHistoriqueFonctions.php`.

### Vue personnelle

Section `Mon historique de fonctions`.

### Tests

RH ajoute, intervenant consulte son historique.

### Phrase orale

"La fonction actuelle reste dans `intervenant`, et l'historique garde les anciennes fonctions."

## Alertes de fin de contrat

### BDD

Pas de nouvelle table obligatoire.

### DTO

Aucun nouveau DTO obligatoire.

### DAO

Ajouter dans `ContratDao` une methode `findBientotExpires()`.

### `controleurIntervenants.php`

Charger les contrats proches de leur date de fin pour le RH.

### Vue RH

Bloc `rhAlertesContrats.php`.

### Vue personnelle

Pas necessaire.

### Tests

Verifier qu'un contrat avec date proche apparait.

### Phrase orale

"J'utilise la date de fin des contrats existants pour afficher les contrats a surveiller."

## Demandes de modification d'informations personnelles

### BDD

Table `demande_modification` avec `intervenant_id`, `champ`, `ancienne_valeur`, `nouvelle_valeur`, `statut`.

### DTO

`DemandeModification`

### DAO

`DemandeModificationDao` avec `findAll`, `findByIntervenant`, `save`, `changerStatut`.

### `controleurIntervenants.php`

L'intervenant cree une demande. Le RH accepte ou refuse.

### Vue RH

Bloc `rhDemandesModification.php`.

### Vue personnelle

Section `Mes demandes de modification`.

### Tests

Intervenant demande, RH traite, statut visible.

### Phrase orale

"L'utilisateur ne modifie pas directement ses donnees : il cree une demande que le RH valide."

## Archivage d'intervenants

### BDD

Le champ `actif` existe deja dans `intervenant`.

### DTO

Pas de nouveau DTO.

### DAO

Ajouter si besoin `findActifs`, `findArchives`, `archiver`, `reactiver`.

### `controleurIntervenants.php`

Remplacer une suppression par un changement de `actif`.

### Vue RH

Bloc ou filtre pour intervenants actifs / archives.

### Vue personnelle

Pas necessaire.

### Tests

RH archive, l'intervenant disparait de la liste active, puis peut etre reactive.

### Phrase orale

"L'archivage conserve l'historique en mettant simplement `actif` a 0 au lieu de supprimer la ligne."
