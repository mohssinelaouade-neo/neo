</main>
<footer class="site-footer">
	<div class="wrap">
		<div class="foot-row">
			<nav class="foot-links" aria-label="Footer">
				<?php wp_nav_menu( array( 'theme_location' => 'nl' === sp_lang() ? 'legal_nl' : 'legal', 'container' => false, 'fallback_cb' => false, 'depth' => 1 ) ); ?>
				<?php wp_nav_menu( array( 'theme_location' => 'nl' === sp_lang() ? 'footer_nl' : ( 'fr' === sp_lang() ? 'footer_fr' : 'footer' ), 'container' => false, 'fallback_cb' => false, 'depth' => 1 ) ); ?>
			</nav>
			<span class="copy">&copy;<?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( SP_DOMAIN ); ?> · WhatsApp +1 (207) 955-1166</span>
		</div>
		<p class="disclaimer"><?php echo esc_html( sp_disclaimer() ); ?></p>
	</div>
</footer>
<a class="wa-float" href="<?php echo esc_url( sp_wa_url() ); ?>" rel="nofollow" aria-label="WhatsApp"><?php echo sp_icon( 'wa' ); ?>WhatsApp</a>
<?php wp_footer(); ?>
</body>
</html>
