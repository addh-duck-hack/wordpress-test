<?php
/**
 * Componente: nota principal de la portada, a dos columnas tipo periódico
 * (imagen a la izquierda; antetítulo, cabeza, sumario y texto a dos
 * columnas a la derecha).
 *
 * $args:
 *   'id' (int) — ID de la entrada a mostrar.
 */
$dixie_clasica_lead_args = wp_parse_args( $args ?? [], [ 'id' => 0 ] );
$id                      = (int) $dixie_clasica_lead_args['id'];
if ( ! $id ) {
	return;
}
$post = get_post( $id );
setup_postdata( $post );
?>
<section class="wrap lead-story">
	<a class="lead-img" href="<?php the_permalink(); ?>">
		<img src="<?php echo esc_url( dixie_clasica_thumb_src( $id, 'large' ) ); ?>" alt="<?php the_title_attribute(); ?>">
	</a>
	<div class="lead-body">
		<a class="kicker" href="<?php echo esc_url( dixie_clasica_category_link( $id ) ); ?>"><?php echo esc_html( dixie_clasica_category_name( $id ) ); ?></a>
		<h1><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h1>
		<p class="dek"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 32 ) ); ?></p>
		<span class="byline">Por <a href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ); ?>"><?php the_author(); ?></a> · <?php echo esc_html( dixie_clasica_fecha_larga( get_the_time( 'U' ) ) ); ?></span>
		<div class="lead-columns"><?php echo wp_kses_post( wpautop( wp_trim_words( wp_strip_all_tags( strip_shortcodes( get_the_content() ) ), 120 ) ) ); ?></div>
		<a class="read-more" href="<?php the_permalink(); ?>">Continúa leyendo →</a>
	</div>
</section>
<?php wp_reset_postdata(); ?>
