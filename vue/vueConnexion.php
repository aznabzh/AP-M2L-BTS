<?php include_once 'vue/haut.php'; ?>

<main class="contentConnexion">
	<div class="connexion">
		<div class="titre">Connexion</div>
		<?php
		if(isset($flash['message'])){
			$classeMessage = $flash['type'] === 'success' ? 'message succes' : 'message';
			echo "<div class='ligne'><label class='" . $classeMessage . "'>" . htmlspecialchars($flash['message']) . "</label></div>";
		}

		$formulaire = new Formulaire("index.php?m2lMP=connexion");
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
		if($messageErreurConnexion !== ''){
			$formulaire->ajouterComposantLigne(
				"<label class='message'>" . htmlspecialchars($messageErreurConnexion) . "</label>"
			);
		}
		echo $formulaire->fermerFormulaire();
		?>
	</div>
</main>

<?php include_once 'vue/bas.php'; ?>
