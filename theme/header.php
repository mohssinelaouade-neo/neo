<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#060912">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#main">Skip to content</a>
<div class="ticker" aria-hidden="true"><div class="ticker__track">
<?php $t = array( 'Login first, pay after it works', 'Football Sundays', 'Basketball nights', 'Hockey night', 'Fight-night PPV included', 'US & Canadian locals', '24/7 WhatsApp support', 'From $4.83 a month' ); for ( $i = 0; $i < 2; $i++ ) { foreach ( $t as $x ) { echo '<span>' . esc_html( $x ) . '</span>'; } } ?>
</div></div>
<header class="site-header">
	<div class="wrap">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="IPTV Smarters Pro Service home"><span class="brand__mark"></span><span>Smarters Pro<small>IPTV Service · USA &amp; CA</small></span></a>
		<button class="nav-toggle" aria-controls="site-nav" aria-expanded="false">Menu</button>
		<nav class="nav" id="site-nav" aria-label="Main">
			<?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'fallback_cb' => 'sp_menu_fallback', 'depth' => 1 ) ); ?>
		</nav>
		<a class="btn btn-wa btn-sm header-cta" href="<?php echo esc_url( sp_wa_url() ); ?>" rel="nofollow"><?php echo sp_icon( 'wa' ); ?>WhatsApp</a>
	</div>
</header>
<main id="main">
