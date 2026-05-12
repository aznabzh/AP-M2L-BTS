<?php
class ContratDao
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = DBConnex::getInstance();
    }

    public function findAll(): array
    {
        $requete = $this->pdo->query('SELECT * FROM contrat ORDER BY date_debut DESC');
        $contrats = [];

        foreach ($requete->fetchAll() as $ligne) {
            $contrats[] = $this->map($ligne);
        }

        return $contrats;
    }

    public function findById(int $id): ?Contrat
    {
        $requete = $this->pdo->prepare('SELECT * FROM contrat WHERE id = :id');
        $requete->execute(['id' => $id]);
        $ligne = $requete->fetch();

        return $ligne ? $this->map($ligne) : null;
    }

    public function findByIntervenant(int $intervenantId): array
    {
        $requete = $this->pdo->prepare(
            'SELECT * FROM contrat WHERE intervenant_id = :intervenant_id ORDER BY date_debut DESC'
        );
        $requete->execute(['intervenant_id' => $intervenantId]);
        $contrats = [];

        foreach ($requete->fetchAll() as $ligne) {
            $contrats[] = $this->map($ligne);
        }

        return $contrats;
    }

    public function save(Contrat $contrat): void
    {
        if ($contrat->id === null) {
            $requete = $this->pdo->prepare(
                'INSERT INTO contrat (
                    intervenant_id, type_contrat, date_debut, date_fin, temps_travail, salaire_brut, commentaire
                ) VALUES (
                    :intervenant_id, :type_contrat, :date_debut, :date_fin, :temps_travail, :salaire_brut, :commentaire
                )'
            );
        } else {
            $requete = $this->pdo->prepare(
                'UPDATE contrat SET
                    intervenant_id = :intervenant_id,
                    type_contrat = :type_contrat,
                    date_debut = :date_debut,
                    date_fin = :date_fin,
                    temps_travail = :temps_travail,
                    salaire_brut = :salaire_brut,
                    commentaire = :commentaire
                WHERE id = :id'
            );
            $requete->bindValue(':id', $contrat->id, PDO::PARAM_INT);
        }

        $requete->bindValue(':intervenant_id', $contrat->intervenantId, PDO::PARAM_INT);
        $requete->bindValue(':type_contrat', $contrat->typeContrat);
        $requete->bindValue(':date_debut', $contrat->dateDebut);
        $requete->bindValue(':date_fin', $contrat->dateFin);
        $requete->bindValue(':temps_travail', $contrat->tempsTravail);
        $requete->bindValue(':salaire_brut', $contrat->salaireBrut);
        $requete->bindValue(':commentaire', $contrat->commentaire);
        $requete->execute();
    }

    public function delete(int $id): void
    {
        $requete = $this->pdo->prepare('DELETE FROM contrat WHERE id = :id');
        $requete->execute(['id' => $id]);
    }

    private function map(array $ligne): Contrat
    {
        return new Contrat(
            (int) $ligne['id'],
            (int) $ligne['intervenant_id'],
            (string) $ligne['type_contrat'],
            (string) $ligne['date_debut'],
            $ligne['date_fin'] ? (string) $ligne['date_fin'] : null,
            (string) ($ligne['temps_travail'] ?? ''),
            (float) $ligne['salaire_brut'],
            (string) ($ligne['commentaire'] ?? '')
        );
    }
}
