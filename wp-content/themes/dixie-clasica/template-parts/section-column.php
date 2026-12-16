<?php
/**
 * Componente: columna de una sección en la retícula de portada — nombre de
 * la sección entre filetes, nota destacada con imagen y 3 titulares más.
 * Si la categoría no tiene notas, no se imprime.
 *
 * $args:
 *   'source' (string) — slug de la categoría.
 *   'title'  (string) — nombre visible de la sección.
 */
$dixie_clasica_col_args = wp_parse_args( $args ?? [], [
	'source' => 'politica',
	'title'  => 'Política',
] );

$dixie_clasica_col_query = new WP_Query( [
	'category_name'          => $dixie_clasica_col_args['source'],
	'posts_per_page'         => 4,
	'ignore_sticky_posts'    => true,
	'no_found_rows'          => true,
	'update_post_meta_cache' => false,
	'update_post_term_cache' => false,
] );
$dixie_clasica_col_ids = wp_list_pluck( $dixie_clasica_col_query->posts, 'ID' );
if ( ! $dixie_clasica_col_ids ) {
	return;
}
$dixie_clasica_col_cat  = get_category_by_slug( $dixie_clasica_col_args['source'] );
$dixie_clasica_col_link = $dixie_clasica_col_cat ? get_category_link( $dixie_clasica_col_cat ) : '';
$dixie_clasica_col_top  = array_shift( $dixie_clasica_col_ids );
?>
<section class="section-col">
	<h2 class="section-title">
		<?php if ( $dixie_clasica_col_link ) : ?>
		<a href="<?php echo esc_url( $dixie_clasica_col_link ); ?>"><?php echo esc_html( $dixie_clasica_col_args['title'] ); ?></a>
		<?php else : ?>
		<?php echo esc_html( $dixie_clasica_col_args['title'] ); ?>
		<?php endif; ?>
	</h2>

	<?php $post = get_post( $dixie_clasica_col_top ); setup_postdata( $post ); ?>
	<article class="section-top">
		<a href="<?php the_permalink(); ?>"><img src="<?php echo esc_url( dixie_clasica_thumb_src( $dixie_clasica_col_top, 'medium_large' ) ); ?>" alt="<?php the_title_attribute(); ?>"></a>
		<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 18 ) ); ?></p>
	</article>

	<?php if ( $dixie_clasica_col_ids ) : ?>
	<ul class="headline-list">
		<?php foreach ( $dixie_clasica_col_ids as $id ) : ?>
		<li><a href="<?php echo esc_url( get_permalink( $id ) ); ?>"><?php echo esc_html( get_the_title( $id ) ); ?></a></li>
		<?php endforeach; ?>
	</ul>
	<?php endif; ?>
	<?php wp_reset_postdata(); ?>
</section>
