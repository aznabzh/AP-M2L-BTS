<?php
require_once dirname(__DIR__) . '/lib/autoLoader.php';

function assertTrue(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }

    echo '[OK] ' . $message . PHP_EOL;
}

$rh = [
    'id' => 1,
    'roleConnexion' => 'responsable_rh',
];

$salarie = [
    'id' => 2,
    'roleConnexion' => 'salarie',
];

$benevole = [
    'id' => 3,
    'roleConnexion' => 'benevole',
];

$intervenantSalarie = new Intervenant(
    2,
    'Dupont',
    'Alex',
    'alex@example.test',
    '',
    '',
    'salarie',
    'salarie',
    'alex',
    'hash',
    1,
    1,
    '2025-01-01',
    true
);

$intervenantBenevole = new Intervenant(
    3,
    'Martin',
    'Julie',
    'julie@example.test',
    '',
    '',
    'benevole',
    'benevole',
    'julie',
    'hash',
    1,
    1,
    '2025-01-01',
    true
);

assertTrue(Autorisation::peutGererRh($rh), 'Le responsable RH accede au module RH');
assertTrue(!Autorisation::peutGererRh($salarie), 'Un salarie ne gere pas le module RH');
assertTrue(Autorisation::peutConsulterIntervenant($rh, 3), 'Le RH consulte tous les dossiers');
assertTrue(Autorisation::peutConsulterIntervenant($salarie, 2), 'Un salarie consulte son dossier');
assertTrue(!Autorisation::peutConsulterIntervenant($salarie, 3), 'Un salarie ne consulte pas un autre dossier');
assertTrue(Autorisation::peutConsulterContrats($salarie, $intervenantSalarie), 'Un salarie consulte ses contrats');
assertTrue(!Autorisation::peutConsulterContrats($benevole, $intervenantBenevole), 'Un benevole ne consulte pas de contrats');

$nomFichier = BulletinFichier::construireNomStockage(5, 4, 2026, 'Bulletin Avril.pdf');
assertTrue(str_contains($nomFichier, 'contrat_5_2026_04_'), 'Le nom de stockage contient le contrat et la periode');
assertTrue(str_ends_with($nomFichier, '.pdf'), 'Le nom de stockage conserve l extension PDF');

echo 'Tests Part B termines avec succes.' . PHP_EOL;
