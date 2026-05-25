# Sujet - Gestion des documents RH

## 1. Resume du besoin

Le responsable RH veut deposer des documents administratifs pour les intervenants.
Chaque document est lie a un intervenant et possede un type, un nom de fichier et un chemin de stockage.
Un intervenant connecte doit consulter uniquement ses propres documents.
Ce sujet ressemble aux bulletins PDF, mais il est plus general.

## 2. Planification epreuve

### Comprehension du besoin

- Le besoin consiste a ajouter et consulter des documents RH.
- L'utilisateur principal est le responsable RH.
- Les donnees concernees sont l'intervenant, le type de document et le fichier PDF.
- Les droits a gerer sont : RH gere tout, intervenant consulte ses documents.

### Base de donnees / MEA

- Ajouter la table `document_rh`.
- Relier a `intervenant`.
- Ajouter `type_document`, `nom_original`, `chemin_stockage`, `date_upload`.
- Ajouter une cle etrangere.
- Stocker le fichier dans un dossier dedie.

### DTO / DAO a creer

- Creer `DocumentRh`.
- Creer `DocumentRhDao`.
- Ajouter `findAll()`.
- Ajouter `findByIntervenant($intervenantId)`.
- Ajouter `findById($id)`, `save($document)`, `delete($id)`.

### Controleur a modifier

- Ajouter le DAO dans `controleurIntervenants.php`.
- Ajouter `addDocumentRh`.
- Ajouter `deleteDocumentRh`.
- Charger les documents cote RH et personnel.
- Prevoir un endpoint de telechargement securise si possible.

### Vues a ajouter ou modifier

- Creer `vue/intervenants/rhDocuments.php`.
- Ajouter une section `Mes documents` dans `espacePersonnel.php`.

### Tests a prevoir

- Tester upload PDF RH.
- Tester affichage document cote RH.
- Tester affichage personnel.
- Tester suppression.
- Tester qu'un utilisateur ne voit pas le document d'un autre.

### Priorites si je manque de temps

- Priorite 1 : table + liste documents + upload RH.
- Priorite 2 : affichage personnel.
- Priorite 3 : telechargement securise complet.

## 3. Tutoriel technique

### Etape 1 - Base de donnees

```sql
CREATE TABLE document_rh (
    id INT AUTO_INCREMENT PRIMARY KEY,
    intervenant_id INT NOT NULL,
    type_document VARCHAR(100) NOT NULL,
    nom_original VARCHAR(255) NOT NULL,
    chemin_stockage VARCHAR(255) NOT NULL,
    date_upload DATETIME NOT NULL,
    CONSTRAINT fk_document_rh_intervenant
        FOREIGN KEY (intervenant_id) REFERENCES intervenant(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

### Etape 2 - DTO

```text
modele/dto/documentRh.php
```

```php
<?php
class DocumentRh
{
    public function __construct(
        public ?int $id,
        public int $intervenantId,
        public string $typeDocument,
        public string $nomOriginal,
        public string $cheminStockage,
        public string $dateUpload
    ) {
    }
}
```

### Etape 3 - DAO

```text
modele/dao/documentRhDao.php
```

Methodes :

```text
findAll()
findByIntervenant($intervenantId)
findById($id)
save($objet)
delete($id)
```

Requetes :

```sql
SELECT * FROM document_rh ORDER BY date_upload DESC;
SELECT * FROM document_rh WHERE intervenant_id = :intervenant_id ORDER BY date_upload DESC;
INSERT INTO document_rh (intervenant_id, type_document, nom_original, chemin_stockage, date_upload) VALUES (...);
DELETE FROM document_rh WHERE id = :id;
```

### Etape 4 - `controleurIntervenants.php`

Ajouter :

```php
$documentRhDao = new DocumentRhDao();
```

Actions :

```php
case 'addDocumentRh':
    ajouterDocumentRh($documentRhDao);
    return;

case 'deleteDocumentRh':
    supprimerDocumentRh($documentRhDao);
    return;
```

Chargements :

```php
$documentsRh = $documentRhDao->findAll();
$documentsPersonnels = $documentRhDao->findByIntervenant((int) Auth::idIntervenant());
```

Traitement simplifie :

```php
function ajouterDocumentRh(DocumentRhDao $documentRhDao): void
{
    $intervenantId = lireEntierPost('intervenant_id');
    $typeDocument = trim((string) ($_POST['type_document'] ?? ''));
    $fichier = $_FILES['fichier_pdf'] ?? [];

    if ($intervenantId === null || $typeDocument === '') {
        throw new RuntimeException('Le document doit avoir un intervenant et un type.');
    }

    // Reutiliser une logique proche de BulletinFichier pour enregistrer le PDF.
}
```

### Etape 5 - Vue RH

```text
vue/intervenants/rhDocuments.php
```

La vue contient :

- tableau des documents ;
- formulaire avec intervenant, type et fichier PDF ;
- bouton suppression.

### Etape 6 - Vue personnelle si necessaire

Ajouter dans `espacePersonnel.php` :

```text
Mes documents
```

Regle importante :

```text
Un intervenant ne voit que ses propres donnees.
```

### Etape 7 - Tests

- RH depose un PDF.
- RH voit le document.
- Salarie voit son document.
- Autre utilisateur ne le voit pas.
- RH supprime le document.

## 4. Tests finaux

1. Connexion RH.
2. Depot d'un document pour un salarie.
3. Verification liste RH.
4. Connexion salarie.
5. Verification `Mes documents`.
6. Connexion autre intervenant.
7. Verification confidentialite.

## 5. Phrase orale

"J'ai repris le principe des bulletins PDF pour creer des documents RH generiques lies a un intervenant, avec une consultation filtree dans l'espace personnel."
