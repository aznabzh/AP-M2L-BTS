# Sujet - Historique des fonctions des intervenants

## 1. Resume du besoin

La M2L veut conserver les anciennes fonctions des intervenants.
La fonction actuelle existe deja dans `intervenant.fonction_id`.
Le nouvel historique stocke les fonctions occupees avec une date de debut et une date de fin.
L'intervenant consulte uniquement son propre historique.

## 2. Planification epreuve

### Comprehension du besoin

- Le besoin consiste a suivre l'evolution des fonctions.
- L'utilisateur principal est le responsable RH.
- Les donnees concernees sont intervenant, fonction, date debut, date fin.
- Les droits a gerer sont : RH voit tout, intervenant voit son historique.

### Base de donnees / MEA

- Ajouter la table `historique_fonction`.
- Relier a `intervenant`.
- Relier a `fonction`.
- Ajouter `date_debut`, `date_fin`.
- La date de fin peut etre `NULL` pour une fonction en cours.

### DTO / DAO a creer

- Creer `HistoriqueFonction`.
- Creer `HistoriqueFonctionDao`.
- Ajouter `findAll()`.
- Ajouter `findByIntervenant($intervenantId)`.
- Ajouter `save()` et `delete()`.

### Controleur a modifier

- Ajouter le DAO.
- Ajouter `saveHistoriqueFonction`.
- Ajouter `deleteHistoriqueFonction`.
- Charger l'historique RH.
- Charger l'historique personnel.

### Vues a ajouter ou modifier

- Creer `vue/intervenants/rhHistoriqueFonctions.php`.
- Ajouter `Mon historique de fonctions` dans `espacePersonnel.php`.

### Tests a prevoir

- RH ajoute une ancienne fonction.
- RH voit l'historique.
- Intervenant voit son historique.
- Autre intervenant ne le voit pas.
- Date debut obligatoire.

### Priorites si je manque de temps

- Priorite 1 : ajouter et afficher l'historique cote RH.
- Priorite 2 : afficher l'historique personnel.
- Priorite 3 : distinguer visuellement fonction actuelle / passee.

## 3. Tutoriel technique

### Etape 1 - Base de donnees

```sql
CREATE TABLE historique_fonction (
    id INT AUTO_INCREMENT PRIMARY KEY,
    intervenant_id INT NOT NULL,
    fonction_id INT NOT NULL,
    date_debut DATE NOT NULL,
    date_fin DATE DEFAULT NULL,
    CONSTRAINT fk_historique_fonction_intervenant
        FOREIGN KEY (intervenant_id) REFERENCES intervenant(id),
    CONSTRAINT fk_historique_fonction_fonction
        FOREIGN KEY (fonction_id) REFERENCES fonction(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

### Etape 2 - DTO

```text
modele/dto/historiqueFonction.php
```

```php
<?php
class HistoriqueFonction
{
    public function __construct(
        public ?int $id,
        public int $intervenantId,
        public int $fonctionId,
        public string $dateDebut,
        public ?string $dateFin
    ) {
    }
}
```

### Etape 3 - DAO

```text
modele/dao/historiqueFonctionDao.php
```

Methodes :

```text
findAll()
findByIntervenant($intervenantId)
findById($id)
save($objet)
delete($id)
```

Requetes :

```sql
SELECT * FROM historique_fonction ORDER BY date_debut DESC;
SELECT * FROM historique_fonction WHERE intervenant_id = :intervenant_id ORDER BY date_debut DESC;
INSERT INTO historique_fonction (intervenant_id, fonction_id, date_debut, date_fin) VALUES (...);
UPDATE historique_fonction SET intervenant_id = ..., fonction_id = ..., date_debut = ..., date_fin = ... WHERE id = ...;
DELETE FROM historique_fonction WHERE id = :id;
```

### Etape 4 - `controleurIntervenants.php`

Ajouter :

```php
$historiqueFonctionDao = new HistoriqueFonctionDao();
```

Actions :

```php
case 'saveHistoriqueFonction':
    enregistrerHistoriqueFonction($historiqueFonctionDao);
    return;

case 'deleteHistoriqueFonction':
    supprimerHistoriqueFonction($historiqueFonctionDao);
    return;
```

Chargements :

```php
$historiquesFonctions = $historiqueFonctionDao->findAll();
$historiquesFonctionsPersonnels = $historiqueFonctionDao->findByIntervenant((int) Auth::idIntervenant());
```

### Etape 5 - Vue RH

```text
vue/intervenants/rhHistoriqueFonctions.php
```

La vue contient :

- liste des historiques ;
- formulaire avec intervenant, fonction, date debut, date fin ;
- suppression.

### Etape 6 - Vue personnelle si necessaire

Ajouter dans `espacePersonnel.php` :

```text
Mon historique de fonctions
```

Regle :

```text
Un intervenant ne voit que ses propres donnees.
```

### Etape 7 - Tests

- RH ajoute une fonction passee.
- Intervenant voit son historique.
- Autre intervenant ne le voit pas.

## 4. Tests finaux

1. Connexion RH.
2. Ajouter un historique pour un salarie.
3. Verifier liste RH.
4. Connexion salarie.
5. Verifier historique personnel.

## 5. Phrase orale

"La fonction actuelle reste dans la table `intervenant`, et j'ai ajoute une table d'historique pour conserver les anciennes fonctions avec leurs dates."
