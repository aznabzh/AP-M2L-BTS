<?php
Auth::deconnecter();
FlashMessage::set('success', 'Deconnexion effectuee.');
header('Location: index.php?m2lMP=connexion');
exit;
