<?php
/**
 * Componente: listado de notas de la consulta principal (archivo, búsqueda,
 * autor) en filas tipo periódico — imagen a la izquierda, texto a la
 * derecha, filete entre filas — con paginación.
 *
 * $args:
 *   'title'       (string) — encabezado del listado.
 *   'kind'        (string) — antetítulo opcional ("Sección", "Autora"…).
 *   'description' (string) — descripción opcional (HTML permitido).
 */
$dixie_clasica_list_args = wp_parse_args( $args ?? [], [
	'title'       => '',
	'kind'        => '',
	'description' => '',
] );
?>
<header class="wrap archive-head">
	<?php if ( $dixie_clasica_list_args['kind'] ) : ?>
	<span class="kicker"><?php echo esc_html( $dixie_clasica_list_args['kind'] ); ?></span>
	<?php endif; ?>
	<h1><?php echo esc_html( $dixie_clasica_list_args['title'] ); ?></h1>
	<?php if ( $dixie_clasica_list_args['description'] ) : ?>
	<div class="archive-desc"><?php echo wp_kses_post( wpautop( $dixie_clasica_list_args['description'] ) ); ?></div>
	<?php endif; ?>
	<div class="rule-double"></div>
</header>

<?php if ( have_posts() ) : ?>
<section class="wrap post-list">
	<?php while ( have_posts() ) : the_post(); ?>
	<article class="post-row">
		<a class="post-row-img" href="<?php the_permalink(); ?>"><img src="<?php echo esc_url( dixie_clasica_thumb_src( get_the_ID(), 'medium' ) ); ?>" alt="<?php the_title_attribute(); ?>"></a>
		<div class="post-row-body">
			<a class="kicker" href="<?php echo esc_url( dixie_clasica_category_link( get_the_ID() ) ); ?>"><?php echo esc_html( dixie_clasica_category_name( get_the_ID() ) ); ?></a>
			<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
			<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 34 ) ); ?></p>
			<span class="byline">Por <?php the_author(); ?> · <?php echo esc_html( dixie_clasica_fecha_larga( get_the_time( 'U' ) ) ); ?></span>
		</div>
	</article>
	<?php endwhile; ?>

	<?php
	the_posts_pagination( [
		'prev_text' => '← Anteriores',
		'next_text' => 'Siguientes →',
	] );
	?>
</section>
<?php else : ?>
<div class="wrap empty-state"><p>Todavía no hay notas aquí.</p></div>
<?php endif; ?>
