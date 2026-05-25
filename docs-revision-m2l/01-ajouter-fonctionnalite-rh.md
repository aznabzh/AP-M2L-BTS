# Ajouter une fonctionnalite RH

## Resume

Pour ajouter une fonctionnalite RH, je suis toujours le meme chemin :
table SQL, DTO, DAO, controleur, vue RH, affichage personnel, tests.

Exemple utilise : les recompenses des intervenants.

## 1. Ajouter la table SQL

Exemple simple :

```sql
CREATE TABLE recompense (
    id INT AUTO_INCREMENT PRIMARY KEY,
    intervenant_id INT NOT NULL,
    libelle VARCHAR(100) NOT NULL,
    description VARCHAR(255) DEFAULT '',
    date_attribution DATE NOT NULL,
    CONSTRAINT fk_recompense_intervenant
        FOREIGN KEY (intervenant_id) REFERENCES intervenant(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

## 2. Creer le DTO

Fichier :

```text
modele/dto/recompense.php
```

Le DTO represente une ligne de la table.

## 3. Creer le DAO

Fichier :

```text
modele/dao/recompenseDao.php
```

Methodes minimales :

```text
findAll()
findByIntervenant($intervenantId)
findById($id)
save($objet)
delete($id)
```

## 4. Ajouter le DAO dans `controleurIntervenants.php`

```php
$recompenseDao = new RecompenseDao();
```

## 5. Ajouter les actions POST

Dans le traitement RH :

```php
case 'saveRecompense':
    enregistrerRecompense($recompenseDao);
    return;

case 'deleteRecompense':
    supprimerRecompense($recompenseDao);
    return;
```

## 6. Charger les donnees RH

Dans la partie RH :

```php
$recompenses = $recompenseDao->findAll();
```

## 7. Charger les donnees personnelles si necessaire

Dans la partie non RH :

```php
$recompensesPersonnelles = $recompenseDao->findByIntervenant((int) Auth::idIntervenant());
```

## 8. Creer la vue RH

Fichier :

```text
vue/intervenants/rhRecompenses.php
```

Elle contient :

- un tableau ;
- un formulaire ;
- un bouton supprimer.

## 9. Ajouter l'affichage personnel si necessaire

Dans :

```text
vue/intervenants/espacePersonnel.php
```

Ajouter une section `Mes recompenses`.

## 10. Tester

Tester :

- RH ajoute une recompense ;
- RH modifie une recompense ;
- RH supprime une recompense ;
- salarie voit ses recompenses ;
- benevole voit ses recompenses si on lui en attribue ;
- un intervenant ne voit pas les recompenses des autres.

## Phrase orale

"J'ai ajoute une table liee a l'intervenant, puis un DAO pour acceder aux donnees. Le RH gere les recompenses depuis l'espace RH et chaque intervenant consulte uniquement ses propres recompenses."
