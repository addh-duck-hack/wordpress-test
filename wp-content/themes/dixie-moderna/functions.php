<?php
/**
 * Setup del tema de propuesta "Moderna — Pasarela Nocturna" para
 * La Noticia en Tacones.
 *
 * Propuesta completa: piel oscura con fucsia, dorado y beige (tomada de la
 * referencia visual del cliente), hero bento, manifiesto, carrusel de
 * secciones, columnistas, 2 espacios publicitarios, animaciones de entrada,
 * barra de progreso de lectura y Personalizador para cambiar qué alimenta
 * cada bloque sin tocar código (inc/customizer.php).
 */

require get_template_directory() . '/inc/setup.php';
require get_template_directory() . '/inc/customizer.php';

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', [ 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ] );
	register_nav_menus( [
		'primary' => __( 'Menú principal', 'dixie-moderna' ),
	] );
} );

/**
 * Oculta en el frontend las notas de "sin-categoria", salvo en las
 * consultas de los banners (los anuncios viven ahí, identificados por su
 * etiqueta — leída del Personalizador para seguir reconociéndola si se
 * cambia allá).
 */
add_action( 'pre_get_posts', function ( $query ) {
	if ( is_admin() ) {
		return;
	}
	$promo_tags = [ dixie_moderna_mod( 'promo1_source' ), dixie_moderna_mod( 'promo2_source' ) ];
	if ( in_array( $query->get( 'tag' ), $promo_tags, true ) ) {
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
		'dixie-moderna-fonts',
		'https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=Great+Vibes&family=Inter:wght@400;500;600;700;800&display=swap',
		[],
		null
	);
	wp_enqueue_style(
		'dixie-moderna-style',
		get_stylesheet_uri(),
		[ 'dixie-moderna-fonts' ],
		wp_get_theme()->get( 'Version' )
	);
} );

/**
 * Redes sociales. '#' = marcador mientras el cliente comparte las URLs
 * reales; '' oculta la red.
 */
function dixie_moderna_social_links() {
	return [
		'facebook'  => '#',
		'x'         => '#',
		'instagram' => '#',
		'youtube'   => '#',
	];
}

function dixie_moderna_social_icon( $network ) {
	$icons = [
		'facebook'  => '<path d="M22 12a10 10 0 1 0-11.56 9.88v-6.99H7.9V12h2.54V9.8c0-2.5 1.49-3.89 3.77-3.89 1.09 0 2.23.2 2.23.2v2.45h-1.26c-1.24 0-1.63.77-1.63 1.56V12h2.78l-.44 2.89h-2.34v6.99A10 10 0 0 0 22 12Z"/>',
		'x'         => '<path d="M18.9 3H21l-6.6 7.55L22.2 21h-6.2l-4.85-6.35L5.6 21H3.5l7.05-8.06L2.5 3h6.35l4.4 5.82L18.9 3Zm-1.08 16.2h1.15L7.3 4.72H6.06L17.82 19.2Z"/>',
		'instagram' => '<path d="M12 2.2c3.2 0 3.58.01 4.85.07 3.25.15 4.77 1.69 4.92 4.92.06 1.27.07 1.65.07 4.85s-.01 3.58-.07 4.85c-.15 3.23-1.66 4.77-4.92 4.92-1.27.06-1.65.07-4.85.07s-3.58-.01-4.85-.07c-3.26-.15-4.77-1.7-4.92-4.92C2.17 15.58 2.16 15.2 2.16 12s.01-3.58.07-4.85C2.38 3.92 3.9 2.38 7.15 2.23 8.42 2.17 8.8 2.16 12 2.16Zm0 4.9a4.9 4.9 0 1 0 0 9.8 4.9 4.9 0 0 0 0-9.8Zm0 8.08a3.18 3.18 0 1 1 0-6.36 3.18 3.18 0 0 1 0 6.36Zm5.1-9.43a1.15 1.15 0 1 0 0 2.3 1.15 1.15 0 0 0 0-2.3Z"/>',
		'youtube'   => '<path d="M22 12s0-3.4-.43-5a2.9 2.9 0 0 0-2.04-2.04C17.9 4.5 12 4.5 12 4.5s-5.9 0-7.53.46A2.9 2.9 0 0 0 2.43 7C2 8.6 2 12 2 12s0 3.4.43 5a2.9 2.9 0 0 0 2.04 2.04C6.1 19.5 12 19.5 12 19.5s5.9 0 7.53-.46A2.9 2.9 0 0 0 21.57 17c.43-1.6.43-5 .43-5Zm-12.3 3.2V8.8L15.4 12l-5.7 3.2Z"/>',
	];
	return isset( $icons[ $network ] ) ? '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">' . $icons[ $network ] . '</svg>' : '';
}

/**
 * Menú de respaldo: Inicio + las secciones configuradas en el
 * Personalizador (o las 8 por defecto de inc/setup.php).
 */
function dixie_moderna_nav_fallback() {
	echo '<nav class="main-nav"><ul>';
	printf(
		'<li class="%s"><a href="%s">Inicio</a></li>',
		( is_home() || is_front_page() ) ? 'current-menu-item' : '',
		esc_url( home_url( '/' ) )
	);
	foreach ( dixie_moderna_home_sections() as $section ) {
		$cat = get_category_by_slug( $section['source'] );
		if ( ! $cat ) {
			continue;
		}
		printf(
			'<li class="%s"><a href="%s">%s</a></li>',
			is_category( $cat->term_id ) ? 'current-menu-item' : '',
			esc_url( get_category_link( $cat ) ),
			esc_html( $section['title'] )
		);
	}
	echo '</ul></nav>';
}

function dixie_moderna_category_name( $post_id ) {
	$cats = get_the_category( $post_id );
	return ! empty( $cats ) ? $cats[0]->name : 'General';
}

function dixie_moderna_category_link( $post_id ) {
	$cats = get_the_category( $post_id );
	return ! empty( $cats ) ? get_category_link( $cats[0]->term_id ) : '';
}

function dixie_moderna_author_link( $post_id ) {
	return get_author_posts_url( get_post_field( 'post_author', $post_id ) );
}

/**
 * IDs de las entradas más recientes con una etiqueta dada.
 */
function dixie_moderna_ids_by_tag( $tag, $count = 1, $exclude = [] ) {
	$query = new WP_Query( [
		'tag'                    => $tag,
		'posts_per_page'         => $count,
		'post__not_in'           => array_filter( (array) $exclude ),
		'fields'                 => 'ids',
		'ignore_sticky_posts'    => true,
		'no_found_rows'          => true,
		'update_post_meta_cache' => false,
		'update_post_term_cache' => false,
	] );
	return $query->posts;
}

function dixie_moderna_latest_id_by_tag( $tag ) {
	$ids = dixie_moderna_ids_by_tag( $tag, 1 );
	return $ids[0] ?? null;
}

/**
 * Registro de IDs ya mostrados en la portada, para que los bloques de más
 * abajo no repitan notas de los de arriba.
 */
function dixie_moderna_shown( $add = [] ) {
	static $shown = [];
	if ( $add ) {
		$shown = array_values( array_unique( array_merge( $shown, array_map( 'intval', (array) $add ) ) ) );
	}
	return $shown;
}

function dixie_moderna_first_link_in_content( $post_id ) {
	$content = get_post_field( 'post_content', $post_id );
	if ( $content && preg_match( '/<a\s[^>]*href=["\']([^"\']+)["\']/i', $content, $matches ) ) {
		return esc_url_raw( $matches[1] );
	}
	return '';
}

function dixie_moderna_thumb_src( $post_id, $size = 'medium' ) {
	$src = get_the_post_thumbnail_url( $post_id, $size );
	return $src ? $src : get_template_directory_uri() . '/images/placeholder.svg';
}

/**
 * Fecha larga en español ("martes 16 de diciembre de 2026").
 */
function dixie_moderna_fecha_larga( $timestamp = null ) {
	$dias  = [ 'domingo', 'lunes', 'martes', 'miércoles', 'jueves', 'viernes', 'sábado' ];
	$meses = [ 1 => 'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre' ];
	$ts    = null === $timestamp ? current_time( 'timestamp' ) : $timestamp;
	$fmt   = null === $timestamp ? 'gmdate' : 'wp_date';
	return sprintf(
		'%s %d de %s de %d',
		$dias[ (int) $fmt( 'w', $ts ) ],
		(int) $fmt( 'j', $ts ),
		$meses[ (int) $fmt( 'n', $ts ) ],
		(int) $fmt( 'Y', $ts )
	);
}

/**
 * Minutos estimados de lectura (≈200 palabras por minuto).
 */
function dixie_moderna_reading_minutes( $post_id ) {
	$words = str_word_count( wp_strip_all_tags( get_post_field( 'post_content', $post_id ) ) );
	return max( 1, (int) ceil( $words / 200 ) );
}

function dixie_moderna_comment_html( $comment, $args, $depth ) {
	$tag = ( 'div' === $args['style'] ) ? 'div' : 'li';
	?>
	<<?php echo esc_html( $tag ); ?> id="comment-<?php comment_ID(); ?>" <?php comment_class( 'comment-item' ); ?>>
		<?php echo get_avatar( $comment, 44, '', '', [ 'class' => 'comment-avatar' ] ); ?>
		<div class="comment-body">
			<div class="comment-meta">
				<span class="comment-author"><?php comment_author(); ?></span>
				<span class="comment-date meta"><?php echo esc_html( get_comment_date( 'j M Y' ) ); ?></span>
			</div>
			<?php if ( '0' === $comment->comment_approved ) : ?>
			<p class="comment-pending meta">Tu comentario está pendiente de moderación.</p>
			<?php endif; ?>
			<div class="comment-text"><?php comment_text(); ?></div>
		</div>
	<?php
}

/**
 * Animaciones de entrada: todo elemento con .reveal aparece suavemente al
 * entrar en pantalla. Sin JS (o con "reducir movimiento") se ve normal: la
 * clase .js-reveal que oculta los elementos se pone en <head> (antes de
 * pintar, para que no parpadeen) solo si el navegador puede revelarlos.
 */
add_action( 'wp_head', function () {
	echo "<script>if('IntersectionObserver' in window&&!window.matchMedia('(prefers-reduced-motion: reduce)').matches){document.documentElement.classList.add('js-reveal');}</script>\n";
}, 1 );

add_action( 'wp_footer', function () {
	?>
<script>
( function () {
	if ( ! document.documentElement.classList.contains( 'js-reveal' ) ) { return; }
	var io = new IntersectionObserver( function ( entries ) {
		entries.forEach( function ( entry ) {
			if ( entry.isIntersecting ) {
				entry.target.classList.add( 'is-visible' );
				io.unobserve( entry.target );
			}
		} );
	}, { rootMargin: '0px 0px -8% 0px' } );
	document.querySelectorAll( '.reveal' ).forEach( function ( el ) { io.observe( el ); } );
} )();
</script>
	<?php
} );
