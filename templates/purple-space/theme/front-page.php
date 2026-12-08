<?php get_header(); ?>
<?php while ( have_posts() ) : the_post(); ?>

<section class="hero">
	<div class="hero-photo" aria-hidden="true"></div><div class="planet" aria-hidden="true"></div>
	<div class="wrap">
		<span class="pill rise">Welcome to <em>Smarters Pro</em> · USA &amp; Canada</span>
		<h1 class="rise d1">IPTV Smarters Pro Service <em>Test it before you pay</em></h1>
		<p class="lead rise d2">Live sports, PPV fight nights, your local channels and a huge movie and series library on the TV, Firestick or phone you already own. We send your login first. You pay only when it plays.</p>
		<div class="actions rise d3">
			<a class="btn btn-white" href="<?php echo esc_url( sp_wa_url( 'Hi! I would like a test login for IPTV.' ) ); ?>" rel="nofollow">Get my test login</a>
			<a class="btn btn-outline" href="#plans">See plans from $13</a>
		</div>
		<div class="assure rise d4"><span>No card to test</span><span>No contract</span><span>Nothing auto-renews</span></div>
		<div class="marks rise d4" aria-label="What is included">
			<span class="mark m1">live&nbsp;sports</span>
			<span class="mark m2">PPV</span>
			<span class="mark m3">Local<br>News</span>
			<span class="mark m4">movies</span>
			<span class="mark m5">SERIES</span>
			<span class="mark m6">Kids+</span>
			<span class="mark m7">Latino</span>
		</div>
	</div>
</section>

<div class="posters" aria-label="Live TV and on-demand categories">
	<div class="poster pt-sport">
		<img class="art" src="https://images.unsplash.com/photo-1762013315117-1c8005ad2b41?w=700&q=70&auto=format&fit=crop" alt="Packed stadium at night during a live game" loading="lazy" decoding="async" width="600" height="1000">
		<b>live<br>sports<small>NFL · NBA · NHL · MLB</small></b>
	</div>
	<div class="poster pt-ppv">
		<img class="art" src="https://images.unsplash.com/photo-1564097147829-44f8c74a8549?w=700&q=70&auto=format&fit=crop" alt="Boxing ring under arena lights" loading="lazy" decoding="async" width="600" height="1000">
		<b>PPV<br>fights<small>UFC · Boxing · included</small></b>
	</div>
	<div class="poster pt-movie">
		<img class="art" src="https://images.unsplash.com/photo-1762541693135-fb989de961e1?w=700&q=70&auto=format&fit=crop" alt="Projector beams in a cinema" loading="lazy" decoding="async" width="600" height="1000">
		<b>movies<small>New &amp; classic films</small></b>
	</div>
	<div class="poster pt-series">
		<img class="art" src="https://images.unsplash.com/photo-1548095115-45697e222a58?w=700&q=70&auto=format&fit=crop" alt="Family watching a show on TV" loading="lazy" decoding="async" width="600" height="1000">
		<b>series<small>Full seasons</small></b>
	</div>
	<div class="poster pt-local">
		<img class="art" src="https://images.unsplash.com/photo-1594467974320-2cddc11e52bc?w=700&q=70&auto=format&fit=crop" alt="City skyline from above" loading="lazy" decoding="async" width="600" height="1000">
		<b>local<br>channels<small>USA &amp; Canada</small></b>
	</div>
</div>

<section class="sec">
	<div class="wrap">
		<div class="why">
			<div><span class="tagpill">Our Benefits</span><h2>Why choose our IPTV Smarters Pro Service</h2></div>
			<p>One IPTV Smarters Pro service login unlocks live TV, sports, local stations and an on-demand library for the whole household, in the USA and Canada. Whether it is live TV, movies or the big game, we make every moment count.</p>
		</div>
		<div class="benefits">
			<div class="benefit"><?php echo sp_icon( 'tools' ); ?><h3>Setup Help</h3></div>
			<div class="benefit"><?php echo sp_icon( 'hd' ); ?><h3>HD &amp; 4K Quality</h3></div>
			<div class="benefit"><?php echo sp_icon( 'multi' ); ?><h3>Multi-Device</h3></div>
			<div class="benefit"><?php echo sp_icon( 'shield' ); ?><h3>Login First</h3></div>
			<div class="benefit"><?php echo sp_icon( 'support' ); ?><h3>24/7 Support</h3></div>
		</div>
	</div>
</section>

<section class="sec" style="padding-top:20px">
	<div class="wrap">
		<div class="sec-head"><h2>How It Works</h2><p>About five minutes, start to finish. Most sellers take your money first. We do it the other way round.</p></div>
		<ol class="timeline">
			<li><span class="step-tag">Step</span><strong>Message us</strong><p>Tap a WhatsApp button. We usually reply within 3 to 5 minutes, day or night.</p></li>
			<li><span class="step-tag">Step</span><strong>Tell us your device</strong><p>Firestick, smart TV, phone or computer. We help you install the app.</p></li>
			<li><span class="step-tag">Step</span><strong>Get your login</strong><p>Sign in and check your channels play on your own screen.</p></li>
			<li><span class="step-tag">Step</span><strong>Then pay</strong><p>We send a secure payment link and set your end date. Enjoy unlimited live TV, movies and series.</p></li>
		</ol>
	</div>
</section>

<section class="ring">
	<div class="inner">
		<div class="wrap">
			<div class="sec-head"><h2>IPTV Smarters Pro on the TV you already own</h2><p>No new box, no technician. Fire TV Stick, smart TVs, Android boxes, phones, tablets and computers all work. The login runs in IPTV Smarters Pro and other popular players such as TiviMate and IBO Player. <a href="/setup-guide/">Setup guide →</a></p></div>
			<div class="devs"><div class="devs-track">
				<?php
				$brands = include get_template_directory() . '/brands.php';
				$pick   = array( 'Fire TV' => 'Fire TV Stick & Cube', 'Android TV' => 'TVs & boxes', 'Google TV' => 'Chromecast & onn.', 'Apple TV' => 'tvOS', 'iPhone & iPad' => 'iOS', 'Samsung' => 'Smart TVs', 'LG' => 'webOS TVs', 'Roku' => 'via other players', 'NVIDIA Shield' => 'Android TV', 'Windows' => 'PC & laptop', 'Chrome' => 'Web player', 'Xiaomi' => 'Mi Box', 'MAG' => 'Set-top boxes', 'Formuler' => 'Set-top boxes' );
				for ( $pass = 0; $pass < 2; $pass++ ) {
				foreach ( $brands as $b ) {
					list( $label, $path, , $text, $style, $vb ) = $b;
					if ( ! isset( $pick[ $label ] ) ) {
						continue;
					}
					echo '<div class="dev' . ( $pass ? ' dup' : '' ) . '"' . ( $pass ? ' aria-hidden="true"' : '' ) . '><div class="ic">';
					if ( 'fire' === $style ) {
						echo '<span class="wm">fire&thinsp;tv</span>';
					} elseif ( 'win' === $style ) {
						echo '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="#fff" d="M2 4.5l8-1.1v7.7H2zM11 3.3L22 1.8v9.3H11zM2 12.1h8v7.7l-8-1.1zM11 12.1h11v9.3l-11-1.5z"/></svg>';
					} elseif ( $path ) {
						echo '<svg viewBox="' . esc_attr( $vb ) . '" aria-hidden="true"><path fill="#fff" d="' . esc_attr( $path ) . '"/></svg>';
					} else {
						echo '<span class="wm">' . esc_html( $text ) . '</span>';
					}
					echo '</div><b>' . esc_html( $label ) . '</b><small>' . esc_html( $pick[ $label ] ) . '</small></div>';
				}
				}
				?>
			</div></div>
		</div>
	</div>
</section>

<section class="sec" id="plans">
	<div class="wrap">
		<div class="sec-head"><h2>Flexible Plans</h2><p>IPTV Smarters Pro plans. Pay once, nothing renews. The longer the plan, the less you pay per month. Standard suits most US and Canadian homes; Elite adds a much bigger international lineup.</p></div>
		<?php echo do_shortcode( '[sp_plans]' ); ?>
		<div class="trust">
			<p>Compatible with all your devices · pay only after it works</p>
			<div class="trust-row">
				<span><?php echo sp_icon( 'lock' ); ?>Secure payment link</span>
				<span><?php echo sp_icon( 'shield' ); ?>No card to test</span>
				<span><?php echo sp_icon( 'renew' ); ?>Nothing auto-renews</span>
				<span><?php echo sp_icon( 'chat' ); ?>WhatsApp support</span>
			</div>
		</div>
		<div class="score">
			<div><span>Standard channels</span><b>19,000+</b></div>
			<div><span>Elite channels</span><b>55,000+</b></div>
			<div><span>Typical WhatsApp reply</span><b>3–5 min</b></div>
			<div><span>Customer support</span><b>24/7</b></div>
		</div>
	</div>
</section>

<section class="sec">
	<div class="wrap">
		<div class="sec-head"><h2>Everything cable gave you.<br>Minus the bill.</h2><p>We specialize in IPTV for the USA and Canada, with a focus on live sports, local channels and real setup help.</p></div>
		<p class="swipe-hint">Swipe for more →</p>
		<div class="features">
			<?php
			$cats = array(
				array( 'sport', 'Live sports', 'Football, basketball, hockey, baseball, soccer and college games.', '1768879045902-6412996b9d51' ),
				array( 'ppv', 'PPV events', 'UFC and boxing fight nights, part of the plan, not an add-on.', '1564097147829-44f8c74a8549' ),
				array( 'local', 'Local stations', 'US network affiliates and Canadian stations with local news.', '1594467974320-2cddc11e52bc' ),
				array( 'news', 'News', 'National and world news channels around the clock.', '1593784991188-c899ca07263b' ),
				array( 'movie', 'Movies & series', 'A huge on-demand library of films and full seasons.', '1595769816263-9b910be24d5f' ),
				array( 'kids', 'Kids & family', 'Cartoons and family channels for the little ones.', '1758598738327-82de3cb31c56' ),
				array( 'globe', 'International', 'Spanish, Arabic, Persian, Polish, Greek, Hindi and more.', '1692188071339-2825a8a997f1' ),
				array( 'request', 'Ask for a channel', 'Something missing? Tell us and our team tries to add it.', '1584905066893-7d5c142ba4e1' ),
			);
			foreach ( $cats as $c ) {
				echo '<div class="feature"><img src="https://images.unsplash.com/photo-' . esc_attr( $c[3] ) . '?w=600&q=70&auto=format&fit=crop" alt="" loading="lazy" decoding="async" width="600" height="360"><div class="ft"><span class="fi">' . sp_icon( $c[0] ) . '</span><h3>' . esc_html( $c[1] ) . '</h3><p>' . esc_html( $c[2] ) . '</p></div></div>';
			}
			?>
		</div>
	</div>
</section>

<section class="sec" style="padding-top:20px">
	<div class="wrap split">
		<div>
			<span class="tagpill"><span class="dot-live"></span> Game day</span>
			<h2 style="margin:14px 0 12px">Every league. One app.</h2>
			<p>Following a team usually means stacking a sports network, a regional channel and two streaming apps. Here the sports channels, regional networks and your local station sit together in one TV guide.</p>
			<ul class="checks">
				<li>Regional and national sports channels</li>
				<li>PPV fight nights with no extra fee from us</li>
				<li>Canadian sports networks for hockey night</li>
				<li>Watch two games at once on a 2-device plan</li>
			</ul>
		</div>
		<div class="leagues">
			<?php
			$lg = array(
				array( 'NFL', 'Sundays to the Super Bowl', '1768879045902-6412996b9d51' ),
				array( 'NBA', 'October to June', '1770230512418-7aeb519dbe5d' ),
				array( 'NHL', 'USA & Canada', '1580748141549-71748dbe0bdc' ),
				array( 'MLB', '162 games', '1784550806155-01d8e2aba97a' ),
				array( 'MLS', 'and Liga MX', '1762013315117-1c8005ad2b41' ),
				array( 'UFC', 'PPV included', '1680022702604-292f21514497' ),
				array( 'Boxing', 'PPV included', '1509563268479-0f004cf3f58b' ),
				array( 'NCAA', 'Saturdays & March', '1781650104690-a5309d91a26b' ),
				array( 'Soccer', 'Europe\'s top leagues', '1629217855633-79a6925d6c47' ),
				array( 'CFL', 'Canadian football', '1758118473790-e626fa4c7c7c' ),
			);
			foreach ( $lg as $l ) {
				echo '<div class="league"><img src="https://images.unsplash.com/photo-' . esc_attr( $l[2] ) . '?w=360&q=70&auto=format&fit=crop" alt="" loading="lazy" decoding="async" width="360" height="240"><span>' . esc_html( $l[0] ) . ' <small>' . esc_html( $l[1] ) . '</small></span></div>';
			}
			?>
		</div>
	</div>
</section>

<section class="sec" style="padding-top:20px">
	<div class="wrap split">
		<div class="genres">
			<?php
			$sh = array(
				array( 'Action', 'Blockbusters & thrillers', '1762541693135-fb989de961e1' ),
				array( 'Drama', 'Full seasons', '1489599849927-2ee91cede3ba' ),
				array( 'Comedy', 'Series & films', '1536440136628-849c177e76a1' ),
				array( 'Family', 'Kids & animation', '1758611973339-faec9f953f1b' ),
				array( 'Docs', 'Nature, history, true crime', '1478720568477-152d9b164e26' ),
				array( 'Latino', 'Novelas y cine', '1758686254368-f74ae4ee660c' ),
				array( 'Bollywood', 'Hindi films', '1721733258410-35e699661ad6' ),
				array( 'Arabic', 'Series & cinema', '1548095115-45697e222a58' ),
			);
			foreach ( $sh as $g ) {
				echo '<div class="genre"><img src="https://images.unsplash.com/photo-' . esc_attr( $g[2] ) . '?w=360&q=70&auto=format&fit=crop" alt="" loading="lazy" decoding="async" width="360" height="240"><span>' . esc_html( $g[0] ) . ' <small>' . esc_html( $g[1] ) . '</small></span></div>';
			}
			?>
		</div>
		<div>
			<span class="tagpill">On demand</span>
			<h2 style="margin:14px 0 12px">Something for every night in</h2>
			<p>Alongside live TV, the library covers films and full series seasons, including titles in Spanish, Arabic, Hindi and more.</p>
		</div>
	</div>
</section>

<section class="sec">
	<div class="wrap">
		<h2 class="big-title">How a test-first order looks</h2>
		<p style="text-align:center;color:var(--soft);font-size:14px;margin:0">From first message to watching, on WhatsApp. You only pay at step 5.</p>
		<div class="phones">
			<div class="phone"><div class="top"><i></i>Support · online</div><div class="chat"><div class="bub me">Hi! I would like a test login for IPTV.</div><div class="bub">Hi! Sure, happy to help. Which device do you watch on?</div><div class="bub me">Firestick</div></div><span class="cap">1 · Message us</span></div>
			<div class="phone"><div class="top"><i></i>Support · online</div><div class="chat"><div class="bub">Open Downloader on your Firestick and install IPTV Smarters Pro. Here is the short guide.</div><div class="bub me">Done, it's installed</div></div><span class="cap">2 · Install the app</span></div>
			<div class="phone"><div class="top"><i></i>Support · online</div><div class="chat"><div class="bub">Here is your test login:<code>Server: http://•••••••<br>User: •••••••<br>Pass: •••••••</code></div><div class="bub me">Logging in now</div></div><span class="cap">3 · Get your login</span></div>
			<div class="phone"><div class="top"><i></i>Support · online</div><div class="chat"><div class="bub me screen"><div class="tvshot"></div></div><div class="bub me">Channels and the game are playing</div><div class="bub">Great! Check your locals and movies too.</div></div><span class="cap">4 · Test on your TV</span></div>
			<div class="phone"><div class="top"><i></i>Support · online</div><div class="chat"><div class="bub me">Everything works. I'll take 12 months.</div><div class="bub">Perfect, here is your secure payment link: $58 for 12 months.</div></div><span class="cap">5 · Then pay</span></div>
			<div class="phone"><div class="top"><i></i>Support · online</div><div class="chat"><div class="bub">Payment received. Your end date is set. Nothing renews automatically.</div><div class="bub">We're here 24/7 if you need anything.</div></div><span class="cap">6 · Enjoy</span></div>
		</div>
	</div>
</section>

<section class="sec" style="padding-top:20px">
	<div class="wrap">
		<div class="sec-head"><span class="tagpill">Honest comparison</span><h2>Cable or IPTV Smarters Pro Service?</h2></div>
		<div class="table-scroll"><table class="compare">
			<thead><tr><th></th><th>Cable / satellite</th><th>IPTV Smarters Pro Service</th></tr></thead>
			<tbody>
				<tr><td>Monthly cost</td><td>A large bill, often plus box rental</td><td>From $4.83/mo on 12 months</td></tr>
				<tr><td>Contract</td><td>Often 1–2 years</td><td>None, and nothing auto-renews</td></tr>
				<tr><td>Sports &amp; PPV</td><td>Extra tiers and per-event fees</td><td>Included on both plans</td></tr>
				<tr><td>Setup</td><td>Technician visit or dish install</td><td>An app, about 5 minutes</td></tr>
				<tr><td>Try before paying</td><td>Rarely</td><td>Login first, pay after it works</td></tr>
				<tr><td>International channels</td><td>Paid add-on packs</td><td>Included, from dozens of countries</td></tr>
			</tbody>
		</table></div>
	</div>
</section>

<section class="sec">
	<div class="wrap">
		<div class="sec-head"><h2>IPTV Smarters Pro Service questions</h2><p>Can't find yours? Message us on WhatsApp, any hour.</p></div>
		<div class="faq-wrap"><?php echo do_shortcode( '[sp_faq]' ); ?><p class="faq-more"><a href="<?php echo esc_url( home_url( '/faq/' ) ); ?>">All questions →</a></p></div>
	</div>
</section>

<section class="sec" style="padding-top:0">
	<div class="wrap">
		<div class="cta-box">
			<h2>Test it on your own TV before you pay</h2>
			<p>Message us on WhatsApp. We reply within 3 to 5 minutes, send your login first, and you pay only when everything works.</p>
			<a class="btn btn-outline" href="<?php echo esc_url( sp_wa_url( 'Hi! I would like a test login for IPTV.' ) ); ?>" rel="nofollow">Get my test login</a>
		</div>
	</div>
</section>

<?php endwhile; ?>
<?php get_footer(); ?>
