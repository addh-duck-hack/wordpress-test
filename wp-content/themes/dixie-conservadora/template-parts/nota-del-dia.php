<?php
/**
 * Componente: "Nota del día" — banda de fondo rosa claro con la nota más
 * reciente con la etiqueta $args['source']: imagen a la izquierda, texto a
 * la derecha.
 *
 * $args:
 *   'source' (string) — slug de la etiqueta.
 *   'title'  (string) — texto de la cinta.
 */
$dixie_conservadora_nd_args = wp_parse_args( $args ?? [], [
	'source' => 'nota-del-dia',
	'title'  => 'Nota del día',
] );

$dixie_conservadora_nd_id = dixie_conservadora_latest_id_by_tag( $dixie_conservadora_nd_args['source'] );
if ( ! $dixie_conservadora_nd_id ) {
	return;
}
$post = get_post( $dixie_conservadora_nd_id );
setup_postdata( $post );
?>
<section class="nota-dia">
	<div class="wrap nota-dia-inner">
		<a class="nota-dia-img" href="<?php the_permalink(); ?>"><img src="<?php echo esc_url( dixie_conservadora_thumb_src( $dixie_conservadora_nd_id, 'large' ) ); ?>" alt="<?php the_title_attribute(); ?>"></a>
		<div class="nota-dia-body">
			<span class="nota-dia-ribbon"><?php echo esc_html( $dixie_conservadora_nd_args['title'] ); ?></span>
			<a class="kicker" href="<?php echo esc_url( dixie_conservadora_category_link( $dixie_conservadora_nd_id ) ); ?>"><?php echo esc_html( dixie_conservadora_category_name( $dixie_conservadora_nd_id ) ); ?></a>
			<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
			<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 40 ) ); ?></p>
			<span class="meta">Por <a href="<?php echo esc_url( dixie_conservadora_author_link( $dixie_conservadora_nd_id ) ); ?>"><?php the_author(); ?></a></span>
			<a class="btn" href="<?php the_permalink(); ?>">Leer la nota completa</a>
		</div>
	</div>
</section>
<?php wp_reset_postdata(); ?>
