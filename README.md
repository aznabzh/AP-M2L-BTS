# M2L - Site PHP MVC

Projet PHP MVC realise autour de la Maison des Ligues de Lorraine.

Le site propose :

- une partie publique avec les pages d'accueil, services, locaux et ligues
- une connexion avec gestion de session
- un espace RH pour gerer les intervenants, contrats et bulletins
- un espace personnel pour les utilisateurs connectes selon leur role

## Structure du projet

- `index.php` : point d'entree unique
- `controleur/` : routage et controleurs
- `vue/` : vues HTML/PHP
- `modele/dao/` : acces aux donnees
- `modele/dto/` : objets metier
- `lib/` : autoload, auth, autorisation, helpers
- `bdd/m2l_partie_b.sql` : creation et jeu de donnees
- `tests/test_part_b.php` : test CLI rapide
- `stockage/bulletins/` : stockage des PDF importes

## Lancer le projet avec Docker

Ce depot contient maintenant un environnement Docker compose pour eviter les conflits avec WAMP.

### Ports utilises

- application web : [http://localhost:8080/](http://localhost:8080/)
- base MySQL : `localhost:3307`
- phpMyAdmin : [http://localhost:8081/](http://localhost:8081/)

Les ports `8080`, `8081` et `3307` ont ete choisis pour eviter un conflit avec WAMP, qui utilise souvent `80` et `3306`.

### Prerequis

- Docker Desktop
- Docker Compose

### Demarrage

Depuis la racine du projet :

```powershell
docker compose up -d --build
```

Puis ouvrir :

- [http://localhost:8080/](http://localhost:8080/)
- [http://localhost:8081/](http://localhost:8081/) pour phpMyAdmin

### Arret

```powershell
docker compose down
```

### Reinitialiser completement la base Docker

Le script SQL `bdd/m2l_partie_b.sql` n'est importe qu'a la creation initiale du volume MySQL.

Si tu veux repartir d'une base propre :

```powershell
docker compose down -v
docker compose up -d --build
```

## Configuration de la base

Le projet est actuellement configure dans [modele/dao/param.php](/C:/wamp64/www/m2l/modele/dao/param.php) pour utiliser Docker :

- hote : `db`
- base : `m2l`
- utilisateur : `root`
- mot de passe : `root`

Si tu veux repasser sur WAMP/XAMPP en dehors de Docker, il faudra remettre l'hote MySQL a `localhost`.

Dans Docker, l'application PHP continue d'utiliser :

- hote : `db`
- base : `m2l`
- utilisateur : `root`
- mot de passe : `root`

## Base de donnees et donnees de test

Le fichier [bdd/m2l_partie_b.sql](/C:/wamp64/www/m2l/bdd/m2l_partie_b.sql) :

- cree la base `m2l`
- cree les tables principales
- insere des donnees de demonstration
- prepare les comptes de test

## Comptes de test

- `rh.m2l / rh123`
- `salarie.dupont / test123`
- `benevole.martin / test123`

## Acces phpMyAdmin

- URL : [http://localhost:8081/](http://localhost:8081/)
- serveur : `db`
- utilisateur : `root`
- mot de passe : `root`

## Tests utiles

### Test fonctionnel rapide dans Docker

```powershell
docker compose exec web php tests/test_part_b.php
```

Resultat attendu :

- plusieurs lignes `[OK]`
- puis `Tests Part B termines avec succes.`

### Verification de syntaxe PHP

```powershell
Get-ChildItem -Recurse -Filter *.php | ForEach-Object { php -l $_.FullName }
```

## Fonctionnalites principales

### Partie publique

- page d'accueil
- presentation des services
- presentation des locaux
- presentation des ligues

### Partie authentifiee

- connexion / deconnexion
- filtrage des droits selon le role
- espace RH
- espace personnel

### Module RH

- gestion des fonctions
- gestion des intervenants
- gestion des contrats
- depot et consultation de bulletins PDF

## Stockage des bulletins PDF

Les fichiers sont enregistres dans :

- `stockage/bulletins/`

Le telechargement doit passer par [telechargerBulletin.php](/C:/wamp64/www/m2l/telechargerBulletin.php) afin de conserver le controle des droits.

## Depannage rapide

### Le site ne s'ouvre pas

- verifier `docker compose ps`
- verifier que le conteneur `web` est bien demarre
- verifier que le port `8080` n'est pas deja pris

### Erreur de connexion MySQL

- verifier que le conteneur `db` est `healthy`
- verifier que `modele/dao/param.php` pointe bien vers `db`
- reinitialiser au besoin avec `docker compose down -v`

### Les nouvelles donnees SQL ne remontent pas

Le script d'initialisation ne se relance pas automatiquement si le volume `db_data` existe deja.

Dans ce cas :

```powershell
docker compose down -v
docker compose up -d --build
```

### Ancien volume incompatible

Si un ancien volume Docker provenant d'une autre base ou d'un ancien essai existe deja, MySQL peut refuser de demarrer avec une erreur InnoDB au lancement.

La stack utilise maintenant un volume dedie a MySQL 8 :

- `m2l_mysql8_data`

Si besoin, tu peux repartir proprement avec :

```powershell
docker compose down -v
docker volume rm m2l_mysql8_data
docker compose up -d --build
```
