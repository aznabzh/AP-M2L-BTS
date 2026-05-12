<?php
require_once 'lib/autoLoader.php';
session_start();

Auth::exigerConnexion();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    http_response_code(404);
    exit('Bulletin introuvable.');
}

$bulletinDao = new BulletinPaieDao();
$contratDao = new ContratDao();
$intervenantDao = new IntervenantDao();

$bulletin = $bulletinDao->findById($id);
if (!$bulletin instanceof BulletinPaie) {
    http_response_code(404);
    exit('Bulletin introuvable.');
}

$contrat = $contratDao->findById($bulletin->contratId);
if (!$contrat instanceof Contrat) {
    http_response_code(404);
    exit('Contrat introuvable.');
}

$intervenant = $intervenantDao->findById($contrat->intervenantId);
if (!$intervenant instanceof Intervenant) {
    http_response_code(404);
    exit('Intervenant introuvable.');
}

$utilisateur = Auth::utilisateur();
if (!Autorisation::peutConsulterBulletins($utilisateur ?? [], $intervenant)) {
    http_response_code(403);
    exit('Acces refuse.');
}

$cheminAbsolu = BulletinFichier::cheminAbsolu($bulletin->cheminStockage);
if (!is_file($cheminAbsolu)) {
    http_response_code(404);
    exit('Le fichier PDF est introuvable.');
}

$nomOriginal = preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($bulletin->nomOriginal));
header('Content-Type: application/pdf');
header('Content-Length: ' . filesize($cheminAbsolu));
header('Content-Disposition: inline; filename="' . $nomOriginal . '"');
readfile($cheminAbsolu);
exit;
