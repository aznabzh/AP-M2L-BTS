# 1. Functional perimeter of Part B

Part B implemented in this base project covers:

- management of interveners
- distinction between employee and volunteer
- attachment of an intervener to M2L, a league, or a club
- management of employee work contracts
- management of payslip PDFs linked to a contract
- personal access for employees to their own profile, contracts, and payslips
- personal access for volunteers to their own profile only
- HR-only CRUD on interveners, contracts, functions, and payslips
- simple login and session-based authorization

# 2. Assumptions and minimal necessary corrections to the teacher base

Assumptions kept deliberately simple for an E6 context:

- Part B is added without redesigning existing public pages.
- Structures of attachment are managed as a small reference table (`structure_rattachement`) instead of coupling Part B to future Part A tables.
- The HR manager is modeled as an employee with role `responsable_rh`.
- Payslips are uploaded as PDFs and never edited in the application.

Minimal corrections applied to the base because they blocked Part B:

- `lib/autoLoader.php`: fixed `modeles/...` to `modele/...` so DTO/DAO autoload actually works.
- `index.php`: added output buffering so session redirects and login/logout headers work safely.
- `modele/dao/dBConnex.php`: enabled PDO exception mode for cleaner DAO code.
- `controleur/controleurConnexion.php`: replaced the incomplete placeholder logic with working authentication.
- `controleur/controleurPrincipal.php`: made the menu session-aware to expose only the useful RH/personal entry point after login.
- `vue/vueConnexion.php`: kept the page simple but connected it to real auth feedback.

# 3. Proposed database model

Tables:

- `structure_rattachement`
  - stores `m2l`, `ligue`, or `club`
- `fonction`
  - business function of the intervener
- `intervenant`
  - personal data, status (`salarie` / `benevole`), login role, login/password
- `contrat`
  - linked to one employee
- `bulletin_paie`
  - linked to one contract, stores PDF metadata only

Main rules:

- one intervener belongs to one structure of attachment
- one employee can have several contracts
- one contract can have several payslips
- a volunteer has no contract and no payslip

SQL deliverable:

- [sql/m2l_partie_b.sql](/abs/path/c:/Users/coren/OneDrive%20-%20LYCEE%20POLYVALENT%20GUSTAVE%20EIFFEL/AP%203.1%20test/AP%203.1%20-%20Site%20dynamique/m2l/sql/m2l_partie_b.sql)

# 4. Roles and permissions

- `responsable_rh`
  - can create, read, update, delete interveners, contracts, functions, and payslips
  - can upload and delete PDF payslips
- `salarie`
  - can only read their own personal data
  - can only read their own contracts
  - can only read their own payslips
- `benevole`
  - can only read their own personal data

Sample accounts from the SQL script:

- `rh.m2l` / `rh123`
- `salarie.dupont` / `test123`
- `benevole.martin` / `test123`

# 5. File/folder impact on the existing project

Existing files modified only when necessary:

- [index.php](/abs/path/c:/Users/coren/OneDrive%20-%20LYCEE%20POLYVALENT%20GUSTAVE%20EIFFEL/AP%203.1%20test/AP%203.1%20-%20Site%20dynamique/m2l/index.php)
- [lib/autoLoader.php](/abs/path/c:/Users/coren/OneDrive%20-%20LYCEE%20POLYVALENT%20GUSTAVE%20EIFFEL/AP%203.1%20test/AP%203.1%20-%20Site%20dynamique/m2l/lib/autoLoader.php)
- [modele/dao/dBConnex.php](/abs/path/c:/Users/coren/OneDrive%20-%20LYCEE%20POLYVALENT%20GUSTAVE%20EIFFEL/AP%203.1%20test/AP%203.1%20-%20Site%20dynamique/m2l/modele/dao/dBConnex.php)
- [controleur/controleurPrincipal.php](/abs/path/c:/Users/coren/OneDrive%20-%20LYCEE%20POLYVALENT%20GUSTAVE%20EIFFEL/AP%203.1%20test/AP%203.1%20-%20Site%20dynamique/m2l/controleur/controleurPrincipal.php)
- [controleur/controleurConnexion.php](/abs/path/c:/Users/coren/OneDrive%20-%20LYCEE%20POLYVALENT%20GUSTAVE%20EIFFEL/AP%203.1%20test/AP%203.1%20-%20Site%20dynamique/m2l/controleur/controleurConnexion.php)
- [vue/vueConnexion.php](/abs/path/c:/Users/coren/OneDrive%20-%20LYCEE%20POLYVALENT%20GUSTAVE%20EIFFEL/AP%203.1%20test/AP%203.1%20-%20Site%20dynamique/m2l/vue/vueConnexion.php)
- [styles/m2l.css](/abs/path/c:/Users/coren/OneDrive%20-%20LYCEE%20POLYVALENT%20GUSTAVE%20EIFFEL/AP%203.1%20test/AP%203.1%20-%20Site%20dynamique/m2l/styles/m2l.css)

New files/folders added:

- `modele/dto/*` for DTO separation
- `modele/dao/*` for RH DAOs
- `lib/auth.php`, `lib/autorisation.php`, `lib/flashMessage.php`, `lib/bulletinFichier.php`
- `controleur/controleurIntervenants.php`
- `controleur/controleurDeconnexion.php`
- `vue/vueIntervenants.php`
- `vue/intervenants/*`
- `telechargerBulletin.php`
- `sql/m2l_partie_b.sql`
- `tests/test_part_b.php`
- `stockage/bulletins/`

# 6. Implementation plan in small steps

1. Fix only the blocking base issues.
2. Add the Part B database schema and test accounts.
3. Add DTO and DAO classes for the new entities.
4. Add minimal authentication and authorization helpers.
5. Add a single protected entry page for RH/personal access.
6. Implement HR CRUD forms for functions, interveners, contracts, and payslips.
7. Implement secure PDF consultation through a controlled script.
8. Add simple CLI tests for critical access rules and helpers.

# 7. Then generate the code progressively

Progressive implementation done in this order:

1. auth/session helpers
2. DTO/DAO layer
3. dynamic menu and login/logout
4. protected Part B controller
5. RH and personal views
6. PDF download script
7. SQL script and documentation

# 8. Include simple relevant tests

Test file:

- [tests/test_part_b.php](/abs/path/c:/Users/coren/OneDrive%20-%20LYCEE%20POLYVALENT%20GUSTAVE%20EIFFEL/AP%203.1%20test/AP%203.1%20-%20Site%20dynamique/m2l/tests/test_part_b.php)

Suggested commands:

- `php tests/test_part_b.php`
- `Get-ChildItem -Recurse -Filter *.php | ForEach-Object { php -l $_.FullName }`

# 9. Why this implementation is optimized for the BTS SIO E6 exam

This version is E6-friendly because it stays close to the teacher MVC structure, uses explicit DTO/DAO/controller/view separation, keeps one clear protected module for Part B, and avoids advanced patterns that would be hard to explain under exam pressure.

It is also easy to extend during the oral exam: a new field, a new role rule, or a new RH screen can be added with low coupling because the responsibilities are separated and the access rules are centralized.
