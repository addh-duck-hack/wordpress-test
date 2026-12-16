<?php
/**
 * Componente: carrusel "Información que deja huella" — una tarjeta por
 * sección (categoría) con la imagen de su nota más reciente, el nombre de
 * la sección y el titular de esa nota. Desplazamiento horizontal con
 * scroll-snap (funciona con dedo/trackpad) + flechas en escritorio.
 *
 * $args:
 *   'title'    (string) — título del bloque.
 *   'sections' (array)  — dixie_moderna_home_sections( true ).
 */
$dixie_moderna_car_args = wp_parse_args( $args ?? [], [
	'title'    => 'Información que deja huella',
	'sections' => [],
] );

$dixie_moderna_cards = [];
foreach ( $dixie_moderna_car_args['sections'] as $section ) {
	$cat = get_category_by_slug( $section['source'] );
	if ( ! $cat ) {
		continue;
	}
	$latest = get_posts( [
		'category'       => $cat->term_id,
		'numberposts'    => 1,
		'fields'         => 'ids',
		'suppress_filters' => false,
	] );
	$dixie_moderna_cards[] = [
		'title' => $section['title'],
		'link'  => get_category_link( $cat ),
		'post'  => $latest[0] ?? 0,
		'count' => (int) $cat->count,
	];
}
if ( ! $dixie_moderna_cards ) {
	return;
}
?>
<section class="carousel wrap reveal" aria-label="<?php echo esc_attr( $dixie_moderna_car_args['title'] ); ?>">
	<div class="section-head">
		<h2><?php echo esc_html( $dixie_moderna_car_args['title'] ); ?></h2>
		<div class="carousel-arrows">
			<button type="button" class="carousel-btn" data-dir="-1" aria-label="Anterior">←</button>
			<button type="button" class="carousel-btn" data-dir="1" aria-label="Siguiente">→</button>
		</div>
	</div>
	<div class="carousel-track" tabindex="0">
		<?php foreach ( $dixie_moderna_cards as $card ) : ?>
		<a class="carousel-card" href="<?php echo esc_url( $card['link'] ); ?>">
			<img src="<?php echo esc_url( $card['post'] ? dixie_moderna_thumb_src( $card['post'], 'medium_large' ) : get_template_directory_uri() . '/images/placeholder.svg' ); ?>" alt="">
			<span class="carousel-scrim"></span>
			<span class="carousel-body">
				<span class="carousel-name"><?php echo esc_html( $card['title'] ); ?></span>
				<?php if ( $card['post'] ) : ?>
				<span class="carousel-latest"><?php echo esc_html( wp_trim_words( get_the_title( $card['post'] ), 12 ) ); ?></span>
				<?php endif; ?>
				<span class="carousel-count"><?php echo esc_html( $card['count'] . ( 1 === $card['count'] ? ' nota' : ' notas' ) ); ?> →</span>
			</span>
		</a>
		<?php endforeach; ?>
	</div>
</section>
<script>
( function () {
	var root = document.currentScript.previousElementSibling;
	var track = root && root.querySelector( '.carousel-track' );
	if ( ! track ) { return; }
	root.querySelectorAll( '.carousel-btn' ).forEach( function ( btn ) {
		btn.addEventListener( 'click', function () {
			var card = track.querySelector( '.carousel-card' );
			var step = card ? card.getBoundingClientRect().width + 20 : 300;
			track.scrollBy( { left: step * parseInt( btn.getAttribute( 'data-dir' ), 10 ), behavior: 'smooth' } );
		} );
	} );
} )();
</script>
