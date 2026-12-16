<?php
/**
 * Componente: banda de manifiesto — la frase de marca en tarjeta beige con
 * filetes dorados, como en la referencia visual del cliente.
 *
 * $args:
 *   'line1' (string) — primera línea.
 *   'line2' (string) — segunda línea (resaltada en fucsia).
 */
$dixie_moderna_mf_args = wp_parse_args( $args ?? [], [
	'line1' => 'La noticia no tiene género.',
	'line2' => 'El periodismo tiene carácter.',
] );
?>
<section class="manifesto wrap reveal">
	<div class="manifesto-card">
		<span class="manifesto-rule" aria-hidden="true"></span>
		<p class="manifesto-text">
			<?php echo esc_html( $dixie_moderna_mf_args['line1'] ); ?><br>
			<em><?php echo esc_html( $dixie_moderna_mf_args['line2'] ); ?></em>
		</p>
		<span class="manifesto-sign">La Noticia en Tacones</span>
		<span class="manifesto-rule" aria-hidden="true"></span>
	</div>
</section>
