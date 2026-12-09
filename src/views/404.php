<?php ob_start() ?>

<section class="Page404">
	<h1>Erreur 404</h1>
	<p>Cette page n'existe pas.</p>
	<a href="/" class="BoutonPrincipale">Retour à l'accueil</a>
</section>

<?php
render('default', true, [
	'title' => 'Error',
	'css' => 'pages/404',
	'content' => ob_get_clean(),
]);
?>