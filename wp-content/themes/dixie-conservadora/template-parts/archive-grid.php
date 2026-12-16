<?php
/**
 * Componente: encabezado + grid paginado de la consulta principal
 * (archivo de sección, etiqueta, autor, búsqueda).
 *
 * $args:
 *   'title'       (string) — encabezado.
 *   'kind'        (string) — antetítulo opcional ("Sección", "Columnista"…).
 *   'description' (string) — descripción opcional.
 *   'avatar'      (int)    — ID de usuario para mostrar su avatar (autor).
 */
$dixie_conservadora_ag_args = wp_parse_args( $args ?? [], [
	'title'       => '',
	'kind'        => '',
	'description' => '',
	'avatar'      => 0,
] );
global $wp_query;
$dixie_conservadora_found = (int) $wp_query->found_posts;
?>
<header class="archive-head wrap">
	<?php if ( $dixie_conservadora_ag_args['avatar'] ) : ?>
	<?php echo get_avatar( $dixie_conservadora_ag_args['avatar'], 84, '', '', [ 'class' => 'archive-avatar' ] ); ?>
	<?php endif; ?>
	<?php if ( $dixie_conservadora_ag_args['kind'] ) : ?>
	<span class="kicker"><?php echo esc_html( $dixie_conservadora_ag_args['kind'] ); ?></span>
	<?php endif; ?>
	<h1><?php echo esc_html( $dixie_conservadora_ag_args['title'] ); ?></h1>
	<?php if ( $dixie_conservadora_ag_args['description'] ) : ?>
	<div class="archive-desc"><?php echo wp_kses_post( wpautop( $dixie_conservadora_ag_args['description'] ) ); ?></div>
	<?php endif; ?>
	<span class="meta"><?php echo esc_html( $dixie_conservadora_found . ( 1 === $dixie_conservadora_found ? ' nota' : ' notas' ) ); ?></span>
</header>

<?php if ( have_posts() ) : ?>
<section class="section-block wrap">
	<div class="grid-4">
		<?php while ( have_posts() ) : the_post(); ?>
		<article class="card">
			<a class="card-img" href="<?php the_permalink(); ?>"><img src="<?php echo esc_url( dixie_conservadora_thumb_src( get_the_ID(), 'medium_large' ) ); ?>" alt="<?php the_title_attribute(); ?>"></a>
			<a class="kicker" href="<?php echo esc_url( dixie_conservadora_category_link( get_the_ID() ) ); ?>"><?php echo esc_html( dixie_conservadora_category_name( get_the_ID() ) ); ?></a>
			<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
			<span class="meta">hace <?php echo esc_html( human_time_diff( get_the_time( 'U' ) ) ); ?></span>
		</article>
		<?php endwhile; ?>
	</div>
	<?php the_posts_pagination( [ 'prev_text' => '← Anterior', 'next_text' => 'Siguiente →' ] ); ?>
</section>
<?php else : ?>
<div class="wrap empty-state"><p>Todavía no hay notas aquí.</p></div>
<?php endif; ?>
