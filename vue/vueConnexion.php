<?php include_once 'vue/haut.php'; ?>

<main class="contentConnexion">
	<div class="connexion">
		<div class="titre">Connexion</div>
		<?php
		$formulaire = new Formulaire("#");
		$formulaire->ajouterComposantLigne(
			$formulaire->creerLabel("Identifiant", "login") .
			$formulaire->creerInputTexte("login", "text")
		);
		$formulaire->ajouterComposantLigne(
			$formulaire->creerLabel("Mot de passe", "mdp") .
			$formulaire->creerInputTexte("mdp", "password")
		);
		$formulaire->ajouterComposantLigne(
			$formulaire->creerInputSubmit("valider", "Se connecter")
		);
		echo $formulaire->fermerFormulaire();
		?>
	</div>
</main>

<?php include_once 'vue/bas.php'; ?>
