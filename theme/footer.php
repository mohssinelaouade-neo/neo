</main>
<footer class="site-footer">
	<div class="wrap">
		<div class="foot-row">
			<nav class="foot-links" aria-label="Footer">
				<?php wp_nav_menu( array( 'theme_location' => 'legal', 'container' => false, 'fallback_cb' => false, 'depth' => 1 ) ); ?>
				<?php wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'fallback_cb' => false, 'depth' => 1 ) ); ?>
			</nav>
			<span class="copy">&copy;<?php echo esc_html( gmdate( 'Y' ) ); ?> tivimateiptvprovider.com. All rights reserved. · WhatsApp +1 (207) 955-1166</span>
		</div>
		<p class="disclaimer">TiviMate is a third-party IPTV player app. We are an independent IPTV service provider and are not affiliated with TiviMate or its developer. Prices in US dollars.</p>
	</div>
</footer>
<a class="wa-float" href="<?php echo esc_url( sp_wa_url() ); ?>" rel="nofollow" aria-label="Chat on WhatsApp"><?php echo sp_icon( 'wa' ); ?>Chat</a>
<?php wp_footer(); ?>
</body>
</html>
