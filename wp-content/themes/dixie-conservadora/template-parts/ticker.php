<?php
/**
 * Componente: cintillo "Última hora" — la nota más reciente con la etiqueta
 * $args['source'] publicada en las últimas 48 h, con el extracto en
 * marquesina. Si no hay ninguna, no se imprime nada.
 *
 * $args:
 *   'source' (string) — slug de la etiqueta.
 *   'title'  (string) — texto del badge.
 */
$dixie_conservadora_ticker_args = wp_parse_args( $args ?? [], [
	'source' => 'ultima-hora',
	'title'  => 'Última hora',
] );

$dixie_conservadora_ticker = new WP_Query( [
	'tag'                    => $dixie_conservadora_ticker_args['source'],
	'date_query'             => [ [ 'after' => '2 days ago' ] ],
	'posts_per_page'         => 1,
	'ignore_sticky_posts'    => true,
	'no_found_rows'          => true,
	'update_post_meta_cache' => false,
] );

if ( $dixie_conservadora_ticker->have_posts() ) :
	$dixie_conservadora_ticker->the_post();
	$dixie_conservadora_ticker_body  = wp_trim_words( get_the_excerpt(), 22 );
	$dixie_conservadora_ticker_speed = max( 16, (int) round( mb_strlen( $dixie_conservadora_ticker_body ) * 0.12 ) );
	?>
<div class="ticker">
	<div class="wrap">
		<span class="ticker-badge"><span class="ticker-dot" aria-hidden="true"></span><?php echo esc_html( $dixie_conservadora_ticker_args['title'] ); ?></span>
		<a class="ticker-item" href="<?php the_permalink(); ?>">
			<b class="ticker-title"><?php the_title(); ?></b>
			<span class="ticker-marquee-wrap">
				<span class="ticker-marquee" aria-hidden="true" style="--marquee-duration: <?php echo esc_attr( $dixie_conservadora_ticker_speed ); ?>s;"><?php echo esc_html( $dixie_conservadora_ticker_body ); ?></span>
			</span>
		</a>
	</div>
</div>
	<?php
	wp_reset_postdata();
endif;
