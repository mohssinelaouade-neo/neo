<?php get_header(); ?>
<?php while ( have_posts() ) : the_post(); ?>

<section class="hero">
	<div class="wrap">
		<div>
			<span class="eyebrow rise"><span class="dot-live"></span> IPTV for TiviMate · USA &amp; Canada</span>
			<h1 class="rise d1">TiviMate IPTV Provider <em>Tested in TiviMate before you pay</em></h1>
			<p class="lead rise d2">TiviMate is the player. We are the service that fills it: live channels, sports, PPV, your local stations and a full TV guide, delivered as an Xtream Codes login that drops straight into TiviMate on your Fire TV, Android TV or Shield. You get the login first and pay only when it plays.</p>
			<div class="actions rise d3">
				<a class="btn btn-wa" href="<?php echo esc_url( sp_wa_url( 'Hi! I use TiviMate and would like a test login.' ) ); ?>" rel="nofollow"><?php echo sp_icon( 'wa' ); ?>Get my TiviMate login</a>
				<a class="btn btn-ghost" href="#plans">See plans from $13</a>
			</div>
			<div class="assure rise d4"><span>Xtream Codes + M3U</span><span>EPG included</span><span>Nothing auto-renews</span></div>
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
						array( 'Catch up', 'Yesterday\'s game', 'Replay', false ),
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
			<div><b>Full EPG</b><span>guide that fills TiviMate's grid</span></div>
			<div><b>$4.83</b><span>a month on 12 months</span></div>
		</div>
	</div>
</section>

<section class="sec">
	<div class="wrap">
		<div class="sec-head"><span class="eyebrow">Why TiviMate users pick us</span><h2>A service shaped around how TiviMate works</h2><p>TiviMate shines when the provider gets the details right: clean channel groups, a guide that lines up, and logos that load. That is what we focus on.</p></div>
		<p class="swipe-hint">Swipe for more →</p>
		<div class="cats">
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
				echo '<div class="cat">' . sp_icon( $c[0] ) . '<h3>' . esc_html( $c[1] ) . '</h3><p>' . esc_html( $c[2] ) . '</p></div>';
			}
			?>
		</div>
	</div>
</section>

<section class="sec sec--alt">
	<div class="wrap split">
		<div>
			<span class="eyebrow"><span class="dot-live"></span> In TiviMate in 2 minutes</span>
			<h2 style="font-size:clamp(28px,4vw,44px);margin:10px 0 12px">Add the playlist. Done.</h2>
			<p style="color:var(--soft);font-size:18px">Open TiviMate, choose <strong>Add playlist</strong>, pick <strong>Xtream Codes</strong> and type the three details we send you. TiviMate loads the channels, the guide and the on-demand library on its own.</p>
			<ul class="checks">
				<li>Works with free TiviMate and TiviMate Premium</li>
				<li>Recording and multi-view need Premium (sold by the app's developer)</li>
				<li>M3U link and EPG URL available if you prefer them</li>
				<li>We walk you through it on WhatsApp if you get stuck</li>
			</ul>
			<p style="margin-top:22px"><a class="btn btn-ghost" href="<?php echo esc_url( home_url( '/tivimate-setup-guide/' ) ); ?>">Full TiviMate setup guide →</a></p>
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
		<div class="sec-head"><span class="eyebrow">Plans &amp; prices · USD</span><h2>TiviMate IPTV subscription plans</h2><p>One payment, nothing renews. Standard suits most US and Canadian homes; Elite adds a much bigger international lineup. Every plan works in TiviMate.</p></div>
		<p class="swipe-hint">Swipe to compare plan lengths →</p>
		<?php echo do_shortcode( '[sp_plans]' ); ?>
	</div>
</section>

<section class="sec sec--alt">
	<div class="wrap">
		<div class="sec-head"><span class="eyebrow">How ordering works</span><h2>Login first. Payment last.</h2><p>Most sellers take your money first. We do it the other way round.</p></div>
		<p class="swipe-hint">Swipe for more →</p>
		<ol class="steps">
			<li><strong>Message us</strong>Tap a WhatsApp button. We usually reply within 3 to 5 minutes, day or night.</li>
			<li><strong>Get your Xtream login</strong>We send the server URL, username and password.</li>
			<li><strong>Add it to TiviMate</strong>Check channels, guide and movies on your own TV.</li>
			<li><strong>Then pay</strong>We send a secure payment link and set your end date.</li>
		</ol>
	</div>
</section>

<section class="sec">
	<div class="wrap">
		<div class="sec-head"><span class="eyebrow">Devices</span><h2>Devices that run TiviMate</h2><p>TiviMate is built for Android-based TV devices: Fire TV Stick and Fire TV Cube, Android TV and Google TV televisions and boxes, and NVIDIA Shield. On Samsung, LG or Roku TVs, plug in a Fire TV Stick or use a different player; our login works there too. <a href="/tivimate-setup-guide/">Setup guide →</a></p></div>
		<p class="swipe-hint">Swipe to see all brands →</p>
		<?php echo sp_brand_tiles(); ?>
	</div>
</section>

<section class="sec sec--alt">
	<div class="wrap">
		<div class="sec-head"><span class="eyebrow">Honest comparison</span><h2>The app versus the service</h2><p>People often search for a "TiviMate subscription" expecting channels. Here is who sells what.</p></div>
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
		<div class="split" style="align-items:start">
			<div><span class="eyebrow">Questions</span><h2 style="font-size:clamp(28px,4vw,44px);margin:10px 0 12px">TiviMate IPTV questions</h2><p style="color:var(--soft)">Can't find yours? Message us on WhatsApp, any hour.</p><p><a href="<?php echo esc_url( home_url( '/faq/' ) ); ?>">All questions →</a></p></div>
			<div><?php echo do_shortcode( '[sp_faq]' ); ?></div>
		</div>
		<?php echo do_shortcode( '[sp_cta]' ); ?>
	</div>
</section>

<?php endwhile; ?>
<?php get_footer(); ?>
