# Tests M2L RH

## Resume

Apres une modification RH, tester avec trois profils :
responsable RH, salarie et benevole.

## Tests techniques

Verifier la syntaxe :

```powershell
Get-ChildItem -Recurse -Filter *.php | ForEach-Object { php -l $_.FullName }
```

Lancer les tests existants :

```powershell
php tests\test_part_b.php
```

## Tests responsable RH

Compte :

```text
rh.m2l / rh123
```

Checklist :

- connexion reussie ;
- le menu affiche `Gestion RH` ;
- ajout possible ;
- modification possible ;
- suppression possible ;
- les donnees apparaissent dans le tableau RH ;
- un formulaire incomplet est refuse ;
- un utilisateur non RH ne peut pas executer les actions RH.

## Tests salarie

Compte :

```text
salarie.dupont / test123
```

Checklist :

- connexion reussie ;
- le menu affiche `Mon espace` ;
- le salarie voit ses informations ;
- le salarie voit ses contrats ;
- le salarie voit ses bulletins ;
- le salarie voit ses nouvelles donnees personnelles si la fonctionnalite en ajoute ;
- le salarie ne voit pas les formulaires RH ;
- le salarie ne voit pas les donnees d'un autre intervenant.

## Tests benevole

Compte :

```text
benevole.martin / test123
```

Checklist :

- connexion reussie ;
- le benevole voit ses informations ;
- le benevole ne voit pas les contrats ;
- le benevole ne voit pas les bulletins ;
- le benevole ne voit pas les formulaires RH ;
- le benevole voit ses nouvelles donnees si elles le concernent.

## Tests recompenses

1. Le RH ajoute une recompense a un salarie.
2. Le RH verifie que la recompense apparait dans la liste.
3. Le salarie se connecte.
4. Le salarie voit sa recompense.
5. Le benevole se connecte.
6. Le benevole ne voit pas la recompense du salarie.
7. Le RH supprime la recompense.
8. La recompense disparait.

## Phrase orale

"Je teste toujours avec les trois roles pour verifier a la fois la fonctionnalite et les droits d'acces."
