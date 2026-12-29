<?php get_header(); ?>
<?php while ( have_posts() ) : the_post(); ?>
<?php
$u = function ( $id, $w = 700 ) {
	return 'https://images.unsplash.com/photo-' . $id . '?w=' . $w . '&q=70&auto=format&fit=crop';
};
?>
<section class="hero">
	<div class="wrap">
		<h1 class="rise">IPTV Latino en USA <em>Acceso en minutos, reembolso en 7 días</em></h1>
		<p class="lead rise d1">Canales latinos en vivo, fútbol, Liga MX, boxeo, novelas y noticias en español, junto con tus canales de USA, en tu TV, Fire TV Stick o celular. Escríbenos por WhatsApp, paga con un enlace seguro y recibe tu acceso en minutos.</p>
		<div class="actions rise d2">
			<a class="btn btn-green" href="<?php echo esc_url( sp_wa_url( '¡Hola! Quiero IPTV Latino en USA. ¿Cómo pido?' ) ); ?>" rel="nofollow">Quiero mi acceso</a>
			<a class="btn btn-green" href="#planes">Planes desde $13</a>
		</div>
		<div class="assure rise d3"><span>Precios en dólares</span><span>Acceso en minutos</span><span>Sin renovación automática</span></div>
	</div>
</section>

<section class="sec--tight" style="padding-top:6px">
	<div class="wrap">
		<div class="marks" aria-label="Qué incluye">
			<span class="mark m1">fútbol en vivo</span>
			<span class="mark m2">PPV</span>
			<span class="mark m3">LATINO</span>
			<span class="mark m4">EPG</span>
			<span class="mark m5">◉ novelas</span>
			<span class="mark m6">CINE</span>
			<span class="mark m7">noticias &amp; niños</span>
		</div>
		<div class="badges" aria-label="Ligas y eventos">
			<?php
			$lg = array(
				array( 'Liga MX', 'Cada jornada', '1661632359980-9896d88b9b7b', 'Estadio lleno de aficionados' ),
				array( 'Fútbol', 'Ligas de Europa', '1770479086965-430e49d96e23', 'Estadio lleno durante un partido' ),
				array( 'Copa', 'Selecciones', '1607627000458-210e8d2bdb1d', 'Jugador de fútbol en la cancha' ),
				array( 'Boxeo', 'Noches de pelea', '1552072092-7f9b8d63efcb', 'Ring de boxeo rodeado de gente' ),
				array( 'UFC', 'PPV incluido', '1575654402720-0af3480d1fad', 'Pelea en un ring' ),
				array( 'NFL', 'Domingos', '1417716226287-2f8cd2e80274', 'Aficionados en un partido de fútbol americano' ),
				array( 'NBA', 'Toda la temporada', '1543633550-f431af584afd', 'Partido de basquetbol' ),
				array( 'MLB', 'Béisbol', '1480563597043-1c877e682fc7', 'Jugador de béisbol de noche' ),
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
		<div class="sec-head"><h3 style="margin:0 0 6px">Lo que ves en español</h3><h2>Del <span class="g">fútbol</span> a las <span class="g">novelas</span>, todo en un acceso</h2></div>
		<div class="posters" aria-label="Contenido incluido">
			<div class="poster pt-a"><img class="art" src="<?php echo esc_url( $u( '1779449606935-6856013e1552' ) ); ?>" alt="Estadio de fútbol lleno de aficionados" loading="lazy" decoding="async" width="600" height="1000"><b>Fútbol<small>Liga MX y más</small></b></div>
			<div class="poster pt-b"><img class="art" src="<?php echo esc_url( $u( '1589169011402-8b2cbd1ee593' ) ); ?>" alt="Mamá con su hijo riendo en el sofá" loading="lazy" decoding="async" width="600" height="1000"><b>Novelas<small>Capítulos completos</small></b></div>
			<div class="poster pt-c"><img class="art" src="<?php echo esc_url( $u( '1555041469-10ba46e6c62e' ) ); ?>" alt="Pareja comiendo palomitas" loading="lazy" decoding="async" width="600" height="1000"><b>Cine<small>Películas en español</small></b></div>
			<div class="poster pt-d"><img class="art" src="<?php echo esc_url( $u( '1758686254368-f74ae4ee660c' ) ); ?>" alt="Pareja de abuelos viendo la televisión" loading="lazy" decoding="async" width="600" height="1000"><b>Noticias<small>De aquí y de allá</small></b></div>
			<div class="poster pt-e"><img class="art" src="<?php echo esc_url( $u( '1534818113099-dbe2b2e800ae' ) ); ?>" alt="Mamá y niña abrazadas" loading="lazy" decoding="async" width="600" height="1000"><b>Niños<small>Caricaturas</small></b></div>
		</div>
	</div>
</section>

<section class="sec">
	<div class="wrap split">
		<div class="art-col">
			<div class="photo-blob"><img src="<?php echo esc_url( $u( '1758525862392-1b25015f3fe1', 1000 ) ); ?>" alt="Dos amigas viendo la TV con palomitas" loading="lazy" decoding="async" width="1000" height="560"></div>
		</div>
		<div>
			<span class="kicker"><span class="dot-live"></span> Hecho para latinos en USA</span>
			<h2>Tus canales latinos, sin cable y sin contrato</h2>
			<p>Un solo acceso de IPTV Latino te da canales latinos y de USA, deportes en vivo y PPV, películas y series, con la guía de TV. Funciona con el internet que ya pagas.</p>
			<ul class="checks">
				<li>Canales de México, Centroamérica, el Caribe y Sudamérica</li>
				<li>Fútbol, Liga MX, boxeo, UFC, NFL y NBA</li>
				<li>Novelas, noticias y caricaturas en español</li>
				<li>¿Falta un canal? Dinos y lo revisamos antes de que pagues</li>
			</ul>
			<a class="btn btn-green" href="<?php echo esc_url( home_url( '/planes-iptv-latino/' ) ); ?>">Ver planes de IPTV Latino</a>
		</div>
	</div>
</section>

<section class="sec" id="planes">
	<div class="wrap">
		<div class="sec-head"><span class="kicker">Planes · USD</span><h2>Planes de IPTV Latino</h2><p>Un solo pago, nada se renueva solo. Standard es suficiente para la mayoría de los hogares; Elite trae muchos más canales internacionales.</p></div>
		<?php echo do_shortcode( '[sp_plans]' ); ?>
	</div>
</section>

<section class="sec">
	<div class="wrap start">
		<div>
			<span class="kicker">Cómo pedir</span>
			<h2>Pide en minutos. Míralo hoy.</h2>
			<p>Pagas con un enlace seguro (PayPal, tarjeta o Apple Pay), recibes tu acceso en minutos y te ayudamos a configurarlo. Si no funciona en tu TV y no lo podemos arreglar, te devolvemos el dinero en 7 días.</p>
			<div class="photo-tv"><img src="<?php echo esc_url( $u( '1692803629992-90acbafd964d', 900 ) ); ?>" alt="Televisión sobre un mueble de madera" loading="lazy" decoding="async" width="900" height="560"></div>
		</div>
		<div class="steps-box">
			<ol>
				<li><div><strong>Escríbenos</strong><span>Por WhatsApp. Normalmente respondemos en 3 a 5 minutos.</span></div></li>
				<li><div><strong>Paga seguro</strong><span>PayPal, tarjeta o Apple Pay con un enlace seguro.</span></div></li>
				<li><div><strong>Recibe tu acceso</strong><span>Servidor, usuario y contraseña, en minutos.</span></div></li>
				<li><div><strong>Mira tus canales</strong><span>Te ayudamos a configurarlo. Reembolso en 7 días si no se arregla.</span></div></li>
			</ol>
		</div>
	</div>
</section>

<section class="sec">
	<div class="wrap">
		<div class="sec-head"><span class="kicker">Guías</span><h2>Todo para ver IPTV Latino</h2></div>
		<div class="engage">
			<?php
			$c = array(
				array( 'tools', 'IPTV Player Latino', 'Cómo poner tu lista en la app, paso a paso.', '/iptv-player-latino/' ),
				array( 'tv', 'Telemundo y Univision', 'Cómo verlos por IPTV en USA.', '/telemundo-univision-iptv/' ),
				array( 'globe', 'IPTV México en USA', 'Canales mexicanos y Liga MX desde USA.', '/iptv-mexico-usa/' ),
				array( 'chat', 'Preguntas frecuentes', 'Precios, equipos, pago y renovación.', '/preguntas-frecuentes/' ),
			);
			foreach ( $c as $x ) {
				echo '<a class="eng" href="' . esc_url( home_url( $x[3] ) ) . '" style="color:inherit"><i>' . sp_icon( $x[0] ) . '</i><h3>' . esc_html( $x[1] ) . '</h3><p>' . esc_html( $x[2] ) . '</p></a>';
			}
			?>
		</div>
	</div>
</section>

<section class="sec">
	<div class="wrap split compat">
		<div>
			<h2>Equipos compatibles</h2>
			<p>Fire TV Stick, Android TV, Google TV, televisores Samsung y LG, Apple TV, iPhone, celulares Android y computadoras. Usa IPTV Smarters Pro, IPTV Player Latino, TiviMate u otro reproductor Xtream Codes.</p>
			<div class="btns"><a class="btn btn-green" href="<?php echo esc_url( home_url( '/guia-de-instalacion/' ) ); ?>">Guía de instalación</a></div>
		</div>
		<div class="photo-dev"><img src="<?php echo esc_url( $u( '1551612084-0fdf19cb8f72', 900 ) ); ?>" alt="Dos amigos viendo el celular" loading="lazy" decoding="async" width="900" height="600"><img class="tvbadge" src="<?php echo esc_url( $u( '1509281373149-e957c6296406', 500 ) ); ?>" alt="Televisión en una sala" loading="lazy" decoding="async" width="500" height="320"></div>
	</div>
	<div class="wrap"><?php echo sp_brand_tiles(); ?></div>
</section>

<section class="sec">
	<div class="wrap">
		<div class="sec-head"><span class="kicker">Comparación honesta</span><h2>Cable o IPTV Latino</h2></div>
		<div class="table-scroll"><table class="compare">
			<thead><tr><th></th><th>Cable / satélite</th><th>Nuestro IPTV Latino</th></tr></thead>
			<tbody>
				<tr><td>Costo al mes</td><td>Factura alta, más el paquete latino aparte</td><td>Desde $4.83 al mes con el plan de 12 meses</td></tr>
				<tr><td>Contrato</td><td>Muchas veces de 1 o 2 años</td><td>Ninguno, nada se renueva solo</td></tr>
				<tr><td>Deportes y PPV</td><td>Paquetes de deportes con costo extra</td><td>Incluidos en los dos planes</td></tr>
				<tr><td>Reembolso si no funciona</td><td>Rara vez</td><td>Sí, en 7 días</td></tr>
			</tbody>
		</table></div>
	</div>
</section>

<section class="sec">
	<div class="wrap">
		<div class="sec-head"><span class="kicker">Preguntas</span><h2>Preguntas sobre IPTV Latino</h2><p>¿No ves tu pregunta? Escríbenos por WhatsApp a cualquier hora.</p></div>
		<div class="faq-split">
			<div class="faq-art"><img src="<?php echo esc_url( $u( '1758876200947-932123412834', 1000 ) ); ?>" alt="Pareja sentada en el sofá viendo algo" loading="lazy" decoding="async" width="1000" height="560"></div>
			<div class="faq-box"><?php echo do_shortcode( '[sp_faq]' ); ?></div>
		</div>
		<?php echo do_shortcode( '[sp_cta]' ); ?>
	</div>
</section>
<?php endwhile; ?>
<?php get_footer(); ?>
