<?php get_header(); ?>
<?php while ( have_posts() ) : the_post(); ?>
<section class="page-hero"><div class="wrap">
	<?php sp_breadcrumb(); ?>
	<h1 class="rise" style="font-size:clamp(34px,5vw,56px)"><?php the_title(); ?></h1>
	<p class="post-meta rise d1"><?php echo esc_html( sp_t( 'Updated' ) ); ?> <?php echo esc_html( get_the_modified_date() ); ?> · <?php echo esc_html( SP_BRAND . ' ' . sp_t( 'support team' ) ); ?></p>
</div></section>
<div class="wrap"><article class="entry"><?php the_content(); ?><?php echo do_shortcode( '[sp_cta]' ); ?></article></div>
<?php
$sp_rel = get_posts( array( 'post_type' => 'post', 'posts_per_page' => 4, 'post__not_in' => array( get_the_ID() ), 'category__in' => wp_get_post_categories( get_the_ID() ), 'orderby' => 'rand', 'no_found_rows' => true ) );
if ( count( $sp_rel ) < 4 ) {
	$sp_rel = array_merge( $sp_rel, get_posts( array( 'post_type' => 'post', 'posts_per_page' => 4 - count( $sp_rel ), 'post__not_in' => array_merge( array( get_the_ID() ), wp_list_pluck( $sp_rel, 'ID' ) ), 'no_found_rows' => true ) ) );
}
if ( $sp_rel ) : ?>
<section class="related"><div class="wrap"><h2><?php echo esc_html( sp_t( 'Related guides' ) ); ?></h2><div class="related-grid">
<?php foreach ( $sp_rel as $rp ) : ?><a class="related-card" href="<?php echo esc_url( get_permalink( $rp ) ); ?>"><strong><?php echo esc_html( get_the_title( $rp ) ); ?></strong><span><?php echo esc_html( wp_trim_words( get_the_excerpt( $rp ), 16 ) ); ?></span></a><?php endforeach; ?>
</div></div></section>
<?php endif; ?>
<?php endwhile; ?>
<?php get_footer(); ?>
