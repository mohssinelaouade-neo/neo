</main>
<footer class="site-footer">
	<div class="wrap">
		<nav class="foot-links" aria-label="Footer">
			<?php wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'fallback_cb' => false, 'depth' => 1 ) ); ?>
			<?php wp_nav_menu( array( 'theme_location' => 'legal', 'container' => false, 'fallback_cb' => false, 'depth' => 1 ) ); ?>
		</nav>
		<p class="disclaimer">IPTV Smarters Pro, TiviMate and the other apps named here are third-party players. We are an independent IPTV service provider and are not affiliated with any app, device maker, channel or league. Prices in US dollars.</p>
		<div class="foot-bottom">
			<div class="social">
				<a href="<?php echo esc_url( sp_wa_url() ); ?>" rel="nofollow" aria-label="WhatsApp +1 (207) 955-1166"><?php echo sp_icon( 'wa' ); ?></a>
			</div>
			<span>WhatsApp +1 (207) 955-1166 · 24/7</span>
			<span>Copyright &copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> Best IPTV Smarters Pro</span>
		</div>
	</div>
</footer>
<a class="wa-float" href="<?php echo esc_url( sp_wa_url() ); ?>" rel="nofollow" aria-label="Chat on WhatsApp"><?php echo sp_icon( 'wa' ); ?>Chat</a>
<?php wp_footer(); ?>
</body>
</html>
