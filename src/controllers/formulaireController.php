<?php

use Models\Capsule;
use Models\Theme;

$capsule = new Capsule();
$theme = new Theme();
$messageErreur = [];

if(!empty($_POST)){

    try {
        $capsule->setTitre($_POST['titre']);
    } catch (Exception $e) {
        $messageErreur['titre'] = $e->getMessage();
    }

    try {
        $capsule->setAuteur($_POST['auteur']);
    } catch (Exception $e) {
        $messageErreur['auteur'] = $e->getMessage();
    }

    try {
        $capsule->setDestinataire($_POST['destinataire']);
    } catch (Exception $e) {
        $messageErreur['destinataire'] = $e->getMessage();
    }

    try {
        $capsule->setDateOuverture($_POST['date_ouverture']);
    } catch (Exception $e) {
        $messageErreur['date_ouverture'] = $e->getMessage();
    }

    try {
        $capsule->setIdTheme($_POST['theme']);
    } catch (Exception $e) {
        $messageErreur['theme'] = $e->getMessage();
    }

    try {
        $capsule->setText($_POST['message']);
    } catch (Exception $e) {
        $messageErreur['message'] = $e->getMessage();
    }

    if(empty($messageErreur)){
        $capsule->creatCapsule();
        redirectTo("mur");
    }



}



render('formulaire', false, [
	'messageErreur' => $messageErreur,
    'themes' => $theme->getAll(),
]);