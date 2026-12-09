<?php ob_start() ?>

<section class="PageFormulaire">
	<div class="header">
		<h1>Créer votre capsule</h1>
		<p>Voici l'endroit ou toutes les capsules sont créer, Créez maintenant votre capsule personnaliser.</p>
	</div>
	<h2>Formulaire</h2>
	<form action="" method="POST">
		<div class="champ">
			<label for="titre"><span>Titre</span></label>
			<input type="text" id="titre" name="titre" required>
		</div>
		<div class="champ">
			<label for="auteur"><span>Auteur</span></label>
			<input type="text" id="auteur" name="auteur" required>
		</div>
		<div class="champ">
			<label for="destinataire"><span>Destinataire</span></label>
			<input type="text" id="destinataire" name="destinataire" required>
		</div>
		<div class="champ">
			<label for="date_ouverture"><span>Date d'ouverture</span></label>
			<input type="date" id="date_ouverture" name="date_ouverture" required>
		</div>
		<div class="champ">
			<label for="theme"><span>Theme</span></label>
			<input type="text" id="theme" name="theme" required>
		</div>
		<div class="champ">
			<label for="message"><span>Message</span></label>
			<textarea id="message" name="message" required></textarea>
		</div>
		<button type="submit" class="BoutonPrincipale">Creer la capsule</button>
	</form>
</section>

<?php
render('default', true, [
	'title' => 'Formulaire',
	'css' => 'pages/formulaire',
	'content' => ob_get_clean(),
]);
?>