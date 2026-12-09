<?php ob_start() ?>

<section>
	<article class="Accueil">
		<div class="logoAccueil">
			<img class="imageLogoAccueil" src="assets/images/prime-time.png" alt="">
		</div>
		<div class="Text">
			<h1>Bienvenue sur la capsule temporelle</h1>
			<p>L’objectif est simple, vous pouvez envoyez un message a une personne de votre entourage, cette personne ne pourras ouvrire votre message seulement a partir de la date que vous aurez fixer prealablement.</p>
			<p>Avant cette date ce message resteras scelle avec un minuteur dessus montrant le temps restant avant l’ouverture de ce message.</p>
		</div>
		<div class="boutons">
			<a href="formulaire"><div class="BoutonPrincipale">Envoyer une capsule</div></a>
			<a href="mur"><div class="BoutonSecondaire">Voir les capsule</div></a>
		</div>
	</article>
</section>

<?php
render('default', true, [
	'title' => 'Acceuil',
	'css' => 'pages/index',
	'content' => ob_get_clean(),
]);
?>