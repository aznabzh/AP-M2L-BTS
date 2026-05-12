<?php
class BulletinFichier
{
    private const DOSSIER_RELATIF = 'stockage/bulletins';

    public static function estPdfValide(array $fichier): bool
    {
        if (($fichier['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return false;
        }

        $extension = strtolower((string) pathinfo((string) ($fichier['name'] ?? ''), PATHINFO_EXTENSION));
        if ($extension !== 'pdf') {
            return false;
        }

        $mimeType = (new finfo(FILEINFO_MIME_TYPE))->file((string) $fichier['tmp_name']);
        return in_array($mimeType, ['application/pdf', 'application/octet-stream'], true);
    }

    public static function construireNomStockage(
        int $contratId,
        int $mois,
        int $annee,
        string $nomOriginal
    ): string {
        $nomSecurise = preg_replace('/[^a-z0-9]+/i', '_', pathinfo($nomOriginal, PATHINFO_FILENAME));
        $nomSecurise = trim((string) $nomSecurise, '_');
        $nomSecurise = $nomSecurise === '' ? 'bulletin' : strtolower($nomSecurise);

        return sprintf(
            'contrat_%d_%04d_%02d_%s_%s.pdf',
            $contratId,
            $annee,
            $mois,
            $nomSecurise,
            uniqid()
        );
    }

    public static function enregistrer(array $fichier, int $contratId, int $mois, int $annee): array
    {
        self::creerDossierSiNecessaire();

        if (!self::estPdfValide($fichier)) {
            throw new RuntimeException('Le fichier transmis doit etre un PDF valide.');
        }

        $nomFichier = self::construireNomStockage($contratId, $mois, $annee, (string) $fichier['name']);
        $cheminRelatif = self::DOSSIER_RELATIF . '/' . $nomFichier;
        $cheminAbsolu = self::cheminAbsolu($cheminRelatif);

        if (!move_uploaded_file((string) $fichier['tmp_name'], $cheminAbsolu)) {
            throw new RuntimeException('Le fichier PDF n a pas pu etre enregistre.');
        }

        return [
            'nomOriginal' => (string) $fichier['name'],
            'cheminStockage' => $cheminRelatif,
        ];
    }

    public static function supprimer(string $cheminRelatif): void
    {
        $cheminAbsolu = self::cheminAbsolu($cheminRelatif);
        if (is_file($cheminAbsolu)) {
            unlink($cheminAbsolu);
        }
    }

    public static function cheminAbsolu(string $cheminRelatif): string
    {
        return dirname(__DIR__) . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $cheminRelatif);
    }

    private static function creerDossierSiNecessaire(): void
    {
        $dossier = dirname(__DIR__) . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, self::DOSSIER_RELATIF);
        if (!is_dir($dossier)) {
            mkdir($dossier, 0777, true);
        }
    }
}
