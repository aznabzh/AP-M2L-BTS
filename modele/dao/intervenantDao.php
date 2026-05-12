<?php
class IntervenantDao
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = DBConnex::getInstance();
    }

    public function findAll(): array
    {
        $requete = $this->pdo->query('SELECT * FROM intervenant ORDER BY nom, prenom');
        $intervenants = [];

        foreach ($requete->fetchAll() as $ligne) {
            $intervenants[] = $this->map($ligne);
        }

        return $intervenants;
    }

    public function findEmployes(): array
    {
        $requete = $this->pdo->query(
            "SELECT * FROM intervenant WHERE type_intervenant = 'salarie' ORDER BY nom, prenom"
        );
        $intervenants = [];

        foreach ($requete->fetchAll() as $ligne) {
            $intervenants[] = $this->map($ligne);
        }

        return $intervenants;
    }

    public function findById(int $id): ?Intervenant
    {
        $requete = $this->pdo->prepare('SELECT * FROM intervenant WHERE id = :id');
        $requete->execute(['id' => $id]);
        $ligne = $requete->fetch();

        return $ligne ? $this->map($ligne) : null;
    }

    public function findByLogin(string $login): ?Intervenant
    {
        $requete = $this->pdo->prepare('SELECT * FROM intervenant WHERE login = :login');
        $requete->execute(['login' => $login]);
        $ligne = $requete->fetch();

        return $ligne ? $this->map($ligne) : null;
    }

    public function loginExiste(string $login, ?int $idIgnore = null): bool
    {
        if ($idIgnore === null) {
            $requete = $this->pdo->prepare('SELECT COUNT(*) FROM intervenant WHERE login = :login');
            $requete->execute(['login' => $login]);
        } else {
            $requete = $this->pdo->prepare(
                'SELECT COUNT(*) FROM intervenant WHERE login = :login AND id <> :id'
            );
            $requete->execute([
                'login' => $login,
                'id' => $idIgnore,
            ]);
        }

        return (int) $requete->fetchColumn() > 0;
    }

    public function save(Intervenant $intervenant): void
    {
        if ($intervenant->id === null) {
            $requete = $this->pdo->prepare(
                'INSERT INTO intervenant (
                    nom, prenom, email, telephone, adresse, type_intervenant,
                    role_connexion, login, mot_de_passe, fonction_id, structure_id, date_arrivee, actif
                ) VALUES (
                    :nom, :prenom, :email, :telephone, :adresse, :type_intervenant,
                    :role_connexion, :login, :mot_de_passe, :fonction_id, :structure_id, :date_arrivee, :actif
                )'
            );
        } else {
            $requete = $this->pdo->prepare(
                'UPDATE intervenant SET
                    nom = :nom,
                    prenom = :prenom,
                    email = :email,
                    telephone = :telephone,
                    adresse = :adresse,
                    type_intervenant = :type_intervenant,
                    role_connexion = :role_connexion,
                    login = :login,
                    mot_de_passe = :mot_de_passe,
                    fonction_id = :fonction_id,
                    structure_id = :structure_id,
                    date_arrivee = :date_arrivee,
                    actif = :actif
                WHERE id = :id'
            );
            $requete->bindValue(':id', $intervenant->id, PDO::PARAM_INT);
        }

        $requete->bindValue(':nom', $intervenant->nom);
        $requete->bindValue(':prenom', $intervenant->prenom);
        $requete->bindValue(':email', $intervenant->email);
        $requete->bindValue(':telephone', $intervenant->telephone);
        $requete->bindValue(':adresse', $intervenant->adresse);
        $requete->bindValue(':type_intervenant', $intervenant->typeIntervenant);
        $requete->bindValue(':role_connexion', $intervenant->roleConnexion);
        $requete->bindValue(':login', $intervenant->login);
        $requete->bindValue(':mot_de_passe', $intervenant->motDePasse);
        $requete->bindValue(':fonction_id', $intervenant->fonctionId, PDO::PARAM_INT);
        $requete->bindValue(':structure_id', $intervenant->structureId, PDO::PARAM_INT);
        $requete->bindValue(':date_arrivee', $intervenant->dateArrivee);
        $requete->bindValue(':actif', $intervenant->actif ? 1 : 0, PDO::PARAM_INT);
        $requete->execute();
    }

    public function delete(int $id): void
    {
        $requete = $this->pdo->prepare('DELETE FROM intervenant WHERE id = :id');
        $requete->execute(['id' => $id]);
    }

    private function map(array $ligne): Intervenant
    {
        return new Intervenant(
            (int) $ligne['id'],
            (string) $ligne['nom'],
            (string) $ligne['prenom'],
            (string) $ligne['email'],
            (string) ($ligne['telephone'] ?? ''),
            (string) ($ligne['adresse'] ?? ''),
            (string) $ligne['type_intervenant'],
            (string) $ligne['role_connexion'],
            (string) $ligne['login'],
            (string) $ligne['mot_de_passe'],
            isset($ligne['fonction_id']) ? (int) $ligne['fonction_id'] : null,
            isset($ligne['structure_id']) ? (int) $ligne['structure_id'] : null,
            $ligne['date_arrivee'] ? (string) $ligne['date_arrivee'] : null,
            (bool) $ligne['actif']
        );
    }
}
