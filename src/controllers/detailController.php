<?php

use Models\Capsule;

$capsule = new Capsule();
$messageErreur = [];
$InfosCapsule = [];
$dateAjd = date("Y-m-d");

try {
    $capsule->setId($_GET['id']);
    $InfosCapsule = $capsule->getAllById();
} catch (\Exception $e) {
    $messageErreur['id'] = $e->getMessage();
}

function timeLeft($date)
{
	$diff = date_diff(date_create('today'), date_create($date));
	if ($diff->y) return "dans $diff->y an" . ($diff->y > 1 ? 's' : '');
	if ($diff->m) return "dans $diff->m mois";
	return "dans $diff->d jour" . ($diff->d > 1 ? 's' : '');
}



render('detail', false, [
	'messageErreur' => $messageErreur,
    'infosCapsule' => $InfosCapsule,
    'dateajd' => $dateAjd,
]);