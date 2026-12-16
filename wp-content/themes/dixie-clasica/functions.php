<?php
/**
 * Setup del tema de propuesta "Clásica — Edición Impresa" para
 * La Noticia en Tacones.
 *
 * Propuesta de menor alcance: portada tipo periódico impreso, sin
 * Personalizador, ticker ni espacios publicitarios. Las secciones se
 * definen en inc/setup.php.
 */

require get_template_directory() . '/inc/setup.php';

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', [ 'search-form', 'gallery', 'caption', 'style', 'script' ] );
	register_nav_menus( [
		'primary' => __( 'Menú principal', 'dixie-clasica' ),
	] );
} );

/**
 * Oculta en el frontend las notas de "sin-categoria" (entradas a las que
 * nunca se les asignó sección), igual que en las propuestas de De Reporteros.
 */
add_action( 'pre_get_posts', function ( $query ) {
	if ( is_admin() ) {
		return;
	}
	$sin_categoria = get_category_by_slug( 'sin-categoria' );
	if ( ! $sin_categoria ) {
		return;
	}
	$excluded   = $query->get( 'category__not_in' );
	$excluded   = $excluded ? (array) $excluded : [];
	$excluded[] = $sin_categoria->term_id;
	$query->set( 'category__not_in', array_unique( $excluded ) );
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style(
		'dixie-clasica-fonts',
		'https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;0,800;0,900;1,600&family=Source+Serif+4:ital,opsz,wght@0,8..60,400;0,8..60,600;1,8..60,400&family=Source+Sans+3:wght@500;600;700&display=swap',
		[],
		null
	);
	wp_enqueue_style(
		'dixie-clasica-style',
		get_stylesheet_uri(),
		[ 'dixie-clasica-fonts' ],
		wp_get_theme()->get( 'Version' )
	);
} );

/**
 * Menú de respaldo (sin menú asignado en Apariencia → Menús): Portada y
 * las 8 secciones del periódico, en el orden de dixie_clasica_sections().
 * Solo enlaza secciones cuya categoría existe.
 */
function dixie_clasica_nav_fallback() {
	echo '<nav class="main-nav"><ul>';
	printf(
		'<li class="%s"><a href="%s">Portada</a></li>',
		( is_home() || is_front_page() ) ? 'current-menu-item' : '',
		esc_url( home_url( '/' ) )
	);
	foreach ( dixie_clasica_sections() as $slug => $section ) {
		$cat = get_category_by_slug( $slug );
		if ( ! $cat ) {
			continue;
		}
		printf(
			'<li class="%s"><a href="%s">%s</a></li>',
			is_category( $cat->term_id ) ? 'current-menu-item' : '',
			esc_url( get_category_link( $cat ) ),
			esc_html( $cat->name )
		);
	}
	echo '</ul></nav>';
}

/**
 * Nombre / URL de la primera categoría de una entrada.
 */
function dixie_clasica_category_name( $post_id ) {
	$cats = get_the_category( $post_id );
	return ! empty( $cats ) ? $cats[0]->name : 'General';
}

function dixie_clasica_category_link( $post_id ) {
	$cats = get_the_category( $post_id );
	return ! empty( $cats ) ? get_category_link( $cats[0]->term_id ) : '';
}

/**
 * ID de la entrada más reciente con una etiqueta dada, o null.
 */
function dixie_clasica_latest_id_by_tag( $tag ) {
	$query = new WP_Query( [
		'tag'                    => $tag,
		'posts_per_page'         => 1,
		'ignore_sticky_posts'    => true,
		'no_found_rows'          => true,
		'update_post_meta_cache' => false,
		'update_post_term_cache' => false,
	] );
	return $query->posts[0]->ID ?? null;
}

/**
 * Imagen destacada con fallback al placeholder del tema.
 */
function dixie_clasica_thumb_src( $post_id, $size = 'medium' ) {
	$src = get_the_post_thumbnail_url( $post_id, $size );
	return $src ? $src : get_template_directory_uri() . '/images/placeholder.svg';
}

/**
 * Fecha larga en español ("martes 16 de diciembre de 2026"), escrita a mano
 * para no depender del idioma configurado en WordPress.
 *
 * @param int|null $timestamp Marca de tiempo; null = hoy (hora del sitio).
 */
function dixie_clasica_fecha_larga( $timestamp = null ) {
	$dias  = [ 'domingo', 'lunes', 'martes', 'miércoles', 'jueves', 'viernes', 'sábado' ];
	$meses = [ 1 => 'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre' ];
	if ( null === $timestamp ) {
		$w = (int) current_time( 'w' );
		$j = (int) current_time( 'j' );
		$n = (int) current_time( 'n' );
		$y = (int) current_time( 'Y' );
	} else {
		$w = (int) wp_date( 'w', $timestamp );
		$j = (int) wp_date( 'j', $timestamp );
		$n = (int) wp_date( 'n', $timestamp );
		$y = (int) wp_date( 'Y', $timestamp );
	}
	return sprintf( '%s %d de %s de %d', $dias[ $w ], $j, $meses[ $n ], $y );
}
