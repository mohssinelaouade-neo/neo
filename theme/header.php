<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#0a0a0a">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#main">Skip to content</a>
<header class="site-header">
	<div class="wrap">
		<a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="TiviMate IPTV Provider home">
			<svg viewBox="0 0 40 40" aria-hidden="true"><path d="M13 4l7 8 7-8" fill="none" stroke="#22c47a" stroke-width="2.4" stroke-linecap="round"/><rect x="3" y="12" width="34" height="23" rx="5" fill="none" stroke="#fff" stroke-width="2.6"/><path d="M8 17v13" stroke="#22c47a" stroke-width="2.6" stroke-linecap="round"/></svg>
			<span>TiviMate IPTV Provider<small>USA &amp; CA</small></span>
		</a>
		<nav class="nav" id="site-nav" aria-label="Main">
			<?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'fallback_cb' => 'sp_menu_fallback', 'depth' => 1 ) ); ?>
		</nav>
<<<<<<< Updated upstream
		<a class="btn btn-green btn-sm header-cta" href="<?php echo esc_url( sp_wa_url() ); ?>" rel="nofollow">Order now</a>
=======
		<div class="header-actions">
			<a class="text-link" href="<?php echo esc_url( home_url( '/best-iptv-subscription/' ) ); ?>">Plans from $13</a>
			<a class="btn btn-outline btn-sm" href="<?php echo esc_url( sp_wa_url( 'Hi! I would like to order IPTV.' ) ); ?>" rel="nofollow">Order Now</a>
		</div>
>>>>>>> Stashed changes
		<button class="nav-toggle" aria-controls="site-nav" aria-expanded="false">Menu</button>
	</div>
</header>
<main id="main">
