<?php
class StructureRattachementDao
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = DBConnex::getInstance();
    }

    public function findAll(): array
    {
        $requete = $this->pdo->query(
            'SELECT * FROM structure_rattachement WHERE actif = 1 ORDER BY type_structure, nom'
        );
        $structures = [];

        foreach ($requete->fetchAll() as $ligne) {
            $structures[] = $this->map($ligne);
        }

        return $structures;
    }

    public function findById(int $id): ?StructureRattachement
    {
        $requete = $this->pdo->prepare('SELECT * FROM structure_rattachement WHERE id = :id');
        $requete->execute(['id' => $id]);
        $ligne = $requete->fetch();

        return $ligne ? $this->map($ligne) : null;
    }

    private function map(array $ligne): StructureRattachement
    {
        return new StructureRattachement(
            (int) $ligne['id'],
            (string) $ligne['type_structure'],
            (string) $ligne['nom'],
            (string) ($ligne['ville'] ?? ''),
            (bool) $ligne['actif']
        );
    }
}
