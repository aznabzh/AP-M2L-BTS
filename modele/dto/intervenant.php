<?php
class Intervenant
{
    public function __construct(
        public ?int $id,
        public string $nom,
        public string $prenom,
        public string $email,
        public string $telephone,
        public string $adresse,
        public string $typeIntervenant,
        public string $roleConnexion,
        public string $login,
        public string $motDePasse,
        public ?int $fonctionId,
        public ?int $structureId,
        public ?string $dateArrivee,
        public bool $actif = true
    ) {
    }

    public function getNomComplet(): string
    {
        return trim($this->prenom . ' ' . $this->nom);
    }
}
