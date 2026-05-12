# Guide de setup et de test - Part B M2L

Ce guide explique comment :

- preparer l'environnement
- creer la base de donnees
- lancer l'application
- tester les comptes et les droits
- verifier les fonctions principales de la Partie B

L'objectif est d'avoir une procedure simple, reproductible et facile a presenter pendant le BTS SIO E6.

## 1. Prerequis

Il faut disposer de :

- PHP 8.x
- MySQL ou MariaDB
- un serveur web local

Exemples possibles :

- XAMPP
- WampServer
- Laragon

Le projet utilise actuellement ces parametres de connexion dans [modele/dao/param.php](<C:/Users/coren/OneDrive - LYCEE POLYVALENT GUSTAVE EIFFEL/AP 3.1 test/AP 3.1 - Site dynamique/m2l/modele/dao/param.php>) :

- hote : `localhost`
- base : `m2l`
- utilisateur : `root`
- mot de passe : vide

Si ton environnement utilise un autre mot de passe MySQL, il faut modifier `Param::$pass`.

## 2. Placer le projet dans le serveur local

Selon ton environnement :

- XAMPP : placer le dossier `m2l` dans `htdocs`
- WAMP : placer le dossier `m2l` dans `www`
- Laragon : placer le dossier `m2l` dans `www`

Ensuite verifier que le projet est bien accessible depuis une URL du type :

- `http://localhost/m2l/`

## 3. Creer la base de donnees

Le script SQL a utiliser est :

- [sql/m2l_partie_b.sql](<C:/Users/coren/OneDrive - LYCEE POLYVALENT GUSTAVE EIFFEL/AP 3.1 test/AP 3.1 - Site dynamique/m2l/sql/m2l_partie_b.sql>)

### Methode 1 - via phpMyAdmin

1. Ouvrir `http://localhost/phpmyadmin`
2. Aller dans l'onglet `Importer`
3. Choisir le fichier `sql/m2l_partie_b.sql`
4. Lancer l'import

### Methode 2 - via ligne de commande

Dans PowerShell :

```powershell
mysql -u root < sql\m2l_partie_b.sql
```

Si un mot de passe existe :

```powershell
mysql -u root -p < sql\m2l_partie_b.sql
```

## 4. Verifier la configuration PHP / MySQL

Avant de lancer les tests web, verifier :

- que MySQL est demarre
- que Apache ou le serveur web est demarre
- que `http://localhost/m2l/` affiche bien l'accueil

Si une erreur de connexion apparait :

1. ouvrir [modele/dao/param.php](<C:/Users/coren/OneDrive - LYCEE POLYVALENT GUSTAVE EIFFEL/AP 3.1 test/AP 3.1 - Site dynamique/m2l/modele/dao/param.php>)
2. verifier `user`, `pass` et `dsn`
3. verifier que la base `m2l` existe bien

## 5. Comptes de test disponibles

Le script SQL cree 3 comptes.

### Responsable RH

- login : `rh.m2l`
- mot de passe : `rh123`

### Salarie

- login : `salarie.dupont`
- mot de passe : `test123`

### Benevole

- login : `benevole.martin`
- mot de passe : `test123`

## 6. Lancer l'application

Ouvrir dans le navigateur :

- `http://localhost/m2l/`

Puis :

1. cliquer sur `Se connecter`
2. saisir un des comptes ci-dessus
3. verifier le menu apres connexion

Comportement attendu :

- si le compte est RH, le menu affiche `Gestion RH`
- si le compte est salarie ou benevole, le menu affiche `Mon espace`
- le lien `Se deconnecter` apparait quand un utilisateur est connecte

## 7. Tests techniques rapides

Avant les tests fonctionnels, tu peux verifier que le code est sain.

### Test 1 - Syntaxe PHP

Dans PowerShell :

```powershell
Get-ChildItem -Recurse -Filter *.php | ForEach-Object { php -l $_.FullName }
```

Resultat attendu :

- aucune erreur de syntaxe

### Test 2 - Tests CLI simples

```powershell
php tests\test_part_b.php
```

Resultat attendu :

- plusieurs lignes `[OK]`
- puis `Tests Part B termines avec succes.`

## 8. Recette fonctionnelle - Responsable RH

Se connecter avec :

- `rh.m2l / rh123`

Verifier les cas suivants.

### 8.1 Gestion des fonctions

1. ajouter une fonction
2. modifier une fonction
3. supprimer une fonction non utilisee

Resultat attendu :

- la fonction apparait dans la liste
- la modification est visible
- la suppression fonctionne seulement si la fonction n'est pas encore affectee

### 8.2 Gestion des intervenants

1. ajouter un benevole
2. ajouter un salarie
3. modifier un intervenant existant
4. supprimer un intervenant de test

Resultat attendu :

- les nouveaux intervenants apparaissent dans le tableau
- un login deja utilise est refuse
- un benevole ne peut pas recevoir le role `salarie`
- un salarie peut avoir le role `salarie` ou `responsable_rh`

### 8.3 Gestion des contrats

1. creer un contrat pour un salarie
2. modifier le contrat
3. supprimer le contrat

Resultat attendu :

- le contrat est visible dans la liste
- le contrat ne peut etre cree que pour un intervenant `salarie`

### 8.4 Gestion des bulletins PDF

1. creer un contrat pour un salarie de test
2. uploader un fichier PDF pour un mois et une annee
3. consulter le lien `Consulter`
4. supprimer le bulletin

Resultat attendu :

- le PDF est accepte seulement si c'est bien un `.pdf`
- un seul bulletin par contrat et par periode
- le lien ouvre le PDF
- la suppression retire le bulletin de la liste

## 9. Recette fonctionnelle - Salarie

Se connecter avec :

- `salarie.dupont / test123`

Verifier :

1. l'utilisateur accede a `Mon espace`
2. il voit ses informations personnelles
3. il voit ses contrats
4. il voit ses bulletins
5. il ne voit pas les formulaires RH

Resultat attendu :

- aucun acces aux formulaires d'ajout ou suppression
- consultation seulement de ses propres donnees

## 10. Recette fonctionnelle - Benevole

Se connecter avec :

- `benevole.martin / test123`

Verifier :

1. l'utilisateur accede a `Mon espace`
2. il voit ses informations personnelles
3. il ne voit ni contrat ni bulletin
4. il ne voit pas les formulaires RH

Resultat attendu :

- acces strictement limite aux donnees personnelles

## 11. Scenarios de demonstration E6

Voici une sequence simple a montrer a l'examen.

### Demo courte en 5 minutes

1. ouvrir la page d'accueil
2. montrer la connexion
3. se connecter en RH
4. ajouter un intervenant
5. ajouter un contrat
6. uploader un bulletin PDF
7. se deconnecter
8. se connecter avec le salarie
9. montrer qu'il ne voit que ses propres informations

### Ce que tu peux expliquer oralement

- MVC conserve
- ajout minimal au socle existant
- separation DTO / DAO / controleur / vue
- droits centralises dans `Auth` et `Autorisation`
- bulletins stockes en PDF et non modifiables
- solution simple et maintenable pour l'E6

## 12. Points d'attention

### Dossier des PDF

Les PDF sont stockes dans :

- `stockage/bulletins/`

Verifier que le serveur a le droit d'ecrire dans ce dossier.

### URL du PDF

Le PDF ne doit pas etre ouvert directement depuis le dossier.
Il doit etre consulte via :

- [telechargerBulletin.php](<C:/Users/coren/OneDrive - LYCEE POLYVALENT GUSTAVE EIFFEL/AP 3.1 test/AP 3.1 - Site dynamique/m2l/telechargerBulletin.php>)

Cela permet de controler les droits.

### Comptes invalides

Tester aussi :

- mot de passe faux
- login inconnu

Resultat attendu :

- message d'erreur simple

## 13. Depannage rapide

### Erreur "Impossible de se connecter"

Ca signifie en general :

- MySQL non demarre
- mauvais identifiant MySQL
- base `m2l` non creee

### Page blanche ou erreur PHP

Verifier :

- la version de PHP
- le resultat de `php -l`
- le fichier modifie en dernier

### Upload PDF qui ne marche pas

Verifier :

- que le fichier est bien un PDF
- que `stockage/bulletins/` existe
- que le serveur peut ecrire dans ce dossier

## 14. Checklist finale avant soutenance

- la base `m2l` est importee
- les 3 comptes fonctionnent
- la connexion fonctionne
- le RH peut gerer fonctions / intervenants / contrats / bulletins
- le salarie ne voit que ses donnees
- le benevole ne voit que ses donnees personnelles
- un PDF peut etre depose et consulte
- les tests CLI passent

## 15. Commandes utiles

```powershell
php tests\test_part_b.php
```

```powershell
Get-ChildItem -Recurse -Filter *.php | ForEach-Object { php -l $_.FullName }
```

```powershell
mysql -u root < sql\m2l_partie_b.sql
```
