# Sujet - Alertes de fin de contrat

## 1. Resume du besoin

Le responsable RH veut voir les contrats qui arrivent bientot a expiration.
Ce sujet ne demande pas forcement de nouvelle table.
Il faut surtout ajouter une requete dans `ContratDao` et un bloc d'affichage RH.
La fonctionnalite est reservee au responsable RH.

## 2. Planification epreuve

### Comprehension du besoin

- Le besoin consiste a afficher les contrats proches de leur date de fin.
- L'utilisateur principal est le responsable RH.
- Les donnees concernees sont contrat, intervenant, date de fin.
- Les droits a gerer sont : RH uniquement.

### Base de donnees / MEA

- Pas de nouvelle table obligatoire.
- Utiliser la table existante `contrat`.
- Utiliser `date_fin`.
- Relier a `intervenant` grace a `intervenant_id`.
- Filtrer les contrats avec date proche.

### DTO / DAO a creer

- Pas de nouveau DTO obligatoire.
- Modifier `ContratDao`.
- Ajouter `findBientotExpires($jours)`.
- Ajouter une requete SQL avec `date_fin`.

### Controleur a modifier

- Charger `$contratsBientotExpires` cote RH.
- Ne rien charger cote personnel.
- Limiter l'affichage au RH.

### Vues a ajouter ou modifier

- Creer `vue/intervenants/rhAlertesContrats.php`.
- Inclure dans `espaceRh.php`.
- Pas de vue personnelle.

### Tests a prevoir

- Tester avec RH.
- Verifier qu'un contrat proche apparait.
- Verifier qu'un contrat sans date de fin n'apparait pas.
- Verifier qu'un salarie n'a pas acces au bloc RH.

### Priorites si je manque de temps

- Priorite 1 : requete DAO.
- Priorite 2 : affichage RH.
- Priorite 3 : filtre par nombre de jours.

## 3. Tutoriel technique

### Etape 1 - Base de donnees

Aucune nouvelle table obligatoire.

Requete cible :

```sql
SELECT *
FROM contrat
WHERE date_fin IS NOT NULL
  AND date_fin BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY)
ORDER BY date_fin ASC;
```

### Etape 2 - DTO

Pas de nouveau DTO.

Utiliser le DTO existant :

```text
modele/dto/contrat.php
```

### Etape 3 - DAO

Modifier :

```text
modele/dao/contratDao.php
```

Ajouter :

```php
public function findBientotExpires(int $jours = 30): array
{
    $requete = $this->pdo->prepare(
        'SELECT * FROM contrat
         WHERE date_fin IS NOT NULL
           AND date_fin BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL :jours DAY)
         ORDER BY date_fin ASC'
    );
    $requete->bindValue(':jours', $jours, PDO::PARAM_INT);
    $requete->execute();

    $contrats = [];
    foreach ($requete->fetchAll() as $ligne) {
        $contrats[] = $this->map($ligne);
    }

    return $contrats;
}
```

### Etape 4 - `controleurIntervenants.php`

Dans la partie RH :

```php
$contratsBientotExpires = $contratDao->findBientotExpires(30);
```

### Etape 5 - Vue RH

Creer :

```text
vue/intervenants/rhAlertesContrats.php
```

Afficher :

- salarie ;
- type de contrat ;
- date de fin ;
- lien vers modification du contrat ou intervenant.

Inclure dans `espaceRh.php` :

```php
<?php include 'vue/intervenants/rhAlertesContrats.php'; ?>
```

### Etape 6 - Vue personnelle si necessaire

Pas necessaire.

Regle importante :

```text
Cette fonctionnalite est reservee au responsable RH.
```

### Etape 7 - Tests

- Creer ou utiliser un contrat avec date de fin proche.
- Se connecter en RH.
- Verifier qu'il apparait.
- Verifier que les contrats sans date de fin n'apparaissent pas.

## 4. Tests finaux

1. Connexion RH.
2. Ouvrir Gestion RH.
3. Verifier le bloc alertes.
4. Modifier une date de fin proche en base ou via le formulaire.
5. Verifier l'affichage.

## 5. Phrase orale

"Je n'ai pas ajoute de table, car les dates de fin existent deja dans les contrats. J'ai ajoute une methode DAO qui filtre les contrats proches de leur expiration."
