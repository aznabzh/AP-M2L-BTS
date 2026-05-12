<?php include_once 'vue/haut.php'; ?>
<?php
function h(?string $valeur): string
{
    return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
}

function formatDateFr(?string $date): string
{
    if ($date === null || $date === '') {
        return '-';
    }

    $horodatage = strtotime($date);
    return $horodatage ? date('d/m/Y', $horodatage) : h($date);
}

function formatMontant(float $montant): string
{
    return number_format($montant, 2, ',', ' ') . ' EUR';
}

function libelleRole(string $role): string
{
    return match ($role) {
        'responsable_rh' => 'Responsable RH',
        'salarie' => 'Salarie',
        'benevole' => 'Benevole',
        default => $role,
    };
}

function libelleType(string $type): string
{
    return $type === 'salarie' ? 'Salarie' : 'Benevole';
}

function indexerParId(array $elements): array
{
    $index = [];
    foreach ($elements as $element) {
        $index[$element->id] = $element;
    }

    return $index;
}
?>

<main class="pageIntervenants">
	<div class="blocIntervenants">
		<div class="titrePage"><?php echo $estRh ? 'Gestion des intervenants' : 'Mon espace personnel'; ?></div>
		<p class="sousTitrePage">
			Connecte en tant que <?php echo h(($utilisateurConnecte['prenom'] ?? '') . ' ' . ($utilisateurConnecte['nom'] ?? '')); ?>
			(<?php echo h(libelleRole((string) ($utilisateurConnecte['roleConnexion'] ?? ''))); ?>)
		</p>

		<?php if (isset($flash['message'])) { ?>
			<div class="messageGlobal <?php echo h((string) ($flash['type'] ?? 'error')); ?>">
				<?php echo h((string) $flash['message']); ?>
			</div>
		<?php } ?>

		<?php
		if ($estRh) {
		    $fonctionsParId = indexerParId($fonctions);
		    $structuresParId = indexerParId($structures);
		    $intervenantsParId = indexerParId($intervenants);
		    $contratsParId = indexerParId($contrats);
		    include 'vue/intervenants/espaceRh.php';
		} else {
		    include 'vue/intervenants/espacePersonnel.php';
		}
		?>
	</div>
</main>

<?php include_once 'vue/bas.php'; ?>
