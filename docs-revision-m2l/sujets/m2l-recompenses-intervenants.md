# Sujet - Gestion des recompenses des intervenants

## 1. Resume du besoin

Le responsable RH veut enregistrer des recompenses pour valoriser les intervenants.
Il doit pouvoir ajouter, modifier, supprimer et consulter ces recompenses.
Un intervenant connecte doit consulter uniquement ses propres recompenses.
La solution la plus simple est une table `recompense` directement liee a `intervenant`.

## 2. Planification epreuve

### Comprehension du besoin

- Le besoin consiste a gerer des recompenses attribuees aux intervenants.
- L'utilisateur principal est le responsable RH.
- Les donnees concernees sont l'intervenant, le libelle, la description et la date d'attribution.
- Les droits a gerer sont : RH voit tout, intervenant voit seulement ses recompenses.

### Base de donnees / MEA

- Ajouter la table `recompense`.
- Relier cette table a `intervenant`.
- Ajouter une cle etrangere `intervenant_id`.
- Ajouter les champs `libelle`, `description`, `date_attribution`.
- Prevoir `NOT NULL` sur `intervenant_id`, `libelle`, `date_attribution`.

### DTO / DAO a creer

- Creer le DTO `Recompense`.
- Creer le DAO `RecompenseDao`.
- Ajouter `findAll()`.
- Ajouter `findByIntervenant($intervenantId)`.
- Ajouter `findById($id)`, `save($recompense)`, `delete($id)`.

### Controleur a modifier

- Ajouter le DAO dans `controleurIntervenants.php`.
- Ajouter les actions POST `saveRecompense` et `deleteRecompense`.
- Charger `$recompenses` cote RH.
- Charger `$recompensesPersonnelles` cote intervenant.

### Vues a ajouter ou modifier

- Creer `vue/intervenants/rhRecompenses.php`.
- Inclure la vue dans `espaceRh.php`.
- Ajouter une section `Mes recompenses` dans `espacePersonnel.php`.

### Tests a prevoir

- Tester avec un responsable RH.
- Tester avec un salarie.
- Tester avec un benevole.
- Verifier qu'un intervenant ne voit que ses recompenses.
- Verifier les champs obligatoires.

### Priorites si je manque de temps

- Priorite 1 : table, DTO, DAO, ajout et affichage RH.
- Priorite 2 : affichage personnel filtre.
- Priorite 3 : modification propre des recompenses.

## 3. Tutoriel technique

### Etape 1 - Base de donnees

```sql
CREATE TABLE recompense (
    id INT AUTO_INCREMENT PRIMARY KEY,
    intervenant_id INT NOT NULL,
    libelle VARCHAR(100) NOT NULL,
    description VARCHAR(255) DEFAULT '',
    date_attribution DATE NOT NULL,
    CONSTRAINT fk_recompense_intervenant
        FOREIGN KEY (intervenant_id) REFERENCES intervenant(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

### Etape 2 - DTO

Fichier :

```text
modele/dto/recompense.php
```

```php
<?php
class Recompense
{
    public function __construct(
        public ?int $id,
        public int $intervenantId,
        public string $libelle,
        public string $description,
        public string $dateAttribution
    ) {
    }
}
```

### Etape 3 - DAO

Fichier :

```text
modele/dao/recompenseDao.php
```

Methodes :

```text
findAll()
findByIntervenant($intervenantId)
findById($id)
save($objet)
delete($id)
```

Requetes importantes :

```sql
SELECT * FROM recompense ORDER BY date_attribution DESC;
SELECT * FROM recompense WHERE intervenant_id = :intervenant_id ORDER BY date_attribution DESC;
INSERT INTO recompense (intervenant_id, libelle, description, date_attribution) VALUES (...);
UPDATE recompense SET intervenant_id = ..., libelle = ..., description = ..., date_attribution = ... WHERE id = ...;
DELETE FROM recompense WHERE id = :id;
```

### Etape 4 - `controleurIntervenants.php`

Instancier le DAO :

```php
$recompenseDao = new RecompenseDao();
```

Ajouter les actions :

```php
case 'saveRecompense':
    enregistrerRecompense($recompenseDao);
    return;

case 'deleteRecompense':
    supprimerRecompense($recompenseDao);
    return;
```

Charger les donnees RH :

```php
$recompenses = $recompenseDao->findAll();
```

Charger les donnees personnelles :

```php
$recompensesPersonnelles = $recompenseDao->findByIntervenant((int) Auth::idIntervenant());
```

Fonction de traitement :

```php
function enregistrerRecompense(RecompenseDao $recompenseDao): void
{
    $id = lireEntierPost('id');
    $intervenantId = lireEntierPost('intervenant_id');
    $libelle = trim((string) ($_POST['libelle'] ?? ''));
    $description = trim((string) ($_POST['description'] ?? ''));
    $dateAttribution = trim((string) ($_POST['date_attribution'] ?? ''));

    if ($intervenantId === null || $libelle === '' || $dateAttribution === '') {
        throw new RuntimeException('Les champs obligatoires de la recompense doivent etre renseignes.');
    }

    $recompenseDao->save(new Recompense($id, $intervenantId, $libelle, $description, $dateAttribution));
    FlashMessage::set('success', 'La recompense a ete enregistree.');
    redirigerVersIntervenants();
}
```

### Etape 5 - Vue RH

Fichier :

```text
vue/intervenants/rhRecompenses.php
```

La vue contient :

- tableau des recompenses ;
- formulaire ajout/modification ;
- bouton suppression.

Inclure dans `espaceRh.php` :

```php
<a href="#recompenses">Recompenses</a>
<?php include 'vue/intervenants/rhRecompenses.php'; ?>
```

### Etape 6 - Vue personnelle si necessaire

Ajouter dans :

```text
vue/intervenants/espacePersonnel.php
```

Regle importante :

```text
Un intervenant ne voit que ses propres donnees.
```

Section :

```php
<section class="sectionBloc">
    <h2>Mes recompenses</h2>
    <?php foreach ($recompensesPersonnelles as $recompense) { ?>
        <p><?php echo h($recompense->libelle); ?> - <?php echo h(formatDateFr($recompense->dateAttribution)); ?></p>
    <?php } ?>
</section>
```

### Etape 7 - Tests

- `php tests\test_part_b.php`
- RH ajoute une recompense.
- RH voit la recompense.
- Salarie voit sa recompense.
- Benevole ne voit pas celle du salarie.

## 4. Tests finaux

1. Se connecter en RH.
2. Ajouter une recompense a un salarie.
3. Verifier la liste RH.
4. Se connecter en salarie.
5. Verifier `Mes recompenses`.
6. Se connecter en benevole.
7. Verifier qu'il ne voit pas la recompense du salarie.

## 5. Phrase orale

"J'ai ajoute une table `recompense` liee a `intervenant`, puis un DTO et un DAO. Le responsable RH gere les recompenses, et l'espace personnel filtre avec l'id de l'utilisateur connecte."
