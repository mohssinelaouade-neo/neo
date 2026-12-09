<?php get_header(); ?>
<section class="page-hero"><div class="wrap">
	<?php sp_breadcrumb(); ?>
	<h1 class="rise"><?php echo is_home() ? esc_html( SP_BLOG_TITLE ) : esc_html( wp_strip_all_tags( get_the_archive_title() ) ); ?></h1>
	<p class="post-meta"><?php echo esc_html( SP_BLOG_SUB ); ?></p>
</div></section>
<div class="wrap">
	<div class="post-list">
	<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
		<article class="card">
			<h2 style="font-size:26px;margin:0 0 10px"><a href="<?php the_permalink(); ?>" style="color:#fff"><?php the_title(); ?></a></h2>
			<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 28 ) ); ?></p>
			<a class="more" href="<?php the_permalink(); ?>"><?php echo esc_html( sp_t( 'Read the guide →' ) ); ?></a>
		</article>
	<?php endwhile; endif; ?>
	</div>
	<?php the_posts_pagination(); ?>
</div>
<?php get_footer(); ?>
