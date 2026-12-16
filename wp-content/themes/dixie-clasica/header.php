<?php
/**
 * Cabecera — Clásica (Edición Impresa): mancheta centrada estilo periódico.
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

<header class="masthead">
	<div class="wrap">
		<div class="masthead-top">
			<span class="masthead-date"><?php echo esc_html( ucfirst( dixie_clasica_fecha_larga() ) ); ?></span>
			<span class="masthead-motto">Fuerza · Verdad · Decisión</span>
			<span class="masthead-edition">Edición digital</span>
		</div>

		<a class="masthead-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<img src="<?php echo esc_url( get_template_directory_uri() . '/images/logo-bn.png' ); ?>" alt="<?php bloginfo( 'name' ); ?>">
		</a>

		<button type="button" class="nav-toggle" aria-label="Abrir secciones" aria-expanded="false" aria-controls="site-nav-panel">
			<span class="nav-toggle-bars" aria-hidden="true"></span> Secciones
		</button>
	</div>

	<div class="nav-panel" id="site-nav-panel">
		<div class="wrap">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu( [
					'theme_location'  => 'primary',
					'container'       => 'nav',
					'container_class' => 'main-nav',
					'depth'           => 1,
				] );
			} else {
				dixie_clasica_nav_fallback();
			}
			?>
		</div>
	</div>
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
