<?php
/**
 * Componente: encabezado + grid paginado de la consulta principal
 * (sección, etiqueta, autor/a, búsqueda).
 *
 * $args:
 *   'title'       (string) — encabezado.
 *   'kind'        (string) — antetítulo ("Sección", "Columnista"…).
 *   'description' (string) — descripción opcional.
 *   'avatar'      (int)    — ID de usuario para mostrar su avatar.
 */
$dixie_moderna_ag_args = wp_parse_args( $args ?? [], [
	'title'       => '',
	'kind'        => '',
	'description' => '',
	'avatar'      => 0,
] );
global $wp_query;
$dixie_moderna_found = (int) $wp_query->found_posts;
?>
<header class="archive-head">
	<div class="wrap">
		<?php if ( $dixie_moderna_ag_args['avatar'] ) : ?>
		<?php echo get_avatar( $dixie_moderna_ag_args['avatar'], 96, '', '', [ 'class' => 'archive-avatar' ] ); ?>
		<?php endif; ?>
		<?php if ( $dixie_moderna_ag_args['kind'] ) : ?>
		<span class="kicker"><?php echo esc_html( $dixie_moderna_ag_args['kind'] ); ?></span>
		<?php endif; ?>
		<h1><?php echo esc_html( $dixie_moderna_ag_args['title'] ); ?></h1>
		<?php if ( $dixie_moderna_ag_args['description'] ) : ?>
		<div class="archive-desc"><?php echo wp_kses_post( wpautop( $dixie_moderna_ag_args['description'] ) ); ?></div>
		<?php endif; ?>
		<span class="meta"><?php echo esc_html( $dixie_moderna_found . ( 1 === $dixie_moderna_found ? ' nota' : ' notas' ) ); ?></span>
	</div>
</header>

<?php if ( have_posts() ) : ?>
<section class="section-block wrap">
	<div class="grid-4 grid-archive">
		<?php while ( have_posts() ) : the_post(); ?>
		<article class="card reveal">
			<div class="card-img"><img src="<?php echo esc_url( dixie_moderna_thumb_src( get_the_ID(), 'medium_large' ) ); ?>" alt="<?php the_title_attribute(); ?>"></div>
			<div class="card-body">
				<span class="meta"><?php echo esc_html( dixie_moderna_category_name( get_the_ID() ) ); ?> · hace <?php echo esc_html( human_time_diff( get_the_time( 'U' ) ) ); ?></span>
				<h3><a class="stretched" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
			</div>
		</article>
		<?php endwhile; ?>
	</div>
	<?php the_posts_pagination( [ 'prev_text' => '← Anterior', 'next_text' => 'Siguiente →' ] ); ?>
</section>
<?php else : ?>
<div class="wrap empty-state"><p>Todavía no hay notas aquí.</p></div>
<?php endif; ?>
