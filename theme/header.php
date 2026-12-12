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
<a class="skip" href="#main"><?php echo esc_html( sp_t( 'Skip to content' ) ); ?></a>
<header class="site-header">
	<div class="wrap">
		<a class="logo" href="<?php echo esc_url( sp_home_url() ); ?>" aria-label="<?php echo esc_attr( SP_BRAND ); ?>">
			<svg viewBox="0 0 40 40" aria-hidden="true"><path d="M13 4l7 8 7-8" fill="none" stroke="var(--green)" stroke-width="2.4" stroke-linecap="round"/><rect x="3" y="12" width="34" height="23" rx="5" fill="none" stroke="#fff" stroke-width="2.6"/><path d="M15 18.5v10l9-5z" fill="var(--green)"/></svg>
			<span><?php echo esc_html( SP_LOGO_NAME ); ?><small><?php echo esc_html( 'nl' === sp_lang() ? 'Nederland' : ( sp_is_spain() ? 'España' : ( 'fr' === sp_lang() && defined( 'SP_LOGO_SUB_FR' ) ? SP_LOGO_SUB_FR : SP_LOGO_SUB ) ) ); ?></small></span>
		</a>
		<nav class="nav" id="site-nav" aria-label="Main">
			<?php wp_nav_menu( array( 'theme_location' => 'nl' === sp_lang() ? 'primary_nl' : ( 'fr' === sp_lang() ? 'primary_fr' : 'primary' ), 'container' => false, 'fallback_cb' => 'sp_menu_fallback', 'depth' => 1 ) ); ?>
		</nav>
		<?php if ( defined( 'SP_FR_PATH' ) ) : ?><a class="lang-switch" href="<?php echo esc_url( 'fr' === sp_lang() ? home_url( '/' ) : home_url( SP_FR_PATH ) ); ?>" hreflang="<?php echo 'fr' === sp_lang() ? 'en' : 'fr'; ?>"><?php echo 'fr' === sp_lang() ? 'EN' : 'FR'; ?></a><?php endif; ?>
		<a class="btn btn-green btn-sm header-cta" href="<?php echo esc_url( sp_wa_url() ); ?>" rel="nofollow"><?php echo esc_html( sp_t( 'Order now' ) ); ?></a>
		<button class="nav-toggle" aria-controls="site-nav" aria-expanded="false"><?php echo esc_html( sp_t( 'Menu' ) ); ?></button>
	</div>
</header>
<main id="main">
