<?php get_header(); ?>
<div class="wrap narrow">
	<header class="page-head"><h1>Page not found</h1></header>
	<div class="entry">
		<p>That page doesn't exist. Try the <a href="<?php echo esc_url( home_url( '/tivimate-iptv-subscription/' ) ); ?>">plans and prices</a>, the <a href="<?php echo esc_url( home_url( '/tivimate-setup-guide/' ) ); ?>">setup guide</a> or message us on WhatsApp.</p>
		<?php echo do_shortcode( '[sp_wa text="Chat on WhatsApp"]' ); ?>
	</div>
</div>
<?php get_footer(); ?>
