<?php
class Contrat
{
    public function __construct(
        public ?int $id,
        public int $intervenantId,
        public string $typeContrat,
        public string $dateDebut,
        public ?string $dateFin,
        public string $tempsTravail,
        public float $salaireBrut,
        public string $commentaire = ''
    ) {
    }
}
