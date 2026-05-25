# Sujet - Archivage des intervenants

## 1. Resume du besoin

Le responsable RH veut archiver un intervenant au lieu de le supprimer.
Le projet possede deja le champ `actif` dans la table `intervenant`.
La solution simple consiste a passer `actif` a 0 pour archiver, et a 1 pour reactiver.
Les donnees liees sont conservees.

## 2. Planification epreuve

### Comprehension du besoin

- Le besoin consiste a masquer un intervenant sans supprimer ses donnees.
- L'utilisateur principal est le responsable RH.
- Les donnees concernees sont les intervenants et le champ `actif`.
- Les droits a gerer sont : RH uniquement.

### Base de donnees / MEA

- Pas de nouvelle table obligatoire.
- Utiliser `intervenant.actif`.
- `actif = 1` : intervenant actif.
- `actif = 0` : intervenant archive.
- Les contrats et bulletins restent lies a l'intervenant.

### DTO / DAO a creer

- Pas de nouveau DTO.
- Modifier `IntervenantDao`.
- Ajouter `findActifs()`.
- Ajouter `findArchives()`.
- Ajouter `archiver($id)`.
- Ajouter `reactiver($id)`.

### Controleur a modifier

- Remplacer ou completer la suppression par une action `archiveIntervenant`.
- Ajouter `reactiveIntervenant`.
- Charger les intervenants actifs et archives.

### Vues a ajouter ou modifier

- Modifier le bloc `rhIntervenants.php`.
- Ajouter un bouton `Archiver`.
- Ajouter une zone `Intervenants archives`.
- Ajouter un bouton `Reactiver`.

### Tests a prevoir

- RH archive un intervenant.
- L'intervenant disparait de la liste active.
- L'intervenant apparait dans les archives.
- RH reactive l'intervenant.
- Les contrats/bulletins ne sont pas supprimes.

### Priorites si je manque de temps

- Priorite 1 : action archiver.
- Priorite 2 : afficher les archives.
- Priorite 3 : action reactiver.

## 3. Tutoriel technique

### Etape 1 - Base de donnees

Aucune nouvelle table.

Le champ existe deja :

```sql
actif TINYINT(1) NOT NULL DEFAULT 1
```

Requetes utiles :

```sql
UPDATE intervenant SET actif = 0 WHERE id = :id;
UPDATE intervenant SET actif = 1 WHERE id = :id;
SELECT * FROM intervenant WHERE actif = 1 ORDER BY nom, prenom;
SELECT * FROM intervenant WHERE actif = 0 ORDER BY nom, prenom;
```

### Etape 2 - DTO

Pas de nouveau DTO.

Utiliser :

```text
modele/dto/intervenant.php
```

### Etape 3 - DAO

Modifier :

```text
modele/dao/intervenantDao.php
```

Ajouter :

```php
public function findActifs(): array
{
    $requete = $this->pdo->query('SELECT * FROM intervenant WHERE actif = 1 ORDER BY nom, prenom');
    $intervenants = [];
    foreach ($requete->fetchAll() as $ligne) {
        $intervenants[] = $this->map($ligne);
    }
    return $intervenants;
}

public function findArchives(): array
{
    $requete = $this->pdo->query('SELECT * FROM intervenant WHERE actif = 0 ORDER BY nom, prenom');
    $intervenants = [];
    foreach ($requete->fetchAll() as $ligne) {
        $intervenants[] = $this->map($ligne);
    }
    return $intervenants;
}

public function archiver(int $id): void
{
    $requete = $this->pdo->prepare('UPDATE intervenant SET actif = 0 WHERE id = :id');
    $requete->execute(['id' => $id]);
}

public function reactiver(int $id): void
{
    $requete = $this->pdo->prepare('UPDATE intervenant SET actif = 1 WHERE id = :id');
    $requete->execute(['id' => $id]);
}
```

### Etape 4 - `controleurIntervenants.php`

Actions :

```php
case 'archiveIntervenant':
    archiverIntervenant($intervenantDao);
    return;

case 'reactiveIntervenant':
    reactiverIntervenant($intervenantDao);
    return;
```

Chargements :

```php
$intervenants = $intervenantDao->findActifs();
$intervenantsArchives = $intervenantDao->findArchives();
```

### Etape 5 - Vue RH

Modifier :

```text
vue/intervenants/rhIntervenants.php
```

Ajouter :

- bouton `Archiver` dans la liste active ;
- tableau des archives ;
- bouton `Reactiver`.

### Etape 6 - Vue personnelle si necessaire

Pas necessaire.

Regle :

```text
L'archivage est une action RH.
```

### Etape 7 - Tests

- RH archive un intervenant.
- Verifier liste active.
- Verifier liste archive.
- RH reactive.

## 4. Tests finaux

1. Connexion RH.
2. Archiver un intervenant de test.
3. Verifier qu'il disparait de la liste active.
4. Verifier qu'il apparait dans les archives.
5. Reactiver.
6. Verifier qu'il revient dans la liste active.

## 5. Phrase orale

"J'ai utilise le champ `actif` deja present dans la table intervenant. Archiver revient a passer `actif` a 0, ce qui conserve l'historique sans supprimer les donnees."
