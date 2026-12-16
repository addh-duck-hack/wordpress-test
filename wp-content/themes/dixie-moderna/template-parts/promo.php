<?php
/**
 * Componente: espacio publicitario (horizontal o lateral). El anuncio es
 * una nota con la etiqueta $args['source']: su imagen destacada es el
 * creativo y el primer link de su contenido, el destino. Sin nota, no se
 * imprime.
 *
 * Prefijo "promo-" (no "ad-") a propósito: los bloqueadores de anuncios
 * ocultan por CSS clases con "ad-" aunque sea publicidad propia del sitio.
 *
 * $args:
 *   'source'  (string) — slug de la etiqueta.
 *   'label'   (string) — leyenda de transparencia.
 *   'variant' (string) — 'banner' (horizontal, a lo ancho) o 'side' (columna).
 */
$dixie_moderna_promo_args = wp_parse_args( $args ?? [], [
	'source'  => 'publicidad1',
	'label'   => 'Publicidad',
	'variant' => 'banner',
] );

$dixie_moderna_promo_id = dixie_moderna_latest_id_by_tag( $dixie_moderna_promo_args['source'] );
if ( ! $dixie_moderna_promo_id ) {
	return;
}
$dixie_moderna_promo_link  = dixie_moderna_first_link_in_content( $dixie_moderna_promo_id );
$dixie_moderna_promo_class = 'side' === $dixie_moderna_promo_args['variant'] ? 'promo promo--side' : 'promo promo--banner wrap';
$dixie_moderna_promo_img   = sprintf(
	'<img class="promo-img" src="%s" alt="Espacio publicitario">',
	esc_url( dixie_moderna_thumb_src( $dixie_moderna_promo_id, 'large' ) )
);
?>
<div class="<?php echo esc_attr( $dixie_moderna_promo_class ); ?>">
	<span class="promo-label"><?php echo esc_html( $dixie_moderna_promo_args['label'] ); ?></span>
	<?php if ( $dixie_moderna_promo_link ) : ?>
	<a href="<?php echo esc_url( $dixie_moderna_promo_link ); ?>" target="_blank" rel="noopener sponsored"><?php echo $dixie_moderna_promo_img; // phpcs:ignore WordPress.Security.EscapeOutput -- URL ya escapada arriba. ?></a>
	<?php else : ?>
	<?php echo $dixie_moderna_promo_img; // phpcs:ignore WordPress.Security.EscapeOutput -- URL ya escapada arriba. ?>
	<?php endif; ?>
</div>
