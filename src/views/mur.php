<?php ob_start() ?>

<section>
	<article class="PageMur">
		<div class="header">
			<h1>Le Mur</h1>
			<p>Voici l’endroit ou toutes les capsules sont entreposer, cherchez celle qui vous est destinée.</p>
		</div>
		<div class="ListeDesCapsule">
			<h2>Les capsules</h2>
			<div class="capsules">

				<!-- ferme -->
				<a href="detail">
					<div class="capsule ferme">
						<div class="contenuCapsuleFerme">
							<div class="TitreTheme">
								<p><span>Mon premier jour ...</span> | Souvenir</p>
							</div>
							<div class="Cadenas">
								<img src="assets/images/cadenas.png" alt="Cadenas">
								<p>12 JOURS</p>
							</div>
							<div class="AuteurDest">
								<p><span>Lina</span> | Camille</p>
							</div>
						</div>
					</div>
				</a>

				<!-- ouvert -->
				<a href="detail">
					<div class="capsule ouvert">
						<div class="contenuCapsuleOuvert">
							<div class="haut">
								<div class="infosCard">
									<p><span>Es-tu devenu ... ?</span> | Objectif</p>
									<p><span>Hugo</span> | Kévin</p>
								</div>
								<div class="cadenaOuvert">
									<img class="cadenasOuvert" src="assets/images/cadenas-ouvert.png" alt="Cadenas">
								</div>
							</div>
							<div class="bas">
								<p>Ton objectif était de décrocher un stage en développement web. Dis-moi ...</p>
							</div>
						</div>
					</div>
				</a>

				<!-- ferme -->
				<a href="detail">
					<div class="capsule ferme">
						<div class="contenuCapsuleFerme">
							<div class="TitreTheme">
								<p><span>Pari sur le projet</span> | Défis</p>
							</div>
							<div class="Cadenas">
								<img src="assets/images/cadenas.png" alt="Cadenas">
								<p>12 JOURS</p>
							</div>
							<div class="AuteurDest">
								<p><span>Emma</span> | Tom</p>
							</div>
						</div>
					</div>
				</a>

				<!-- ouvert -->
				<a href="detail">
					<div class="capsule ouvert">
						<div class="contenuCapsuleOuvert">
							<div class="haut">
								<div class="infosCard">
									<p><span>La blague du ...</span> | Humour</p>
									<p><span>Tom</span> | Ines</p>
								</div>
								<div class="cadenaOuvert">
									<img class="cadenasOuvert" src="assets/images/cadenas-ouvert.png" alt="Cadenas">
								</div>
							</div>
							<div class="bas">
								<p>Tu te souviens du jour où le projecteur a affiché les mauvaises ...</p>
							</div>
						</div>
					</div>
				</a>


				<!-- ferme -->
				<a href="detail">
					<div class="capsule ferme">
						<div class="contenuCapsuleFerme">
							<div class="TitreTheme">
								<p><span>Merci pour vos cours</span> | Souvenir</p>
							</div>
							<div class="Cadenas">
								<img src="assets/images/cadenas.png" alt="Cadenas">
								<p>12 JOURS</p>
							</div>
							<div class="AuteurDest">
								<p><span>Nina</span> | Monsieur Lambert</p>
							</div>
						</div>
					</div>
				</a>

				<!-- ouvert -->
				<a href="detail">
					<div class="capsule ouvert">
						<div class="contenuCapsuleOuvert">
							<div class="haut">
								<div class="infosCard">
									<p><span>Ce que j'espère de toi</span> | Defis</p>
									<p><span>Yanis</span> | Sarah</p>
								</div>
								<div class="cadenaOuvert">
									<img class="cadenasOuvert" src="assets/images/cadenas-ouvert.png" alt="Cadenas">
								</div>
							</div>
							<div class="bas">
								<p>J'espère que tu auras réalisé ton rêve de voyager avant tes trente ans.</p>
							</div>
						</div>
					</div>
				</a>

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