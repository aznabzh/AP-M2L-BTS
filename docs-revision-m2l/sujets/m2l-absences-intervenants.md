# Sujet - Gestion des absences des intervenants

## 1. Resume du besoin

La M2L veut suivre les absences des intervenants.
Le RH doit consulter toutes les absences, et chaque intervenant doit consulter uniquement les siennes.
Une absence contient un intervenant, une date de debut, une date de fin et un motif.
La version simple ne gere pas de validation RH, seulement la declaration et la consultation.

## 2. Planification epreuve

### Comprehension du besoin

- Le besoin consiste a declarer et consulter des absences.
- L'utilisateur principal est l'intervenant, mais le RH consulte tout.
- Les donnees concernees sont dates, motif et intervenant.
- Les droits a gerer sont : RH voit tout, intervenant voit seulement ses absences.

### Base de donnees / MEA

- Ajouter la table `absence`.
- Relier `absence` a `intervenant`.
- Ajouter `date_debut`, `date_fin`, `motif`.
- Ajouter une cle etrangere vers `intervenant(id)`.
- Option simple : ajouter `statut` avec valeur par defaut `declaree`.

### DTO / DAO a creer

- Creer `Absence`.
- Creer `AbsenceDao`.
- Ajouter `findAll()`.
- Ajouter `findByIntervenant($intervenantId)`.
- Ajouter `findById($id)`, `save($absence)`, `delete($id)`.

### Controleur a modifier

- Ajouter `AbsenceDao`.
- Ajouter `saveAbsence`, `deleteAbsence`.
- Charger toutes les absences pour le RH.
- Charger les absences personnelles pour les non RH.

### Vues a ajouter ou modifier

- Creer `vue/intervenants/rhAbsences.php`.
- Inclure dans `espaceRh.php`.
- Ajouter `Mes absences` dans `espacePersonnel.php`.

### Tests a prevoir

- Tester ajout RH ou declaration intervenant selon le choix.
- Tester affichage RH.
- Tester affichage personnel.
- Verifier les droits.
- Verifier dates obligatoires.

### Priorites si je manque de temps

- Priorite 1 : RH ajoute une absence et voit la liste.
- Priorite 2 : intervenant consulte ses absences.
- Priorite 3 : intervenant declare lui-meme une absence.

## 3. Tutoriel technique

### Etape 1 - Base de donnees

```sql
CREATE TABLE absence (
    id INT AUTO_INCREMENT PRIMARY KEY,
    intervenant_id INT NOT NULL,
    date_debut DATE NOT NULL,
    date_fin DATE NOT NULL,
    motif VARCHAR(255) DEFAULT '',
    statut VARCHAR(30) NOT NULL DEFAULT 'declaree',
    CONSTRAINT fk_absence_intervenant
        FOREIGN KEY (intervenant_id) REFERENCES intervenant(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

### Etape 2 - DTO

```text
modele/dto/absence.php
```

```php
<?php
class Absence
{
    public function __construct(
        public ?int $id,
        public int $intervenantId,
        public string $dateDebut,
        public string $dateFin,
        public string $motif,
        public string $statut = 'declaree'
    ) {
    }
}
```

### Etape 3 - DAO

```text
modele/dao/absenceDao.php
```

Methodes necessaires :

```text
findAll()
findByIntervenant($intervenantId)
findById($id)
save($objet)
delete($id)
```

Requetes importantes :

```sql
SELECT * FROM absence ORDER BY date_debut DESC;
SELECT * FROM absence WHERE intervenant_id = :intervenant_id ORDER BY date_debut DESC;
INSERT INTO absence (intervenant_id, date_debut, date_fin, motif, statut) VALUES (...);
UPDATE absence SET intervenant_id = ..., date_debut = ..., date_fin = ..., motif = ..., statut = ... WHERE id = ...;
DELETE FROM absence WHERE id = :id;
```

### Etape 4 - `controleurIntervenants.php`

Ajouter :

```php
$absenceDao = new AbsenceDao();
```

Actions RH :

```php
case 'saveAbsence':
    enregistrerAbsence($absenceDao);
    return;

case 'deleteAbsence':
    supprimerAbsence($absenceDao);
    return;
```

Chargement RH :

```php
$absences = $absenceDao->findAll();
```

Chargement personnel :

```php
$absencesPersonnelles = $absenceDao->findByIntervenant((int) Auth::idIntervenant());
```

Fonction courte :

```php
function enregistrerAbsence(AbsenceDao $absenceDao): void
{
    $id = lireEntierPost('id');
    $intervenantId = lireEntierPost('intervenant_id') ?? Auth::idIntervenant();
    $dateDebut = trim((string) ($_POST['date_debut'] ?? ''));
    $dateFin = trim((string) ($_POST['date_fin'] ?? ''));
    $motif = trim((string) ($_POST['motif'] ?? ''));

    if ($intervenantId === null || $dateDebut === '' || $dateFin === '') {
        throw new RuntimeException('Les dates de labsence sont obligatoires.');
    }

    $absenceDao->save(new Absence($id, (int) $intervenantId, $dateDebut, $dateFin, $motif));
    FlashMessage::set('success', 'Labsence a ete enregistree.');
    redirigerVersIntervenants();
}
```

### Etape 5 - Vue RH

```text
vue/intervenants/rhAbsences.php
```

La vue contient :

- tableau de toutes les absences ;
- formulaire pour declarer une absence ;
- bouton suppression.

### Etape 6 - Vue personnelle si necessaire

Ajouter dans `espacePersonnel.php` :

```text
Mes absences
```

Regle :

```text
Un intervenant ne voit que ses propres donnees.
```

### Etape 7 - Tests

- RH voit toutes les absences.
- Salarie voit seulement ses absences.
- Benevole voit seulement ses absences.
- Dates obligatoires.

## 4. Tests finaux

1. Se connecter en RH.
2. Ajouter une absence pour un salarie.
3. Verifier la liste RH.
4. Se connecter en salarie.
5. Verifier `Mes absences`.
6. Se connecter en benevole.
7. Verifier qu'il ne voit pas l'absence du salarie.

## 5. Phrase orale

"J'ai ajoute une table `absence` reliee a `intervenant`. Le RH consulte toutes les absences, alors qu'un intervenant ne consulte que les lignes filtrees avec son propre id."
