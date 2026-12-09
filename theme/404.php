<?php get_header(); ?>
<section class="page-hero"><div class="wrap"><h1><?php echo esc_html( sp_t( 'Page not found' ) ); ?></h1></div></section>
<div class="wrap narrow">
	<div class="entry">
		<p><a href="<?php echo esc_url( sp_plans_url() ); ?>"><?php echo esc_html( sp_t( 'See all plans' ) ); ?></a> · <a href="<?php echo esc_url( sp_home_url() ); ?>"><?php echo esc_html( sp_t( 'Home' ) ); ?></a></p>
		<?php echo do_shortcode( '[sp_wa text="' . esc_attr( sp_t( 'Chat on WhatsApp' ) ) . '"]' ); ?>
	</div>
</div>
<?php get_footer(); ?>
