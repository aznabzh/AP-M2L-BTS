# Sujet - Demandes de modification d'informations personnelles

## 1. Resume du besoin

Un intervenant veut demander une correction de ses informations personnelles.
Il ne modifie pas directement la table `intervenant`.
Il cree une demande avec le champ concerne, la nouvelle valeur et un statut.
Le responsable RH consulte les demandes et les accepte ou refuse.

## 2. Planification epreuve

### Comprehension du besoin

- Le besoin consiste a signaler une modification sans changer directement les donnees.
- L'utilisateur principal cote demande est l'intervenant.
- L'utilisateur principal cote traitement est le responsable RH.
- Les donnees concernees sont champ, nouvelle valeur, statut.
- Les droits a gerer sont : intervenant voit ses demandes, RH voit toutes les demandes.

### Base de donnees / MEA

- Ajouter `demande_modification`.
- Relier a `intervenant`.
- Ajouter `champ`, `ancienne_valeur`, `nouvelle_valeur`, `statut`, `date_demande`.
- Statuts : `en_attente`, `acceptee`, `refusee`.
- Option simple : ne pas appliquer automatiquement la modification.

### DTO / DAO a creer

- Creer `DemandeModification`.
- Creer `DemandeModificationDao`.
- Ajouter `findAll()`.
- Ajouter `findByIntervenant($intervenantId)`.
- Ajouter `save()`.
- Ajouter `changerStatut($id, $statut)`.

### Controleur a modifier

- Ajouter le DAO.
- Ajouter `saveDemandeModification`.
- Ajouter `accepterDemandeModification`.
- Ajouter `refuserDemandeModification`.
- Charger les demandes RH et personnelles.

### Vues a ajouter ou modifier

- Creer `vue/intervenants/rhDemandesModification.php`.
- Ajouter `Mes demandes de modification` dans `espacePersonnel.php`.

### Tests a prevoir

- Intervenant cree une demande.
- RH consulte la demande.
- RH accepte ou refuse.
- Intervenant voit le statut.
- Autre intervenant ne voit pas la demande.

### Priorites si je manque de temps

- Priorite 1 : creer et consulter les demandes.
- Priorite 2 : accepter/refuser.
- Priorite 3 : appliquer automatiquement la modification.

## 3. Tutoriel technique

### Etape 1 - Base de donnees

```sql
CREATE TABLE demande_modification (
    id INT AUTO_INCREMENT PRIMARY KEY,
    intervenant_id INT NOT NULL,
    champ VARCHAR(80) NOT NULL,
    ancienne_valeur VARCHAR(255) DEFAULT '',
    nouvelle_valeur VARCHAR(255) NOT NULL,
    statut ENUM('en_attente', 'acceptee', 'refusee') NOT NULL DEFAULT 'en_attente',
    date_demande DATETIME NOT NULL,
    CONSTRAINT fk_demande_modification_intervenant
        FOREIGN KEY (intervenant_id) REFERENCES intervenant(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

### Etape 2 - DTO

```text
modele/dto/demandeModification.php
```

```php
<?php
class DemandeModification
{
    public function __construct(
        public ?int $id,
        public int $intervenantId,
        public string $champ,
        public string $ancienneValeur,
        public string $nouvelleValeur,
        public string $statut,
        public string $dateDemande
    ) {
    }
}
```

### Etape 3 - DAO

```text
modele/dao/demandeModificationDao.php
```

Methodes :

```text
findAll()
findByIntervenant($intervenantId)
findById($id)
save($objet)
delete($id)
changerStatut($id, $statut)
```

Requetes :

```sql
SELECT * FROM demande_modification ORDER BY date_demande DESC;
SELECT * FROM demande_modification WHERE intervenant_id = :intervenant_id ORDER BY date_demande DESC;
UPDATE demande_modification SET statut = :statut WHERE id = :id;
```

### Etape 4 - `controleurIntervenants.php`

Ajouter :

```php
$demandeModificationDao = new DemandeModificationDao();
```

Actions :

```php
case 'saveDemandeModification':
    enregistrerDemandeModification($demandeModificationDao);
    return;

case 'accepterDemandeModification':
    changerStatutDemandeModification($demandeModificationDao, 'acceptee');
    return;

case 'refuserDemandeModification':
    changerStatutDemandeModification($demandeModificationDao, 'refusee');
    return;
```

Chargements :

```php
$demandesModification = $demandeModificationDao->findAll();
$demandesModificationPersonnelles = $demandeModificationDao->findByIntervenant((int) Auth::idIntervenant());
```

### Etape 5 - Vue RH

```text
vue/intervenants/rhDemandesModification.php
```

La vue contient :

- liste des demandes ;
- nom de l'intervenant ;
- champ concerne ;
- ancienne et nouvelle valeur ;
- boutons accepter/refuser.

### Etape 6 - Vue personnelle si necessaire

Dans `espacePersonnel.php`, ajouter :

```text
Mes demandes de modification
```

Avec un formulaire :

- champ concerne ;
- nouvelle valeur.

Regle :

```text
Un intervenant ne voit que ses propres donnees.
```

### Etape 7 - Tests

- Salarie cree une demande.
- RH la voit.
- RH accepte/refuse.
- Salarie voit le statut.

## 4. Tests finaux

1. Connexion salarie.
2. Creer une demande de modification.
3. Connexion RH.
4. Accepter ou refuser.
5. Connexion salarie.
6. Verifier le statut.

## 5. Phrase orale

"L'intervenant ne modifie pas directement ses donnees. Il cree une demande, puis le responsable RH garde le controle en acceptant ou refusant."
