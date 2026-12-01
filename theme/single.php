<?php get_header(); ?>
<?php while ( have_posts() ) : the_post(); ?>
<section class="page-hero"><div class="wrap">
	<?php sp_breadcrumb(); ?>
	<h1 class="rise" style="font-size:clamp(34px,5vw,56px)"><?php the_title(); ?></h1>
	<p class="post-meta rise d1">Updated <?php echo esc_html( get_the_modified_date() ); ?> · IPTV Smarters Pro Service support team</p>
</div></section>
<div class="wrap"><article class="entry"><?php the_content(); ?><?php echo do_shortcode( '[sp_cta]' ); ?></article></div>
<?php endwhile; ?>
<?php get_footer(); ?>
