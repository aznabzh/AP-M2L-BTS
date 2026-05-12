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
    FlashMessage::set('error', 'Fonction introuvable.');
    header('Location: index.php?m2lMP=intervenants');
    exit;
}

$fonctionDao = new FonctionDao();
$fonction = $fonctionDao->findById($id);

if (!$fonction instanceof Fonction) {
    FlashMessage::set('error', 'Fonction introuvable.');
    header('Location: index.php?m2lMP=intervenants');
    exit;
}

$erreur = '';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $libelle = trim((string) ($_POST['libelle'] ?? ''));
    $description = trim((string) ($_POST['description'] ?? ''));

    if ($libelle === '') {
        $erreur = 'Le libelle de la fonction est obligatoire.';
    } else {
        try {
            $fonctionDao->save(new Fonction($id, $libelle, $description));
            FlashMessage::set('success', 'Fonction modifiee avec succes.');
            header('Location: index.php?m2lMP=intervenants#fonctions');
            exit;
        } catch (Throwable $e) {
            $erreur = $e instanceof PDOException
                ? 'Cette fonction existe deja.'
                : $e->getMessage();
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
        <div class="titrePage">Modifier une fonction</div>

        <?php if ($erreur !== '') { ?>
            <div class="messageGlobal error"><?php echo h($erreur); ?></div>
        <?php } ?>

        <form method="post" action="index.php?m2lMP=editerFonction&id=<?php echo h((string) $id); ?>" class="formBloc">
            <label>Libelle
                <input type="text" name="libelle" value="<?php echo h($fonction->libelle); ?>" required>
            </label>
            <label>Description
                <textarea name="description" rows="4"><?php echo h($fonction->description); ?></textarea>
            </label>
            <button type="submit">Enregistrer</button>
        </form>

        <p style="margin-top:15px">
            <a href="index.php?m2lMP=intervenants#fonctions">Retour a la gestion RH</a>
        </p>
    </div>
</main>

<?php include_once 'vue/bas.php';
