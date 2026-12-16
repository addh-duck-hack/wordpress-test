<?php
/**
 * Componente: portada — 1 nota grande + 3 secundarias en columna.
 *
 * Toma las 4 notas más recientes con la etiqueta $args['source']; si hay
 * menos de 4, completa con las más recientes del sitio para que el bloque
 * nunca quede cojo.
 *
 * $args:
 *   'source'  (string) — slug de la etiqueta de portada.
 *   'exclude' (int[])  — IDs que no deben aparecer (p. ej. la nota del día).
 *
 * Deja en $GLOBALS['dixie_conservadora_shown'] los IDs mostrados, para que
 * los grids de sección de más abajo no repitan notas.
 */
$dixie_conservadora_hero_args = wp_parse_args( $args ?? [], [
	'source'  => 'portada',
	'exclude' => [],
] );

$dixie_conservadora_hero_ids = dixie_conservadora_ids_by_tag( $dixie_conservadora_hero_args['source'], 4, $dixie_conservadora_hero_args['exclude'] );
if ( count( $dixie_conservadora_hero_ids ) < 4 ) {
	$dixie_conservadora_fill = new WP_Query( [
		'posts_per_page'         => 4 - count( $dixie_conservadora_hero_ids ),
		'post__not_in'           => array_filter( array_merge( $dixie_conservadora_hero_ids, $dixie_conservadora_hero_args['exclude'] ) ),
		'fields'                 => 'ids',
		'ignore_sticky_posts'    => true,
		'no_found_rows'          => true,
	] );
	$dixie_conservadora_hero_ids = array_merge( $dixie_conservadora_hero_ids, $dixie_conservadora_fill->posts );
}
if ( ! $dixie_conservadora_hero_ids ) {
	return;
}
$GLOBALS['dixie_conservadora_shown'] = array_merge( $GLOBALS['dixie_conservadora_shown'] ?? [], $dixie_conservadora_hero_ids );

$dixie_conservadora_main = array_shift( $dixie_conservadora_hero_ids );
$post = get_post( $dixie_conservadora_main );
setup_postdata( $post );
?>
<section class="hero wrap" aria-label="Portada">
	<article class="hero-main">
		<a class="hero-img" href="<?php the_permalink(); ?>"><img src="<?php echo esc_url( dixie_conservadora_thumb_src( $dixie_conservadora_main, 'large' ) ); ?>" alt="<?php the_title_attribute(); ?>"></a>
		<a class="pill" href="<?php echo esc_url( dixie_conservadora_category_link( $dixie_conservadora_main ) ); ?>"><?php echo esc_html( dixie_conservadora_category_name( $dixie_conservadora_main ) ); ?></a>
		<h1><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h1>
		<p class="dek"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 30 ) ); ?></p>
		<span class="meta">Por <a href="<?php echo esc_url( dixie_conservadora_author_link( $dixie_conservadora_main ) ); ?>"><?php the_author(); ?></a> · hace <?php echo esc_html( human_time_diff( get_the_time( 'U' ) ) ); ?></span>
	</article>

	<?php if ( $dixie_conservadora_hero_ids ) : ?>
	<div class="hero-side">
		<h2 class="hero-side-title">Lo más importante</h2>
		<?php foreach ( $dixie_conservadora_hero_ids as $id ) : $post = get_post( $id ); setup_postdata( $post ); ?>
		<article class="hero-side-item">
			<a class="hero-side-img" href="<?php the_permalink(); ?>"><img src="<?php echo esc_url( dixie_conservadora_thumb_src( $id, 'medium' ) ); ?>" alt="<?php the_title_attribute(); ?>"></a>
			<div>
				<a class="kicker" href="<?php echo esc_url( dixie_conservadora_category_link( $id ) ); ?>"><?php echo esc_html( dixie_conservadora_category_name( $id ) ); ?></a>
				<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
				<span class="meta">hace <?php echo esc_html( human_time_diff( get_the_time( 'U' ) ) ); ?></span>
			</div>
		</article>
		<?php endforeach; ?>
	</div>
	<?php endif; ?>
</section>
<?php wp_reset_postdata(); ?>
