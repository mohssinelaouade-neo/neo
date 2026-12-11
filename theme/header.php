<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#030812">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#main">Skip to content</a>
<header class="site-header">
	<div class="wrap">
		<a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Best IPTV Smarters Pro home"><span>best<small>IPTV Service · USA</small></span><b>IPTV</b></a>
		<nav class="nav" id="site-nav" aria-label="Main">
			<?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'fallback_cb' => 'sp_menu_fallback', 'depth' => 1 ) ); ?>
		</nav>
		<div class="header-actions">
			<a class="text-link" href="<?php echo esc_url( home_url( '/best-iptv-subscription/' ) ); ?>">Plans from $13</a>
			<a class="btn btn-outline btn-sm" href="<?php echo esc_url( sp_wa_url( 'Hi! I would like a test login for IPTV.' ) ); ?>" rel="nofollow">Get Test Login</a>
		</div>
		<button class="nav-toggle" aria-controls="site-nav" aria-expanded="false">Menu</button>
	</div>
</header>
<main id="main">
