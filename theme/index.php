<?php get_header(); ?>
<section class="page-hero"><div class="wrap">
	<?php sp_breadcrumb(); ?>
	<span class="eyebrow">Guides</span>
	<h1 class="rise"><?php echo is_home() ? 'IPTV guides &amp; straight answers' : esc_html( wp_strip_all_tags( get_the_archive_title() ) ); ?></h1>
	<p class="post-meta">How to choose an IPTV service, setup help and honest answers for viewers in the USA.</p>
</div></section>
<div class="wrap">
	<div class="post-list">
	<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
		<article class="card">
			<h2 style="font-size:26px;margin:0 0 10px"><a href="<?php the_permalink(); ?>" style="color:#fff"><?php the_title(); ?></a></h2>
			<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 28 ) ); ?></p>
			<a class="more" href="<?php the_permalink(); ?>">Read the guide →</a>
		</article>
	<?php endwhile; else : ?><p>Nothing here yet.</p><?php endif; ?>
	</div>
	<?php the_posts_pagination(); ?>
</div>
<?php get_footer(); ?>
