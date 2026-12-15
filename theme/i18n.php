<?php
/**
 * Language helpers. SP_SITE_LANG is the site's main language; on sites with
 * SP_FR_PATH set, pages under that path are French.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function sp_lang() {
	static $l = null;
	if ( null !== $l ) {
		return $l;
	}
	$l = SP_SITE_LANG;
	if ( defined( 'SP_FR_PATH' ) && SP_FR_PATH ) {
		$path = '/' . ltrim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '/', PHP_URL_PATH ), '/' );
		if ( 0 === strpos( $path, SP_FR_PATH ) ) {
			$l = 'fr';
		}
	}
	if ( defined( 'SP_NL_PATH' ) ) {
		$path = '/' . ltrim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '/', PHP_URL_PATH ), '/' );
		if ( 0 === strpos( $path, SP_NL_PATH ) ) {
			$l = 'nl';
		}
	}
	return $l;
}

// Pages for viewers in Spain (Spanish from Spain, not US Latino).
function sp_is_spain() {
	$path = '/' . trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '/', PHP_URL_PATH ), '/' ) . '/';
	return defined( 'SP_SPAIN_PATHS' ) && in_array( $path, SP_SPAIN_PATHS, true );
}

function sp_t( $s ) {
	if ( 'Latino & US channels' === $s && sp_is_spain() ) {
		return 'Canales españoles e internacionales';
	}
	if ( 'Hi! I would like to order IPTV. Can you help me choose a plan?' === $s && sp_is_spain() ) {
		return '¡Hola! Estoy en España y quiero contratar IPTV. ¿Me ayudan a elegir un plan?';
	}
	static $d = null;
	if ( null === $d ) {
		$d = array(
			'fr' => array(
				'Home' => 'Accueil',
				'Skip to content' => 'Aller au contenu',
				'Order now' => 'Commander',
				'Menu' => 'Menu',
				'Get Started' => 'Commander',
				'No contract' => 'Sans contrat',
				' per month' => ' par mois',
				' per device / month' => ' par appareil / mois',
				'1 device' => '1 appareil',
				' devices' => ' appareils',
				'Best value' => 'Meilleur prix',
				'Most channels' => 'Le plus de chaînes',
				'2–4 devices' => '2 à 4 appareils',
				' · 2, 3 or 4 screens at the same time' => ' · 2, 3 ou 4 écrans en même temps',
				'channels' => 'chaînes',
				'1 month' => '1 mois',
				'3 months' => '3 mois',
				'6 months' => '6 mois',
				'12 months' => '12 mois',
				'24 months' => '24 mois',
				'3 years' => '3 ans',
				'12 months, 2 devices' => '12 mois, 2 appareils',
				'12 months, 3 devices' => '12 mois, 3 appareils',
				'12 months, 4 devices' => '12 mois, 4 appareils',
				'55,000+ live channels' => '55 000+ chaînes en direct',
				'Bigger movie & series library' => 'Plus grande vidéothèque de films et séries',
				'Faster, more stable servers' => 'Serveurs plus rapides et plus stables',
				'TV guide (EPG)' => 'Guide télé (EPG)',
				'Sports & PPV included' => 'Sports et PPV inclus',
				'24/7 WhatsApp support' => 'Soutien WhatsApp 24/7',
				'19,000+ live channels' => '19 000+ chaînes en direct',
				'Movies & series on demand' => 'Films et séries sur demande',
				'Canadian & Québec channels' => 'Chaînes canadiennes et québécoises',
				'Prices in US dollars. One-time payment, no automatic renewal. Login sent within minutes of payment. Refund within 7 days if we cannot fix it.' => 'Prix en dollars américains. Paiement unique, aucun renouvellement automatique. Accès envoyé quelques minutes après le paiement. Remboursement sous 7 jours si on ne peut pas réparer.',
				'Order on WhatsApp' => 'Commander sur WhatsApp',
				'Chat on WhatsApp' => 'Écrire sur WhatsApp',
				'See all plans' => 'Voir les forfaits',
				'Order in minutes' => 'Commandez en quelques minutes',
				'Message us on WhatsApp, pay with a secure link and get your login within minutes. We help you set it up. Refund within 7 days if we cannot fix it.' => 'Écrivez-nous sur WhatsApp, payez avec un lien sécurisé et recevez votre accès en quelques minutes. On vous aide à l’installer. Remboursement sous 7 jours si on ne peut pas réparer.',
				'Related guides' => 'Guides liés',
				'Updated' => 'Mis à jour le',
				'support team' => 'équipe de soutien',
				'From $13 · or $4.83/mo yearly' => 'Dès 13 $ · ou 4,83 $/mois à l’année',
				'7-day refund if we cannot fix it' => 'Remboursé sous 7 jours',
				'Reply in 3–5 min' => 'Réponse en 3 à 5 min',
				'No auto-renewal' => 'Aucun renouvellement auto',
				'All plans' => 'Tous les forfaits',
				'Page not found' => 'Page introuvable',
				'Read the guide →' => 'Lire le guide →',
				'Hi! I would like to order IPTV. Can you help me choose a plan?' => 'Bonjour ! Je voudrais commander l’IPTV. Pouvez-vous m’aider à choisir un forfait ?',
				'Hi! I would like to order. I am looking at: ' => 'Bonjour ! Je voudrais commander. Je regarde : ',
				'Hi! I would like the %1$s plan, %2$s ($%3$d). How do I pay?' => 'Bonjour ! Je voudrais le forfait %1$s, %2$s (%3$d $). Comment je paie ?',
				'English' => 'English',
				'Français' => 'Français',
			),
			'nl' => array(
				'Home' => 'Home',
				'Skip to content' => 'Naar de inhoud',
				'Order now' => 'Nu bestellen',
				'Menu' => 'Menu',
				'Get Started' => 'Bestellen',
				'No contract' => 'Geen contract',
				' per month' => ' per maand',
				' per device / month' => ' per apparaat / maand',
				'1 device' => '1 apparaat',
				' devices' => ' apparaten',
				'Best value' => 'Beste prijs',
				'Most channels' => 'Meeste zenders',
				'2–4 devices' => '2 tot 4 apparaten',
				' · 2, 3 or 4 screens at the same time' => ' · 2, 3 of 4 schermen tegelijk',
				'channels' => 'zenders',
				'1 month' => '1 maand',
				'3 months' => '3 maanden',
				'6 months' => '6 maanden',
				'12 months' => '12 maanden',
				'24 months' => '24 maanden',
				'3 years' => '3 jaar',
				'12 months, 2 devices' => '12 maanden, 2 apparaten',
				'12 months, 3 devices' => '12 maanden, 3 apparaten',
				'12 months, 4 devices' => '12 maanden, 4 apparaten',
				'55,000+ live channels' => '55.000+ live zenders',
				'Bigger movie & series library' => 'Grotere bibliotheek met films en series',
				'Faster, more stable servers' => 'Snellere, stabielere servers',
				'TV guide (EPG)' => 'TV-gids (EPG)',
				'Sports & PPV included' => 'Sport en PPV inbegrepen',
				'24/7 WhatsApp support' => '24/7 hulp via WhatsApp',
				'19,000+ live channels' => '19.000+ live zenders',
				'Movies & series on demand' => 'Films en series on demand',
				'Latino & US channels' => 'Nederlandse en internationale zenders',
				'Prices in US dollars. One-time payment, no automatic renewal. Login sent within minutes of payment. Refund within 7 days if we cannot fix it.' => 'Prijzen in Amerikaanse dollars. Eenmalige betaling, geen automatische verlenging. Login binnen enkele minuten na betaling. Geld terug binnen 7 dagen als we het niet kunnen oplossen.',
				'Order on WhatsApp' => 'Bestellen via WhatsApp',
				'Chat on WhatsApp' => 'Stuur ons een WhatsApp',
				'See all plans' => 'Bekijk alle pakketten',
				'Order in minutes' => 'Bestel in een paar minuten',
				'Message us on WhatsApp, pay with a secure link and get your login within minutes. We help you set it up. Refund within 7 days if we cannot fix it.' => 'Stuur ons een WhatsApp, betaal via een veilige link en ontvang je login binnen enkele minuten. We helpen je met installeren. Geld terug binnen 7 dagen als we het niet kunnen oplossen.',
				'Related guides' => 'Gerelateerde gidsen',
				'Updated' => 'Bijgewerkt op',
				'support team' => 'supportteam',
				'From $13 · or $4.83/mo yearly' => 'Vanaf $13 · of $4,83 per maand bij een jaar',
				'7-day refund if we cannot fix it' => '7 dagen geld terug',
				'Reply in 3–5 min' => 'Hulp via WhatsApp',
				'No auto-renewal' => 'Geen automatische verlenging',
				'All plans' => 'Alle pakketten',
				'Page not found' => 'Pagina niet gevonden',
				'Read the guide →' => 'Lees de gids →',
				'Hi! I would like to order IPTV. Can you help me choose a plan?' => 'Hallo! Ik wil graag IPTV bestellen. Kunnen jullie me helpen een pakket te kiezen?',
				'Hi! I would like to order. I am looking at: ' => 'Hallo! Ik wil graag bestellen. Ik bekijk: ',
				'Hi! I would like the %1$s plan, %2$s ($%3$d). How do I pay?' => 'Hallo! Ik wil graag het %1$s-pakket, %2$s ($%3$d). Hoe kan ik betalen?',
			),
			'es' => array(
				'Home' => 'Inicio',
				'Skip to content' => 'Ir al contenido',
				'Order now' => 'Pedir ahora',
				'Menu' => 'Menú',
				'Get Started' => 'Pedir',
				'No contract' => 'Sin contrato',
				' per month' => ' al mes',
				' per device / month' => ' por equipo / mes',
				'1 device' => '1 equipo',
				' devices' => ' equipos',
				'Best value' => 'Mejor precio',
				'Most channels' => 'Más canales',
				'2–4 devices' => '2 a 4 equipos',
				' · 2, 3 or 4 screens at the same time' => ' · 2, 3 o 4 pantallas a la vez',
				'channels' => 'canales',
				'1 month' => '1 mes',
				'3 months' => '3 meses',
				'6 months' => '6 meses',
				'12 months' => '12 meses',
				'24 months' => '24 meses',
				'3 years' => '3 años',
				'12 months, 2 devices' => '12 meses, 2 equipos',
				'12 months, 3 devices' => '12 meses, 3 equipos',
				'12 months, 4 devices' => '12 meses, 4 equipos',
				'55,000+ live channels' => '55,000+ canales en vivo',
				'Bigger movie & series library' => 'Más películas y series',
				'Faster, more stable servers' => 'Servidores más rápidos y estables',
				'TV guide (EPG)' => 'Guía de TV (EPG)',
				'Sports & PPV included' => 'Deportes y PPV incluidos',
				'24/7 WhatsApp support' => 'Soporte por WhatsApp 24/7',
				'19,000+ live channels' => '19,000+ canales en vivo',
				'Movies & series on demand' => 'Películas y series a la carta',
				'Latino & US channels' => 'Canales latinos y de USA',
				'Prices in US dollars. One-time payment, no automatic renewal. Login sent within minutes of payment. Refund within 7 days if we cannot fix it.' => 'Precios en dólares (USD). Un solo pago, sin renovación automática. Acceso enviado minutos después del pago. Reembolso en 7 días si no podemos solucionarlo.',
				'Order on WhatsApp' => 'Pedir por WhatsApp',
				'Chat on WhatsApp' => 'Escríbenos por WhatsApp',
				'See all plans' => 'Ver los planes',
				'Order in minutes' => 'Contrata en minutos',
				'Message us on WhatsApp, pay with a secure link and get your login within minutes. We help you set it up. Refund within 7 days if we cannot fix it.' => 'Escríbenos por WhatsApp, paga con un enlace seguro y recibe tu acceso en minutos. Te ayudamos a instalarlo. Reembolso en 7 días si no podemos solucionarlo.',
				'Related guides' => 'Guías relacionadas',
				'Updated' => 'Actualizado el',
				'support team' => 'equipo de soporte',
				'From $13 · or $4.83/mo yearly' => 'Desde $13 · o $4.83 al mes en el plan anual',
				'7-day refund if we cannot fix it' => 'Reembolso en 7 días',
				'Reply in 3–5 min' => 'Respuesta en 3 a 5 min',
				'No auto-renewal' => 'Sin renovación automática',
				'All plans' => 'Todos los planes',
				'Page not found' => 'Página no encontrada',
				'Read the guide →' => 'Leer la guía →',
				'Hi! I would like to order IPTV. Can you help me choose a plan?' => '¡Hola! Quiero contratar IPTV. ¿Me ayudan a elegir un plan?',
				'Hi! I would like to order. I am looking at: ' => '¡Hola! Quiero contratar. Estoy viendo: ',
				'Hi! I would like the %1$s plan, %2$s ($%3$d). How do I pay?' => '¡Hola! Quiero el plan %1$s, %2$s ($%3$d). ¿Cómo pago?',
			),
		);
	}
	$l = sp_lang();
	return ( 'en' !== $l && isset( $d[ $l ][ $s ] ) ) ? $d[ $l ][ $s ] : $s;
}

function sp_home_url() {
	if ( 'nl' === sp_lang() ) {
		return home_url( SP_NL_PATH );
	}
	return ( 'fr' === sp_lang() && defined( 'SP_FR_PATH' ) ) ? home_url( SP_FR_PATH ) : home_url( '/' );
}

function sp_plans_url() {
	if ( 'nl' === sp_lang() ) {
		return home_url( SP_NL_PATH );
	}
	if ( sp_is_spain() ) {
		return home_url( '/iptv-espana/' );
	}
	return home_url( 'fr' === sp_lang() ? SP_PLANS_PATH_FR : SP_PLANS_PATH );
}

add_filter( 'language_attributes', function ( $out ) {
	$map = array( 'en' => SP_EN_LOCALE, 'fr' => 'fr-CA', 'es' => sp_is_spain() ? 'es-ES' : 'es-US', 'nl' => 'nl-NL' );
	return preg_replace( '/lang="[^"]*"/', 'lang="' . $map[ sp_lang() ] . '"', $out );
} );

// hreflang between English and French pages that are translations of each other.
add_action( 'wp_head', function () {
	if ( ! defined( 'SP_HREFLANG' ) || ! is_singular() && ! is_front_page() ) {
		return;
	}
	$path = '/' . trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '/', PHP_URL_PATH ), '/' ) . '/';
	$path = '//' === $path ? '/' : $path;
	foreach ( SP_HREFLANG as $pair ) {
		if ( in_array( $path, $pair, true ) ) {
			echo '<link rel="alternate" hreflang="en-CA" href="' . esc_url( home_url( $pair[0] ) ) . '">' . "\n";
			echo '<link rel="alternate" hreflang="fr-CA" href="' . esc_url( home_url( $pair[1] ) ) . '">' . "\n";
			echo '<link rel="alternate" hreflang="x-default" href="' . esc_url( home_url( $pair[0] ) ) . '">' . "\n";
			return;
		}
	}
}, 2 );
