<?php
Auth::exigerConnexion();

$utilisateur = Auth::utilisateur();
if (!Autorisation::peutGererRh($utilisateur ?? [])) {
    FlashMessage::set('error', 'Acces refuse.');
    header('Location: index.php?m2lMP=intervenants');
    exit;
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    FlashMessage::set('error', 'Intervenant introuvable.');
    header('Location: index.php?m2lMP=intervenants');
    exit;
}

$intervenantDao = new IntervenantDao();
$intervenant = $intervenantDao->findById($id);

if (!$intervenant instanceof Intervenant) {
    FlashMessage::set('error', 'Intervenant introuvable.');
    header('Location: index.php?m2lMP=intervenants');
    exit;
}

$fonctionDao = new FonctionDao();
$structureDao = new StructureRattachementDao();
$fonctions = $fonctionDao->findAll();
$structures = $structureDao->findAll();

$erreur = '';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $nom = trim((string) ($_POST['nom'] ?? ''));
    $prenom = trim((string) ($_POST['prenom'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $telephone = trim((string) ($_POST['telephone'] ?? ''));
    $adresse = trim((string) ($_POST['adresse'] ?? ''));
    $typeIntervenant = (string) ($_POST['type_intervenant'] ?? '');
    $roleConnexion = (string) ($_POST['role_connexion'] ?? '');
    $login = trim((string) ($_POST['login'] ?? ''));
    $motDePasseSaisi = (string) ($_POST['mot_de_passe'] ?? '');
    $fonctionId = filter_var($_POST['fonction_id'] ?? null, FILTER_VALIDATE_INT);
    $structureId = filter_var($_POST['structure_id'] ?? null, FILTER_VALIDATE_INT);
    $dateArrivee = trim((string) ($_POST['date_arrivee'] ?? ''));
    $actif = isset($_POST['actif']);

    if ($fonctionId === false) {
        $fonctionId = null;
    }
    if ($structureId === false) {
        $structureId = null;
    }

    if (
        $nom === '' || $prenom === '' || $email === '' || $typeIntervenant === ''
        || $roleConnexion === '' || $login === '' || $fonctionId === null || $structureId === null
    ) {
        $erreur = 'Tous les champs obligatoires doivent etre renseignes.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = 'L adresse e-mail n est pas valide.';
    } elseif ($typeIntervenant === 'benevole' && $roleConnexion !== 'benevole') {
        $erreur = 'Un benevole doit avoir le role de connexion benevole.';
    } elseif ($typeIntervenant === 'salarie' && !in_array($roleConnexion, ['salarie', 'responsable_rh'], true)) {
        $erreur = 'Un salarie doit avoir le role salarie ou responsable RH.';
    } elseif ($intervenantDao->loginExiste($login, $id)) {
        $erreur = 'Le login choisi est deja utilise.';
    } else {
        $motDePasse = $motDePasseSaisi === ''
            ? $intervenant->motDePasse
            : password_hash($motDePasseSaisi, PASSWORD_DEFAULT);

        try {
            $intervenantDao->save(new Intervenant(
                $id, $nom, $prenom, $email, $telephone, $adresse,
                $typeIntervenant, $roleConnexion, $login, $motDePasse,
                (int) $fonctionId, (int) $structureId,
                $dateArrivee === '' ? null : $dateArrivee, $actif
            ));
            FlashMessage::set('success', 'Intervenant modifie avec succes.');
            header('Location: index.php?m2lMP=intervenants#intervenants');
            exit;
        } catch (Throwable $e) {
            $erreur = $e instanceof PDOException
                ? 'Impossible denregistrer. Cet element existe deja ou est utilise ailleurs.'
                : $e->getMessage();
        }
    }
}

function h(?string $valeur): string
{
    return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
}

function hSel(string $valeur, string $reference): string
{
    return $valeur === $reference ? 'selected' : '';
}

include_once 'vue/haut.php';
?>

<main class="pageIntervenants">
    <div class="blocIntervenants">
        <div class="titrePage">Modifier un intervenant</div>

        <?php if ($erreur !== '') { ?>
            <div class="messageGlobal error"><?php echo h($erreur); ?></div>
        <?php } ?>

        <form method="post" action="index.php?m2lMP=editerIntervenant&id=<?php echo h((string) $id); ?>" class="formBloc">
            <label>Nom
                <input type="text" name="nom" value="<?php echo h($intervenant->nom); ?>" required>
            </label>
            <label>Prenom
                <input type="text" name="prenom" value="<?php echo h($intervenant->prenom); ?>" required>
            </label>
            <label>E-mail
                <input type="email" name="email" value="<?php echo h($intervenant->email); ?>" required>
            </label>
            <label>Telephone
                <input type="text" name="telephone" value="<?php echo h($intervenant->telephone); ?>">
            </label>
            <label>Adresse
                <textarea name="adresse" rows="3"><?php echo h($intervenant->adresse); ?></textarea>
            </label>
            <label>Type d'intervenant
                <select name="type_intervenant" required>
                    <option value="">Choisir</option>
                    <option value="salarie" <?php echo hSel($intervenant->typeIntervenant, 'salarie'); ?>>Salarie</option>
                    <option value="benevole" <?php echo hSel($intervenant->typeIntervenant, 'benevole'); ?>>Benevole</option>
                </select>
            </label>
            <label>Role de connexion
                <select name="role_connexion" required>
                    <option value="">Choisir</option>
                    <option value="responsable_rh" <?php echo hSel($intervenant->roleConnexion, 'responsable_rh'); ?>>Responsable RH</option>
                    <option value="salarie" <?php echo hSel($intervenant->roleConnexion, 'salarie'); ?>>Salarie</option>
                    <option value="benevole" <?php echo hSel($intervenant->roleConnexion, 'benevole'); ?>>Benevole</option>
                </select>
            </label>
            <label>Login
                <input type="text" name="login" value="<?php echo h($intervenant->login); ?>" required>
            </label>
            <label>Mot de passe (laisser vide pour ne pas le changer)
                <input type="password" name="mot_de_passe" value="">
            </label>
            <label>Fonction
                <select name="fonction_id" required>
                    <option value="">Choisir</option>
                    <?php foreach ($fonctions as $f) { ?>
                        <option value="<?php echo h((string) $f->id); ?>" <?php echo $intervenant->fonctionId === $f->id ? 'selected' : ''; ?>>
                            <?php echo h($f->libelle); ?>
                        </option>
                    <?php } ?>
                </select>
            </label>
            <label>Rattachement
                <select name="structure_id" required>
                    <option value="">Choisir</option>
                    <?php foreach ($structures as $s) { ?>
                        <option value="<?php echo h((string) $s->id); ?>" <?php echo $intervenant->structureId === $s->id ? 'selected' : ''; ?>>
                            <?php echo h($s->getLibelleComplet()); ?>
                        </option>
                    <?php } ?>
                </select>
            </label>
            <label>Date d'arrivee
                <input type="date" name="date_arrivee" value="<?php echo h($intervenant->dateArrivee ?? ''); ?>">
            </label>
            <label class="checkboxLigne">
                <input type="checkbox" name="actif" <?php echo $intervenant->actif ? 'checked' : ''; ?>>
                Compte actif
            </label>
            <button type="submit">Enregistrer</button>
        </form>

        <p style="margin-top:15px">
            <a href="index.php?m2lMP=intervenants#intervenants">Retour a la gestion RH</a>
        </p>
    </div>
</main>

<?php include_once 'vue/bas.php';
