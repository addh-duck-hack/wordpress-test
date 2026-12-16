<?php
/**
 * Componente: columna "Lo último" — las notas más recientes del sitio que
 * aún no se mostraron en la portada, numeradas, con hora y sección.
 *
 * $args:
 *   'title' (string) — título.
 *   'count' (int)    — cuántas notas. Default 5.
 */
$dixie_moderna_feed_args = wp_parse_args( $args ?? [], [
	'title' => 'Lo último',
	'count' => 5,
] );

$dixie_moderna_feed_ids = wp_list_pluck( ( new WP_Query( [
	'posts_per_page'         => $dixie_moderna_feed_args['count'],
	'post__not_in'           => dixie_moderna_shown(),
	'ignore_sticky_posts'    => true,
	'no_found_rows'          => true,
	'update_post_meta_cache' => false,
] ) )->posts, 'ID' );
if ( ! $dixie_moderna_feed_ids ) {
	return;
}
?>
<div class="feed-col">
	<div class="section-head"><h2><?php echo esc_html( $dixie_moderna_feed_args['title'] ); ?></h2></div>
	<ol class="feed-list">
		<?php foreach ( $dixie_moderna_feed_ids as $id ) : ?>
		<li class="feed-row">
			<img class="feed-thumb" src="<?php echo esc_url( dixie_moderna_thumb_src( $id, 'thumbnail' ) ); ?>" alt="">
			<div>
				<span class="meta"><?php echo esc_html( get_the_time( 'H:i', $id ) ); ?> · <a href="<?php echo esc_url( dixie_moderna_category_link( $id ) ); ?>"><?php echo esc_html( dixie_moderna_category_name( $id ) ); ?></a></span>
				<h3><a href="<?php echo esc_url( get_permalink( $id ) ); ?>"><?php echo esc_html( get_the_title( $id ) ); ?></a></h3>
			</div>
		</li>
		<?php endforeach; ?>
	</ol>
</div>
