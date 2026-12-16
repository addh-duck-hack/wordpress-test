<?php
/**
 * Portada — Moderna (Pasarela Nocturna).
 *
 * Orden: hero bento → manifiesto → nota del día → carrusel de secciones →
 * secciones 1-2 → banner → secciones 3-4 → "Lo último" + banner lateral →
 * Opinión → resto de secciones.
 *
 * Todo lo que alimenta cada bloque (etiquetas, categorías, títulos, qué
 * secciones se ven) viene del Personalizador (inc/customizer.php). La
 * sección cuya categoría es la de Opinión no se repite como grid: tiene su
 * bloque de columnistas.
 *
 * Fuera de la portada (búsqueda, etc.) se usa el listado de archive.php.
 */
get_header();

if ( ! ( is_home() || is_front_page() ) ) :
	get_template_part( 'template-parts/archive-grid', null, [
		'title' => is_search() ? 'Resultados para “' . get_search_query() . '”' : get_the_archive_title(),
	] );
	get_footer();
	return;
endif;

$dixie_moderna_nd_id    = dixie_moderna_latest_id_by_tag( dixie_moderna_mod( 'notadia_source' ) );
$dixie_moderna_sections = dixie_moderna_home_sections( true );
$dixie_moderna_grids    = array_values( array_filter( $dixie_moderna_sections, function ( $s ) {
	return $s['source'] !== dixie_moderna_mod( 'opinion_source' );
} ) );

get_template_part( 'template-parts/hero', null, [
	'source'  => dixie_moderna_mod( 'hero_source' ),
	'exclude' => [ $dixie_moderna_nd_id ],
] );

get_template_part( 'template-parts/manifesto', null, [
	'line1' => dixie_moderna_mod( 'manifesto_line1' ),
	'line2' => dixie_moderna_mod( 'manifesto_line2' ),
] );

get_template_part( 'template-parts/nota-del-dia', null, [
	'id'    => $dixie_moderna_nd_id,
	'title' => dixie_moderna_mod( 'notadia_title' ),
] );

get_template_part( 'template-parts/carousel', null, [
	'title'    => dixie_moderna_mod( 'carousel_title' ),
	'sections' => $dixie_moderna_sections,
] );

foreach ( $dixie_moderna_grids as $i => $section ) {
	// 5 notas: la primera ocupa dos filas en escritorio (1 grande + 2×2).
	get_template_part( 'template-parts/grid-section', null, array_merge( $section, [ 'count' => 5 ] ) );

	if ( 1 === $i ) {
		get_template_part( 'template-parts/promo', null, [
			'source'  => dixie_moderna_mod( 'promo1_source' ),
			'label'   => dixie_moderna_mod( 'promo_label' ),
			'variant' => 'banner',
		] );
	}

	if ( 3 === $i ) {
		?>
		<section class="lower wrap reveal">
			<?php
			get_template_part( 'template-parts/latest-feed', null, [ 'title' => dixie_moderna_mod( 'feed_title' ) ] );
			get_template_part( 'template-parts/promo', null, [
				'source'  => dixie_moderna_mod( 'promo2_source' ),
				'label'   => dixie_moderna_mod( 'promo_label' ),
				'variant' => 'side',
			] );
			?>
		</section>
		<?php
		get_template_part( 'template-parts/opinion', null, [
			'source' => dixie_moderna_mod( 'opinion_source' ),
			'title'  => dixie_moderna_mod( 'opinion_title' ),
		] );
	}
}

// Con menos de 4 secciones visibles, Opinión no alcanzó a imprimirse arriba.
if ( count( $dixie_moderna_grids ) < 4 ) {
	get_template_part( 'template-parts/opinion', null, [
		'source' => dixie_moderna_mod( 'opinion_source' ),
		'title'  => dixie_moderna_mod( 'opinion_title' ),
	] );
}

if ( ! dixie_moderna_shown() ) :
	?>
<div class="wrap empty-state"><p>Todavía no hay notas publicadas en este sitio.</p></div>
	<?php
endif;

get_footer();
