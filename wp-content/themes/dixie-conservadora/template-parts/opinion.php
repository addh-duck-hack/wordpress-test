<?php
/**
 * Componente: "Opinión" — columnistas. Las 4 notas más recientes de la
 * categoría $args['source'], presentadas por su autora/autor (avatar +
 * nombre) en vez de por imagen destacada.
 *
 * $args:
 *   'source' (string) — slug de la categoría.
 *   'title'  (string) — título visible.
 */
$dixie_conservadora_op_args = wp_parse_args( $args ?? [], [
	'source' => 'opinion',
	'title'  => 'Opinión',
] );

$dixie_conservadora_op_query = new WP_Query( [
	'category_name'          => $dixie_conservadora_op_args['source'],
	'posts_per_page'         => 4,
	'ignore_sticky_posts'    => true,
	'no_found_rows'          => true,
	'update_post_meta_cache' => false,
] );
if ( ! $dixie_conservadora_op_query->have_posts() ) {
	return;
}
$dixie_conservadora_op_cat = get_category_by_slug( $dixie_conservadora_op_args['source'] );
?>
<section class="opinion wrap">
	<div class="section-head">
		<h2><?php echo esc_html( $dixie_conservadora_op_args['title'] ); ?></h2>
		<?php if ( $dixie_conservadora_op_cat ) : ?>
		<a class="see-all" href="<?php echo esc_url( get_category_link( $dixie_conservadora_op_cat ) ); ?>">Todas las columnas →</a>
		<?php endif; ?>
	</div>
	<div class="opinion-grid">
		<?php while ( $dixie_conservadora_op_query->have_posts() ) : $dixie_conservadora_op_query->the_post(); ?>
		<article class="opinion-card">
			<a href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ); ?>" class="opinion-author">
				<?php echo get_avatar( get_the_author_meta( 'ID' ), 64, '', '', [ 'class' => 'opinion-avatar' ] ); ?>
				<span><?php the_author(); ?></span>
			</a>
			<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		</article>
		<?php endwhile; wp_reset_postdata(); ?>
	</div>
</section>
