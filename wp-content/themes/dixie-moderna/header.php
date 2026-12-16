<?php
/**
 * Cabecera — Moderna (Pasarela Nocturna): cintillo de última hora, barra
 * negra con logo, menú con subrayado fucsia animado y menú móvil a
 * pantalla completa.
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#0E0E10">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<?php if ( is_singular( 'post' ) ) : ?>
<div class="read-progress" aria-hidden="true"><span></span></div>
<?php endif; ?>

<div class="site-topbar">
	<?php get_template_part( 'template-parts/ticker', null, [
		'source' => dixie_moderna_mod( 'ticker_source' ),
		'title'  => dixie_moderna_mod( 'ticker_title' ),
	] ); ?>

	<header class="site-header">
		<div class="wrap header-row">
			<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<img src="<?php echo esc_url( get_template_directory_uri() . '/images/logo-color-dark.png' ); ?>" alt="<?php bloginfo( 'name' ); ?>">
			</a>

			<div class="nav-panel" id="site-nav-panel">
				<?php
				if ( has_nav_menu( 'primary' ) ) {
					wp_nav_menu( [
						'theme_location'  => 'primary',
						'container'       => 'nav',
						'container_class' => 'main-nav',
						'depth'           => 1,
					] );
				} else {
					dixie_moderna_nav_fallback();
				}
				?>
				<div class="nav-panel-foot">
					<span class="script">Pasos firmes, palabras libres</span>
					<nav class="social" aria-label="Redes sociales">
						<?php foreach ( dixie_moderna_social_links() as $network => $url ) : if ( '' === $url ) { continue; } ?>
						<a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( ucfirst( $network ) ); ?>"><?php echo dixie_moderna_social_icon( $network ); // phpcs:ignore WordPress.Security.EscapeOutput -- SVG fijo del tema. ?></a>
						<?php endforeach; ?>
					</nav>
				</div>
			</div>

			<button type="button" class="nav-toggle" aria-label="Abrir menú" aria-expanded="false" aria-controls="site-nav-panel">
				<span class="nav-toggle-bars" aria-hidden="true"></span>
			</button>
		</div>
	</header>
</div><!-- .site-topbar -->
<script>
( function () {
	var toggle = document.querySelector( '.nav-toggle' );
	var panel  = document.getElementById( 'site-nav-panel' );
	if ( ! toggle || ! panel ) { return; }
	toggle.addEventListener( 'click', function () {
		var isOpen = panel.classList.toggle( 'is-open' );
		toggle.classList.toggle( 'is-open', isOpen );
		document.body.classList.toggle( 'nav-locked', isOpen );
		toggle.setAttribute( 'aria-expanded', isOpen ? 'true' : 'false' );
		toggle.setAttribute( 'aria-label', isOpen ? 'Cerrar menú' : 'Abrir menú' );
	} );
} )();
</script>

<main class="site-main">
