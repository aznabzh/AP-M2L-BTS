# Sujet - Tableau de bord RH

## 1. Resume du besoin

Le responsable RH veut une vue synthetique des donnees RH.
Le tableau de bord affiche des compteurs simples : total intervenants, salaries, benevoles, contrats actifs et bulletins.
Ce sujet demande surtout des requetes `COUNT`.
La fonctionnalite est reservee au responsable RH.

## 2. Planification epreuve

### Comprehension du besoin

- Le besoin consiste a afficher des statistiques RH simples.
- L'utilisateur principal est le responsable RH.
- Les donnees concernees sont intervenants, contrats et bulletins.
- Les droits a gerer sont : RH uniquement.

### Base de donnees / MEA

- Pas de nouvelle table obligatoire.
- Utiliser `intervenant`, `contrat`, `bulletin_paie`.
- Ajouter des requetes `COUNT`.
- Filtrer salaries et benevoles avec `type_intervenant`.
- Filtrer contrats actifs avec `date_fin`.

### DTO / DAO a creer

- Pas de DTO obligatoire.
- Option simple : ajouter des methodes statistiques dans les DAO existants.
- `IntervenantDao::countAll()`.
- `IntervenantDao::countByType($type)`.
- `ContratDao::countActifs()`.
- `BulletinPaieDao::countAll()`.

### Controleur a modifier

- Charger les compteurs cote RH.
- Ne rien charger cote personnel.
- Stocker les compteurs dans un tableau `$statsRh`.

### Vues a ajouter ou modifier

- Creer `vue/intervenants/rhTableauBord.php`.
- Inclure dans `espaceRh.php`.
- Pas de vue personnelle.

### Tests a prevoir

- Tester avec RH.
- Verifier les compteurs.
- Comparer avec les tables en base.
- Verifier qu'un salarie ne voit pas le tableau de bord.

### Priorites si je manque de temps

- Priorite 1 : compter salaries et benevoles.
- Priorite 2 : compter contrats actifs.
- Priorite 3 : compter bulletins.

## 3. Tutoriel technique

### Etape 1 - Base de donnees

Aucune nouvelle table.

Requetes utiles :

```sql
SELECT COUNT(*) FROM intervenant;
SELECT COUNT(*) FROM intervenant WHERE type_intervenant = 'salarie';
SELECT COUNT(*) FROM intervenant WHERE type_intervenant = 'benevole';
SELECT COUNT(*) FROM contrat WHERE date_fin IS NULL OR date_fin >= CURDATE();
SELECT COUNT(*) FROM bulletin_paie;
```

### Etape 2 - DTO

Pas de DTO obligatoire.

Les statistiques peuvent etre stockees dans un tableau PHP :

```php
$statsRh = [
    'intervenants' => 0,
    'salaries' => 0,
    'benevoles' => 0,
    'contratsActifs' => 0,
    'bulletins' => 0,
];
```

### Etape 3 - DAO

Modifier les DAO existants.

Dans `IntervenantDao` :

```php
public function countAll(): int
{
    return (int) $this->pdo->query('SELECT COUNT(*) FROM intervenant')->fetchColumn();
}

public function countByType(string $type): int
{
    $requete = $this->pdo->prepare('SELECT COUNT(*) FROM intervenant WHERE type_intervenant = :type');
    $requete->execute(['type' => $type]);
    return (int) $requete->fetchColumn();
}
```

Dans `ContratDao` :

```php
public function countActifs(): int
{
    return (int) $this->pdo
        ->query('SELECT COUNT(*) FROM contrat WHERE date_fin IS NULL OR date_fin >= CURDATE()')
        ->fetchColumn();
}
```

Dans `BulletinPaieDao` :

```php
public function countAll(): int
{
    return (int) $this->pdo->query('SELECT COUNT(*) FROM bulletin_paie')->fetchColumn();
}
```

### Etape 4 - `controleurIntervenants.php`

Dans la partie RH :

```php
$statsRh = [
    'intervenants' => $intervenantDao->countAll(),
    'salaries' => $intervenantDao->countByType('salarie'),
    'benevoles' => $intervenantDao->countByType('benevole'),
    'contratsActifs' => $contratDao->countActifs(),
    'bulletins' => $bulletinDao->countAll(),
];
```

### Etape 5 - Vue RH

Creer :

```text
vue/intervenants/rhTableauBord.php
```

Afficher des compteurs :

```php
<section class="sectionBloc">
    <h2>Tableau de bord RH</h2>
    <table class="tableSimple">
        <tr><th>Intervenants</th><td><?php echo h((string) $statsRh['intervenants']); ?></td></tr>
        <tr><th>Salaries</th><td><?php echo h((string) $statsRh['salaries']); ?></td></tr>
        <tr><th>Benevoles</th><td><?php echo h((string) $statsRh['benevoles']); ?></td></tr>
        <tr><th>Contrats actifs</th><td><?php echo h((string) $statsRh['contratsActifs']); ?></td></tr>
        <tr><th>Bulletins</th><td><?php echo h((string) $statsRh['bulletins']); ?></td></tr>
    </table>
</section>
```

### Etape 6 - Vue personnelle si necessaire

Pas necessaire.

Regle :

```text
Le tableau de bord est reserve au responsable RH.
```

### Etape 7 - Tests

- Connexion RH.
- Verifier les compteurs.
- Ajouter un intervenant.
- Verifier que le compteur augmente.
- Connexion salarie : pas de tableau de bord.

## 4. Tests finaux

1. Connexion RH.
2. Voir le tableau de bord.
3. Comparer les compteurs avec les listes.
4. Ajouter un intervenant.
5. Verifier que le compteur change.

## 5. Phrase orale

"Je n'ai pas ajoute de table. J'ai utilise des requetes `COUNT` sur les tables existantes pour afficher une synthese reservee au responsable RH."
