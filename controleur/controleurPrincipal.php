<?php
if(isset($_GET['m2lMP'])){
	$_SESSION['m2lMP']= $_GET['m2lMP'];
}
else
{
	if(!isset($_SESSION['m2lMP'])){
		$_SESSION['m2lMP']="accueil";
	}
}

//Tester la connexion 


$m2lMP = new Menu("m2lMP");

$m2lMP->ajouterComposant($m2lMP->creerItemLien("accueil", "Accueil"));
$m2lMP->ajouterComposant($m2lMP->creerItemLien("services", "Services"));
$m2lMP->ajouterComposant($m2lMP->creerItemLien("locaux", "Locaux"));
$m2lMP->ajouterComposant($m2lMP->creerItemLien("ligues", "Ligues"));

if(Auth::estConnecte()){
	$libelleEspace = Auth::estRh() ? "Gestion RH" : "Mon espace";
	$m2lMP->ajouterComposant($m2lMP->creerItemLien("intervenants", $libelleEspace));
	$m2lMP->ajouterComposant($m2lMP->creerItemLien("deconnexion", "Se deconnecter"));
}
else{
	$m2lMP->ajouterComposant($m2lMP->creerItemLien("connexion", "Se connecter"));
}


$menuPrincipalM2L = $m2lMP->creerMenu($_SESSION['m2lMP'],'m2lMP');


include_once dispatcher::dispatch($_SESSION['m2lMP']);
