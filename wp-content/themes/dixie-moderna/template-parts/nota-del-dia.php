<?php
/**
 * Componente: "Nota del día" — banner inmersivo a todo lo ancho con la nota
 * más reciente con la etiqueta $args['source'].
 *
 * $args:
 *   'id'    (int)    — ID ya resuelto por index.php (evita repetir la consulta).
 *   'title' (string) — texto de la cinta.
 */
$dixie_moderna_nd_args = wp_parse_args( $args ?? [], [
	'id'    => 0,
	'title' => 'Nota del día',
] );
$dixie_moderna_nd_id = (int) $dixie_moderna_nd_args['id'];
if ( ! $dixie_moderna_nd_id ) {
	return;
}
dixie_moderna_shown( [ $dixie_moderna_nd_id ] );
$post = get_post( $dixie_moderna_nd_id );
setup_postdata( $post );
?>
<section class="nota-dia wrap reveal">
	<div class="nota-dia-card">
		<img class="nota-dia-img" src="<?php echo esc_url( dixie_moderna_thumb_src( $dixie_moderna_nd_id, 'full' ) ); ?>" alt="<?php the_title_attribute(); ?>">
		<div class="nota-dia-scrim"></div>
		<div class="nota-dia-content">
			<span class="nota-dia-ribbon"><?php echo esc_html( $dixie_moderna_nd_args['title'] ); ?></span>
			<a class="pill" href="<?php echo esc_url( dixie_moderna_category_link( $dixie_moderna_nd_id ) ); ?>"><?php echo esc_html( dixie_moderna_category_name( $dixie_moderna_nd_id ) ); ?></a>
			<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
			<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 32 ) ); ?></p>
			<div class="nota-dia-foot">
				<span class="meta"><a href="<?php echo esc_url( dixie_moderna_author_link( $dixie_moderna_nd_id ) ); ?>"><?php the_author(); ?></a> · <?php echo esc_html( dixie_moderna_reading_minutes( $dixie_moderna_nd_id ) ); ?> min de lectura</span>
				<a class="btn" href="<?php the_permalink(); ?>">Leer la nota completa →</a>
			</div>
		</div>
	</div>
</section>
<?php wp_reset_postdata(); ?>
