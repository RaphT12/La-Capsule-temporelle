<?php ob_start() ?>

<section>
	<article class="PageMur">
		<div class="header">
			<h1>Le Mur</h1>
			<p>Voici l’endroit ou toutes les capsules sont entreposer, cherchez celle qui vous est destinée.</p>
		</div>
		<div class="ListeDesCapsule">
			<div class="formulaireTrie">
				<form action="" method="get">
					<div class="champ">
						<label for="destinataire">Destinataire</label>
						<select name="destinataire" id="destinataire">
							<option value="">Choisire un destinataire</option>
							<?php foreach($destinataire as $capsule): ?>
								<option value=<?= $capsule['destinataire'] ?>><?= $capsule['destinataire'] ?></option>
							<?php endforeach ?>
						</select>
					</div>
					<div class="champ">
						<label for="ouverture">Date ouverture</label>
						<select name="ouverture" id="ouverture">
							<option value="">Choisire un etat</option>
							<option value="ouvert">Ouvert</option>
							<option value="fermee">Fermée</option>
						</select>		
					</div>
					<div class="champ boutons">
						<button class='BoutonPrincipale' type="submit" class="BoutonTrie">Trier</button>
						<a href="mur"><div class='BoutonSecondaire'>Reload</div></a>
					</div>
				</form>
			</div>
			<h2>Les capsules</h2>
			<div class="capsules">
				<?php if(!empty($message) && array_key_exists('vide', $message)): ?>
					<div class="messageErreur">
						<p><?= $message['vide'] ?></p>
					</div>
				<?php endif ?>
				<?php foreach($capsules as $capsule): ?>
					<?php if($capsule['date_ouverture'] > $datejour): ?>
						<a href="detail?id=<?= $capsule['id_capsule'] ?>">
							<div class="capsule ferme">
								<div class="contenuCapsuleFerme">
									<div class="cadenasInfo scelle">
										<img src="assets/images/cadenas.png" alt="Cadenas">
										<p><?= timeLeft($capsule['date_ouverture'])?></p>
									</div>
									<div class="themeCard">
										<p><?= $capsule["nom_theme"] ?></p>
									</div>
									<div class="titre">
										<h3><?= $capsule['titre'] ?></h3>
									</div>
									<div class="footerCard">
										<div class="separation"></div>
										<p><span>De</span> <?= $capsule['auteur'] ?> | <span>Pour</span> <?= $capsule['destinataire'] ?></p>
									</div>
								</div>
							</div>
						</a>
					<?php else: ?>
						<a href="detail?id=<?= $capsule['id_capsule'] ?>">
							<div class="capsule ouverte">
								<div class="contenuCapsuleOuvert">
									<div class="cadenasInfo ouvert">
										<img src="assets/images/cadenas-ouvert.png" alt="Cadenas">
										<p>OUVERT</p>
									</div>
									<div class="themeCard">
										<p><?= $capsule["nom_theme"] ?></p>
									</div>
									<div class="titre">
										<h3><?= $capsule["titre"] ?></h3>
										<P><?= mb_substr($capsule['message'], 0, 40) ?>...</P>
									</div>
									<div class="footerCard">
										<div class="separation"></div>
										<p><span>De</span> <?= $capsule['auteur'] ?> | <span>Pour</span> <?= $capsule['destinataire'] ?></p>
									</div>
								</div>
							</div>
						</a>
					<?php endif ?>
				<?php endforeach ?>
			</div>
		</div>
	</article>
</section>

<?php
render('default', true, [
	'title' => 'Mur',
	'css' => 'pages/mur',
	'content' => ob_get_clean(),
]);
?>