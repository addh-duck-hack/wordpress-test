<?php
/**
 * Componente: espacio publicitario horizontal. El anuncio es una nota con
 * la etiqueta $args['source']: su imagen destacada es el creativo y el
 * primer link de su contenido es el destino. Sin nota, no se imprime.
 *
 * Prefijo "promo-" (no "ad-") a propósito: los bloqueadores de anuncios
 * ocultan por CSS clases con "ad-" aunque sea publicidad propia del sitio.
 *
 * $args:
 *   'source' (string) — slug de la etiqueta.
 *   'label'  (string) — leyenda pequeña de transparencia.
 */
$dixie_conservadora_promo_args = wp_parse_args( $args ?? [], [
	'source' => 'publicidad1',
	'label'  => 'Publicidad',
] );

$dixie_conservadora_promo_id = dixie_conservadora_latest_id_by_tag( $dixie_conservadora_promo_args['source'] );
if ( ! $dixie_conservadora_promo_id ) {
	return;
}
$dixie_conservadora_promo_link = dixie_conservadora_first_link_in_content( $dixie_conservadora_promo_id );
$dixie_conservadora_promo_img  = sprintf(
	'<img class="promo-banner-img" src="%s" alt="Espacio publicitario">',
	esc_url( dixie_conservadora_thumb_src( $dixie_conservadora_promo_id, 'large' ) )
);
?>
<section class="promo-banner wrap">
	<span class="promo-banner-label"><?php echo esc_html( $dixie_conservadora_promo_args['label'] ); ?></span>
	<?php if ( $dixie_conservadora_promo_link ) : ?>
	<a href="<?php echo esc_url( $dixie_conservadora_promo_link ); ?>" target="_blank" rel="noopener sponsored"><?php echo $dixie_conservadora_promo_img; // phpcs:ignore WordPress.Security.EscapeOutput -- URL ya escapada arriba. ?></a>
	<?php else : ?>
	<?php echo $dixie_conservadora_promo_img; // phpcs:ignore WordPress.Security.EscapeOutput -- URL ya escapada arriba. ?>
	<?php endif; ?>
</section>
