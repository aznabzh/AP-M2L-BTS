<?php
class FonctionDao
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = DBConnex::getInstance();
    }

    public function findAll(): array
    {
        $requete = $this->pdo->query('SELECT * FROM fonction ORDER BY libelle');
        $fonctions = [];

        foreach ($requete->fetchAll() as $ligne) {
            $fonctions[] = $this->map($ligne);
        }

        return $fonctions;
    }

    public function findById(int $id): ?Fonction
    {
        $requete = $this->pdo->prepare('SELECT * FROM fonction WHERE id = :id');
        $requete->execute(['id' => $id]);
        $ligne = $requete->fetch();

        return $ligne ? $this->map($ligne) : null;
    }

    public function save(Fonction $fonction): void
    {
        if ($fonction->id === null) {
            $requete = $this->pdo->prepare(
                'INSERT INTO fonction (libelle, description) VALUES (:libelle, :description)'
            );
        } else {
            $requete = $this->pdo->prepare(
                'UPDATE fonction SET libelle = :libelle, description = :description WHERE id = :id'
            );
            $requete->bindValue(':id', $fonction->id, PDO::PARAM_INT);
        }

        $requete->bindValue(':libelle', $fonction->libelle);
        $requete->bindValue(':description', $fonction->description);
        $requete->execute();
    }

    public function delete(int $id): void
    {
        $requete = $this->pdo->prepare('DELETE FROM fonction WHERE id = :id');
        $requete->execute(['id' => $id]);
    }

    public function estUtilisee(int $id): bool
    {
        $requete = $this->pdo->prepare('SELECT COUNT(*) FROM intervenant WHERE fonction_id = :id');
        $requete->execute(['id' => $id]);

        return (int) $requete->fetchColumn() > 0;
    }

    private function map(array $ligne): Fonction
    {
        return new Fonction(
            (int) $ligne['id'],
            (string) $ligne['libelle'],
            (string) ($ligne['description'] ?? '')
        );
    }
}
