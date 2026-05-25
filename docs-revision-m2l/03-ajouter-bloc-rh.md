# Ajouter un bloc RH

## Resume

Un bloc RH contient un tableau, un formulaire et des boutons d'action.
Il se place dans `vue/intervenants/` puis il est inclus dans `espaceRh.php`.

## Fichier a creer

Exemple :

```text
vue/intervenants/rhRecompenses.php
```

## Structure du bloc

```php
<a class="anchor" id="recompenses"></a>
<section class="sectionBloc">
    <h2>Recompenses</h2>

    <div class="grilleRh">
        <div>
            <!-- tableau -->
        </div>
        <div>
            <!-- formulaire -->
        </div>
    </div>
</section>
```

Garder les classes CSS existantes :

- `sectionBloc`
- `grilleRh`
- `tableSimple`
- `formBloc`
- `actionsCellule`

## Tableau type

```php
<table class="tableSimple">
    <thead>
        <tr>
            <th>Intervenant</th>
            <th>Libelle</th>
            <th>Date</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($recompenses as $recompense) { ?>
        <tr>
            <td><?php echo h($intervenantsParId[$recompense->intervenantId]->getNomComplet() ?? '-'); ?></td>
            <td><?php echo h($recompense->libelle); ?></td>
            <td><?php echo h(formatDateFr($recompense->dateAttribution)); ?></td>
            <td class="actionsCellule">
                <form method="post" action="index.php?m2lMP=intervenants">
                    <input type="hidden" name="action" value="deleteRecompense">
                    <input type="hidden" name="id" value="<?php echo h((string) $recompense->id); ?>">
                    <button type="submit" onclick="return confirm('Confirmer la suppression ?')">Supprimer</button>
                </form>
            </td>
        </tr>
    <?php } ?>
    </tbody>
</table>
```

## Formulaire type

```php
<form method="post" action="index.php?m2lMP=intervenants" class="formBloc">
    <h3>Ajouter une recompense</h3>
    <input type="hidden" name="action" value="saveRecompense">
    <input type="hidden" name="id" value="">

    <label>Intervenant
        <select name="intervenant_id" required>
            <option value="">Choisir</option>
            <?php foreach ($intervenants as $intervenant) { ?>
                <option value="<?php echo h((string) $intervenant->id); ?>">
                    <?php echo h($intervenant->getNomComplet()); ?>
                </option>
            <?php } ?>
        </select>
    </label>

    <label>Libelle
        <input type="text" name="libelle" required>
    </label>

    <label>Description
        <textarea name="description" rows="4"></textarea>
    </label>

    <label>Date d'attribution
        <input type="date" name="date_attribution" required>
    </label>

    <button type="submit">Enregistrer</button>
</form>
```

## Inclure le bloc

Dans :

```text
vue/intervenants/espaceRh.php
```

Ajouter dans le menu :

```html
<a href="#recompenses">Recompenses</a>
```

Puis inclure :

```php
<?php include 'vue/intervenants/rhRecompenses.php'; ?>
```

## Phrase orale

"J'ai ajoute un nouveau bloc RH separe pour garder la page lisible. Il contient la liste, le formulaire et les actions de suppression."
