<?php
class Fonction
{
    public function __construct(
        public ?int $id,
        public string $libelle,
        public string $description = ''
    ) {
    }
}
