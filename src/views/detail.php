<?php ob_start() ?>

<section class="PageDetail">
    <div class="header">
        <h1>Mon premier jour de cours</h1>
    </div>
    <div class="infos">
        <p><span>Auteur :</span> Lina</p>
        <p><span>Pour :</span> Camille</p>
        <p><span>Thème :</span> Souvenir</p>
    </div>
    <div class="message">
        <h3>Message</h3>
        <p>Je ne connais encore personne et j'ai peur de ne pas suivre. Quand tu liras ce message, tu auras sûrement fait des progrès énormes.</p>
    </div>
    <p class="dateCreation"><span>Créer le :</span> 11 / 08 / 2026</p>
</section>




<?php
render('default', true, [
	'title' => 'Detail',
	'css' => 'pages/detail',
	'content' => ob_get_clean(),
]);
?>