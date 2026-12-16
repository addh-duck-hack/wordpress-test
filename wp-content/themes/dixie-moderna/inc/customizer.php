<?php
/**
 * Personalizador — Apariencia → Personalizar → Portada.
 *
 * Qué etiqueta/categoría alimenta cada bloque del home, su título visible,
 * los textos del manifiesto y si cada una de las 8 secciones se muestra.
 * Mismo enfoque que dereporteros-bento-claro/inc/customizer.php, pero
 * declarado como datos (dixie_moderna_customizer_fields()) en vez de un
 * add_setting/add_control a mano por campo.
 *
 * Todos los ajustes se leen con dixie_moderna_mod( 'clave' ), que ya
 * aplica el default — sin tocar nada en Personalizar, el sitio se ve con
 * los valores de abajo.
 */

/**
 * Campos fijos (no por sección): clave => [ sección del panel, etiqueta,
 * default, tipo ('tag', 'category' o 'text') ].
 */
function dixie_moderna_customizer_fields() {
	return [
		'ticker_source'    => [ 'ticker', 'Etiqueta de origen (slug)', 'ultima-hora', 'tag' ],
		'ticker_title'     => [ 'ticker', 'Texto del badge', 'Última hora', 'text' ],
		'hero_source'      => [ 'hero', 'Etiqueta de origen (slug)', 'portada', 'tag' ],
		'notadia_source'   => [ 'notadia', 'Etiqueta de origen (slug)', 'nota-del-dia', 'tag' ],
		'notadia_title'    => [ 'notadia', 'Texto de la cinta', 'Nota del día', 'text' ],
		'manifesto_line1'  => [ 'manifesto', 'Primera línea', 'La noticia no tiene género.', 'text' ],
		'manifesto_line2'  => [ 'manifesto', 'Segunda línea (resaltada)', 'El periodismo tiene carácter.', 'text' ],
		'carousel_title'   => [ 'carousel', 'Título del carrusel', 'Información que deja huella', 'text' ],
		'promo1_source'    => [ 'promos', 'Banner horizontal — etiqueta (slug)', 'publicidad1', 'tag' ],
		'promo2_source'    => [ 'promos', 'Banner lateral — etiqueta (slug)', 'publicidad2', 'tag' ],
		'promo_label'      => [ 'promos', 'Leyenda de los banners', 'Publicidad', 'text' ],
		'feed_title'       => [ 'feed', 'Título de la columna', 'Lo último', 'text' ],
		'opinion_source'   => [ 'opinion', 'Categoría de origen (slug)', 'opinion', 'category' ],
		'opinion_title'    => [ 'opinion', 'Título', 'Opinión', 'text' ],
	];
}

/**
 * Secciones del panel (orden = orden en Personalizar).
 */
function dixie_moderna_customizer_groups() {
	return [
		'ticker'    => [ 'Última hora (cintillo)', 'Nota más reciente de las últimas 48 h con esta etiqueta.' ],
		'hero'      => [ 'Portada (hero)', 'Las 3 notas más recientes con esta etiqueta; si faltan, se completan con las más recientes.' ],
		'manifesto' => [ 'Manifiesto', 'Frase de marca entre el hero y la nota del día.' ],
		'notadia'   => [ 'Nota del día', 'Nota más reciente con esta etiqueta.' ],
		'carousel'  => [ 'Carrusel de secciones', 'Una tarjeta por sección, con la imagen de su nota más reciente.' ],
		'sections'  => [ 'Secciones', 'Las 8 secciones del periódico: categoría de origen, título y si aparecen en portada.' ],
		'opinion'   => [ 'Opinión (columnistas)', 'Notas más recientes de esta categoría, presentadas por autor/a.' ],
		'feed'      => [ 'Lo último', 'Columna con las notas más recientes del sitio, junto al banner lateral.' ],
		'promos'    => [ 'Publicidad', 'Cada anuncio es una nota con esta etiqueta: su imagen destacada es el banner y el primer link de su texto, el destino.' ],
	];
}

/**
 * Valor de un ajuste con su default. Para los de sección usar
 * dixie_moderna_home_sections().
 */
function dixie_moderna_mod( $key ) {
	$fields  = dixie_moderna_customizer_fields();
	$default = isset( $fields[ $key ] ) ? $fields[ $key ][2] : '';
	return get_theme_mod( 'dixie_moderna_' . $key, $default );
}

/**
 * Las 8 secciones tal como quedaron en el Personalizador (posición 1..8 →
 * categoría, título, visible), con defaults de inc/setup.php. Se excluye
 * "opinion" del listado de grids porque tiene su bloque propio.
 *
 * @param bool $only_visible Solo las marcadas como visibles en portada.
 * @return array<int, array{source:string,title:string,visible:bool}>
 */
function dixie_moderna_home_sections( $only_visible = false ) {
	$out = [];
	$i   = 1;
	foreach ( dixie_moderna_sections() as $slug => $section ) {
		$row = [
			'source'  => get_theme_mod( "dixie_moderna_section{$i}_source", $slug ),
			'title'   => get_theme_mod( "dixie_moderna_section{$i}_title", $section[0] ),
			'visible' => (bool) get_theme_mod( "dixie_moderna_section{$i}_visible", true ),
		];
		$i++;
		if ( $only_visible && ! $row['visible'] ) {
			continue;
		}
		$out[] = $row;
	}
	return $out;
}

add_action( 'customize_register', function ( WP_Customize_Manager $wp_customize ) {

	$wp_customize->add_panel( 'dixie_moderna_home', [
		'title'       => 'Portada',
		'description' => 'Qué categoría o etiqueta alimenta cada bloque del home, y sus textos.',
		'priority'    => 30,
	] );

	$priority = 10;
	foreach ( dixie_moderna_customizer_groups() as $group => $info ) {
		$wp_customize->add_section( 'dixie_moderna_home_' . $group, [
			'title'       => $info[0],
			'description' => $info[1],
			'panel'       => 'dixie_moderna_home',
			'priority'    => $priority,
		] );
		$priority += 10;
	}

	foreach ( dixie_moderna_customizer_fields() as $key => $field ) {
		list( $group, $label, $default, $type ) = $field;
		$wp_customize->add_setting( 'dixie_moderna_' . $key, [
			'default'           => $default,
			'sanitize_callback' => 'text' === $type ? 'sanitize_text_field' : 'sanitize_title',
			'transport'         => 'refresh',
		] );
		$wp_customize->add_control( 'dixie_moderna_' . $key, [
			'section'     => 'dixie_moderna_home_' . $group,
			'type'        => 'text',
			'label'       => $label,
			'description' => 'tag' === $type ? 'Etiqueta, no categoría.' : ( 'category' === $type ? 'Categoría, no etiqueta.' : '' ),
		] );
	}

	$i = 1;
	foreach ( dixie_moderna_sections() as $slug => $section ) {
		$wp_customize->add_setting( "dixie_moderna_section{$i}_source", [
			'default'           => $slug,
			'sanitize_callback' => 'sanitize_title',
			'transport'         => 'refresh',
		] );
		$wp_customize->add_control( "dixie_moderna_section{$i}_source", [
			'section'     => 'dixie_moderna_home_sections',
			'type'        => 'text',
			'label'       => sprintf( 'Sección %d — categoría (slug)', $i ),
		] );
		$wp_customize->add_setting( "dixie_moderna_section{$i}_title", [
			'default'           => $section[0],
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'refresh',
		] );
		$wp_customize->add_control( "dixie_moderna_section{$i}_title", [
			'section' => 'dixie_moderna_home_sections',
			'type'    => 'text',
			'label'   => sprintf( 'Sección %d — título', $i ),
		] );
		$wp_customize->add_setting( "dixie_moderna_section{$i}_visible", [
			'default'           => true,
			'sanitize_callback' => 'wp_validate_boolean',
			'transport'         => 'refresh',
		] );
		$wp_customize->add_control( "dixie_moderna_section{$i}_visible", [
			'section' => 'dixie_moderna_home_sections',
			'type'    => 'checkbox',
			'label'   => sprintf( 'Mostrar la sección %d en portada', $i ),
		] );
		$i++;
	}
} );
