# Resume M2L RH

## Resume rapide

La partie RH permet au responsable RH de gerer les donnees des intervenants :
fonctions, intervenants, contrats et bulletins de salaire.

Les salaries et benevoles ont un espace personnel limite a leurs propres donnees.

## Roles

- Responsable RH : consulte et modifie les donnees RH.
- Salarie : consulte ses informations, ses contrats et ses bulletins.
- Benevole : consulte ses informations personnelles uniquement.

## Fichiers importants

| Fichier | Role |
|---|---|
| `controleur/controleurIntervenants.php` | Controleur principal de la partie RH |
| `vue/vueIntervenants.php` | Choisit entre espace RH et espace personnel |
| `vue/intervenants/espaceRh.php` | Regroupe les blocs RH |
| `vue/intervenants/rhFonctions.php` | Bloc gestion des fonctions |
| `vue/intervenants/rhIntervenants.php` | Bloc gestion des intervenants |
| `vue/intervenants/rhContrats.php` | Bloc gestion des contrats |
| `vue/intervenants/rhBulletins.php` | Bloc gestion des bulletins |
| `vue/intervenants/espacePersonnel.php` | Affichage personnel salarie / benevole |
| `lib/auth.php` | Connexion, session, role courant |
| `lib/autorisation.php` | Regles d'acces RH / personnel |

## Tables importantes

| Table | Role |
|---|---|
| `intervenant` | Utilisateurs RH, salaries et benevoles |
| `fonction` | Fonctions attribuees aux intervenants |
| `structure_rattachement` | M2L, ligue ou club |
| `contrat` | Contrats des salaries |
| `bulletin_paie` | Bulletins PDF lies aux contrats |

## DTO importants

- `Intervenant`
- `Fonction`
- `StructureRattachement`
- `Contrat`
- `BulletinPaie`

## DAO importants

- `IntervenantDao`
- `FonctionDao`
- `StructureRattachementDao`
- `ContratDao`
- `BulletinPaieDao`

## Chemin d'une action RH

1. Le RH remplit un formulaire dans un bloc RH.
2. Le formulaire envoie `POST` vers `index.php?m2lMP=intervenants`.
3. Le champ cache `action` indique l'action a faire.
4. `controleurIntervenants.php` verifie que l'utilisateur est RH.
5. Le controleur lit `$_POST`.
6. Le controleur appelle le DAO.
7. Le DAO execute la requete SQL.
8. L'utilisateur est redirige vers la page RH.

## Chemin d'un affichage personnel

1. L'utilisateur se connecte.
2. `Auth::idIntervenant()` donne son id.
3. Le controleur charge uniquement ses donnees.
4. La vue `espacePersonnel.php` les affiche.
5. Un salarie ne voit pas les donnees d'un autre intervenant.

## Phrase orale

"La partie RH est protegee par la session. Le responsable RH peut modifier les donnees, alors que les salaries et benevoles consultent seulement leurs informations personnelles."
