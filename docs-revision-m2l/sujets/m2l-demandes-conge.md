# Sujet - Gestion des demandes de conge

## 1. Resume du besoin

Un salarie doit pouvoir deposer une demande de conge.
Le responsable RH doit consulter les demandes et les accepter ou refuser.
Le salarie consulte uniquement ses propres demandes et leur statut.
La table contient les dates, le motif et le statut.

## 2. Planification epreuve

### Comprehension du besoin

- Le besoin consiste a demander puis traiter un conge.
- L'utilisateur principal cote creation est le salarie.
- L'utilisateur principal cote traitement est le responsable RH.
- Les donnees concernees sont dates, motif, statut et salarie.
- Les droits a gerer sont : salarie voit ses demandes, RH voit tout.

### Base de donnees / MEA

- Ajouter la table `demande_conge`.
- Relier a `intervenant`.
- Ajouter `date_debut`, `date_fin`, `motif`, `statut`.
- Statuts simples : `en_attente`, `acceptee`, `refusee`.
- Ajouter une cle etrangere vers `intervenant(id)`.

### DTO / DAO a creer

- Creer `DemandeConge`.
- Creer `DemandeCongeDao`.
- Ajouter `findAll()`.
- Ajouter `findByIntervenant($intervenantId)`.
- Ajouter `save($demande)`.
- Ajouter `changerStatut($id, $statut)`.

### Controleur a modifier

- Ajouter le DAO dans `controleurIntervenants.php`.
- Ajouter `saveDemandeConge`.
- Ajouter `accepterDemandeConge`.
- Ajouter `refuserDemandeConge`.
- Charger les demandes cote RH et cote personnel.

### Vues a ajouter ou modifier

- Creer `vue/intervenants/rhDemandesConge.php`.
- Ajouter une section personnelle `Mes demandes de conge`.

### Tests a prevoir

- Tester depot par salarie.
- Tester affichage cote RH.
- Tester acceptation/refus.
- Tester affichage du statut cote salarie.
- Verifier qu'un salarie ne voit pas les demandes d'un autre.

### Priorites si je manque de temps

- Priorite 1 : salarie cree une demande.
- Priorite 2 : RH voit toutes les demandes.
- Priorite 3 : RH accepte/refuse.

## 3. Tutoriel technique

### Etape 1 - Base de donnees

```sql
CREATE TABLE demande_conge (
    id INT AUTO_INCREMENT PRIMARY KEY,
    intervenant_id INT NOT NULL,
    date_debut DATE NOT NULL,
    date_fin DATE NOT NULL,
    motif VARCHAR(255) DEFAULT '',
    statut ENUM('en_attente', 'acceptee', 'refusee') NOT NULL DEFAULT 'en_attente',
    CONSTRAINT fk_demande_conge_intervenant
        FOREIGN KEY (intervenant_id) REFERENCES intervenant(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

### Etape 2 - DTO

```text
modele/dto/demandeConge.php
```

```php
<?php
class DemandeConge
{
    public function __construct(
        public ?int $id,
        public int $intervenantId,
        public string $dateDebut,
        public string $dateFin,
        public string $motif,
        public string $statut = 'en_attente'
    ) {
    }
}
```

### Etape 3 - DAO

```text
modele/dao/demandeCongeDao.php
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
SELECT * FROM demande_conge ORDER BY date_debut DESC;
SELECT * FROM demande_conge WHERE intervenant_id = :intervenant_id ORDER BY date_debut DESC;
UPDATE demande_conge SET statut = :statut WHERE id = :id;
```

### Etape 4 - `controleurIntervenants.php`

Ajouter :

```php
$demandeCongeDao = new DemandeCongeDao();
```

Actions :

```php
case 'saveDemandeConge':
    enregistrerDemandeConge($demandeCongeDao);
    return;

case 'accepterDemandeConge':
    changerStatutDemandeConge($demandeCongeDao, 'acceptee');
    return;

case 'refuserDemandeConge':
    changerStatutDemandeConge($demandeCongeDao, 'refusee');
    return;
```

Chargements :

```php
$demandesConge = $demandeCongeDao->findAll();
$demandesCongePersonnelles = $demandeCongeDao->findByIntervenant((int) Auth::idIntervenant());
```

### Etape 5 - Vue RH

```text
vue/intervenants/rhDemandesConge.php
```

La vue contient :

- tableau des demandes ;
- boutons accepter/refuser ;
- nom du salarie ;
- statut.

### Etape 6 - Vue personnelle si necessaire

Dans `espacePersonnel.php`, ajouter :

```text
Mes demandes de conge
```

Avec :

- formulaire de demande ;
- tableau des demandes personnelles ;
- statut visible.

Regle :

```text
Un intervenant ne voit que ses propres donnees.
```

### Etape 7 - Tests

- Salarie depose une demande.
- RH la voit.
- RH accepte.
- Salarie voit `acceptee`.
- Autre salarie ne voit pas la demande.

## 4. Tests finaux

1. Se connecter en salarie.
2. Creer une demande de conge.
3. Se connecter en RH.
4. Accepter ou refuser la demande.
5. Se reconnecter en salarie.
6. Verifier le statut.

## 5. Phrase orale

"J'ai ajoute une table de demandes avec un statut. Le salarie cree une demande, et le responsable RH change son statut en acceptee ou refusee."
