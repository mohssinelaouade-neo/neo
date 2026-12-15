<?php get_header(); ?>
<?php while ( have_posts() ) : the_post(); ?>
<?php
$slug = get_post_field( 'post_name' );
if ( defined( 'SP_FR_PATH' ) && 'fr' === $slug && ! wp_get_post_parent_id( get_the_ID() ) ) {
	include get_template_directory() . '/home-fr.php';
	continue;
}
?>
<section class="page-hero">
	<div class="wrap">
		<?php sp_breadcrumb(); ?>
		<h1 class="rise"><?php the_title(); ?></h1>
		<?php if ( ! in_array( $slug, SP_PLAIN_PAGES, true ) ) : ?>
		<div class="facts rise d1"><span><?php echo esc_html( sp_t( 'From $13 · or $4.83/mo yearly' ) ); ?></span><span><?php echo esc_html( sp_t( '7-day refund if we cannot fix it' ) ); ?></span><span><?php echo esc_html( sp_t( 'Reply in 3–5 min' ) ); ?></span><span><?php echo esc_html( sp_t( 'No auto-renewal' ) ); ?></span></div>
		<div class="rise d2"><a class="btn btn-wa" href="<?php echo esc_url( sp_wa_url( sp_t( 'Hi! I would like to order. I am looking at: ' ) . get_the_title() ) ); ?>" rel="nofollow"><?php echo sp_icon( 'wa' ); ?><?php echo esc_html( sp_t( 'Order now' ) ); ?></a> <a class="btn btn-ghost" href="<?php echo esc_url( sp_plans_url() ); ?>"><?php echo esc_html( sp_t( 'All plans' ) ); ?></a></div>
		<?php endif; ?>
	</div>
</section>
<div class="wrap"><div class="entry"><?php if ( in_array( $slug, SP_DEVICE_PAGES, true ) ) { echo sp_brand_tiles(); } ?><?php the_content(); ?><?php if ( ! in_array( $slug, SP_PLAIN_PAGES, true ) ) { echo do_shortcode( '[sp_faq]' ) . do_shortcode( '[sp_cta]' ); } ?></div></div>
<?php endwhile; ?>
<?php get_footer(); ?>
