<?php
class StructureRattachement
{
    public function __construct(
        public ?int $id,
        public string $typeStructure,
        public string $nom,
        public string $ville = '',
        public bool $actif = true
    ) {
    }

    public function getLibelleComplet(): string
    {
        $libelle = strtoupper($this->typeStructure) . ' - ' . $this->nom;
        if ($this->ville !== '') {
            $libelle .= ' (' . $this->ville . ')';
        }

        return $libelle;
    }
}
