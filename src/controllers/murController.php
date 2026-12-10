<?php

use Models\Capsule;

$capsule = new Capsule();
$dateAjd = date("Y-m-d");
$messageErreur = [];
$capsules = [];


if (empty($_GET['destinataire']) && empty($_GET['ouverture'])){
    $capsules = $capsule->getAll();
}else{
    try {
        $capsule->setDestinataire($_GET['destinataire']);
    } catch (Exception $e) {
        $messageErreur['destinataire'] = $e->getMessage();
    }

    try {
        $capsule->setDateajd($_GET['ouverture']);
    } catch (Exception $e) {
        $messageErreur['ouverture'] = $e->getMessage();
    }

    $capsules = $capsule->getWithFiltre();
    if(empty($capsules)){
        $messageErreur['vide'] = "Nous avons rien trouver";
    }
}

function timeLeft($date)
{
	$diff = date_diff(date_create('today'), date_create($date));
	if ($diff->y) return "dans $diff->y an" . ($diff->y > 1 ? 's' : '');
	if ($diff->m) return "dans $diff->m mois";
	return "dans $diff->d jour" . ($diff->d > 1 ? 's' : '');
}


render('mur', false, [
    'destinataire' => $capsule->getAll(),
	'capsules' => $capsules,
    'datejour' => $dateAjd,
    'message' => $messageErreur

]);