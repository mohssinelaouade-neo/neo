<?php get_header(); ?>
<?php while ( have_posts() ) : the_post(); ?>
<section class="page-hero">
	<div class="wrap">
		<?php sp_breadcrumb(); ?>
		<h1 class="rise"><?php the_title(); ?></h1>
<<<<<<< Updated upstream
		<?php if ( ! in_array( get_post_field( 'post_name' ), array( 'privacy-policy', 'terms', 'refund-policy', 'contact', 'about' ), true ) ) : ?>
		<div class="facts rise d1"><span>From $13 · or $4.83/mo yearly</span><span>Login within minutes</span><span>7-day refund if we cannot fix it</span><span>No auto-renewal</span></div>
		<div class="rise d2"><a class="btn btn-wa" href="<?php echo esc_url( sp_wa_url( 'Hi! I would like to order. I am looking at: ' . get_the_title() ) ); ?>" rel="nofollow"><?php echo sp_icon( 'wa' ); ?>Order on WhatsApp</a> <a class="btn btn-ghost" href="<?php echo esc_url( home_url( '/tivimate-iptv-subscription/' ) ); ?>">All plans</a></div>
=======
		<?php if ( ! in_array( get_post_field( 'post_name' ), array( 'privacy-policy', 'terms', 'refund-policy', 'contact', 'about', 'blog' ), true ) ) : ?>
		<div class="facts rise d1"><span>From $13 · or $4.83/mo yearly</span><span>Login in minutes</span><span>WhatsApp support 24/7</span><span>No auto-renewal</span></div>
		<div class="rise d2"><a class="btn btn-wa" href="<?php echo esc_url( sp_wa_url( 'Hi! I would like to order. I am looking at: ' . get_the_title() ) ); ?>" rel="nofollow"><?php echo sp_icon( 'wa' ); ?>Order on WhatsApp</a> <a class="btn btn-ghost" href="<?php echo esc_url( home_url( '/best-iptv-subscription/' ) ); ?>">All plans</a></div>
>>>>>>> Stashed changes
		<?php endif; ?>
	</div>
</section>
<div class="wrap"><div class="entry"><?php if ( 'tivimate-setup-guide' === get_post_field( 'post_name' ) ) { echo '<h2 style="margin-top:8px">Devices that run TiviMate</h2>' . sp_brand_tiles(); } ?><?php the_content(); ?></div></div>
<?php endwhile; ?>
<?php get_footer(); ?>
