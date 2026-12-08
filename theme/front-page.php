<?php get_header(); ?>
<?php while ( have_posts() ) : the_post(); ?>

<section class="hero">
	<div class="wrap">
		<h1 class="rise">TiviMate IPTV Provider <em>Tested in TiviMate before you pay</em></h1>
		<p class="lead rise d1">TiviMate is the player. We are the service that fills it: live channels, sports, PPV, your local stations and a full TV guide, delivered as an Xtream Codes login that drops straight into TiviMate on your Fire TV, Android TV or Shield. You get the login first and pay only when it plays.</p>
		<div class="actions rise d2">
			<a class="btn btn-green" href="<?php echo esc_url( sp_wa_url( 'Hi! I use TiviMate and would like a test login.' ) ); ?>" rel="nofollow">Get my TiviMate login</a>
			<a class="btn btn-green" href="#plans">See plans from $13</a>
		</div>
		<div class="assure rise d3"><span>Xtream Codes + M3U</span><span>EPG included</span><span>Nothing auto-renews</span></div>
	</div>
</section>

<section class="sec--tight" style="padding-top:6px">
	<div class="wrap">
		<div class="marks" aria-label="What is included">
			<span class="mark m1">live sports</span>
			<span class="mark m2">PPV</span>
			<span class="mark m3">LOCALS</span>
			<span class="mark m4">EPG</span>
			<span class="mark m5">◉ catch up</span>
			<span class="mark m6">MOVIES</span>
			<span class="mark m7">series &amp; kids</span>
		</div>
		<div class="badges" aria-label="Leagues and events">
			<?php
			$lg = array( array( 'NFL', 'Sundays to the Super Bowl', 'sport' ), array( 'NBA', 'October to June', 'sport' ), array( 'NHL', 'USA & Canada', 'sport' ), array( 'MLB', '162 games', 'sport' ), array( 'MLS', 'and Liga MX', 'globe' ), array( 'UFC', 'PPV included', 'ppv' ), array( 'Boxing', 'PPV included', 'ppv' ), array( 'NCAA', 'Saturdays & March', 'sport' ), array( 'Soccer', 'Europe\'s top leagues', 'globe' ), array( 'CFL', 'Canadian football', 'sport' ) );
			foreach ( $lg as $i => $l ) {
				echo '<div class="badge" title="' . esc_attr( $l[0] . ': ' . $l[1] ) . '"><i class="b' . ( $i + 1 ) . '">' . sp_icon( $l[2] ) . '</i><small><b>' . esc_html( $l[0] ) . '</b><br>' . esc_html( $l[1] ) . '</small></div>';
			}
			?>
		</div>
	</div>
</section>

<section class="sec" style="padding-top:40px">
	<div class="wrap">
		<div class="sec-head"><h3 style="margin:0 0 6px">Popular Movies and Series</h3><h2>Find <span class="g">Movies</span> &amp; <span class="g">Series</span> all in one place</h2></div>
		<div class="posters" aria-label="On-demand library">
			<div class="poster pt-a"><svg class="art" viewBox="0 0 200 300" preserveAspectRatio="xMidYMid slice" aria-hidden="true"><circle cx="100" cy="90" r="46" fill="rgba(255,255,255,.12)"/><path d="M0 300V190l40-30 30 20 40-50 40 40 50-30v160z" fill="rgba(0,0,0,.45)"/></svg><b>Action<small>Blockbusters &amp; thrillers</small></b></div>
			<div class="poster pt-b"><svg class="art" viewBox="0 0 200 300" preserveAspectRatio="xMidYMid slice" aria-hidden="true"><g fill="rgba(0,0,0,.14)"><circle cx="70" cy="110" r="34"/><circle cx="130" cy="110" r="34"/></g><path d="M55 120q15 18 30 0M115 120q15 18 30 0" stroke="rgba(0,0,0,.4)" stroke-width="4" fill="none"/></svg><b>Comedy<small>Series &amp; films</small></b></div>
			<div class="poster pt-c"><svg class="art" viewBox="0 0 200 300" preserveAspectRatio="xMidYMid slice" aria-hidden="true"><path d="M0 220h200v80H0z" fill="rgba(0,0,0,.35)"/><path d="M70 220l10-60h40l10 60" fill="rgba(0,0,0,.4)"/><circle cx="100" cy="140" r="16" fill="rgba(0,0,0,.4)"/></svg><b>Drama<small>Full seasons</small></b></div>
			<div class="poster pt-d"><svg class="art" viewBox="0 0 200 300" preserveAspectRatio="xMidYMid slice" aria-hidden="true"><g fill="rgba(0,0,0,.55)"><circle cx="40" cy="60" r="3"/><circle cx="70" cy="40" r="3"/><circle cx="120" cy="70" r="3"/><circle cx="160" cy="45" r="3"/><circle cx="95" cy="100" r="3"/><circle cx="145" cy="110" r="3"/><circle cx="55" cy="120" r="3"/></g><path d="M80 300V180h40v120z" fill="rgba(0,0,0,.45)"/></svg><b>Docs<small>Nature, history, true crime</small></b></div>
			<div class="poster pt-e"><svg class="art" viewBox="0 0 200 300" preserveAspectRatio="xMidYMid slice" aria-hidden="true"><path d="M100 150c-30-40-80-10-50 30l50 50 50-50c30-40-20-70-50-30z" fill="rgba(255,255,255,.14)"/></svg><b>Family<small>Kids &amp; animation</small></b></div>
		</div>
	</div>
</section>

<section class="sec">
	<div class="wrap split">
		<div class="art-col">
			<div class="tvart" aria-hidden="true">
				<div class="blob"></div>
				<div class="screen"><div class="side"><span></span><span></span><span></span><span></span><span></span><span></span><span></span></div><div class="grid-ch"><i class="c1">NEWS</i><i class="c2">SPORT</i><i class="c3">LOCAL</i><i class="c4">PPV</i><i class="c5">KIDS</i><i class="c6">DOCS</i><i class="c7">MOVIES</i><i class="c8">MUSIC</i><i class="c2">HOCKEY</i><i class="c3">SOCCER</i><i class="c1">FIGHT</i><i class="c5">FAMILY</i></div></div>
				<div class="stand"></div>
			</div>
		</div>
		<div>
			<span class="kicker"><span class="dot-live"></span> In TiviMate in 2 minutes</span>
			<h2>Add the playlist. Done.</h2>
			<p>Open TiviMate, choose <strong>Add playlist</strong>, pick <strong>Xtream Codes</strong> and type the three details we send you. TiviMate loads the channels, the guide and the on-demand library on its own.</p>
			<ul class="checks">
				<li>Works with free TiviMate and TiviMate Premium</li>
				<li>Recording and multi-view need Premium (sold by the app's developer)</li>
				<li>M3U link and EPG URL available if you prefer them</li>
				<li>We walk you through it on WhatsApp if you get stuck</li>
			</ul>
			<a class="btn btn-green" href="<?php echo esc_url( home_url( '/tivimate-setup-guide/' ) ); ?>">Full TiviMate setup guide</a>
		</div>
	</div>
</section>

<section class="sec" id="plans">
	<div class="wrap">
		<div class="sec-head"><span class="kicker">Price plan · USD</span><h2>TiviMate IPTV subscription plans</h2><p>One payment, nothing renews. Standard suits most US and Canadian homes; Elite adds a much bigger international lineup. Every plan works in TiviMate.</p></div>
		<?php echo do_shortcode( '[sp_plans]' ); ?>
		<div class="trial-bar"><b>24 Hours</b><b>Free trial</b><a class="btn btn-green btn-sm" href="<?php echo esc_url( home_url( '/free-trial/' ) ); ?>">Get Started</a></div>
	</div>
</section>

<section class="sec">
	<div class="wrap start">
		<div>
			<span class="kicker">How ordering works</span>
			<h2>Login first. Payment last.</h2>
			<p>Most sellers take your money first. We do it the other way round. Once you have added the login in TiviMate, you have instant access to live channels, the guide and the on-demand library.</p>
			<div class="tvart" aria-hidden="true" style="max-width:420px;margin:26px 0 0">
				<div class="screen"><div class="side"><span></span><span></span><span></span><span></span><span></span></div><div class="grid-ch"><i class="c2">SPORT</i><i class="c1">NEWS</i><i class="c4">PPV</i><i class="c3">LOCAL</i><i class="c6">DOCS</i><i class="c5">KIDS</i><i class="c7">MOVIES</i><i class="c8">SERIES</i></div></div>
				<div class="stand"></div>
			</div>
		</div>
		<div class="steps-box">
			<ol>
				<li><div><strong>Message us</strong><span>Tap a WhatsApp button. We usually reply within 3 to 5 minutes, day or night.</span></div></li>
				<li><div><strong>Get your Xtream login</strong><span>We send the server URL, username and password.</span></div></li>
				<li><div><strong>Add it to TiviMate</strong><span>Check channels, guide and movies on your own TV.</span></div></li>
				<li><div><strong>Then pay</strong><span>We send a secure payment link and set your end date.</span></div></li>
			</ol>
		</div>
	</div>
</section>

<section class="sec">
	<div class="wrap">
		<div class="sec-head"><span class="kicker">Why TiviMate users pick us</span><h2>A service shaped around how TiviMate works</h2><p>TiviMate shines when the provider gets the details right: clean channel groups, a guide that lines up, and logos that load. That is what we focus on.</p></div>
		<div class="engage">
			<?php
			$cats = array(
				array( 'local', 'Xtream Codes login', 'Username, password and server URL. TiviMate builds the channel list, guide and VOD from it.' ),
				array( 'news', 'TV guide that lines up', 'EPG data matched to the channels, so the grid shows what is actually on.' ),
				array( 'sport', 'Sports & PPV', 'Football, basketball, hockey, baseball, soccer and fight nights in one guide.' ),
				array( 'movie', 'Movies & series', 'On-demand library that shows in TiviMate\'s Movies and Shows sections.' ),
				array( 'request', 'Catch up from the guide', 'Where a channel has an archive, replay past shows in TiviMate Premium.' ),
				array( 'globe', 'International', 'Spanish, Arabic, Persian, Polish, Greek, Hindi and more.' ),
				array( 'kids', 'Kids & family', 'Cartoons and family channels, with TiviMate\'s parental lock.' ),
				array( 'ppv', 'Multi-screen plans', 'Watch on 2, 3 or 4 screens at once with a multi-device plan.' ),
			);
			foreach ( $cats as $c ) {
				echo '<div class="eng"><i>' . sp_icon( $c[0] ) . '</i><h3>' . esc_html( $c[1] ) . '</h3><p>' . esc_html( $c[2] ) . '</p></div>';
			}
			?>
		</div>
	</div>
</section>

<section class="sec">
	<div class="wrap">
		<div class="sec-head"><span class="kicker">How it works</span><h2>What a test-first order looks like</h2><p>From first message to watching in TiviMate, on WhatsApp. You only pay at step 5.</p></div>
		<div class="phones">
			<div class="phone"><div class="top"><i></i>Support · online</div><div class="chat"><div class="bub me">Hi! I use TiviMate and would like a test login.</div><div class="bub">Hi! Sure. Which device is TiviMate on?</div><div class="bub me">Fire TV Stick 4K</div></div><span class="cap">1 · Message us</span></div>
			<div class="phone"><div class="top"><i></i>Support · online</div><div class="chat"><div class="bub">Here is your Xtream Codes login:<code>Server: http://•••••••<br>User: •••••••<br>Pass: •••••••</code></div><div class="bub me">Got it</div></div><span class="cap">2 · Get your login</span></div>
			<div class="phone"><div class="top"><i></i>Support · online</div><div class="chat"><div class="bub">In TiviMate: Add playlist → Xtream Codes → type the 3 details → Next.</div><div class="bub me">Channels and guide are loading</div></div><span class="cap">3 · Add to TiviMate</span></div>
			<div class="phone"><div class="top"><i></i>Support · online</div><div class="chat"><div class="bub me screen"><div class="tvshot"></div></div><div class="bub me">The game is on and the EPG lines up</div><div class="bub">Great! Try a movie and catch up too.</div></div><span class="cap">4 · Test it</span></div>
			<div class="phone"><div class="top"><i></i>Support · online</div><div class="chat"><div class="bub me">All good. I'll take 12 months.</div><div class="bub">Here is your secure payment link: $58 for 12 months.</div></div><span class="cap">5 · Then pay</span></div>
			<div class="phone"><div class="top"><i></i>Support · online</div><div class="chat"><div class="bub">Payment received, end date set. Nothing renews automatically.</div><div class="bub">We're here 24/7 if you need anything.</div></div><span class="cap">6 · Enjoy</span></div>
		</div>
	</div>
</section>

<section class="sec">
	<div class="wrap split compat">
		<div>
			<h2>Devices that run TiviMate</h2>
			<p>TiviMate is built for Android-based TV devices: Fire TV Stick and Fire TV Cube, Android TV and Google TV televisions and boxes, and NVIDIA Shield. On Samsung, LG or Roku TVs, plug in a Fire TV Stick or use a different player; our login works there too.</p>
			<div class="btns"><a class="btn btn-green" href="<?php echo esc_url( home_url( '/tivimate-setup-guide/' ) ); ?>">Setup guide</a></div>
		</div>
		<div class="devart" aria-hidden="true">
			<div class="monitor"><div class="side"><span></span><span></span><span></span><span></span><span></span><span></span></div><div class="tiles"><i class="c1"></i><i class="c4"></i><i class="c2"></i><i class="c6"></i><i class="c5"></i><i class="c3"></i><i class="c8"></i><i class="c7"></i></div></div>
			<div class="console"></div>
			<div class="phone-dev"></div>
		</div>
	</div>
	<div class="wrap"><?php echo sp_brand_tiles(); ?></div>
</section>

<section class="sec">
	<div class="wrap">
		<div class="sec-head"><span class="kicker">Honest comparison</span><h2>The app versus the service</h2><p>People often search for a "TiviMate subscription" expecting channels. Here is who sells what.</p></div>
		<div class="table-scroll"><table class="compare">
			<thead><tr><th></th><th>TiviMate Premium</th><th>Our IPTV service</th></tr></thead>
			<tbody>
				<tr><td>What it is</td><td>An upgrade to the player app</td><td>The channels, guide and library</td></tr>
				<tr><td>Sold by</td><td>TiviMate's developer</td><td>Us, an independent provider</td></tr>
				<tr><td>Includes channels</td><td>No</td><td>Yes, 19,000+ or 55,000+</td></tr>
				<tr><td>Unlocks</td><td>Recording, multi-view, more playlists</td><td>Live TV, sports, PPV, VOD, EPG</td></tr>
				<tr><td>Do you need it?</td><td>Optional</td><td>Yes, TiviMate has no channels of its own</td></tr>
			</tbody>
		</table></div>
	</div>
</section>

<section class="sec">
	<div class="wrap">
		<div class="sec-head"><span class="kicker">FAQ</span><h2>TiviMate IPTV questions</h2><p>Can't find yours? Message us on WhatsApp, any hour. <a href="<?php echo esc_url( home_url( '/faq/' ) ); ?>">All questions →</a></p></div>
		<div class="faq-split">
			<div class="faq-art" aria-hidden="true"><div class="wall"><i class="c2"></i><i class="c4"></i><i class="c1"></i><i class="c3"></i><i class="c6"></i><i class="c5"></i></div><div class="sofa"></div></div>
			<div class="faq-box"><?php echo do_shortcode( '[sp_faq]' ); ?></div>
		</div>
		<?php echo do_shortcode( '[sp_cta]' ); ?>
	</div>
</section>

<?php endwhile; ?>
<?php get_footer(); ?>
