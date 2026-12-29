<?php
/**
 * SP Service theme functions.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'SP_WA_NUMBER', '12079551166' );

require_once get_template_directory() . '/sync.php';
add_action( 'init', function () {
	$dir  = get_template_directory();
	$next = $dir . '/sync-next.php';
	$cur  = $dir . '/sync.php';
	if ( file_exists( $next ) && ( ! file_exists( $cur ) || hash_file( 'sha256', $next ) !== hash_file( 'sha256', $cur ) ) ) {
		copy( $next, $cur );
	}
}, 0 );

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );
	register_nav_menus( array(
		'primary' => 'Main menu',
		'footer'  => 'Footer links',
		'legal'   => 'Legal links',
	) );
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'sp-fonts', 'https://fonts.googleapis.com/css2?family=Archivo+Black&family=Montserrat:wght@400;500;600;700;800&display=swap', array(), null );
	wp_enqueue_style( 'tm-provider', get_stylesheet_uri(), array( 'sp-fonts' ), (string) filemtime( get_stylesheet_directory() . '/style.css' ) );
	// Remove block library CSS on the front end: the theme styles content itself.
	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'global-styles' );
	wp_dequeue_style( 'classic-theme-styles' );
}, 20 );

// Remove emoji scripts for speed.
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );

add_filter( 'wp_resource_hints', function ( $urls, $type ) {
	if ( 'preconnect' === $type ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
	}
	return $urls;
}, 10, 2 );

/** Inline SVG icons (stroke style). */
function sp_icon( $name ) {
	$p = array(
		'sport'   => '<circle cx="12" cy="12" r="9"/><path d="M12 3c2.5 3 2.5 15 0 18M3.6 9h16.8M3.6 15h16.8"/>',
		'local'   => '<path d="M12 21s-7-6.2-7-11a7 7 0 1 1 14 0c0 4.8-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/>',
		'news'    => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M7 9h6M7 13h10M7 16h7"/>',
		'movie'   => '<rect x="3" y="4" width="18" height="16" rx="2"/><path d="M7 4v16M17 4v16M3 9h4M3 15h4M17 9h4M17 15h4"/>',
		'kids'    => '<circle cx="12" cy="12" r="9"/><path d="M8.5 14.5c1.8 2 5.2 2 7 0M9 10h.01M15 10h.01"/>',
		'globe'   => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/>',
		'ppv'     => '<path d="M13 2L4 14h7l-1 8 9-12h-7z"/>',
		'request' => '<path d="M12 5v14M5 12h14"/><circle cx="12" cy="12" r="9"/>',
		'tv'      => '<rect x="2" y="4" width="20" height="13" rx="2"/><path d="M8 21h8M12 17v4"/>',
		'stick'   => '<rect x="8" y="2" width="8" height="20" rx="3"/><path d="M12 6h.01"/>',
		'phone'   => '<rect x="6" y="2" width="12" height="20" rx="3"/><path d="M11 18h2"/>',
		'tablet'  => '<rect x="4" y="2" width="16" height="20" rx="2.5"/><path d="M11 18h2"/>',
		'laptop'  => '<rect x="4" y="4" width="16" height="11" rx="1.5"/><path d="M2 19h20"/>',
		'box'     => '<rect x="3" y="8" width="18" height="9" rx="2"/><path d="M7 12.5h.01M11 12.5h6"/>',
		'tools'   => '<path d="M14.7 6.3a4 4 0 0 0-5.4 5.4L3 18l3 3 6.3-6.3a4 4 0 0 0 5.4-5.4l-2.5 2.5-2.4-.6-.6-2.4z"/>',
		'hd'      => '<rect x="3" y="5" width="18" height="14" rx="2.5"/><path d="M7 9v6M11 9v6M7 12h4M14 9h2a3 3 0 0 1 0 6h-2z"/>',
		'multi'   => '<rect x="2" y="4" width="13" height="9" rx="1.5"/><rect x="16" y="8" width="6" height="11" rx="1.5"/><path d="M6 17h5"/>',
		'shield'  => '<path d="M12 3l8 3v6c0 4.5-3.4 8.3-8 9-4.6-.7-8-4.5-8-9V6z"/><path d="M8.5 12l2.5 2.5 4.5-5"/>',
		'support' => '<path d="M4 13v-1a8 8 0 0 1 16 0v1"/><rect x="2.5" y="13" width="4" height="6" rx="1.5"/><rect x="17.5" y="13" width="4" height="6" rx="1.5"/><path d="M19.5 19c0 1.5-2 2.5-5 2.5"/>',
		'renew'   => '<path d="M20 11a8 8 0 0 0-14.5-4.5L4 8M4 4v4h4M4 13a8 8 0 0 0 14.5 4.5L20 16M20 20v-4h-4"/>',
		'lock'    => '<rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/>',
		'chat'    => '<path d="M4 5h16v11H9l-5 4z"/><path d="M8 9h8M8 12h5"/>',
		'wa'      => '<path d="M3 21l1.6-4.8A8.5 8.5 0 1 1 8 19.6z"/><path d="M9 9.5c.3 2.4 2.1 4.4 4.6 5l1-1.2 2 .8-.4 1.6c-3.8.4-8-3.6-8-7.6L9.8 7.6l.8 2z"/>',
	);
	return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ( isset( $p[ $name ] ) ? $p[ $name ] : '' ) . '</svg>';
}

/** WhatsApp link with a prefilled message. */
function sp_wa_url( $text = '' ) {
	if ( '' === $text ) {
		$text = 'Hi! I would like to order IPTV for TiviMate. Can you help me choose a plan?';
	}
	return 'https://wa.me/' . SP_WA_NUMBER . '?text=' . rawurlencode( $text );
}

/** Plan data. Prices in USD. */
function sp_plans() {
	return array(
		'standard' => array(
			'label'    => 'Standard',
			'channels' => '19,000+',
			'items'    => array(
				array( '1 month', 1, 13 ),
				array( '3 months', 3, 23 ),
				array( '6 months', 6, 38 ),
				array( '12 months', 12, 58, 'Best value' ),
				array( '24 months', 24, 110 ),
				array( '3 years', 36, 145 ),
			),
			'multi'    => array(
				array( '12 months, 2 devices', 12, 110, '', 2 ),
				array( '12 months, 3 devices', 12, 145, '', 3 ),
				array( '12 months, 4 devices', 12, 180, '', 4 ),
			),
		),
		'elite'    => array(
			'label'    => 'Elite',
			'channels' => '55,000+',
			'items'    => array(
				array( '1 month', 1, 20 ),
				array( '3 months', 3, 40 ),
				array( '6 months', 6, 60 ),
				array( '12 months', 12, 100, 'Most channels' ),
				array( '24 months', 24, 180 ),
			),
			'multi'    => array(
				array( '12 months, 2 devices', 12, 180, '', 2 ),
				array( '12 months, 3 devices', 12, 255, '', 3 ),
				array( '12 months, 4 devices', 12, 330, '', 4 ),
			),
		),
	);
}

function sp_plan_card( $tier_label, $channels, $p ) {
	list( $len, $months, $price ) = $p;
	$tag     = isset( $p[3] ) ? $p[3] : '';
	$devices = isset( $p[4] ) ? (int) $p[4] : 1;
	$pm      = $months > 1 ? '$' . number_format( $price / $months / $devices, 2 ) . ( $devices > 1 ? ' per device / month' : ' per month' ) : 'No contract';
<<<<<<< Updated upstream
	$msg     = sprintf( 'Hi! I would like the %s plan for TiviMate, %s ($%d). How do I pay?', $tier_label, $len, $price );
=======
	$msg     = sprintf( 'Hi! I would like the %s plan, %s ($%d). How do I pay?', $tier_label, $len, $price );
>>>>>>> Stashed changes
	$title   = $devices > 1 ? $devices . ' devices' : $len;
	$sub     = $devices > 1 ? $tier_label . ' · 12 months · ' . $channels . ' channels' : $tier_label . ' · ' . $channels . ' channels · HD & 4K';
	$feat    = 'Elite' === $tier_label
		? array( '55,000+ live channels', 'Bigger movie & series library', 'Faster, more stable servers', 'TV guide (EPG)', 'Sports & PPV included', '24/7 WhatsApp support' )
		: array( '19,000+ live channels', 'Movies & series on demand', 'US & Canadian locals', 'TV guide (EPG)', 'Sports & PPV included', '24/7 WhatsApp support' );
	$out = '<div class="plan' . ( $tag ? ' best' : '' ) . '">';
	if ( $tag ) {
		$out .= '<span class="tag">' . esc_html( $tag ) . '</span>';
	}
	$out .= '<div class="len">' . esc_html( $title ) . '</div>';
	$out .= '<div class="sub">' . esc_html( $sub ) . '</div>';
	$out .= '<div class="price">$' . (int) $price . '<small> / ' . ( $devices > 1 ? $devices . ' devices' : '1 device' ) . '</small></div>';
	$out .= '<div class="pm">' . esc_html( $pm ) . '</div>';
	$out .= '<a class="btn btn-wa btn-sm" href="' . esc_url( sp_wa_url( $msg ) ) . '" rel="nofollow">Get Started</a>';
	$out .= '<ul>';
	foreach ( $feat as $f ) {
		$out .= '<li>' . esc_html( $f ) . '</li>';
	}
	$out .= '</ul></div>';
	return $out;
}

/** [sp_plans tier="both|standard|elite" multi="1"] */
add_shortcode( 'sp_plans', function ( $atts ) {
	$a     = shortcode_atts( array( 'tier' => 'both', 'multi' => '1' ), $atts );
	$plans = sp_plans();
	$tiers = 'both' === $a['tier'] ? array( 'standard', 'elite' ) : array( $a['tier'] );
	$uid   = 'p' . wp_rand( 1000, 9999 );
	$tabs  = array();
	foreach ( $tiers as $t ) {
		$tabs[ $t ] = $plans[ $t ]['label'] . ' · ' . $plans[ $t ]['channels'];
	}
	if ( '1' === $a['multi'] ) {
		$tabs['multi'] = '2–4 devices';
	}
	$out = '<div class="sp-plans" id="' . $uid . '">';
	if ( count( $tabs ) > 1 ) {
		$out .= '<div class="plan-tabs" role="tablist">';
		$i    = 0;
		foreach ( $tabs as $t => $label ) {
			$out .= '<button type="button" role="tab" aria-selected="' . ( 0 === $i ? 'true' : 'false' ) . '" data-panel="' . $uid . '-' . $t . '">' . esc_html( $label ) . '</button>';
			$i++;
		}
		$out .= '</div>';
	}
	$i = 0;
	foreach ( $tiers as $t ) {
		$tier = $plans[ $t ];
		$out .= '<div class="plan-panel" id="' . $uid . '-' . $t . '"' . ( $i > 0 ? ' hidden' : '' ) . '><div class="plans">';
		foreach ( $tier['items'] as $p ) {
			$out .= sp_plan_card( $tier['label'], $tier['channels'], $p );
		}
		$out .= '</div></div>';
		$i++;
	}
	if ( '1' === $a['multi'] ) {
		$out .= '<div class="plan-panel" id="' . $uid . '-multi"' . ( $i > 0 ? ' hidden' : '' ) . '>';
		foreach ( $tiers as $t ) {
			$tier = $plans[ $t ];
			$out .= '<h3>' . esc_html( $tier['label'] ) . ' · 2, 3 or 4 screens at the same time</h3><div class="plans">';
			foreach ( $tier['multi'] as $p ) {
				$out .= sp_plan_card( $tier['label'], $tier['channels'], $p );
			}
			$out .= '</div>';
		}
		$out .= '</div>';
	}
<<<<<<< Updated upstream
	$out .= '<p class="plan-meta">Prices in US dollars for customers in the USA and Canada. One-time payment, no automatic renewal. Login sent within minutes of payment. Refund within 7 days if we cannot fix it.</p>';
=======
	$out .= '<p class="plan-meta">Prices in US dollars. One-time payment, no automatic renewal. Login within minutes; refund within 7 days if it does not work and we cannot fix it.</p>';
>>>>>>> Stashed changes
	$out .= '</div>';
	return $out;
} );

/** [sp_wa text="Button text" msg="Prefilled message"] */
add_shortcode( 'sp_wa', function ( $atts ) {
	$a = shortcode_atts( array( 'text' => 'Order on WhatsApp', 'msg' => '', 'style' => 'wa' ), $atts );
	return '<a class="btn btn-' . esc_attr( $a['style'] ) . '" href="' . esc_url( sp_wa_url( $a['msg'] ) ) . '" rel="nofollow">' . ( 'wa' === $a['style'] ? sp_icon( 'wa' ) : '' ) . esc_html( $a['text'] ) . '</a>';
} );

/** [sp_cta] closing call to action. */
add_shortcode( 'sp_cta', function ( $atts ) {
<<<<<<< Updated upstream
	$a = shortcode_atts( array( 'title' => 'Order in minutes', 'text' => 'Message us on WhatsApp, pay with a secure link and get your login within minutes. We help you set it up in TiviMate. Refund within 7 days if we cannot fix it.' ), $atts );
	return '<div class="cta-band"><h2>' . esc_html( $a['title'] ) . '</h2><p>' . esc_html( $a['text'] ) . '</p><a class="btn btn-wa" href="' . esc_url( sp_wa_url() ) . '" rel="nofollow">' . sp_icon( 'wa' ) . 'Chat on WhatsApp</a> <a class="btn btn-outline" href="' . esc_url( home_url( '/tivimate-iptv-subscription/' ) ) . '">See all plans</a></div>';
=======
	$a = shortcode_atts( array( 'title' => 'Order in minutes', 'text' => 'Message us on WhatsApp. Pay with a secure link and get your login within minutes. Refund within 7 days if it does not work and we cannot fix it.' ), $atts );
	return '<div class="cta-band"><h2>' . esc_html( $a['title'] ) . '</h2><p>' . esc_html( $a['text'] ) . '</p><a class="btn btn-wa" href="' . esc_url( sp_wa_url() ) . '" rel="nofollow">' . sp_icon( 'wa' ) . 'Chat on WhatsApp</a> <a class="btn btn-outline" href="' . esc_url( home_url( '/best-iptv-subscription/' ) ) . '">See plans &amp; prices</a></div>';
>>>>>>> Stashed changes
} );

/** [sp_faq] renders FAQ stored in post meta _sp_faq (JSON list of [q, a]) plus FAQPage schema. */
add_shortcode( 'sp_faq', function () {
	$raw = get_post_meta( get_the_ID(), '_sp_faq', true );
	$faq = $raw ? json_decode( $raw, true ) : array();
	if ( empty( $faq ) ) {
		return '';
	}
	$out    = '<div class="faq">';
	$schema = array();
	foreach ( $faq as $item ) {
		$out     .= '<details><summary>' . esc_html( $item[0] ) . '</summary><div>' . wp_kses_post( wpautop( $item[1] ) ) . '</div></details>';
		$schema[] = array(
			'@type'          => 'Question',
			'name'           => $item[0],
			'acceptedAnswer' => array( '@type' => 'Answer', 'text' => wp_strip_all_tags( $item[1] ) ),
		);
	}
	$out .= '</div>';
	$out .= '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $schema ) ) . '</script>';
	return $out;
} );

/** [sp_niche_list] cards for child pages of /iptv-for/. */
add_shortcode( 'sp_niche_list', function () {
	$hub = get_page_by_path( 'iptv-for' );
	if ( ! $hub ) {
		return '';
	}
	$kids = get_pages( array( 'parent' => $hub->ID, 'sort_column' => 'menu_order,post_title' ) );
	if ( ! $kids ) {
		return '';
	}
	$out = '<div class="grid grid-3">';
	foreach ( $kids as $k ) {
		$card = get_post_meta( $k->ID, '_sp_card', true );
		$out .= '<div class="card"><h3>' . esc_html( $k->post_title ) . '</h3><p>' . esc_html( $card ) . '</p><a class="more" href="' . esc_url( get_permalink( $k ) ) . '">See what is included →</a></div>';
	}
	return $out . '</div>';
} );

/** Product / offer schema on pages flagged with _sp_offer meta. */
add_action( 'wp_head', function () {
	if ( ! is_singular( 'page' ) ) {
		return;
	}
	$offer = get_post_meta( get_queried_object_id(), '_sp_offer', true );
	if ( ! $offer ) {
		return;
	}
	$hub           = get_page_by_path( 'iptv-for' );
	$standard_only = ( $hub && (int) wp_get_post_parent_id( get_queried_object_id() ) === (int) $hub->ID ) || in_array( get_post_field( 'post_name', get_queried_object_id() ), array( '__none__' ), true );
	if ( is_numeric( $offer ) && (float) $offer > 1 ) {
		$single = array(
			'@type'           => 'Offer',
			'priceCurrency'   => 'USD',
			'price'           => (string) (int) $offer,
			'availability'    => 'https://schema.org/InStock',
			'url'             => get_permalink( get_queried_object_id() ),
			'priceValidUntil' => gmdate( 'Y' ) . '-12-31',
		);
	}
	$schema = array(
		'@context'    => 'https://schema.org',
		'@type'       => 'Product',
		'name'        => get_the_title( get_queried_object_id() ),
		'description' => wp_strip_all_tags( get_the_excerpt( get_queried_object_id() ) ),
		'brand'       => array( '@type' => 'Brand', 'name' => 'TiviMate IPTV Provider' ),
		'image'       => get_template_directory_uri() . '/og-image.png',
		'offers'      => array(
			'@type'         => 'AggregateOffer',
			'priceCurrency' => 'USD',
			'lowPrice'      => '13',
			'highPrice'     => $standard_only ? '180' : '330',
			'offerCount'    => $standard_only ? '9' : '17',
			'availability'  => 'https://schema.org/InStock',
			'url'           => get_permalink( get_queried_object_id() ),
		),
	);
	if ( isset( $single ) ) {
		$schema['offers'] = $single;
		$schema['sku']    = get_post_field( 'post_name', get_queried_object_id() );
	}
	echo '<script type="application/ld+json">' . wp_json_encode( $schema ) . "</script>\n";
} );

/** Simple breadcrumb. */
function sp_breadcrumb() {
	if ( is_front_page() ) {
		return;
	}
	echo '<nav class="crumbs" aria-label="Breadcrumb"><a href="' . esc_url( home_url( '/' ) ) . '">Home</a>';
	if ( is_singular( 'page' ) ) {
		$anc = array_reverse( get_post_ancestors( get_the_ID() ) );
		foreach ( $anc as $id ) {
			echo ' › <a href="' . esc_url( get_permalink( $id ) ) . '">' . esc_html( get_the_title( $id ) ) . '</a>';
		}
	} elseif ( is_singular( 'post' ) ) {
		$blog = get_option( 'page_for_posts' );
		if ( $blog ) {
			echo ' › <a href="' . esc_url( get_permalink( $blog ) ) . '">' . esc_html( get_the_title( $blog ) ) . '</a>';
		}
	}
	echo ' › <span aria-current="page">' . esc_html( is_home() ? 'Blog' : get_the_title() ) . '</span></nav>';
}

/** Fallback menu if none assigned. */
function sp_menu_fallback() {
	echo '<ul><li><a href="' . esc_url( home_url( '/' ) ) . '">Home</a></li></ul>';
}

// Tabs + mobile nav, tiny inline script.
add_action( 'wp_footer', function () {
	?>
	<script>
	document.addEventListener('click',function(e){
		var b=e.target.closest('.plan-tabs button');
		if(b){var w=b.closest('.sp-plans');w.querySelectorAll('.plan-tabs button').forEach(function(x){x.setAttribute('aria-selected','false')});b.setAttribute('aria-selected','true');w.querySelectorAll('.plan-panel').forEach(function(p){p.hidden=p.id!==b.dataset.panel});}
		var t=e.target.closest('.nav-toggle');
		if(t){var n=document.getElementById('site-nav');var o=n.classList.toggle('open');t.setAttribute('aria-expanded',o?'true':'false');}
	});
	</script>
	<?php
}, 50 );

/** Device brand logo tiles. [sp_brands] */
function sp_brand_tiles() {
	$brands = include get_template_directory() . '/brands.php';
	$out    = '<div class="brands" role="list">';
	foreach ( $brands as $b ) {
		list( $label, $path, $color, $text, $style, $vb ) = $b;
		list( , , $vw, $vh ) = array_map( 'floatval', explode( ' ', $vb ) );
		$wide = $vh > 0 && ( $vw / $vh ) > 1.8;
		$out .= '<div class="brand-tile" role="listitem" title="' . esc_attr( $label ) . '"><span class="sr">' . esc_html( $label ) . '</span>';
		if ( 'fire' === $style ) {
			$out .= '<span class="bt-fire">fire&thinsp;tv</span>';
		} elseif ( 'win' === $style ) {
			$out .= '<svg class="bt-ico" viewBox="0 0 24 24" aria-hidden="true" style="color:' . esc_attr( $color ) . '"><path fill="currentColor" d="M2 4.5l8-1.1v7.7H2zM11 3.3L22 1.8v9.3H11zM2 12.1h8v7.7l-8-1.1zM11 12.1h11v9.3l-11-1.5z"/></svg><span class="bt-txt" style="color:' . esc_attr( $color ) . ';font-weight:600">Windows</span>';
		} elseif ( 'tcl' === $style ) {
			$out .= '<span class="bt-box" style="background:' . esc_attr( $color ) . '">TCL</span>';
		} elseif ( $path ) {
			$out .= '<svg class="bt-ico' . ( $wide ? ' bt-wide' : '' ) . '" viewBox="' . esc_attr( $vb ) . '" aria-hidden="true"><path fill="' . esc_attr( $color ) . '" d="' . esc_attr( $path ) . '"/></svg>';
			if ( $text ) {
				$out .= '<span class="bt-txt bt-' . esc_attr( $style ) . '" style="color:' . esc_attr( 'lg' === $style ? '#6b6b6b' : $color ) . '">' . esc_html( $text ) . '</span>';
			}
		} else {
			$out .= '<span class="bt-word bt-' . esc_attr( $style ) . '" style="color:' . esc_attr( $color ) . '">' . esc_html( $text ) . '</span>';
		}
		$out .= '</div>';
	}
	return $out . '</div>';
}
add_shortcode( 'sp_brands', 'sp_brand_tiles' );

/* ---------- SEO / structured data fixes ---------- */

define( 'SP_BRAND', 'TiviMate IPTV Provider' );

function sp_asset( $file ) {
	return get_template_directory_uri() . '/' . $file;
}

// One-time Rank Math settings: real brand name, logo, share image, no author archives, no Article schema on pages.
add_action( 'admin_init', function () {
	if ( get_option( 'sp_rankmath_v1' ) || ! defined( 'RANK_MATH_VERSION' ) ) {
		return;
	}
	$o = get_option( 'rank-math-options-titles', array() );
	$o = is_array( $o ) ? $o : array();
	$o['knowledgegraph_type']           = 'company';
	$o['knowledgegraph_name']           = SP_BRAND;
	$o['website_name']                  = SP_BRAND;
	$o['website_alternate_name']        = 'TiviMate IPTV Provider USA & Canada';
	$o['knowledgegraph_logo']           = sp_asset( 'logo.png' );
	$o['open_graph_image']              = sp_asset( 'og-image.png' );
	$o['disable_author_archives']       = 'on';
	$o['pt_page_default_rich_snippet']  = 'off';
	$o['pt_post_default_rich_snippet']  = 'article';
	update_option( 'rank-math-options-titles', $o );
	update_option( 'blogname', SP_BRAND );
	update_option( 'sp_rankmath_v1', 1 );
} );

// Clean Rank Math's JSON-LD on every request (works even before the settings above are saved).
add_filter( 'rank_math/json_ld', function ( $data ) {
	$org_id = home_url( '/#organization' );
	foreach ( $data as $key => $entity ) {
		if ( ! is_array( $entity ) || empty( $entity['@type'] ) ) {
			continue;
		}
		$types = (array) $entity['@type'];
		if ( in_array( 'Organization', $types, true ) || 'publisher' === $key ) {
			$data[ $key ] = array(
				'@type'        => 'Organization',
				'@id'          => $org_id,
				'name'         => SP_BRAND,
				'url'          => home_url( '/' ),
				'logo'         => array( '@type' => 'ImageObject', 'url' => sp_asset( 'logo.png' ), 'width' => 512, 'height' => 512 ),
				'image'        => sp_asset( 'og-image.png' ),
				'areaServed'   => array( 'US', 'CA' ),
				'contactPoint' => array( '@type' => 'ContactPoint', 'contactType' => 'customer support', 'telephone' => '+1-207-955-1166', 'availableLanguage' => 'English', 'areaServed' => array( 'US', 'CA' ) ),
			);
			continue;
		}
		if ( in_array( 'Person', $types, true ) ) {
			unset( $data[ $key ] ); // drop the "admin" author entity
			continue;
		}
		if ( in_array( 'WebSite', $types, true ) ) {
			$data[ $key ]['name']      = SP_BRAND;
			$data[ $key ]['publisher'] = array( '@id' => $org_id );
		}
		if ( in_array( 'WebPage', $types, true ) ) {
			unset( $data[ $key ]['author'] );
			$data[ $key ]['about'] = array( '@id' => $org_id );
		}
		if ( array_intersect( $types, array( 'Article', 'BlogPosting', 'NewsArticle' ) ) ) {
			if ( is_page() || is_front_page() ) {
				unset( $data[ $key ] ); // pages are service pages, not articles
			} else {
				$data[ $key ]['author']    = array( '@id' => $org_id );
				$data[ $key ]['publisher'] = array( '@id' => $org_id );
				$data[ $key ]['image']     = sp_asset( 'og-image.png' );
			}
		}
	}
	return $data;
}, 99 );

// Default share image if a page has none.
add_filter( 'rank_math/opengraph/facebook/image', function ( $img ) {
	return $img ? $img : sp_asset( 'og-image.png' );
} );
add_filter( 'rank_math/opengraph/twitter/image', function ( $img ) {
	return $img ? $img : sp_asset( 'og-image.png' );
} );
add_filter( 'rank_math/opengraph/facebook/og_site_name', function () {
	return SP_BRAND;
} );

// Favicon if none set in WordPress.
add_action( 'wp_head', function () {
	if ( ! has_site_icon() ) {
		echo '<link rel="icon" href="' . esc_url( sp_asset( 'favicon-32.png' ) ) . '" sizes="32x32" type="image/png">' . "\n";
		echo '<link rel="icon" href="' . esc_url( sp_asset( 'favicon-512.png' ) ) . '" sizes="512x512" type="image/png">' . "\n";
		echo '<link rel="apple-touch-icon" href="' . esc_url( sp_asset( 'apple-touch-icon.png' ) ) . '">' . "\n";
	}
	// BreadcrumbList on inner pages.
	if ( is_front_page() || ! is_singular() ) {
		return;
	}
	$items = array( array( 'Home', home_url( '/' ) ) );
	$id    = get_queried_object_id();
	if ( is_singular( 'post' ) && get_option( 'page_for_posts' ) ) {
		$b       = get_option( 'page_for_posts' );
		$items[] = array( get_the_title( $b ), get_permalink( $b ) );
	}
	foreach ( array_reverse( get_post_ancestors( $id ) ) as $a ) {
		$items[] = array( get_the_title( $a ), get_permalink( $a ) );
	}
	$items[] = array( get_the_title( $id ), get_permalink( $id ) );
	$list    = array();
	foreach ( $items as $i => $it ) {
		$list[] = array( '@type' => 'ListItem', 'position' => $i + 1, 'name' => wp_strip_all_tags( $it[0] ), 'item' => $it[1] );
	}
	echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $list ) ) . "</script>\n";
}, 5 );

/**
 * Rank Math safety net. If Rank Math's modules were never initialised (no setup wizard run),
 * switch on the sitemap and schema modules once, and print our own title, description,
 * canonical and Open Graph tags whenever Rank Math is not printing its head.
 */
add_action( 'init', function () {
	if ( get_option( 'tm_rankmath_modules_v1' ) || ! defined( 'RANK_MATH_VERSION' ) ) {
		return;
	}
	$mods = (array) get_option( 'rank_math_modules', array() );
	$mods = array_values( array_unique( array_merge( $mods, array( 'link-counter', 'seo-analysis', 'sitemap', 'rich-snippet' ) ) ) );
	update_option( 'rank_math_modules', $mods );
	update_option( 'rank_math_is_configured', true );
	update_option( 'rank_math_wizard_completed', true );
	update_option( 'tm_rankmath_modules_v1', 1 );
	flush_rewrite_rules( false );
}, 20 );

function tm_seo_fields() {
	if ( is_front_page() ) {
		$id = (int) get_option( 'page_on_front' );
	} elseif ( is_home() ) {
		$id = (int) get_option( 'page_for_posts' );
	} elseif ( is_singular() ) {
		$id = get_queried_object_id();
	} else {
		return null;
	}
	if ( ! $id ) {
		return null;
	}
	return array(
		'id'    => $id,
		'title' => (string) get_post_meta( $id, 'rank_math_title', true ),
		'desc'  => (string) get_post_meta( $id, 'rank_math_description', true ),
		'url'   => is_front_page() ? home_url( '/' ) : get_permalink( $id ),
	);
}

add_filter( 'pre_get_document_title', function ( $t ) {
	$f = tm_seo_fields();
	return ( $f && '' !== $f['title'] ) ? $f['title'] : $t;
}, 5 );

add_action( 'wp_head', function () {
	if ( did_action( 'rank_math/head' ) ) {
		return;
	}
	$f = tm_seo_fields();
	if ( ! $f ) {
		return;
	}
	$title = '' !== $f['title'] ? $f['title'] : wp_get_document_title();
	if ( '' !== $f['desc'] ) {
		echo '<meta name="description" content="' . esc_attr( $f['desc'] ) . '">' . "\n";
	}
	echo '<meta property="og:locale" content="en_US">' . "\n";
	echo '<meta property="og:type" content="' . ( is_single() ? 'article' : 'website' ) . '">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
	if ( '' !== $f['desc'] ) {
		echo '<meta property="og:description" content="' . esc_attr( $f['desc'] ) . '">' . "\n";
	}
	echo '<meta property="og:url" content="' . esc_url( $f['url'] ) . '">' . "\n";
	echo '<meta property="og:site_name" content="' . esc_attr( SP_BRAND ) . '">' . "\n";
	echo '<meta property="og:image" content="' . esc_url( get_template_directory_uri() . '/og-image.png' ) . '">' . "\n";
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
}, 99 );

/**
 * Keep thin archive pages (category, tag, author) out of search results and out of the
 * sitemaps, and drop the users sitemap so the login name is not listed. Added after the
 * Dec 2026 SEO audit.
 */
function sp_is_thin_archive() {
	return is_category() || is_tag() || is_author();
}
add_filter( 'rank_math/frontend/robots', function ( $robots ) {
	if ( sp_is_thin_archive() ) {
		$robots['index']  = 'noindex';
		$robots['follow'] = 'follow';
	}
	return $robots;
} );
add_filter( 'wp_robots', function ( $robots ) {
	if ( sp_is_thin_archive() ) {
		unset( $robots['index'] );
		$robots['noindex'] = true;
		$robots['follow']  = true;
	}
	return $robots;
} );
add_filter( 'rank_math/sitemap/exclude_taxonomy', function ( $exclude, $taxonomy ) {
	return in_array( $taxonomy, array( 'category', 'post_tag' ), true ) ? true : $exclude;
}, 10, 2 );
add_filter( 'wp_sitemaps_add_provider', function ( $provider, $name ) {
	return 'users' === $name ? false : $provider;
}, 10, 2 );
add_filter( 'wp_sitemaps_taxonomies', function ( $taxonomies ) {
	unset( $taxonomies['category'], $taxonomies['post_tag'] );
	return $taxonomies;
} );

/**
 * IndexNow: serve the key file and push every published URL to Bing, Yandex and the other
 * IndexNow engines. Run with /?sp_indexnow=run (at most once every 5 minutes).
 */
define( 'SP_INDEXNOW_KEY', '35b71c4199570e01db303ab87f82e67f' );
add_action( 'init', function () {
	$path = trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ), '/' );
	if ( SP_INDEXNOW_KEY . '.txt' === $path ) {
		header( 'Content-Type: text/plain; charset=utf-8' );
		echo SP_INDEXNOW_KEY;
		exit;
	}
	if ( ! isset( $_GET['sp_indexnow'] ) || 'run' !== $_GET['sp_indexnow'] ) {
		return;
	}
	if ( get_transient( 'sp_indexnow_lock' ) ) {
		wp_send_json( array( 'status' => 'wait 5 minutes' ) );
	}
	set_transient( 'sp_indexnow_lock', 1, 300 );
	$urls = array( home_url( '/' ) );
	foreach ( get_posts( array( 'post_type' => array( 'page', 'post' ), 'post_status' => 'publish', 'numberposts' => 500, 'fields' => 'ids' ) ) as $id ) {
		$urls[] = get_permalink( $id );
	}
	$urls = array_values( array_unique( $urls ) );
	$res  = wp_remote_post( 'https://api.indexnow.org/indexnow', array(
		'timeout' => 20,
		'headers' => array( 'Content-Type' => 'application/json; charset=utf-8' ),
		'body'    => wp_json_encode( array(
			'host'        => wp_parse_url( home_url(), PHP_URL_HOST ),
			'key'         => SP_INDEXNOW_KEY,
			'keyLocation' => home_url( '/' . SP_INDEXNOW_KEY . '.txt' ),
			'urlList'     => $urls,
		) ),
	) );
	update_option( 'sp_indexnow_last', gmdate( 'c' ) . ' ' . count( $urls ) . ' urls' );
	wp_send_json( array( 'urls' => count( $urls ), 'indexnow' => is_wp_error( $res ) ? $res->get_error_message() : wp_remote_retrieve_response_code( $res ) ) );
}, 1 );


/**
 * [sp_product tier="standard|elite" months="12" devices="1" name="..."]
 * Buy box for a product page. Prices come from sp_plans().
 */
add_shortcode( 'sp_product', function ( $atts ) {
	$a     = shortcode_atts( array( 'tier' => 'standard', 'months' => '12', 'devices' => '1', 'name' => '' ), $atts );
	$plans = sp_plans();
	$tier  = isset( $plans[ $a['tier'] ] ) ? $plans[ $a['tier'] ] : $plans['standard'];
	$m     = (int) $a['months'];
	$dev   = (int) $a['devices'];
	$row   = null;
	foreach ( ( $dev > 1 ? $tier['multi'] : $tier['items'] ) as $p ) {
		if ( (int) $p[1] === $m && ( $dev > 1 ? (int) $p[4] === $dev : true ) ) {
			$row = $p;
		}
	}
	if ( ! $row ) {
		return '';
	}
	$price = (int) $row[2];
	$name  = '' !== $a['name'] ? $a['name'] : get_the_title();
	$len   = 1 === $m ? '1 month' : $m . ' months';
	$pm    = $m > 1 ? '$' . number_format( $price / $m / $dev, 2 ) . ( $dev > 1 ? ' per device / month' : ' per month' ) : 'No contract';
	$msg   = sprintf( 'Hi! I would like to order: %s (%s, %s, %d %s, $%d). How do I pay?', $name, $tier['label'], $len, $dev, 1 === $dev ? 'device' : 'devices', $price );
	$out   = '<div class="sp-product">';
	$out  .= '<div class="spp-top"><div><div class="spp-tier">' . esc_html( $tier['label'] ) . ' plan · ' . esc_html( $tier['channels'] ) . ' live channels</div>';
	$out  .= '<div class="spp-price">$' . $price . '<small> USD · ' . esc_html( $len ) . ' · ' . $dev . ' ' . ( 1 === $dev ? 'device' : 'devices' ) . '</small></div>';
	$out  .= '<div class="spp-pm">' . esc_html( $pm ) . ' · one payment, no auto-renewal</div></div>';
	$out  .= '<a class="btn btn-wa" href="' . esc_url( sp_wa_url( $msg ) ) . '" rel="nofollow">' . sp_icon( 'wa' ) . 'Order on WhatsApp</a></div>';
	$out  .= '<ol class="spp-steps"><li><strong>Order on WhatsApp</strong> and tell us your device.</li><li><strong>Pay with a secure link</strong>: PayPal, card or Apple Pay.</li><li><strong>Get your login within minutes</strong>, with setup help.</li></ol>';
	$out  .= '<p class="spp-note">Refund within 7 days if the service does not work on your device and we cannot fix it.';
	if ( $m > 1 || $dev > 1 ) {
		$one   = $tier['items'][0];
		$out  .= ' Not sure yet? <a href="' . esc_url( sp_wa_url( sprintf( 'Hi! I would like to start with the %s plan, 1 month ($%d). How do I pay?', $tier['label'], (int) $one[2] ) ) ) . '" rel="nofollow">Start with 1 month for $' . (int) $one[2] . '</a>.';
	}
	$out  .= '</p></div>';
	return $out;
} );

/** Old Shopify URLs: send anything still missing to the closest section instead of a 404. */
add_action( 'template_redirect', function () {
	if ( ! is_404() ) {
		return;
	}
	$path = wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '/', PHP_URL_PATH );
	$to   = '';
	if ( 0 === strpos( $path, '/products/' ) ) {
		$to = '/products/';
	} elseif ( 0 === strpos( $path, '/collections' ) ) {
		$to = '/tivimate-iptv-subscription/';
	} elseif ( 0 === strpos( $path, '/blogs/' ) ) {
		$to = '/blog/';
	} elseif ( preg_match( '#^/pages/([a-z0-9-]+)#', $path, $mm ) ) {
		$to = get_page_by_path( $mm[1] ) ? '/' . $mm[1] . '/' : '/';
	}
	if ( $to ) {
		wp_safe_redirect( home_url( $to ), 301 );
		exit;
	}
}, 2 );
