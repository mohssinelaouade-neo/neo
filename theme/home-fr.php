<?php
/* Page d'accueil en français (/fr/), chargée par page.php. */
$u = function ( $id, $w = 700 ) {
	return 'https://images.unsplash.com/photo-' . $id . '?w=' . $w . '&q=70&auto=format&fit=crop';
};
?>
<section class="hero">
	<div class="wrap">
		<h1 class="rise">IPTV Québec <em>Testez votre accès avant de payer</em></h1>
		<p class="lead rise d1">Le hockey du Canadien, vos chaînes québécoises et canadiennes, les sports et la télé à la carte sur votre télé, votre Fire TV Stick ou votre cellulaire. Écrivez-nous sur WhatsApp, recevez votre accès d’abord, et payez seulement quand tout joue. In English: <a href="<?php echo esc_url( home_url( '/' ) ); ?>">IPTV Canada</a>.</p>
		<div class="actions rise d2">
			<a class="btn btn-green" href="<?php echo esc_url( sp_wa_url( 'Bonjour! Je suis au Québec et je voudrais un accès IPTV. Est-ce que je peux tester d’abord?' ) ); ?>" rel="nofollow">Recevoir mon accès</a>
			<a class="btn btn-green" href="#forfaits">Forfaits dès 13 $</a>
		</div>
		<div class="assure rise d3"><span>Prix en dollars américains</span><span>Accès d’abord, paiement ensuite</span><span>Aucun renouvellement</span></div>
	</div>
</section>

<section class="sec--tight" style="padding-top:6px">
	<div class="wrap">
		<div class="marks" aria-label="Ce qui est inclus">
			<span class="mark m1">hockey</span>
			<span class="mark m2">PPV</span>
			<span class="mark m3">QUÉBEC</span>
			<span class="mark m4">EPG</span>
			<span class="mark m5">◉ rattrapage</span>
			<span class="mark m6">FILMS</span>
			<span class="mark m7">séries &amp; jeunesse</span>
		</div>
		<div class="badges" aria-label="Ligues et événements">
			<?php
			$lg = array(
				array( 'LNH', 'Le Canadien', '1545471977-94cac22e71ed', 'Joueurs de hockey sur la glace' ),
				array( 'LCF', 'Les Alouettes', '1522778526097-ce0a22ceb253', 'Stade de football' ),
				array( 'NBA', 'Raptors', '1765924705648-9a0731ac5202', 'Match de basketball dans un aréna' ),
				array( 'MLB', 'Blue Jays', '1785627941142-9c23e32bff03', 'Stade de baseball le soir' ),
				array( 'MLS', 'CF Montréal', '1679391029864-d46f366a456b', 'Stade de soccer rempli' ),
				array( 'UFC', 'PPV inclus', '1546711076-85a7923432ab', 'Deux combattants dans un ring' ),
				array( 'Boxe', 'Soirées de combat', '1495555687398-3f50d6e79e1e', 'Deux boxeurs' ),
				array( 'Soccer', 'Ligues d’Europe', '1434648957308-5e6a859697e8', 'Partisans au soccer' ),
				array( 'Tennis', 'Grands Chelems', '1767437900523-ef9bfc60a541', 'Stade de tennis' ),
			);
			foreach ( $lg as $l ) {
				echo '<div class="badge" title="' . esc_attr( $l[0] . ' : ' . $l[1] ) . '"><i class="ph"><img src="' . esc_url( $u( $l[2], 200 ) ) . '" alt="' . esc_attr( $l[3] ) . '" loading="lazy" decoding="async" width="104" height="104"><b>' . esc_html( $l[0] ) . '</b></i><small>' . esc_html( $l[1] ) . '</small></div>';
			}
			?>
		</div>
	</div>
</section>

<section class="sec">
	<div class="wrap split">
		<div class="art-col">
			<div class="photo-blob"><img src="<?php echo esc_url( $u( '1553525553-f373087438be', 1000 ) ); ?>" alt="Rue enneigée à Montréal en hiver" loading="lazy" decoding="async" width="1000" height="560"></div>
		</div>
		<div>
			<span class="kicker"><span class="dot-live"></span> Pensé pour le Québec</span>
			<h2>La télé québécoise, sans câble et sans contrat</h2>
			<p>Un seul accès IPTV Québec vous donne les chaînes québécoises et canadiennes, les sports et la télé à la carte, en français et en anglais. Ça fonctionne avec l’internet que vous payez déjà à Vidéotron, Bell ou un autre fournisseur.</p>
			<ul class="checks">
				<li>Chaînes en français : demandez la liste exacte et testez-les avant de payer</li>
				<li>Hockey, LCF, soccer, UFC et boxe</li>
				<li>Films et séries sur demande</li>
				<li>Une chaîne manque? Dites-le-nous, on vérifie avant que vous payiez</li>
			</ul>
			<a class="btn btn-green" href="<?php echo esc_url( home_url( '/fr/forfaits-iptv-quebec/' ) ); ?>">Voir les forfaits IPTV Québec</a>
		</div>
	</div>
</section>

<section class="sec" id="forfaits">
	<div class="wrap">
		<div class="sec-head"><span class="kicker">Forfaits · USD</span><h2>Forfaits IPTV Québec</h2><p>Un seul paiement, rien ne se renouvelle. Standard convient à la plupart des foyers; Elite ajoute beaucoup plus de chaînes internationales. Votre banque ou PayPal convertit le prix en dollars canadiens.</p></div>
		<?php echo do_shortcode( '[sp_plans]' ); ?>
	</div>
</section>

<section class="sec">
	<div class="wrap start">
		<div>
			<span class="kicker">Comment commander</span>
			<h2>L’accès d’abord. Le paiement ensuite.</h2>
			<p>La plupart des vendeurs IPTV au Québec demandent de payer d’abord. Nous, c’est l’inverse : vous ajoutez l’accès sur votre télé, vous vérifiez le hockey, vos chaînes et le guide, puis vous payez.</p>
			<div class="photo-tv"><img src="<?php echo esc_url( $u( '1461151304267-38535e780c79', 900 ) ); ?>" alt="Télé à écran plat dans un salon" loading="lazy" decoding="async" width="900" height="560"></div>
		</div>
		<div class="steps-box">
			<ol>
				<li><div><strong>Écrivez-nous</strong><span>Sur WhatsApp. On répond habituellement en 3 à 5 minutes.</span></div></li>
				<li><div><strong>Recevez votre accès</strong><span>Adresse du serveur, nom d’utilisateur et mot de passe.</span></div></li>
				<li><div><strong>Testez sur votre télé</strong><span>Hockey, chaînes québécoises, guide et films.</span></div></li>
				<li><div><strong>Puis payez</strong><span>Un lien de paiement sécurisé. On fixe votre date de fin.</span></div></li>
			</ol>
		</div>
	</div>
</section>

<section class="sec">
	<div class="wrap">
		<div class="sec-head"><span class="kicker">Partout au Québec</span><h2>IPTV dans votre région</h2></div>
		<div class="engage">
			<?php
			$c = array(
				array( 'local', 'IPTV Montréal', 'Le Canadien, CF Montréal et vos chaînes locales.', '/fr/iptv-montreal/' ),
				array( 'globe', 'Meilleur IPTV au Québec', 'Comment choisir un fournisseur fiable, sans payer d’avance.', '/fr/meilleur-iptv-quebec/' ),
				array( 'tools', 'Guide d’installation', 'Fire TV Stick, Android TV, Samsung, LG et cellulaire.', '/fr/guide-installation-iptv/' ),
				array( 'chat', 'Questions fréquentes', 'Prix, appareils, paiement et renouvellement.', '/fr/faq-iptv-quebec/' ),
				array( 'globe', 'IPTV France', 'Vous êtes en France ? Chaînes françaises et foot, accès d’abord.', '/fr/iptv-france/' ),
			);
			foreach ( $c as $x ) {
				echo '<a class="eng" href="' . esc_url( home_url( $x[3] ) ) . '" style="color:inherit"><i>' . sp_icon( $x[0] ) . '</i><h3>' . esc_html( $x[1] ) . '</h3><p>' . esc_html( $x[2] ) . '</p></a>';
			}
			?>
		</div>
	</div>
</section>

<section class="sec">
	<div class="wrap">
		<div class="sec-head"><span class="kicker">Comparaison honnête</span><h2>Câble ou IPTV au Québec</h2></div>
		<div class="table-scroll"><table class="compare">
			<thead><tr><th></th><th>Câble / satellite</th><th>Notre IPTV Québec</th></tr></thead>
			<tbody>
				<tr><td>Coût par mois</td><td>Une grosse facture, plus la location du terminal</td><td>Dès 4,83 $ US par mois avec le forfait 12 mois</td></tr>
				<tr><td>Contrat</td><td>Souvent 1 ou 2 ans</td><td>Aucun, rien ne se renouvelle</td></tr>
				<tr><td>Sports et PPV</td><td>Forfaits sports en extra</td><td>Inclus dans les deux forfaits</td></tr>
				<tr><td>Essayer avant de payer</td><td>Non</td><td>Oui, l’accès d’abord</td></tr>
			</tbody>
		</table></div>
	</div>
</section>

<section class="sec">
	<div class="wrap">
		<div class="sec-head"><span class="kicker">FAQ</span><h2>Questions sur l’IPTV au Québec</h2><p>Votre question n’y est pas? Écrivez-nous sur WhatsApp, 24/7.</p></div>
		<div class="faq-split">
			<div class="faq-art"><img src="<?php echo esc_url( $u( '1758691031515-d63bfda8e66e', 1000 ) ); ?>" alt="Couple qui rit devant la télé" loading="lazy" decoding="async" width="1000" height="560"></div>
			<div class="faq-box"><?php echo do_shortcode( '[sp_faq]' ); ?></div>
		</div>
		<?php echo do_shortcode( '[sp_cta]' ); ?>
	</div>
</section>
