<?php
/**
 * Componente: bloque de sección — encabezado con filete fucsia, link "Ver
 * todo" y 4 tarjetas. También tiene modo "random" (notas al azar del sitio,
 * sin link) para "También te puede interesar" en la nota individual.
 *
 * $args:
 *   'source'  (string) — slug de la categoría (ignorado si 'random').
 *   'title'   (string) — título visible.
 *   'random'  (bool)   — notas al azar. Default false.
 *   'exclude' (int[])  — IDs a excluir. Por defecto, en portada, se excluyen
 *                        además las notas ya mostradas en el hero.
 *   'count'   (int)    — cuántas notas. Default 4.
 *   'narrow'  (bool)   — ancho de columna de lectura (3 por fila).
 */
$dixie_conservadora_grid_args = wp_parse_args( $args ?? [], [
	'source'  => 'politica',
	'title'   => 'Política',
	'random'  => false,
	'exclude' => [],
	'count'   => 4,
	'narrow'  => false,
] );

$dixie_conservadora_grid_q = [
	'posts_per_page'         => $dixie_conservadora_grid_args['count'],
	'post__not_in'           => array_filter( array_merge( $dixie_conservadora_grid_args['exclude'], $GLOBALS['dixie_conservadora_shown'] ?? [] ) ),
	'ignore_sticky_posts'    => true,
	'no_found_rows'          => true,
	'update_post_meta_cache' => false,
];
if ( $dixie_conservadora_grid_args['random'] ) {
	$dixie_conservadora_grid_q['orderby'] = 'rand';
} else {
	$dixie_conservadora_grid_q['category_name'] = $dixie_conservadora_grid_args['source'];
}
$dixie_conservadora_grid_ids = wp_list_pluck( ( new WP_Query( $dixie_conservadora_grid_q ) )->posts, 'ID' );
if ( ! $dixie_conservadora_grid_ids ) {
	return;
}
$dixie_conservadora_grid_cat  = $dixie_conservadora_grid_args['random'] ? null : get_category_by_slug( $dixie_conservadora_grid_args['source'] );
$dixie_conservadora_grid_link = $dixie_conservadora_grid_cat ? get_category_link( $dixie_conservadora_grid_cat ) : '';
?>
<section class="section-block wrap<?php echo $dixie_conservadora_grid_args['narrow'] ? ' is-narrow' : ''; ?>">
	<div class="section-head">
		<h2><?php echo esc_html( $dixie_conservadora_grid_args['title'] ); ?></h2>
		<?php if ( $dixie_conservadora_grid_link ) : ?>
		<a class="see-all" href="<?php echo esc_url( $dixie_conservadora_grid_link ); ?>">Ver todo →</a>
		<?php endif; ?>
	</div>
	<div class="grid-4">
		<?php foreach ( $dixie_conservadora_grid_ids as $id ) : $post = get_post( $id ); setup_postdata( $post ); ?>
		<article class="card">
			<a class="card-img" href="<?php the_permalink(); ?>"><img src="<?php echo esc_url( dixie_conservadora_thumb_src( $id, 'medium_large' ) ); ?>" alt="<?php the_title_attribute(); ?>"></a>
			<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
			<span class="meta">hace <?php echo esc_html( human_time_diff( get_the_time( 'U' ) ) ); ?></span>
		</article>
		<?php endforeach; wp_reset_postdata(); ?>
	</div>
</section>
