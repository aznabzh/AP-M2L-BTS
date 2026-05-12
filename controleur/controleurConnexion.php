<?php
$messageErreurConnexion = '';

if(Auth::estConnecte()){
	header('Location: index.php?m2lMP=intervenants');
	exit;
}

if(($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST'){
	$login = trim((string) ($_POST['login'] ?? ''));
	$motDePasse = (string) ($_POST['mdp'] ?? '');

	if($login === '' || $motDePasse === ''){
		$messageErreurConnexion = 'Veuillez renseigner votre identifiant et votre mot de passe.';
	}
	else{
		$intervenantDao = new IntervenantDao();
		$intervenant = $intervenantDao->findByLogin($login);

		if($intervenant instanceof Intervenant
			&& $intervenant->actif
			&& password_verify($motDePasse, $intervenant->motDePasse)){
			Auth::connecter($intervenant);
			FlashMessage::set('success', 'Connexion reussie.');
			header('Location: index.php?m2lMP=intervenants');
			exit;
		}

		$messageErreurConnexion = 'Identifiant ou mot de passe incorrect.';
	}
}

$flash = FlashMessage::consume();
require_once 'vue/vueConnexion.php';
