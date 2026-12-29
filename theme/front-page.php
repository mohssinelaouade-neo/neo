<?php get_header(); ?>
<?php while ( have_posts() ) : the_post(); ?>

<section class="hero">
	<div class="wrap">
		<h1 class="rise">TiviMate IPTV Provider <em>Ready in TiviMate within minutes</em></h1>
		<p class="lead rise d1">TiviMate is the player. We are the service that fills it: live channels, sports, PPV, your local stations and a full TV guide, delivered as an Xtream Codes login that drops straight into TiviMate on your Fire TV, Android TV or Shield. Pay with a secure link and get your login within minutes.</p>
		<div class="actions rise d2">
			<a class="btn btn-green" href="<?php echo esc_url( sp_wa_url( 'Hi! I use TiviMate and would like to order.' ) ); ?>" rel="nofollow">Get my TiviMate login</a>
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
			$lg = array(
				array( 'NFL', 'Sundays to the Super Bowl', '1768879045902-6412996b9d51', 'American football game in a stadium' ),
				array( 'NBA', 'October to June', '1770230512418-7aeb519dbe5d', 'Basketball players jumping for a rebound' ),
				array( 'NHL', 'USA & Canada', '1580748141549-71748dbe0bdc', 'Ice hockey players on the ice' ),
				array( 'MLB', '162 games', '1784550806155-01d8e2aba97a', 'Baseball game under stadium lights' ),
				array( 'MLS', 'and Liga MX', '1762013315117-1c8005ad2b41', 'Soccer match in a packed stadium at night' ),
				array( 'UFC', 'PPV included', '1680022702604-292f21514497', 'Two fighters in a cage' ),
				array( 'Boxing', 'PPV included', '1509563268479-0f004cf3f58b', 'Boxers in a ring at a packed arena' ),
				array( 'NCAA', 'Saturdays & March', '1781650104690-a5309d91a26b', 'College football stadium at night' ),
				array( 'Soccer', 'Europe\'s top leagues', '1629217855633-79a6925d6c47', 'Fans watching a soccer game in a stadium' ),
				array( 'CFL', 'Canadian football', '1758118473790-e626fa4c7c7c', 'Football players running onto the field' ),
			);
			foreach ( $lg as $l ) {
				echo '<div class="badge" title="' . esc_attr( $l[0] . ': ' . $l[1] ) . '"><i class="ph"><img src="https://images.unsplash.com/photo-' . esc_attr( $l[2] ) . '?w=200&q=70&auto=format&fit=crop" alt="' . esc_attr( $l[3] ) . '" loading="lazy" decoding="async" width="104" height="104"><b>' . esc_html( $l[0] ) . '</b></i><small>' . esc_html( $l[1] ) . '</small></div>';
			}
			?>
		</div>
	</div>
</section>

<section class="sec" style="padding-top:40px">
	<div class="wrap">
		<div class="sec-head"><h3 style="margin:0 0 6px">Popular Movies and Series</h3><h2>Find <span class="g">Movies</span> &amp; <span class="g">Series</span> all in one place</h2></div>
		<div class="posters" aria-label="On-demand library">
			<div class="poster pt-a"><img class="art" src="https://images.unsplash.com/photo-1509563268479-0f004cf3f58b?w=700&q=70&auto=format&fit=crop" alt="Night arena with a live event" loading="lazy" decoding="async" width="600" height="1000"><b>Action<small>Blockbusters &amp; thrillers</small></b></div>
			<div class="poster pt-b"><img class="art" src="https://images.unsplash.com/photo-1536440136628-849c177e76a1?w=700&q=70&auto=format&fit=crop" alt="Neon-lit cinema room" loading="lazy" decoding="async" width="600" height="1000"><b>Comedy<small>Series &amp; films</small></b></div>
			<div class="poster pt-c"><img class="art" src="https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?w=700&q=70&auto=format&fit=crop" alt="Red cinema seats" loading="lazy" decoding="async" width="600" height="1000"><b>Drama<small>Full seasons</small></b></div>
			<div class="poster pt-d"><img class="art" src="https://images.unsplash.com/photo-1478720568477-152d9b164e26?w=700&q=70&auto=format&fit=crop" alt="Vintage film projector" loading="lazy" decoding="async" width="600" height="1000"><b>Docs<small>Nature, history, true crime</small></b></div>
			<div class="poster pt-e"><img class="art" src="https://images.unsplash.com/photo-1758598738327-82de3cb31c56?w=700&q=70&auto=format&fit=crop" alt="Mother and son watching TV on the couch" loading="lazy" decoding="async" width="600" height="1000"><b>Family<small>Kids &amp; animation</small></b></div>
		</div>
	</div>
</section>

<section class="sec">
	<div class="wrap split">
		<div class="art-col">
			<div class="photo-blob"><img src="https://images.unsplash.com/photo-1758525862375-7bdcf3186d64?w=1000&q=70&auto=format&fit=crop" alt="Friends watching TV with snacks on the couch" loading="lazy" decoding="async" width="1000" height="560"></div>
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
		<div class="trial-bar"><b>1 month</b><b>$13 to start</b><a class="btn btn-green btn-sm" href="<?php echo esc_url( home_url( '/free-trial/' ) ); ?>">Get Started</a></div>
	</div>
</section>

<section class="sec">
	<div class="wrap start">
		<div>
			<span class="kicker">How ordering works</span>
			<h2>Order in minutes. Watch tonight.</h2>
			<p>Pay with a secure link, get your Xtream Codes login within minutes and add it in TiviMate: live channels, the guide and the on-demand library load right away. Refund within 7 days if we cannot make it work.</p>
			<div class="photo-tv"><img src="https://images.unsplash.com/photo-1724061409979-420a38c25bcc?w=900&q=70&auto=format&fit=crop" alt="Home theater with recliners and a big TV" loading="lazy" decoding="async" width="900" height="560"></div>
		</div>
		<div class="steps-box">
			<ol>
				<li><div><strong>Message us</strong><span>Tap a WhatsApp button. We usually reply within 3 to 5 minutes, day or night.</span></div></li>
				<li><div><strong>Pay securely</strong><span>PayPal, card or Apple Pay through a secure link.</span></div></li>
				<li><div><strong>Get your Xtream login</strong><span>Server URL, username and password, within minutes.</span></div></li>
				<li><div><strong>Add it to TiviMate</strong><span>Channels, guide and movies load right away. 7-day refund if we cannot fix a problem.</span></div></li>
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
		<div class="sec-head"><span class="kicker">How it works</span><h2>What an order looks like</h2><p>From first message to watching in TiviMate, on WhatsApp..</p></div>
		<div class="phones">
			<div class="phone"><div class="top"><i></i>Support · online</div><div class="chat"><div class="bub me">Hi! I use TiviMate and would like to order.</div><div class="bub">Hi! Sure. Which device is TiviMate on?</div><div class="bub me">Fire TV Stick 4K</div></div><span class="cap">1 · Message us</span></div>
			<div class="phone"><div class="top"><i></i>Support · online</div><div class="chat"><div class="bub me">12 months, please.</div><div class="bub">Here is your secure payment link: $58 for 12 months.</div></div><span class="cap">2 · Pay securely</span></div>
			<div class="phone"><div class="top"><i></i>Support · online</div><div class="chat"><div class="bub">Payment received! Here is your Xtream Codes login:<code>Server: http://•••••••<br>User: •••••••<br>Pass: •••••••</code></div><div class="bub me">Got it</div></div><span class="cap">3 · Get your login</span></div>
			<div class="phone"><div class="top"><i></i>Support · online</div><div class="chat"><div class="bub">In TiviMate: Add playlist → Xtream Codes → type the 3 details → Next.</div><div class="bub me">Channels and guide are loading</div></div><span class="cap">4 · Add to TiviMate</span></div>
			<div class="phone"><div class="top"><i></i>Support · online</div><div class="chat"><div class="bub me screen"><div class="tvshot"></div></div><div class="bub me">The game is on and the EPG lines up</div><div class="bub">Great! Try a movie and catch up too.</div></div><span class="cap">5 · Watch</span></div>
			<div class="phone"><div class="top"><i></i>Support · online</div><div class="chat"><div class="bub">Your end date is set. Nothing renews automatically.</div><div class="bub">We're here 24/7 if you need anything.</div></div><span class="cap">6 · Enjoy</span></div>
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
		<div class="photo-dev"><img src="https://images.unsplash.com/photo-1426024084828-5da21e13f5dc?w=900&q=70&auto=format&fit=crop" alt="Laptop, tablet and phone on a desk" loading="lazy" decoding="async" width="900" height="600"><img class="tvbadge" src="https://images.unsplash.com/photo-1759735218086-67f9f853ab8b?w=500&q=70&auto=format&fit=crop" alt="Living room with a smart TV" loading="lazy" decoding="async" width="500" height="320"></div>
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
			<div class="faq-art"><img src="https://images.unsplash.com/photo-1758686254368-f74ae4ee660c?w=1000&q=70&auto=format&fit=crop" alt="Couple watching TV with popcorn at home" loading="lazy" decoding="async" width="1000" height="560"></div>
			<div class="faq-box"><?php echo do_shortcode( '[sp_faq]' ); ?></div>
		</div>
		<?php echo do_shortcode( '[sp_cta]' ); ?>
	</div>
</section>

<?php endwhile; ?>
<?php get_footer(); ?>
