<?php
/**
 * Componente: "Opinión" — columnistas sobre tarjeta beige. Las 4 notas más
 * recientes de la categoría $args['source'], presentadas por autor/a.
 *
 * $args:
 *   'source' (string) — slug de la categoría.
 *   'title'  (string) — título visible.
 */
$dixie_moderna_op_args = wp_parse_args( $args ?? [], [
	'source' => 'opinion',
	'title'  => 'Opinión',
] );

$dixie_moderna_op_query = new WP_Query( [
	'category_name'          => $dixie_moderna_op_args['source'],
	'posts_per_page'         => 4,
	'ignore_sticky_posts'    => true,
	'no_found_rows'          => true,
	'update_post_meta_cache' => false,
] );
if ( ! $dixie_moderna_op_query->have_posts() ) {
	return;
}
$dixie_moderna_op_cat = get_category_by_slug( $dixie_moderna_op_args['source'] );
?>
<section class="opinion wrap reveal">
	<div class="opinion-panel">
		<div class="section-head">
			<h2><?php echo esc_html( $dixie_moderna_op_args['title'] ); ?> <span class="script">voces con carácter</span></h2>
			<?php if ( $dixie_moderna_op_cat ) : ?>
			<a class="see-all" href="<?php echo esc_url( get_category_link( $dixie_moderna_op_cat ) ); ?>">Todas las columnas <span aria-hidden="true">→</span></a>
			<?php endif; ?>
		</div>
		<div class="opinion-grid">
			<?php while ( $dixie_moderna_op_query->have_posts() ) : $dixie_moderna_op_query->the_post(); ?>
			<article class="opinion-card">
				<?php echo get_avatar( get_the_author_meta( 'ID' ), 72, '', '', [ 'class' => 'opinion-avatar' ] ); ?>
				<a class="opinion-author" href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ); ?>"><?php the_author(); ?></a>
				<h3><a href="<?php the_permalink(); ?>">“<?php the_title(); ?>”</a></h3>
			</article>
			<?php endwhile; wp_reset_postdata(); ?>
		</div>
	</div>
</section>
