<?php
Auth::exigerConnexion();

$utilisateurConnecte = Auth::utilisateur();
$estRh = Autorisation::peutGererRh($utilisateurConnecte ?? []);

$fonctionDao = new FonctionDao();
$structureDao = new StructureRattachementDao();
$intervenantDao = new IntervenantDao();
$contratDao = new ContratDao();
$bulletinDao = new BulletinPaieDao();

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (!$estRh) {
        FlashMessage::set('error', 'Seul le responsable RH peut modifier les donnees.');
        redirigerVersIntervenants();
    }

    $action = (string) ($_POST['action'] ?? '');

    try {
        traiterActionRh(
            $action,
            $fonctionDao,
            $intervenantDao,
            $contratDao,
            $bulletinDao
        );
    } catch (Throwable $exception) {
        FlashMessage::set('error', $exception->getMessage());
        redirigerVersIntervenants();
    }
}

$flash = FlashMessage::consume();

if ($estRh) {
    $fonctions = $fonctionDao->findAll();
    $structures = $structureDao->findAll();
    $intervenants = $intervenantDao->findAll();
    $employes = $intervenantDao->findEmployes();
    $contrats = $contratDao->findAll();
    $bulletins = $bulletinDao->findAll();

    $fonctionEdition = chargerFonctionEdition($fonctionDao);
    $intervenantEdition = chargerIntervenantEdition($intervenantDao);
    $contratEdition = chargerContratEdition($contratDao);
} else {
    $intervenantPersonnel = $intervenantDao->findById((int) Auth::idIntervenant());
    if (!$intervenantPersonnel instanceof Intervenant) {
        Auth::deconnecter();
        FlashMessage::set('error', 'Votre compte n est plus disponible.');
        header('Location: index.php?m2lMP=connexion');
        exit;
    }

    $contratsPersonnels = [];
    $bulletinsPersonnels = [];

    if (Autorisation::peutConsulterContrats($utilisateurConnecte ?? [], $intervenantPersonnel)) {
        $contratsPersonnels = $contratDao->findByIntervenant((int) $intervenantPersonnel->id);
        $bulletinsPersonnels = $bulletinDao->findByIntervenant((int) $intervenantPersonnel->id);
    }
}

require_once 'vue/vueIntervenants.php';

function traiterActionRh(
    string $action,
    FonctionDao $fonctionDao,
    IntervenantDao $intervenantDao,
    ContratDao $contratDao,
    BulletinPaieDao $bulletinDao
): void {
    switch ($action) {
        case 'saveFonction':
            enregistrerFonction($fonctionDao);
            return;
        case 'deleteFonction':
            supprimerFonction($fonctionDao);
            return;
        case 'saveIntervenant':
            enregistrerIntervenant($intervenantDao);
            return;
        case 'deleteIntervenant':
            supprimerIntervenant($intervenantDao, $contratDao, $bulletinDao);
            return;
        case 'saveContrat':
            enregistrerContrat($intervenantDao, $contratDao);
            return;
        case 'deleteContrat':
            supprimerContrat($contratDao, $bulletinDao);
            return;
        case 'addBulletin':
            ajouterBulletin($contratDao, $bulletinDao);
            return;
        case 'deleteBulletin':
            supprimerBulletin($bulletinDao);
            return;
        default:
            throw new RuntimeException('Action RH inconnue.');
    }
}

function enregistrerFonction(FonctionDao $fonctionDao): void
{
    $id = lireEntierPost('id');
    $libelle = trim((string) ($_POST['libelle'] ?? ''));
    $description = trim((string) ($_POST['description'] ?? ''));

    if ($libelle === '') {
        throw new RuntimeException('Le libelle de la fonction est obligatoire.');
    }

    $fonctionDao->save(new Fonction($id, $libelle, $description));
    FlashMessage::set('success', 'La fonction a ete enregistree.');
    redirigerVersIntervenants();
}

function supprimerFonction(FonctionDao $fonctionDao): void
{
    $id = lireEntierPost('id');
    if ($id === null) {
        throw new RuntimeException('Fonction introuvable.');
    }

    if ($fonctionDao->estUtilisee($id)) {
        throw new RuntimeException('Cette fonction est encore attribuee a un intervenant.');
    }

    $fonctionDao->delete($id);
    FlashMessage::set('success', 'La fonction a ete supprimee.');
    redirigerVersIntervenants();
}

function enregistrerIntervenant(IntervenantDao $intervenantDao): void
{
    $id = lireEntierPost('id');
    $nom = trim((string) ($_POST['nom'] ?? ''));
    $prenom = trim((string) ($_POST['prenom'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $telephone = trim((string) ($_POST['telephone'] ?? ''));
    $adresse = trim((string) ($_POST['adresse'] ?? ''));
    $typeIntervenant = (string) ($_POST['type_intervenant'] ?? '');
    $roleConnexion = (string) ($_POST['role_connexion'] ?? '');
    $login = trim((string) ($_POST['login'] ?? ''));
    $motDePasseSaisi = (string) ($_POST['mot_de_passe'] ?? '');
    $fonctionId = lireEntierPost('fonction_id');
    $structureId = lireEntierPost('structure_id');
    $dateArrivee = trim((string) ($_POST['date_arrivee'] ?? ''));
    $actif = isset($_POST['actif']);

    validerChampsIntervenant(
        $nom,
        $prenom,
        $email,
        $typeIntervenant,
        $roleConnexion,
        $login,
        $fonctionId,
        $structureId
    );

    if ($intervenantDao->loginExiste($login, $id)) {
        throw new RuntimeException('Le login choisi est deja utilise.');
    }

    $motDePasse = determinerMotDePasse($intervenantDao, $id, $motDePasseSaisi);

    $intervenantDao->save(
        new Intervenant(
            $id,
            $nom,
            $prenom,
            $email,
            $telephone,
            $adresse,
            $typeIntervenant,
            $roleConnexion,
            $login,
            $motDePasse,
            $fonctionId,
            $structureId,
            $dateArrivee === '' ? null : $dateArrivee,
            $actif
        )
    );

    FlashMessage::set('success', 'L intervenant a ete enregistre.');
    redirigerVersIntervenants();
}

function supprimerIntervenant(
    IntervenantDao $intervenantDao,
    ContratDao $contratDao,
    BulletinPaieDao $bulletinDao
): void {
    $id = lireEntierPost('id');
    if ($id === null) {
        throw new RuntimeException('Intervenant introuvable.');
    }

    if ($id === Auth::idIntervenant()) {
        throw new RuntimeException('Le responsable RH connecte ne peut pas supprimer son propre compte.');
    }

    foreach ($contratDao->findByIntervenant($id) as $contrat) {
        supprimerContratAvecBulletins((int) $contrat->id, $contratDao, $bulletinDao);
    }

    $intervenantDao->delete($id);
    FlashMessage::set('success', 'L intervenant a ete supprime.');
    redirigerVersIntervenants();
}

function enregistrerContrat(IntervenantDao $intervenantDao, ContratDao $contratDao): void
{
    $id = lireEntierPost('id');
    $intervenantId = lireEntierPost('intervenant_id');
    $typeContrat = trim((string) ($_POST['type_contrat'] ?? ''));
    $dateDebut = trim((string) ($_POST['date_debut'] ?? ''));
    $dateFin = trim((string) ($_POST['date_fin'] ?? ''));
    $tempsTravail = trim((string) ($_POST['temps_travail'] ?? ''));
    $salaireBrut = (float) ($_POST['salaire_brut'] ?? 0);
    $commentaire = trim((string) ($_POST['commentaire'] ?? ''));

    if ($intervenantId === null || $typeContrat === '' || $dateDebut === '' || $salaireBrut <= 0) {
        throw new RuntimeException('Tous les champs obligatoires du contrat doivent etre renseignes.');
    }

    $intervenant = $intervenantDao->findById($intervenantId);
    if (!$intervenant instanceof Intervenant || $intervenant->typeIntervenant !== 'salarie') {
        throw new RuntimeException('Un contrat doit etre rattache a un salarie.');
    }

    $contratDao->save(
        new Contrat(
            $id,
            $intervenantId,
            $typeContrat,
            $dateDebut,
            $dateFin === '' ? null : $dateFin,
            $tempsTravail,
            $salaireBrut,
            $commentaire
        )
    );

    FlashMessage::set('success', 'Le contrat a ete enregistre.');
    redirigerVersIntervenants();
}

function supprimerContrat(ContratDao $contratDao, BulletinPaieDao $bulletinDao): void
{
    $id = lireEntierPost('id');
    if ($id === null) {
        throw new RuntimeException('Contrat introuvable.');
    }

    supprimerContratAvecBulletins($id, $contratDao, $bulletinDao);
    FlashMessage::set('success', 'Le contrat a ete supprime.');
    redirigerVersIntervenants();
}

function ajouterBulletin(ContratDao $contratDao, BulletinPaieDao $bulletinDao): void
{
    $contratId = lireEntierPost('contrat_id');
    $mois = lireEntierPost('mois');
    $annee = lireEntierPost('annee');
    $fichier = $_FILES['fichier_pdf'] ?? [];

    if ($contratId === null || $mois === null || $annee === null) {
        throw new RuntimeException('Le contrat et la periode du bulletin sont obligatoires.');
    }

    if ($mois < 1 || $mois > 12) {
        throw new RuntimeException('Le mois du bulletin doit etre compris entre 1 et 12.');
    }

    if (!$contratDao->findById($contratId) instanceof Contrat) {
        throw new RuntimeException('Le contrat selectionne est introuvable.');
    }

    if ($bulletinDao->existePourPeriode($contratId, $mois, $annee)) {
        throw new RuntimeException('Un bulletin existe deja pour cette periode.');
    }

    $donneesFichier = BulletinFichier::enregistrer($fichier, $contratId, $mois, $annee);

    $bulletinDao->save(
        new BulletinPaie(
            null,
            $contratId,
            $mois,
            $annee,
            $donneesFichier['nomOriginal'],
            $donneesFichier['cheminStockage'],
            date('Y-m-d H:i:s')
        )
    );

    FlashMessage::set('success', 'Le bulletin PDF a ete depose.');
    redirigerVersIntervenants();
}

function supprimerBulletin(BulletinPaieDao $bulletinDao): void
{
    $id = lireEntierPost('id');
    if ($id === null) {
        throw new RuntimeException('Bulletin introuvable.');
    }

    $bulletin = $bulletinDao->findById($id);
    if (!$bulletin instanceof BulletinPaie) {
        throw new RuntimeException('Bulletin introuvable.');
    }

    BulletinFichier::supprimer($bulletin->cheminStockage);
    $bulletinDao->delete($id);
    FlashMessage::set('success', 'Le bulletin a ete supprime.');
    redirigerVersIntervenants();
}

function supprimerContratAvecBulletins(
    int $contratId,
    ContratDao $contratDao,
    BulletinPaieDao $bulletinDao
): void {
    foreach ($bulletinDao->findByContrat($contratId) as $bulletin) {
        BulletinFichier::supprimer($bulletin->cheminStockage);
        $bulletinDao->delete((int) $bulletin->id);
    }

    $contratDao->delete($contratId);
}

function validerChampsIntervenant(
    string $nom,
    string $prenom,
    string $email,
    string $typeIntervenant,
    string $roleConnexion,
    string $login,
    ?int $fonctionId,
    ?int $structureId
): void {
    if (
        $nom === ''
        || $prenom === ''
        || $email === ''
        || $typeIntervenant === ''
        || $roleConnexion === ''
        || $login === ''
        || $fonctionId === null
        || $structureId === null
    ) {
        throw new RuntimeException('Tous les champs obligatoires de l intervenant doivent etre renseignes.');
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new RuntimeException('L adresse e-mail n est pas valide.');
    }

    if ($typeIntervenant === 'benevole' && $roleConnexion !== 'benevole') {
        throw new RuntimeException('Un benevole doit avoir le role de connexion benevole.');
    }

    if ($typeIntervenant === 'salarie' && !in_array($roleConnexion, ['salarie', 'responsable_rh'], true)) {
        throw new RuntimeException('Un salarie doit avoir le role salarie ou responsable RH.');
    }
}

function determinerMotDePasse(
    IntervenantDao $intervenantDao,
    ?int $id,
    string $motDePasseSaisi
): string {
    if ($id === null) {
        if ($motDePasseSaisi === '') {
            throw new RuntimeException('Le mot de passe est obligatoire pour un nouvel intervenant.');
        }

        return password_hash($motDePasseSaisi, PASSWORD_DEFAULT);
    }

    $intervenantExistant = $intervenantDao->findById($id);
    if (!$intervenantExistant instanceof Intervenant) {
        throw new RuntimeException('Intervenant introuvable pour la mise a jour.');
    }

    if ($motDePasseSaisi === '') {
        return $intervenantExistant->motDePasse;
    }

    return password_hash($motDePasseSaisi, PASSWORD_DEFAULT);
}

function chargerFonctionEdition(FonctionDao $fonctionDao): ?Fonction
{
    $edition = (string) ($_GET['edition'] ?? '');
    $id = lireEntierGet('id');

    if ($edition !== 'fonction' || $id === null) {
        return null;
    }

    return $fonctionDao->findById($id);
}

function chargerIntervenantEdition(IntervenantDao $intervenantDao): ?Intervenant
{
    $edition = (string) ($_GET['edition'] ?? '');
    $id = lireEntierGet('id');

    if ($edition !== 'intervenant' || $id === null) {
        return null;
    }

    return $intervenantDao->findById($id);
}

function chargerContratEdition(ContratDao $contratDao): ?Contrat
{
    $edition = (string) ($_GET['edition'] ?? '');
    $id = lireEntierGet('id');

    if ($edition !== 'contrat' || $id === null) {
        return null;
    }

    return $contratDao->findById($id);
}

function lireEntierPost(string $cle): ?int
{
    $valeur = $_POST[$cle] ?? null;
    if ($valeur === null || $valeur === '') {
        return null;
    }

    $entier = filter_var($valeur, FILTER_VALIDATE_INT);
    return $entier === false ? null : (int) $entier;
}

function lireEntierGet(string $cle): ?int
{
    $valeur = $_GET[$cle] ?? null;
    if ($valeur === null || $valeur === '') {
        return null;
    }

    $entier = filter_var($valeur, FILTER_VALIDATE_INT);
    return $entier === false ? null : (int) $entier;
}

function redirigerVersIntervenants(): void
{
    header('Location: index.php?m2lMP=intervenants');
    exit;
}
