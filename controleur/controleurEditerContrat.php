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
    FlashMessage::set('error', 'Contrat introuvable.');
    header('Location: index.php?m2lMP=intervenants');
    exit;
}

$contratDao = new ContratDao();
$contrat = $contratDao->findById($id);

if (!$contrat instanceof Contrat) {
    FlashMessage::set('error', 'Contrat introuvable.');
    header('Location: index.php?m2lMP=intervenants');
    exit;
}

$intervenantDao = new IntervenantDao();
$employes = $intervenantDao->findEmployes();

$erreur = '';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $intervenantId = filter_var($_POST['intervenant_id'] ?? null, FILTER_VALIDATE_INT);
    $typeContrat = trim((string) ($_POST['type_contrat'] ?? ''));
    $dateDebut = trim((string) ($_POST['date_debut'] ?? ''));
    $dateFin = trim((string) ($_POST['date_fin'] ?? ''));
    $tempsTravail = trim((string) ($_POST['temps_travail'] ?? ''));
    $salaireBrut = (float) ($_POST['salaire_brut'] ?? 0);
    $commentaire = trim((string) ($_POST['commentaire'] ?? ''));

    if ($intervenantId === false) {
        $intervenantId = null;
    }

    if ($intervenantId === null || $typeContrat === '' || $dateDebut === '' || $salaireBrut <= 0) {
        $erreur = 'Tous les champs obligatoires du contrat doivent etre renseignes.';
    } else {
        $intervenant = $intervenantDao->findById((int) $intervenantId);
        if (!$intervenant instanceof Intervenant || $intervenant->typeIntervenant !== 'salarie') {
            $erreur = 'Un contrat doit etre rattache a un salarie.';
        } else {
            try {
                $contratDao->save(new Contrat(
                    $id, (int) $intervenantId, $typeContrat, $dateDebut,
                    $dateFin === '' ? null : $dateFin, $tempsTravail, $salaireBrut, $commentaire
                ));
                FlashMessage::set('success', 'Contrat modifie avec succes.');
                header('Location: index.php?m2lMP=intervenants#contrats');
                exit;
            } catch (Throwable $e) {
                $erreur = $e instanceof PDOException
                    ? 'Impossible denregistrer. Cet element existe deja ou est utilise ailleurs.'
                    : $e->getMessage();
            }
        }
    }
}

function h(?string $valeur): string
{
    return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
}

include_once 'vue/haut.php';
?>

<main class="pageIntervenants">
    <div class="blocIntervenants">
        <div class="titrePage">Modifier un contrat</div>

        <?php if ($erreur !== '') { ?>
            <div class="messageGlobal error"><?php echo h($erreur); ?></div>
        <?php } ?>

        <form method="post" action="index.php?m2lMP=editerContrat&id=<?php echo h((string) $id); ?>" class="formBloc">
            <label>Salarie
                <select name="intervenant_id" required>
                    <option value="">Choisir</option>
                    <?php foreach ($employes as $emp) { ?>
                        <option value="<?php echo h((string) $emp->id); ?>" <?php echo $contrat->intervenantId === $emp->id ? 'selected' : ''; ?>>
                            <?php echo h($emp->getNomComplet()); ?>
                        </option>
                    <?php } ?>
                </select>
            </label>
            <label>Type de contrat
                <input type="text" name="type_contrat" value="<?php echo h($contrat->typeContrat); ?>" required>
            </label>
            <label>Date de debut
                <input type="date" name="date_debut" value="<?php echo h($contrat->dateDebut); ?>" required>
            </label>
            <label>Date de fin
                <input type="date" name="date_fin" value="<?php echo h($contrat->dateFin ?? ''); ?>">
            </label>
            <label>Temps de travail
                <input type="text" name="temps_travail" value="<?php echo h($contrat->tempsTravail); ?>" placeholder="35h / temps plein">
            </label>
            <label>Salaire brut mensuel
                <input type="number" step="0.01" min="0" name="salaire_brut" value="<?php echo h((string) $contrat->salaireBrut); ?>" required>
            </label>
            <label>Commentaire
                <textarea name="commentaire" rows="4"><?php echo h($contrat->commentaire); ?></textarea>
            </label>
            <button type="submit">Enregistrer</button>
        </form>

        <p style="margin-top:15px">
            <a href="index.php?m2lMP=intervenants#contrats">Retour a la gestion RH</a>
        </p>
    </div>
</main>

<?php include_once 'vue/bas.php';
