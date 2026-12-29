<?php get_header(); ?>
<?php while ( have_posts() ) : the_post(); ?>
<?php
$u = function ( $id, $w = 700 ) {
	return 'https://images.unsplash.com/photo-' . $id . '?w=' . $w . '&q=70&auto=format&fit=crop';
};
?>
<section class="hero">
	<div class="wrap">
		<h1 class="rise">IPTV Canada <em>Login within minutes, 7-day refund</em></h1>
		<p class="lead rise d1">Live NHL hockey, CFL, NBA and cricket, your Canadian and US channels, Indian and Punjabi channels, and a big movie and series library on your TV, Fire TV Stick or phone. Order on WhatsApp, pay with a secure link and get your login within minutes. En français&nbsp;: <a href="<?php echo esc_url( home_url( '/fr/' ) ); ?>">IPTV Québec</a>.</p>
		<div class="actions rise d2">
			<a class="btn btn-green" href="<?php echo esc_url( sp_wa_url( 'Hi! I am in Canada and would like an IPTV login. How do I order?' ) ); ?>" rel="nofollow">Get my Canada login</a>
			<a class="btn btn-green" href="#plans">See plans from $13</a>
		</div>
		<div class="assure rise d3"><span>Prices in USD</span><span>Login in minutes</span><span>Nothing auto-renews</span></div>
	</div>
</section>

<section class="sec--tight" style="padding-top:6px">
	<div class="wrap">
		<div class="marks" aria-label="What is included">
			<span class="mark m1">hockey night</span>
			<span class="mark m2">PPV</span>
			<span class="mark m3">CANADA</span>
			<span class="mark m4">EPG</span>
			<span class="mark m5">◉ catch up</span>
			<span class="mark m6">QUÉBEC</span>
			<span class="mark m7">desi &amp; punjabi</span>
		</div>
		<div class="badges" aria-label="Leagues and events">
			<?php
			$lg = array(
				array( 'NHL', 'Every Canadian team', '1545471977-94cac22e71ed', 'Ice hockey players chasing the puck' ),
				array( 'CFL', 'Grey Cup season', '1522778526097-ce0a22ceb253', 'Football stadium in daylight' ),
				array( 'NBA', 'Raptors & more', '1765924705648-9a0731ac5202', 'Basketball game in a crowded arena' ),
				array( 'MLB', 'Blue Jays & more', '1785627941142-9c23e32bff03', 'Baseball stadium at night' ),
				array( 'MLS', 'Canada & USA', '1679391029864-d46f366a456b', 'Soccer stadium full of fans' ),
				array( 'Cricket', 'IPL & World Cup', '1593341646782-e0b495cff86d', 'Cricket batsman hitting the ball' ),
				array( 'UFC', 'PPV included', '1546711076-85a7923432ab', 'Two fighters inside a ring' ),
				array( 'Boxing', 'Fight nights', '1495555687398-3f50d6e79e1e', 'Two boxers sparring' ),
				array( 'Soccer', 'Europe\'s top leagues', '1434648957308-5e6a859697e8', 'Fans watching a soccer game' ),
				array( 'Tennis', 'Grand Slams', '1767437900523-ef9bfc60a541', 'Crowded tennis stadium' ),
			);
			foreach ( $lg as $l ) {
				echo '<div class="badge" title="' . esc_attr( $l[0] . ': ' . $l[1] ) . '"><i class="ph"><img src="' . esc_url( $u( $l[2], 200 ) ) . '" alt="' . esc_attr( $l[3] ) . '" loading="lazy" decoding="async" width="104" height="104"><b>' . esc_html( $l[0] ) . '</b></i><small>' . esc_html( $l[1] ) . '</small></div>';
			}
			?>
		</div>
	</div>
</section>

<section class="sec" style="padding-top:40px">
	<div class="wrap">
		<div class="sec-head"><h3 style="margin:0 0 6px">What Canadians watch</h3><h2>From <span class="g">hockey night</span> to <span class="g">Bollywood</span>, one login</h2></div>
		<div class="posters" aria-label="What is included">
			<div class="poster pt-a"><img class="art" src="<?php echo esc_url( $u( '1547054731-f9974ff86ece' ) ); ?>" alt="Two ice hockey players on the rink" loading="lazy" decoding="async" width="600" height="1000"><b>Hockey<small>NHL every night</small></b></div>
			<div class="poster pt-b"><img class="art" src="<?php echo esc_url( $u( '1553525553-f373087438be' ) ); ?>" alt="Snowy street in Montreal" loading="lazy" decoding="async" width="600" height="1000"><b>Québec<small>Chaînes en français</small></b></div>
			<div class="poster pt-c"><img class="art" src="<?php echo esc_url( $u( '1675693303492-9a5bc898bf94' ) ); ?>" alt="Cricket stadium under a red evening sky" loading="lazy" decoding="async" width="600" height="1000"><b>Cricket<small>Desi &amp; Punjabi TV</small></b></div>
			<div class="poster pt-d"><img class="art" src="<?php echo esc_url( $u( '1560169897-fc0cdbdfa4d5' ) ); ?>" alt="Flat screen TV on in a dark room" loading="lazy" decoding="async" width="600" height="1000"><b>Movies<small>And full series</small></b></div>
			<div class="poster pt-e"><img class="art" src="<?php echo esc_url( $u( '1692188071339-2825a8a997f1' ) ); ?>" alt="Two friends relaxing on a couch" loading="lazy" decoding="async" width="600" height="1000"><b>Family<small>Kids &amp; news</small></b></div>
		</div>
	</div>
</section>

<section class="sec">
	<div class="wrap split">
		<div class="art-col">
			<div class="photo-blob"><img src="<?php echo esc_url( $u( '1772724317636-d876f3986b7e', 1000 ) ); ?>" alt="Friends watching a sports game on TV at home" loading="lazy" decoding="async" width="1000" height="560"></div>
		</div>
		<div>
			<span class="kicker"><span class="dot-live"></span> Built for Canada</span>
			<h2>Your Canadian channels, plus the world</h2>
			<p>One IPTV Canada login brings Canadian and US channels, live sports and pay-per-view, a movie and series library, and channels in French, Hindi, Punjabi, Tamil and Urdu. It plays on the internet you already pay Bell, Rogers, Telus, Vidéotron or Shaw for.</p>
			<ul class="checks">
				<li>NHL, CFL, NBA, MLB, MLS, UFC and cricket</li>
				<li>Québec channels in French</li>
				<li>Indian, Punjabi, Pakistani and Tamil channels</li>
				<li>Missing a channel? Tell us and we check before you order</li>
			</ul>
			<a class="btn btn-green" href="<?php echo esc_url( home_url( '/iptv-subscription-canada/' ) ); ?>">IPTV Canada plans</a>
		</div>
	</div>
</section>

<section class="sec" id="plans">
	<div class="wrap">
		<div class="sec-head"><span class="kicker">Price plans · USD</span><h2>IPTV Canada subscription plans</h2><p>One payment, nothing renews. Standard covers most Canadian homes; Elite adds a much bigger international lineup. Your bank or PayPal converts the US dollar price to CAD.</p></div>
		<?php echo do_shortcode( '[sp_plans]' ); ?>
	</div>
</section>

<section class="sec">
	<div class="wrap start">
		<div>
			<span class="kicker">How ordering works</span>
			<h2>Order in minutes. Watch tonight.</h2>
			<p>Pay with a secure link (PayPal, card or Apple Pay), get your login within minutes and we help you set it up. If it does not work on your TV and we cannot fix it, you get a refund within 7 days.</p>
			<div class="photo-tv"><img src="<?php echo esc_url( $u( '1461151304267-38535e780c79', 900 ) ); ?>" alt="Flat screen TV in a living room" loading="lazy" decoding="async" width="900" height="560"></div>
		</div>
		<div class="steps-box">
			<ol>
				<li><div><strong>Message us</strong><span>Tap a WhatsApp button. We usually reply within 3 to 5 minutes.</span></div></li>
				<li><div><strong>Pay securely</strong><span>PayPal, card or Apple Pay through a secure link.</span></div></li>
				<li><div><strong>Get your login</strong><span>Server URL, username and password, within minutes.</span></div></li>
				<li><div><strong>Watch</strong><span>We help you set it up. 7-day refund if we cannot fix a problem.</span></div></li>
			</ol>
		</div>
	</div>
</section>

<section class="sec">
	<div class="wrap">
		<div class="sec-head"><span class="kicker">Across Canada</span><h2>IPTV for your city</h2><p>Same service everywhere in Canada. These pages cover local channels, teams and languages by region.</p></div>
		<div class="engage">
			<?php
			$cities = array(
				array( 'local', 'IPTV Ontario', 'Toronto, Ottawa, Hamilton and the GTA: Leafs, Senators, Raptors and Ontario locals.', '/iptv-ontario/' ),
				array( 'globe', 'IPTV Québec', 'Montréal, Québec City, Gatineau: chaînes en français et le Canadien.', '/fr/' ),
				array( 'sport', 'IPTV Calgary & Edmonton', 'Flames, Oilers, Stampeders, Elks and Alberta locals.', '/iptv-calgary-edmonton/' ),
				array( 'tv', 'IPTV Vancouver & BC', 'Canucks, Whitecaps, Lions and BC channels.', '/iptv-vancouver-bc/' ),
				array( 'request', 'IPTV Brampton', 'Punjabi, Hindi and cricket for Brampton and Peel.', '/iptv-brampton/' ),
				array( 'ppv', 'IPTV Surrey BC', 'Punjabi and Indian channels for Surrey and the Lower Mainland.', '/iptv-surrey-bc/' ),
				array( 'kids', 'IPTV Mississauga', 'Desi channels, cricket and Ontario locals.', '/iptv-mississauga/' ),
				array( 'movie', 'Indian IPTV in Canada', 'Hindi, Punjabi, Tamil and Urdu channels with cricket.', '/indian-iptv-canada/' ),
			);
			foreach ( $cities as $c ) {
				echo '<a class="eng" href="' . esc_url( home_url( $c[3] ) ) . '" style="color:inherit"><i>' . sp_icon( $c[0] ) . '</i><h3>' . esc_html( $c[1] ) . '</h3><p>' . esc_html( $c[2] ) . '</p></a>';
			}
			?>
		</div>
	</div>
</section>

<section class="sec">
	<div class="wrap">
		<div class="sec-head"><span class="kicker">How it works</span><h2>What an order looks like</h2><p>From the first message to watching the game, on WhatsApp..</p></div>
		<div class="phones">
			<div class="phone"><div class="top"><i></i>Support · online</div><div class="chat"><div class="bub me">Hi! I'm in Toronto. How do I order IPTV?</div><div class="bub">Hi! Sure. Which device do you use?</div><div class="bub me">Fire TV Stick 4K</div></div><span class="cap">1 · Message us</span></div>
			<div class="phone"><div class="top"><i></i>Support · online</div><div class="chat"><div class="bub me">12 months, please.</div><div class="bub">Here is your secure payment link: $58 for 12 months.</div></div><span class="cap">2 · Pay securely</span></div>
			<div class="phone"><div class="top"><i></i>Support · online</div><div class="chat"><div class="bub">Payment received! Here is your login:<code>Server: http://•••••••<br>User: •••••••<br>Pass: •••••••</code></div><div class="bub me">Got it</div></div><span class="cap">3 · Get your login</span></div>
			<div class="phone"><div class="top"><i></i>Support · online</div><div class="chat"><div class="bub">Open IPTV Smarters Pro → Xtream Codes → type the 3 details.</div><div class="bub me">Channels are loading</div></div><span class="cap">4 · Add it</span></div>
			<div class="phone"><div class="top"><i></i>Support · online</div><div class="chat"><div class="bub me screen"><div class="tvshot"></div></div><div class="bub me">The Leafs game is on and the guide lines up</div></div><span class="cap">5 · Watch</span></div>
			<div class="phone"><div class="top"><i></i>Support · online</div><div class="chat"><div class="bub">Your end date is set. Nothing renews automatically.</div><div class="bub">We're here 24/7 if you need anything.</div></div><span class="cap">6 · Enjoy</span></div>
		</div>
	</div>
</section>

<section class="sec">
	<div class="wrap split compat">
		<div>
			<h2>Devices that work in Canada</h2>
			<p>Fire TV Stick, Android TV and Google TV boxes, Samsung and LG smart TVs, Apple TV, iPhone, Android phones and computers. Use IPTV Smarters Pro, TiviMate or another Xtream Codes player.</p>
			<div class="btns"><a class="btn btn-green" href="<?php echo esc_url( home_url( '/setup-guide/' ) ); ?>">Setup guide</a></div>
		</div>
		<div class="photo-dev"><img src="<?php echo esc_url( $u( '1593784991188-c899ca07263b', 900 ) ); ?>" alt="Hand holding a TV remote" loading="lazy" decoding="async" width="900" height="600"><img class="tvbadge" src="<?php echo esc_url( $u( '1584905066893-7d5c142ba4e1', 500 ) ); ?>" alt="Remote control in front of a TV" loading="lazy" decoding="async" width="500" height="320"></div>
	</div>
	<div class="wrap"><?php echo sp_brand_tiles(); ?></div>
</section>

<section class="sec">
	<div class="wrap">
		<div class="sec-head"><span class="kicker">Honest comparison</span><h2>Cable or satellite vs IPTV Canada</h2></div>
		<div class="table-scroll"><table class="compare">
			<thead><tr><th></th><th>Cable / satellite</th><th>Our IPTV Canada service</th></tr></thead>
			<tbody>
				<tr><td>Monthly cost</td><td>A big bill plus box rental</td><td>From $4.83 USD a month on the 12-month plan</td></tr>
				<tr><td>Contract</td><td>Often 1 to 2 years</td><td>None, nothing renews</td></tr>
				<tr><td>Hockey &amp; PPV</td><td>Sports packs cost extra</td><td>Included on both plans</td></tr>
				<tr><td>Languages</td><td>Extra packs for French or South Asian TV</td><td>English, French, Hindi, Punjabi and more</td></tr>
				<tr><td>Refund if it does not work</td><td>Rarely</td><td>Yes, within 7 days</td></tr>
			</tbody>
		</table></div>
	</div>
</section>

<section class="sec">
	<div class="wrap">
		<div class="sec-head"><span class="kicker">FAQ</span><h2>IPTV Canada questions</h2><p>Can't find yours? Message us on WhatsApp, any hour. <a href="<?php echo esc_url( home_url( '/faq/' ) ); ?>">All questions →</a></p></div>
		<div class="faq-split">
			<div class="faq-art"><img src="<?php echo esc_url( $u( '1758691031515-d63bfda8e66e', 1000 ) ); ?>" alt="Couple laughing while watching TV at home" loading="lazy" decoding="async" width="1000" height="560"></div>
			<div class="faq-box"><?php echo do_shortcode( '[sp_faq]' ); ?></div>
		</div>
		<?php echo do_shortcode( '[sp_cta]' ); ?>
	</div>
</section>
<?php endwhile; ?>
<?php get_footer(); ?>
