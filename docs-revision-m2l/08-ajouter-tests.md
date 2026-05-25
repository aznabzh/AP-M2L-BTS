# Ajouter des tests dans `tests/test_part_b.php`

## Resume

Le fichier `tests/test_part_b.php` sert a verifier rapidement les regles importantes de la partie RH sans passer par le navigateur.

Il teste surtout :

- les roles ;
- les autorisations ;
- les objets DTO simples ;
- les petites fonctions faciles a verifier.

Il ne remplace pas les tests manuels dans le navigateur.

## Lancer les tests

Depuis la racine du projet :

```powershell
php tests\test_part_b.php
```

Resultat attendu :

```text
[OK] ...
Tests Part B termines avec succes.
```

## Structure actuelle du fichier

Le fichier contient une fonction simple :

```php
function assertTrue(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }

    echo '[OK] ' . $message . PHP_EOL;
}
```

Elle fonctionne comme ceci :

- si la condition est vraie, le test affiche `[OK]` ;
- si la condition est fausse, le test s'arrete avec une erreur.

## Ajouter un test simple

Modele :

```php
assertTrue(condition, 'Message du test');
```

Exemple :

```php
assertTrue(Auth::estRh() === false, 'Sans session, aucun utilisateur RH nest connecte');
```

Mais attention : les tests actuels ne demarrent pas de vraie session utilisateur. Il vaut mieux tester les methodes qui prennent des tableaux ou des objets en parametre.

## Tester une autorisation

Exemple avec un responsable RH :

```php
$rh = [
    'id' => 1,
    'roleConnexion' => 'responsable_rh',
];

assertTrue(Autorisation::peutGererRh($rh), 'Le responsable RH peut gerer le module RH');
```

Exemple avec un salarie :

```php
$salarie = [
    'id' => 2,
    'roleConnexion' => 'salarie',
];

assertTrue(!Autorisation::peutGererRh($salarie), 'Un salarie ne peut pas gerer le module RH');
```

## Tester une consultation personnelle

Exemple :

```php
assertTrue(
    Autorisation::peutConsulterIntervenant($salarie, 2),
    'Un salarie peut consulter son propre dossier'
);

assertTrue(
    !Autorisation::peutConsulterIntervenant($salarie, 3),
    'Un salarie ne peut pas consulter le dossier dun autre intervenant'
);
```

La logique est simple :

- si l'id utilisateur est identique a l'id du dossier, acces autorise ;
- sinon, acces refuse ;
- sauf pour le RH qui peut tout consulter.

## Tester un DTO

Un DTO peut etre teste sans base de donnees.

Exemple avec `Intervenant` :

```php
$intervenant = new Intervenant(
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

assertTrue($intervenant->getNomComplet() === 'Alex Dupont', 'Le nom complet est correctement forme');
```

## Tester une future fonctionnalite : recompenses

Si tu ajoutes un DTO `Recompense`, tu peux tester sa creation.

Exemple :

```php
$recompense = new Recompense(
    1,
    2,
    'Engagement associatif',
    'Participation active aux evenements M2L',
    '2026-05-25'
);

assertTrue($recompense->intervenantId === 2, 'La recompense est rattachee au bon intervenant');
assertTrue($recompense->libelle === 'Engagement associatif', 'Le libelle de la recompense est conserve');
```

## Tester une absence

Si tu ajoutes un DTO `Absence`, teste au minimum :

```php
$absence = new Absence(
    1,
    2,
    '2026-06-01',
    '2026-06-03',
    'conge',
    'en_attente'
);

assertTrue($absence->intervenantId === 2, 'Labsence est rattachee au bon intervenant');
assertTrue($absence->statut === 'en_attente', 'Une nouvelle absence est en attente');
```

## Tester une fonction utilitaire

Exemple avec le nom de stockage des bulletins :

```php
$nomFichier = BulletinFichier::construireNomStockage(5, 4, 2026, 'Bulletin Avril.pdf');

assertTrue(str_contains($nomFichier, 'contrat_5_2026_04_'), 'Le nom contient le contrat et la periode');
assertTrue(str_ends_with($nomFichier, '.pdf'), 'Le nom garde lextension PDF');
```

## Ce qu'il ne faut pas tester ici

Eviter dans `test_part_b.php` :

- tests qui dependent d'une vraie session navigateur ;
- tests qui uploadent vraiment un fichier ;
- tests qui modifient la base de donnees ;
- tests trop longs ;
- tests qui demandent Docker ou WAMP.

Le but est d'avoir un test rapide.

## Methode pour ajouter un test

1. Creer les donnees de test en PHP.
2. Appeler la methode a verifier.
3. Utiliser `assertTrue`.
4. Mettre un message clair.
5. Relancer `php tests\test_part_b.php`.

## Exemple complet a copier

```php
// Test recompense simple
$recompense = new Recompense(
    1,
    2,
    'Engagement associatif',
    'Participation active aux evenements M2L',
    '2026-05-25'
);

assertTrue($recompense->intervenantId === 2, 'La recompense appartient au bon intervenant');
assertTrue($recompense->dateAttribution === '2026-05-25', 'La date de recompense est conservee');
```

## Checklist avant de valider

- Le fichier se lance avec `php tests\test_part_b.php`.
- Tous les tests affichent `[OK]`.
- Le test ne depend pas du navigateur.
- Le test ne modifie pas la base.
- Le message explique ce qui est verifie.

## Phrase orale

"J'ai ajoute des tests simples en ligne de commande pour verifier mes regles principales sans ouvrir le navigateur. Ils me permettent de controler rapidement les roles, les autorisations et les objets metier."
