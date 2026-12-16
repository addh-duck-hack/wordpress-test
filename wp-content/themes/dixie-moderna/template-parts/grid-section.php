<?php
/**
 * Componente: bloque de sección — encabezado con filete dorado, "Ver todo"
 * y 4 tarjetas (la primera más ancha en escritorio). Modo "random" para
 * "Recomendado para ti" en la nota individual.
 *
 * $args:
 *   'source'  (string) — slug de la categoría (ignorado si 'random').
 *   'title'   (string) — título visible.
 *   'random'  (bool)   — notas al azar, sin "Ver todo". Default false.
 *   'exclude' (int[])  — IDs a excluir (además de lo ya mostrado en portada).
 *   'count'   (int)    — cuántas notas. Default 4.
 *   'narrow'  (bool)   — 3 por fila, mismo tamaño (para la nota individual).
 */
$dixie_moderna_grid_args = wp_parse_args( $args ?? [], [
	'source'  => 'politica',
	'title'   => 'Política',
	'random'  => false,
	'exclude' => [],
	'count'   => 4,
	'narrow'  => false,
] );

$dixie_moderna_grid_q = [
	'posts_per_page'         => $dixie_moderna_grid_args['count'],
	'post__not_in'           => array_filter( array_merge( $dixie_moderna_grid_args['exclude'], dixie_moderna_shown() ) ),
	'ignore_sticky_posts'    => true,
	'no_found_rows'          => true,
	'update_post_meta_cache' => false,
];
if ( $dixie_moderna_grid_args['random'] ) {
	$dixie_moderna_grid_q['orderby'] = 'rand';
} else {
	$dixie_moderna_grid_q['category_name'] = $dixie_moderna_grid_args['source'];
}
$dixie_moderna_grid_ids = wp_list_pluck( ( new WP_Query( $dixie_moderna_grid_q ) )->posts, 'ID' );
if ( ! $dixie_moderna_grid_ids ) {
	return;
}
$dixie_moderna_grid_cat  = $dixie_moderna_grid_args['random'] ? null : get_category_by_slug( $dixie_moderna_grid_args['source'] );
$dixie_moderna_grid_link = $dixie_moderna_grid_cat ? get_category_link( $dixie_moderna_grid_cat ) : '';
?>
<section class="section-block wrap reveal<?php echo $dixie_moderna_grid_args['narrow'] ? ' is-narrow' : ''; ?>">
	<div class="section-head">
		<h2><?php echo esc_html( $dixie_moderna_grid_args['title'] ); ?></h2>
		<?php if ( $dixie_moderna_grid_link ) : ?>
		<a class="see-all" href="<?php echo esc_url( $dixie_moderna_grid_link ); ?>">Ver todo <span aria-hidden="true">→</span></a>
		<?php endif; ?>
	</div>
	<div class="grid-4">
		<?php foreach ( $dixie_moderna_grid_ids as $id ) : $post = get_post( $id ); setup_postdata( $post ); ?>
		<article class="card">
			<div class="card-img"><img src="<?php echo esc_url( dixie_moderna_thumb_src( $id, 'medium_large' ) ); ?>" alt="<?php the_title_attribute(); ?>"></div>
			<div class="card-body">
				<span class="meta">hace <?php echo esc_html( human_time_diff( get_the_time( 'U' ) ) ); ?></span>
				<h3><a class="stretched" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
			</div>
		</article>
		<?php endforeach; wp_reset_postdata(); ?>
	</div>
</section>
