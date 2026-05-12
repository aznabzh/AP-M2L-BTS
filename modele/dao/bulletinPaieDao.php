<?php
class BulletinPaieDao
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = DBConnex::getInstance();
    }

    public function findAll(): array
    {
        $requete = $this->pdo->query('SELECT * FROM bulletin_paie ORDER BY annee DESC, mois DESC');
        $bulletins = [];

        foreach ($requete->fetchAll() as $ligne) {
            $bulletins[] = $this->map($ligne);
        }

        return $bulletins;
    }

    public function findById(int $id): ?BulletinPaie
    {
        $requete = $this->pdo->prepare('SELECT * FROM bulletin_paie WHERE id = :id');
        $requete->execute(['id' => $id]);
        $ligne = $requete->fetch();

        return $ligne ? $this->map($ligne) : null;
    }

    public function findByContrat(int $contratId): array
    {
        $requete = $this->pdo->prepare(
            'SELECT * FROM bulletin_paie WHERE contrat_id = :contrat_id ORDER BY annee DESC, mois DESC'
        );
        $requete->execute(['contrat_id' => $contratId]);
        $bulletins = [];

        foreach ($requete->fetchAll() as $ligne) {
            $bulletins[] = $this->map($ligne);
        }

        return $bulletins;
    }

    public function findByIntervenant(int $intervenantId): array
    {
        $requete = $this->pdo->prepare(
            'SELECT bp.*
             FROM bulletin_paie bp
             INNER JOIN contrat c ON c.id = bp.contrat_id
             WHERE c.intervenant_id = :intervenant_id
             ORDER BY bp.annee DESC, bp.mois DESC'
        );
        $requete->execute(['intervenant_id' => $intervenantId]);
        $bulletins = [];

        foreach ($requete->fetchAll() as $ligne) {
            $bulletins[] = $this->map($ligne);
        }

        return $bulletins;
    }

    public function existePourPeriode(int $contratId, int $mois, int $annee): bool
    {
        $requete = $this->pdo->prepare(
            'SELECT COUNT(*) FROM bulletin_paie
             WHERE contrat_id = :contrat_id AND mois = :mois AND annee = :annee'
        );
        $requete->execute([
            'contrat_id' => $contratId,
            'mois' => $mois,
            'annee' => $annee,
        ]);

        return (int) $requete->fetchColumn() > 0;
    }

    public function save(BulletinPaie $bulletin): void
    {
        $requete = $this->pdo->prepare(
            'INSERT INTO bulletin_paie (
                contrat_id, mois, annee, nom_original, chemin_stockage, date_upload
            ) VALUES (
                :contrat_id, :mois, :annee, :nom_original, :chemin_stockage, :date_upload
            )'
        );

        $requete->execute([
            'contrat_id' => $bulletin->contratId,
            'mois' => $bulletin->mois,
            'annee' => $bulletin->annee,
            'nom_original' => $bulletin->nomOriginal,
            'chemin_stockage' => $bulletin->cheminStockage,
            'date_upload' => $bulletin->dateUpload,
        ]);
    }

    public function delete(int $id): void
    {
        $requete = $this->pdo->prepare('DELETE FROM bulletin_paie WHERE id = :id');
        $requete->execute(['id' => $id]);
    }

    private function map(array $ligne): BulletinPaie
    {
        return new BulletinPaie(
            (int) $ligne['id'],
            (int) $ligne['contrat_id'],
            (int) $ligne['mois'],
            (int) $ligne['annee'],
            (string) $ligne['nom_original'],
            (string) $ligne['chemin_stockage'],
            (string) $ligne['date_upload']
        );
    }
}
