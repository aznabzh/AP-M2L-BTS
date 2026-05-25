# Ajouter un affichage personnel

## Resume

Un affichage personnel sert a montrer les donnees de l'utilisateur connecte.
La regle principale est : un intervenant ne voit que ses propres donnees.

## Charger les donnees dans le controleur

Dans `controleurIntervenants.php`, partie non RH :

```php
$recompensesPersonnelles = $recompenseDao->findByIntervenant((int) Auth::idIntervenant());
```

Ne pas utiliser `findAll()` pour un utilisateur simple.

## Ajouter la section dans `espacePersonnel.php`

```php
<section class="sectionBloc">
    <h2>Mes recompenses</h2>

    <?php if ($recompensesPersonnelles === []) { ?>
        <p>Aucune recompense attribuee.</p>
    <?php } else { ?>
        <table class="tableSimple">
            <thead>
                <tr>
                    <th>Libelle</th>
                    <th>Description</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($recompensesPersonnelles as $recompense) { ?>
                <tr>
                    <td><?php echo h($recompense->libelle); ?></td>
                    <td><?php echo h($recompense->description); ?></td>
                    <td><?php echo h(formatDateFr($recompense->dateAttribution)); ?></td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    <?php } ?>
</section>
```

## Exemples d'affichages personnels

| Besoin | Variable personnelle |
|---|---|
| Recompenses | `$recompensesPersonnelles` |
| Absences | `$absencesPersonnelles` |
| Documents RH | `$documentsPersonnels` |
| Contacts urgence | `$contactsUrgencePersonnels` |
| Historique fonctions | `$historiqueFonctionsPersonnel` |

## Regle de confidentialite

Toujours filtrer avec l'id de l'utilisateur connecte :

```php
Auth::idIntervenant()
```

Ne jamais afficher toutes les donnees dans l'espace personnel.

## Tests

1. Attribuer une donnee a un salarie.
2. Se connecter avec ce salarie.
3. Verifier qu'il voit sa donnee.
4. Se connecter avec un autre salarie ou benevole.
5. Verifier qu'il ne voit pas cette donnee.

## Phrase orale

"Pour l'espace personnel, je ne charge pas toutes les donnees. Je filtre avec l'id de l'utilisateur connecte pour respecter la confidentialite."
