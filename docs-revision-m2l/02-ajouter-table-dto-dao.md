# Ajouter table, DTO et DAO

## Resume

Une nouvelle fonctionnalite RH simple suit ce modele :
une table liee a `intervenant`, un DTO et un DAO.

## Table SQL liee a `intervenant`

Exemple :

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

Regle :

- `id` identifie la ligne ;
- `intervenant_id` relie la donnee a un intervenant ;
- les autres colonnes decrivent la fonctionnalite.

## DTO simple

Fichier :

```text
modele/dto/recompense.php
```

Code type :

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

## DAO simple

Fichier :

```text
modele/dao/recompenseDao.php
```

Code type :

```php
<?php
class RecompenseDao
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = DBConnex::getInstance();
    }

    public function findAll(): array
    {
        $requete = $this->pdo->query('SELECT * FROM recompense ORDER BY date_attribution DESC');
        $recompenses = [];

        foreach ($requete->fetchAll() as $ligne) {
            $recompenses[] = $this->map($ligne);
        }

        return $recompenses;
    }

    public function findByIntervenant(int $intervenantId): array
    {
        $requete = $this->pdo->prepare(
            'SELECT * FROM recompense WHERE intervenant_id = :intervenant_id ORDER BY date_attribution DESC'
        );
        $requete->execute(['intervenant_id' => $intervenantId]);

        $recompenses = [];
        foreach ($requete->fetchAll() as $ligne) {
            $recompenses[] = $this->map($ligne);
        }

        return $recompenses;
    }

    public function findById(int $id): ?Recompense
    {
        $requete = $this->pdo->prepare('SELECT * FROM recompense WHERE id = :id');
        $requete->execute(['id' => $id]);
        $ligne = $requete->fetch();

        return $ligne ? $this->map($ligne) : null;
    }

    public function save(Recompense $recompense): void
    {
        if ($recompense->id === null) {
            $requete = $this->pdo->prepare(
                'INSERT INTO recompense (intervenant_id, libelle, description, date_attribution)
                 VALUES (:intervenant_id, :libelle, :description, :date_attribution)'
            );
        } else {
            $requete = $this->pdo->prepare(
                'UPDATE recompense
                 SET intervenant_id = :intervenant_id,
                     libelle = :libelle,
                     description = :description,
                     date_attribution = :date_attribution
                 WHERE id = :id'
            );
            $requete->bindValue(':id', $recompense->id, PDO::PARAM_INT);
        }

        $requete->bindValue(':intervenant_id', $recompense->intervenantId, PDO::PARAM_INT);
        $requete->bindValue(':libelle', $recompense->libelle);
        $requete->bindValue(':description', $recompense->description);
        $requete->bindValue(':date_attribution', $recompense->dateAttribution);
        $requete->execute();
    }

    public function delete(int $id): void
    {
        $requete = $this->pdo->prepare('DELETE FROM recompense WHERE id = :id');
        $requete->execute(['id' => $id]);
    }

    private function map(array $ligne): Recompense
    {
        return new Recompense(
            (int) $ligne['id'],
            (int) $ligne['intervenant_id'],
            (string) $ligne['libelle'],
            (string) ($ligne['description'] ?? ''),
            (string) $ligne['date_attribution']
        );
    }
}
```

## Phrase orale

"Le DTO represente les donnees en PHP. Le DAO contient les requetes SQL. Le controleur utilise le DAO sans ecrire directement de SQL dans la vue."
