<?php
/**
 * Cabecera — Conservadora (Portada Rosa): barra superior negra con fecha y
 * redes, logo a color sobre blanco, menú fijo y cintillo de última hora.
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div class="topbar">
	<div class="wrap">
		<span class="topbar-date"><?php echo esc_html( ucfirst( dixie_conservadora_fecha_larga() ) ); ?></span>
		<span class="topbar-motto">Fuerza · Verdad · Decisión</span>
		<nav class="topbar-social" aria-label="Redes sociales">
			<?php foreach ( dixie_conservadora_social_links() as $network => $url ) : if ( '' === $url ) { continue; } ?>
			<a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( ucfirst( $network ) ); ?>"><?php echo dixie_conservadora_social_icon( $network ); // phpcs:ignore WordPress.Security.EscapeOutput -- SVG fijo del tema. ?></a>
			<?php endforeach; ?>
		</nav>
	</div>
</div>

<header class="site-header">
	<div class="wrap header-row">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<img src="<?php echo esc_url( get_template_directory_uri() . '/images/logo-color.png' ); ?>" alt="<?php bloginfo( 'name' ); ?>">
		</a>
		<div class="brand-claim">
			<span class="brand-claim-script">Pasos firmes, palabras libres</span>
			<span class="brand-claim-sub">Periodismo con carácter desde la Ciudad de México</span>
		</div>
		<button type="button" class="nav-toggle" aria-label="Abrir menú" aria-expanded="false" aria-controls="site-nav-panel">
			<span class="nav-toggle-bars" aria-hidden="true"></span>
		</button>
	</div>
	<div class="nav-bar">
		<div class="wrap nav-panel" id="site-nav-panel">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu( [
					'theme_location'  => 'primary',
					'container'       => 'nav',
					'container_class' => 'main-nav',
					'depth'           => 1,
				] );
			} else {
				dixie_conservadora_nav_fallback();
			}
			?>
		</div>
	</div>
	<?php get_template_part( 'template-parts/ticker', null, [ 'source' => 'ultima-hora', 'title' => 'Última hora' ] ); ?>
</header>
<script>
( function () {
	var toggle = document.querySelector( '.nav-toggle' );
	var panel  = document.getElementById( 'site-nav-panel' );
	if ( ! toggle || ! panel ) { return; }
	toggle.addEventListener( 'click', function () {
		var isOpen = panel.classList.toggle( 'is-open' );
		toggle.setAttribute( 'aria-expanded', isOpen ? 'true' : 'false' );
	} );
} )();
</script>

<main class="site-main">
