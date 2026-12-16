<?php
/**
 * Portada — Conservadora (Portada Rosa).
 *
 * Sin Personalizador: el orden de los bloques y de qué etiqueta/categoría
 * se alimenta cada uno se define aquí. Las 8 secciones salen de
 * inc/setup.php; "Opinión" tiene su propio componente de columnistas y la
 * publicidad va después de las dos primeras secciones.
 *
 * Fuera de la portada (búsqueda u otra vista sin plantilla propia) se usa
 * el mismo listado que archive.php.
 */
get_header();

if ( ! ( is_home() || is_front_page() ) ) :
	get_template_part( 'template-parts/archive-grid', null, [
		'title' => is_search() ? 'Resultados para “' . get_search_query() . '”' : get_the_archive_title(),
	] );
	get_footer();
	return;
endif;

$dixie_conservadora_nd_id = dixie_conservadora_latest_id_by_tag( 'nota-del-dia' );

get_template_part( 'template-parts/hero', null, [
	'source'  => 'portada',
	'exclude' => [ $dixie_conservadora_nd_id ],
] );

get_template_part( 'template-parts/nota-del-dia', null, [
	'source' => 'nota-del-dia',
	'title'  => 'Nota del día',
] );

$dixie_conservadora_i = 0;
foreach ( dixie_conservadora_sections() as $slug => $section ) {
	if ( 'opinion' === $slug ) {
		get_template_part( 'template-parts/opinion', null, [ 'source' => $slug, 'title' => $section[0] ] );
	} else {
		get_template_part( 'template-parts/grid-section', null, [ 'source' => $slug, 'title' => $section[0] ] );
	}
	if ( 1 === $dixie_conservadora_i ) {
		get_template_part( 'template-parts/promo-banner', null, [ 'source' => 'publicidad1', 'label' => 'Publicidad' ] );
	}
	$dixie_conservadora_i++;
}

if ( empty( $GLOBALS['dixie_conservadora_shown'] ) ) :
	?>
<div class="wrap empty-state"><p>Todavía no hay notas publicadas en este sitio.</p></div>
	<?php
endif;

get_footer();
