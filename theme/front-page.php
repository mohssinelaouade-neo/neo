<?php get_header(); ?>
<?php while ( have_posts() ) : the_post(); ?>

<section class="hero">
	<div class="wrap">
		<div>
			<span class="eyebrow rise"><span class="dot-live"></span> IPTV for the USA &amp; Canada</span>
			<h1 class="rise d1">IPTV Smarters Pro Service <em>Test it before you pay</em></h1>
			<p class="lead rise d2">Live sports, PPV fight nights, your local channels and a huge movie and series library on the TV, Firestick or phone you already own. We send your login first. You pay only when it plays.</p>
			<div class="actions rise d3">
				<a class="btn btn-wa" href="<?php echo esc_url( sp_wa_url( 'Hi! I would like a test login for IPTV.' ) ); ?>" rel="nofollow"><?php echo sp_icon( 'wa' ); ?>Get my test login</a>
				<a class="btn btn-ghost" href="#plans">See plans from $13</a>
			</div>
			<div class="assure rise d4"><span>No card to test</span><span>No contract</span><span>Nothing auto-renews</span></div>
		</div>
		<div class="tv rise d2" aria-hidden="true">
			<span class="tv__badge">Login first · pay after</span>
			<div class="tv__screen">
				<div class="tv__bar"><span>TV Guide · Tonight</span><b><span class="dot-live"></span> Live</b></div>
				<div class="epg">
					<?php
					$rows = array(
						array( 'Sports 1', 'Sunday football · late game', '4th quarter', true ),
						array( 'Local', 'Evening news & weather', 'Your city', false ),
						array( 'PPV', 'Fight night · main card', 'Included', true ),
						array( 'Hockey', 'Hockey night', '2nd period', true ),
						array( 'Movies', 'Blockbuster premiere', 'On demand', false ),
						array( 'Latino', 'Novela de la noche', 'En español', false ),
					);
					foreach ( $rows as $r ) {
						echo '<div class="epg__row' . ( $r[3] ? ' is-live' : '' ) . '"><div class="epg__ch">' . esc_html( $r[0] ) . '</div><div class="epg__prog"><strong>' . esc_html( $r[1] ) . '</strong><small>' . esc_html( $r[2] ) . '</small>' . ( $r[3] ? '<i></i>' : '' ) . '</div></div>';
					}
					?>
				</div>
			</div>
			<div class="tv__stand"></div>
		</div>
	</div>
</section>

<section class="sec--tight">
	<div class="wrap">
		<div class="score">
			<div><b>19,000+</b><span>channels on Standard</span></div>
			<div><b>55,000+</b><span>channels on Elite</span></div>
			<div><b>3–5 min</b><span>typical WhatsApp reply</span></div>
			<div><b>24/7</b><span>real people, any hour</span></div>
			<div><b>$4.83</b><span>a month on 12 months</span></div>
		</div>
	</div>
</section>

<section class="sec">
	<div class="wrap">
		<div class="sec-head"><span class="eyebrow">What's on</span><h2>Everything cable gave you. Minus the bill.</h2><p>One IPTV Smarters Pro service login unlocks live TV, sports, local stations and an on-demand library for the whole household, in the USA and Canada.</p></div>
		<p class="swipe-hint">Swipe for more →</p>
		<div class="cats">
			<?php
			$cats = array(
				array( 'sport', 'Live sports', 'Football, basketball, hockey, baseball, soccer and college games.' ),
				array( 'ppv', 'PPV events', 'UFC and boxing fight nights, part of the plan, not an add-on.' ),
				array( 'local', 'Local stations', 'US network affiliates and Canadian stations with local news.' ),
				array( 'news', 'News', 'National and world news channels around the clock.' ),
				array( 'movie', 'Movies & series', 'A huge on-demand library of films and full seasons.' ),
				array( 'kids', 'Kids & family', 'Cartoons and family channels for the little ones.' ),
				array( 'globe', 'International', 'Spanish, Arabic, Persian, Polish, Greek, Hindi and more.' ),
				array( 'request', 'Ask for a channel', 'Something missing? Tell us and our team tries to add it.' ),
			);
			foreach ( $cats as $c ) {
				echo '<div class="cat">' . sp_icon( $c[0] ) . '<h3>' . esc_html( $c[1] ) . '</h3><p>' . esc_html( $c[2] ) . '</p></div>';
			}
			?>
		</div>
	</div>
</section>

<section class="sec sec--alt">
	<div class="wrap split">
		<div>
			<span class="eyebrow"><span class="dot-live"></span> Game day</span>
			<h2 style="font-size:clamp(34px,5vw,56px);margin:10px 0 12px">Every league. One app.</h2>
			<p style="color:var(--soft);font-size:18px">Following a team usually means stacking a sports network, a regional channel and two streaming apps. Here the sports channels, regional networks and your local station sit together in one TV guide.</p>
			<ul class="checks">
				<li>Regional and national sports channels</li>
				<li>PPV fight nights with no extra fee from us</li>
				<li>Canadian sports networks for hockey night</li>
				<li>Watch two games at once on a 2-device plan</li>
			</ul>
			<p style="margin-top:22px"><a class="btn btn-ghost" href="<?php echo esc_url( home_url( '/iptv-plans/' ) ); ?>">See the plans →</a></p>
		</div>
		<div class="leagues">
			<?php
			$lg = array( array( 'NFL', 'Sundays to the Super Bowl' ), array( 'NBA', 'October to June' ), array( 'NHL', 'USA & Canada' ), array( 'MLB', '162 games' ), array( 'MLS', 'and Liga MX' ), array( 'UFC', 'PPV included' ), array( 'Boxing', 'PPV included' ), array( 'NCAA', 'Saturdays & March' ), array( 'Soccer', 'Europe\'s top leagues' ), array( 'CFL', 'Canadian football' ) );
			foreach ( $lg as $l ) {
				echo '<div class="league">' . esc_html( $l[0] ) . ' <small>' . esc_html( $l[1] ) . '</small></div>';
			}
			?>
		</div>
	</div>
</section>

<section class="sec" id="plans">
	<div class="wrap">
		<div class="sec-head"><span class="eyebrow">Plans &amp; prices · USD</span><h2>IPTV Smarters Pro plans. Pay once, nothing renews.</h2><p>The longer the plan, the less you pay per month. Standard suits most US and Canadian homes; Elite adds a much bigger international lineup.</p></div>
		<p class="swipe-hint">Swipe to compare plan lengths →</p>
		<?php echo do_shortcode( '[sp_plans]' ); ?>
	</div>
</section>

<section class="sec sec--alt">
	<div class="wrap">
		<div class="sec-head"><span class="eyebrow">How ordering works</span><h2>About five minutes, start to finish</h2><p>Most sellers take your money first. We do it the other way round.</p></div>
		<p class="swipe-hint">Swipe for more →</p>
		<ol class="steps">
			<li><strong>Message us</strong>Tap a WhatsApp button. We usually reply within 3 to 5 minutes, day or night.</li>
			<li><strong>Tell us your device</strong>Firestick, smart TV, phone or computer. We help you install the app.</li>
			<li><strong>Get your login</strong>Sign in and check your channels play on your own screen.</li>
			<li><strong>Then pay</strong>We send a secure payment link and set your end date.</li>
		</ol>
	</div>
</section>

<section class="sec">
	<div class="wrap">
		<div class="sec-head"><span class="eyebrow">On demand</span><h2>Something for every night in</h2><p>Alongside live TV, the library covers films and full series seasons, including titles in Spanish, Arabic, Hindi and more.</p></div>
		<div class="shelf">
			<?php
			$sh = array( array( 'Action', 'Blockbusters & thrillers' ), array( 'Drama', 'Full seasons' ), array( 'Comedy', 'Series & films' ), array( 'Family', 'Kids & animation' ), array( 'Docs', 'Nature, history, true crime' ), array( 'Latino', 'Novelas y cine' ), array( 'Bollywood', 'Hindi films' ), array( 'Arabic', 'Series & cinema' ) );
			foreach ( $sh as $i => $s ) {
				echo '<div class="poster p' . ( $i + 1 ) . '"><i>' . sprintf( '%02d', $i + 1 ) . '</i><b>' . esc_html( $s[0] ) . '</b><small>' . esc_html( $s[1] ) . '</small></div>';
			}
			?>
		</div>
	</div>
</section>

<section class="sec sec--alt">
	<div class="wrap">
		<div class="sec-head"><span class="eyebrow">Devices</span><h2>IPTV Smarters Pro on the TV you already own</h2><p>No new box, no technician. Fire TV Stick, smart TVs, Android boxes, phones, tablets and computers all work. The login runs in IPTV Smarters Pro and other popular players such as TiviMate and IBO Player. <a href="/setup-guide/">Setup guide →</a></p></div>
		<p class="swipe-hint">Swipe to see all brands →</p>
		<?php echo sp_brand_tiles(); ?>
	</div>
</section>

<section class="sec">
	<div class="wrap">
		<div class="sec-head"><span class="eyebrow">Honest comparison</span><h2>Cable or IPTV Smarters Pro Service?</h2></div>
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

<section class="sec sec--alt">
	<div class="wrap">
		<div class="split" style="align-items:start">
			<div><span class="eyebrow">Questions</span><h2 style="font-size:clamp(34px,5vw,56px);margin:10px 0 12px">IPTV Smarters Pro Service questions</h2><p style="color:var(--soft)">Can't find yours? Message us on WhatsApp, any hour.</p><p><a href="<?php echo esc_url( home_url( '/faq/' ) ); ?>">All questions →</a></p></div>
			<div><?php echo do_shortcode( '[sp_faq]' ); ?></div>
		</div>
		<?php echo do_shortcode( '[sp_cta]' ); ?>
	</div>
</section>

<?php endwhile; ?>
<?php get_footer(); ?>
