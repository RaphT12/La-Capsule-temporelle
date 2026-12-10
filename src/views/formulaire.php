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
			<input type="text" id="titre" name="titre">
			<?php if($messageErreur != [] && array_key_exists('titre', $messageErreur)): ?>
				<p><?= $messageErreur['titre'] ?></p>
			<?php endif ?>
		</div>
		<div class="champ">
			<label for="auteur"><span>Auteur</span></label>
			<input type="text" id="auteur" name="auteur">
			<?php if($messageErreur != [] && array_key_exists('auteur', $messageErreur)): ?>
				<p><?= $messageErreur['auteur'] ?></p>
			<?php endif ?>
		</div>
		<div class="champ">
			<label for="destinataire"><span>Destinataire</span></label>
			<input type="text" id="destinataire" name="destinataire">
			<?php if($messageErreur != [] && array_key_exists('destinataire', $messageErreur)): ?>
				<p><?= $messageErreur['destinataire'] ?></p>
			<?php endif ?>
		</div>
		<div class="champ">
			<label for="date_ouverture"><span>Date d'ouverture</span></label>
			<input type="date" id="date_ouverture" name="date_ouverture">
			<?php if($messageErreur != [] && array_key_exists('date_ouverture', $messageErreur)): ?>
				<p><?= $messageErreur['date_ouverture'] ?></p>
			<?php endif ?>
		</div>
		<div class="champ">
			<label for="theme"><span>Theme</span></label>
			<select name="theme" id="theme">
				<option value="">Choisire un theme</option>
				<?php foreach($themes as $theme): ?>
					<option value="<?= $theme['id_theme'] ?>"><?= $theme['nom_theme'] ?></option>
				<?php endforeach ?>
			</select>
			<?php if($messageErreur != [] && array_key_exists('theme', $messageErreur)): ?>
				<p><?= $messageErreur['theme'] ?></p>
			<?php endif ?>
		</div>
		<div class="champ">
			<label for="message"><span>Message</span></label>
			<textarea id="message" name="message"></textarea>
			<?php if($messageErreur != [] && array_key_exists('message', $messageErreur)): ?>
				<p><?= $messageErreur['message'] ?></p>
			<?php endif ?>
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