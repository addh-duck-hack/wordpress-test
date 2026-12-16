<?php
/**
 * Pie — Clásica.
 */
?>
</main><!-- .site-main -->

<footer class="site-footer">
	<div class="wrap">
		<div class="rule-double"></div>
		<div class="foot-grid">
			<div class="foot-brand">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( get_template_directory_uri() . '/images/logo-bn.png' ); ?>" alt="<?php bloginfo( 'name' ); ?>"></a>
				<p class="foot-motto">Pasos firmes, palabras libres.</p>
			</div>
			<nav class="foot-sections" aria-label="Secciones">
				<h4>Secciones</h4>
				<?php foreach ( dixie_clasica_sections() as $slug => $section ) : $cat = get_category_by_slug( $slug ); if ( ! $cat ) { continue; } ?>
				<a href="<?php echo esc_url( get_category_link( $cat ) ); ?>"><?php echo esc_html( $cat->name ); ?></a>
				<?php endforeach; ?>
			</nav>
			<nav class="foot-pages" aria-label="Información">
				<h4>El periódico</h4>
				<?php foreach ( get_pages( [ 'sort_column' => 'menu_order,post_title' ] ) as $dixie_clasica_page ) : ?>
				<a href="<?php echo esc_url( get_permalink( $dixie_clasica_page ) ); ?>"><?php echo esc_html( $dixie_clasica_page->post_title ); ?></a>
				<?php endforeach; ?>
				<a href="<?php bloginfo( 'rss2_url' ); ?>">RSS</a>
			</nav>
		</div>
		<div class="foot-bottom">
			<span>© <?php echo esc_html( date_i18n( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. Todos los derechos reservados.</span>
			<span>Designed by <a href="https://duck-hack.cloud" target="_blank" rel="noopener">Duck-Hack</a></span>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
