</main>
<footer class="site-footer">
	<div class="wrap">
		<div class="cols">
			<div>
				<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>"><span class="brand__mark"></span><span>TiviMate Provider<small>IPTV · USA &amp; CA</small></span></a>
				<p style="margin-top:16px;max-width:380px">IPTV service for TiviMate users in the USA and Canada, with setup help. Get your Xtream Codes login first, check it in TiviMate, then pay.</p>
				<p><a class="btn btn-wa btn-sm" href="<?php echo esc_url( sp_wa_url() ); ?>" rel="nofollow"><?php echo sp_icon( 'wa' ); ?>+1 (207) 955-1166</a></p>
			</div>
			<div>
				<h3>Plans &amp; guides</h3>
				<?php wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'fallback_cb' => false, 'depth' => 1 ) ); ?>
			</div>
			<div>
				<h3>Policies</h3>
				<?php wp_nav_menu( array( 'theme_location' => 'legal', 'container' => false, 'fallback_cb' => false, 'depth' => 1 ) ); ?>
			</div>
		</div>
		<p class="disclaimer">TiviMate is a third-party IPTV player app. We are an independent IPTV service provider and are not affiliated with TiviMate or its developer. Prices in US dollars. &copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> TiviMate IPTV Provider.</p>
	</div>
</footer>
<a class="wa-float" href="<?php echo esc_url( sp_wa_url() ); ?>" rel="nofollow" aria-label="Chat on WhatsApp"><?php echo sp_icon( 'wa' ); ?>Chat</a>
<?php wp_footer(); ?>
</body>
</html>
