# SQL utile M2L

## Resume

Ces requetes servent a ajouter rapidement une fonctionnalite RH et a expliquer le lien avec les intervenants.

## CREATE TABLE

```sql
CREATE TABLE recompense (
    id INT AUTO_INCREMENT PRIMARY KEY,
    intervenant_id INT NOT NULL,
    libelle VARCHAR(100) NOT NULL,
    description VARCHAR(255) DEFAULT '',
    date_attribution DATE NOT NULL
);
```

## FOREIGN KEY

```sql
ALTER TABLE recompense
ADD CONSTRAINT fk_recompense_intervenant
FOREIGN KEY (intervenant_id) REFERENCES intervenant(id);
```

## SELECT

```sql
SELECT * FROM intervenant;
```

## SELECT WHERE

```sql
SELECT * FROM recompense
WHERE intervenant_id = 2;
```

## JOIN

```sql
SELECT r.*, i.nom, i.prenom
FROM recompense r
INNER JOIN intervenant i ON i.id = r.intervenant_id
ORDER BY r.date_attribution DESC;
```

## INSERT

```sql
INSERT INTO recompense (intervenant_id, libelle, description, date_attribution)
VALUES (2, 'Engagement associatif', 'Participation active aux actions M2L', '2026-05-25');
```

## UPDATE

```sql
UPDATE recompense
SET libelle = 'Engagement sportif',
    description = 'Implication dans les evenements sportifs'
WHERE id = 1;
```

## DELETE

```sql
DELETE FROM recompense
WHERE id = 1;
```

## COUNT

```sql
SELECT COUNT(*) FROM intervenant
WHERE type_intervenant = 'salarie';
```

## ORDER BY

```sql
SELECT * FROM contrat
ORDER BY date_debut DESC;
```

## Contrats bientot termines

```sql
SELECT *
FROM contrat
WHERE date_fin IS NOT NULL
  AND date_fin BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY)
ORDER BY date_fin ASC;
```

## Absences d'un intervenant

```sql
SELECT *
FROM absence
WHERE intervenant_id = :intervenant_id
ORDER BY date_debut DESC;
```

## Bulletins d'un salarie

```sql
SELECT bp.*
FROM bulletin_paie bp
INNER JOIN contrat c ON c.id = bp.contrat_id
WHERE c.intervenant_id = :intervenant_id
ORDER BY bp.annee DESC, bp.mois DESC;
```

## Phrase orale

"Les requetes importantes sont les `SELECT WHERE` pour filtrer par intervenant et les `JOIN` quand une donnee passe par une autre table, comme les bulletins qui passent par les contrats."
