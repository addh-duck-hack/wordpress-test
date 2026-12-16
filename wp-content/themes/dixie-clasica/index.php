<?php
/**
 * Portada — Clásica (Edición Impresa).
 *
 * 1. Nota principal (etiqueta "portada"; si no hay, la más reciente).
 * 2. Fila de 3 notas secundarias (las más recientes, sin repetir).
 * 3. Retícula de las 8 secciones (inc/setup.php) + recuadro de manifiesto.
 *
 * También sirve como respaldo de búsqueda y cualquier vista que no tenga
 * plantilla propia: en ese caso lista lo que trae la consulta principal.
 */
get_header();

if ( ! ( is_home() || is_front_page() ) ) :
	get_template_part( 'template-parts/post-list', null, [
		'title' => is_search() ? 'Resultados para “' . get_search_query() . '”' : get_the_archive_title(),
	] );
	get_footer();
	return;
endif;

$dixie_clasica_lead_id = dixie_clasica_latest_id_by_tag( 'portada' );
$dixie_clasica_recent  = new WP_Query( [
	'posts_per_page'         => 4,
	'ignore_sticky_posts'    => true,
	'no_found_rows'          => true,
	'post__not_in'           => array_filter( [ $dixie_clasica_lead_id ] ),
	'update_post_meta_cache' => false,
] );
$dixie_clasica_recent_ids = wp_list_pluck( $dixie_clasica_recent->posts, 'ID' );
if ( ! $dixie_clasica_lead_id ) {
	$dixie_clasica_lead_id = array_shift( $dixie_clasica_recent_ids );
}
$dixie_clasica_second_ids = array_slice( $dixie_clasica_recent_ids, 0, 3 );
?>

<?php if ( $dixie_clasica_lead_id ) : ?>

	<?php get_template_part( 'template-parts/lead-story', null, [ 'id' => $dixie_clasica_lead_id ] ); ?>

	<?php if ( $dixie_clasica_second_ids ) : ?>
	<section class="wrap secondary-row" aria-label="Más noticias">
		<?php foreach ( $dixie_clasica_second_ids as $id ) : $post = get_post( $id ); setup_postdata( $post ); ?>
		<article class="secondary-story">
			<a class="kicker" href="<?php echo esc_url( dixie_clasica_category_link( $id ) ); ?>"><?php echo esc_html( dixie_clasica_category_name( $id ) ); ?></a>
			<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
			<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?></p>
			<span class="byline">Por <?php the_author(); ?></span>
		</article>
		<?php endforeach; wp_reset_postdata(); ?>
	</section>
	<?php endif; ?>

	<div class="wrap"><div class="rule-double"></div></div>

	<section class="wrap sections-grid" aria-label="Secciones">
		<?php
		$dixie_clasica_i = 0;
		foreach ( dixie_clasica_sections() as $slug => $section ) :
			get_template_part( 'template-parts/section-column', null, [
				'source' => $slug,
				'title'  => $section[0],
			] );
			// El recuadro de manifiesto ocupa la celda central de la retícula
			// (después de la 4ª sección): 8 secciones + 1 recuadro = 3×3.
			if ( 3 === $dixie_clasica_i ) :
				?>
				<aside class="manifesto-box">
					<span class="manifesto-mark" aria-hidden="true">“</span>
					<p>La noticia no tiene género.<br><em>El periodismo tiene carácter.</em></p>
					<span class="manifesto-sign">La Noticia en Tacones</span>
				</aside>
				<?php
			endif;
			$dixie_clasica_i++;
		endforeach;
		?>
	</section>

<?php else : ?>
	<div class="wrap empty-state">
		<p>Todavía no hay notas publicadas en este sitio.</p>
	</div>
<?php endif; ?>

<?php get_footer(); ?>
