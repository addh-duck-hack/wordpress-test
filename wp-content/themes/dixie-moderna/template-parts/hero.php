<?php
/**
 * Componente: hero "bento" asimétrico — nota principal a sangre con
 * degradado (izquierda) + 2 notas apiladas (derecha) + tile de fecha con
 * recomendación.
 *
 * Toma las 3 notas más recientes con la etiqueta $args['source'] y, si
 * faltan, completa con las más recientes del sitio.
 *
 * $args:
 *   'source'  (string) — slug de la etiqueta de portada.
 *   'exclude' (int[])  — IDs a no mostrar (p. ej. la nota del día).
 */
$dixie_moderna_hero_args = wp_parse_args( $args ?? [], [
	'source'  => 'portada',
	'exclude' => [],
] );

$dixie_moderna_hero_ids = dixie_moderna_ids_by_tag( $dixie_moderna_hero_args['source'], 3, $dixie_moderna_hero_args['exclude'] );
if ( count( $dixie_moderna_hero_ids ) < 3 ) {
	$dixie_moderna_fill = new WP_Query( [
		'posts_per_page'      => 3 - count( $dixie_moderna_hero_ids ),
		'post__not_in'        => array_filter( array_merge( $dixie_moderna_hero_ids, $dixie_moderna_hero_args['exclude'] ) ),
		'fields'              => 'ids',
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	] );
	$dixie_moderna_hero_ids = array_merge( $dixie_moderna_hero_ids, $dixie_moderna_fill->posts );
}
if ( ! $dixie_moderna_hero_ids ) {
	return;
}
dixie_moderna_shown( $dixie_moderna_hero_ids );

$dixie_moderna_main = array_shift( $dixie_moderna_hero_ids );
$post = get_post( $dixie_moderna_main );
setup_postdata( $post );
?>
<section class="bento wrap" aria-label="Portada">
	<article class="tile tile-hero">
		<img src="<?php echo esc_url( dixie_moderna_thumb_src( $dixie_moderna_main, 'large' ) ); ?>" alt="<?php the_title_attribute(); ?>">
		<div class="tile-scrim"></div>
		<div class="tile-body">
			<a class="pill" href="<?php echo esc_url( dixie_moderna_category_link( $dixie_moderna_main ) ); ?>"><?php echo esc_html( dixie_moderna_category_name( $dixie_moderna_main ) ); ?></a>
			<h1><a class="stretched" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h1>
			<p class="dek"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 26 ) ); ?></p>
			<span class="meta"><?php the_author(); ?> · hace <?php echo esc_html( human_time_diff( get_the_time( 'U' ) ) ); ?></span>
		</div>
	</article>

	<?php foreach ( $dixie_moderna_hero_ids as $i => $id ) : $post = get_post( $id ); setup_postdata( $post ); ?>
	<article class="tile tile-side tile-side-<?php echo (int) $i + 1; ?>">
		<img src="<?php echo esc_url( dixie_moderna_thumb_src( $id, 'medium_large' ) ); ?>" alt="<?php the_title_attribute(); ?>">
		<div class="tile-scrim"></div>
		<div class="tile-body">
			<span class="kicker"><?php echo esc_html( dixie_moderna_category_name( $id ) ); ?></span>
			<h3><a class="stretched" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
			<span class="meta">hace <?php echo esc_html( human_time_diff( get_the_time( 'U' ) ) ); ?></span>
		</div>
	</article>
	<?php endforeach; ?>

	<?php
	$dixie_moderna_rec = new WP_Query( [
		'posts_per_page'      => 1,
		'orderby'             => 'rand',
		'post__not_in'        => array_filter( array_merge( dixie_moderna_shown(), $dixie_moderna_hero_args['exclude'] ) ),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	] );
	$dixie_moderna_rec_id = $dixie_moderna_rec->posts[0]->ID ?? null;
	?>
	<aside class="tile tile-date">
		<span class="tile-date-day"><?php echo esc_html( ucfirst( dixie_moderna_fecha_larga() ) ); ?></span>
		<span class="tile-date-motto">Fuerza · Verdad · Decisión</span>
		<?php if ( $dixie_moderna_rec_id ) : ?>
		<span class="tile-date-lead">Te recomendamos</span>
		<a class="tile-date-rec" href="<?php echo esc_url( get_permalink( $dixie_moderna_rec_id ) ); ?>"><?php echo esc_html( get_the_title( $dixie_moderna_rec_id ) ); ?> →</a>
		<?php endif; ?>
	</aside>
</section>
<?php wp_reset_postdata(); ?>
