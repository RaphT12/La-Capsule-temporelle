<?php ob_start() ?>

<?php if($messageErreur != [] && array_key_exists('id', $messageErreur)): ?>
    <div class="messageErreur">
        <p><?= $messageErreur['id'] ?></p>
    </div>
<?php else: ?>
    <section class="PageDetail">
        <div class="header">
            <h1><?= $infosCapsule['titre'] ?></h1>
        </div>
        <div class="infos">
            <p><span>Auteur : </span><?= $infosCapsule['auteur'] ?></p>
            <p><span>Pour : </span><?= $infosCapsule['destinataire'] ?></p>
            <p><span>Thème : </span><?= $infosCapsule['nom_theme'] ?></p>
        </div>
        <div class="message">
            <h3>Message</h3>
            <?php if($infosCapsule['date_ouverture'] > $dateajd): ?>
                <div class="MessageBloquer">
                    <img src="assets/images/cadenas.png" alt="Cadenas">
                    <p>Le message seras disponible dans <?= timeLeft($infosCapsule['date_ouverture'])?></p>
                </div>
            <?php else: ?>   
                <p><?= $infosCapsule['message'] ?></p>
            <?php endif ?>
        </div>
        <p class="dateCreation"><span>Créer le : </span><?= mb_substr($infosCapsule['date_creation'], 0, 10) ?></p>
    </section>
<?php endif ?>




<?php
render('default', true, [
	'title' => 'Detail',
	'css' => 'pages/detail',
	'content' => ob_get_clean(),
]);
?>