<?php
class BulletinPaie
{
    public function __construct(
        public ?int $id,
        public int $contratId,
        public int $mois,
        public int $annee,
        public string $nomOriginal,
        public string $cheminStockage,
        public string $dateUpload
    ) {
    }

    public function getPeriode(): string
    {
        return sprintf('%02d/%04d', $this->mois, $this->annee);
    }
}
