<?php
/**
 * Pie — Moderna.
 */
?>
</main><!-- .site-main -->

<footer class="site-footer">
	<div class="wrap foot-grid">
		<div class="foot-brand">
			<a class="foot-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( get_template_directory_uri() . '/images/logo-color-dark.png' ); ?>" alt="<?php bloginfo( 'name' ); ?>"></a>
		</div>
		<div class="foot-claim">
			<p class="foot-quote"><?php echo esc_html( dixie_moderna_mod( 'manifesto_line1' ) ); ?> <em><?php echo esc_html( dixie_moderna_mod( 'manifesto_line2' ) ); ?></em></p>
			<div class="foot-cols">
				<nav class="foot-col" aria-label="Secciones">
					<h4>Secciones</h4>
					<?php foreach ( dixie_moderna_home_sections() as $section ) : $cat = get_category_by_slug( $section['source'] ); if ( ! $cat ) { continue; } ?>
					<a href="<?php echo esc_url( get_category_link( $cat ) ); ?>"><?php echo esc_html( $section['title'] ); ?></a>
					<?php endforeach; ?>
				</nav>
				<nav class="foot-col" aria-label="Información">
					<h4>Nosotras</h4>
					<?php foreach ( get_pages( [ 'sort_column' => 'menu_order,post_title' ] ) as $dixie_moderna_page ) : ?>
					<a href="<?php echo esc_url( get_permalink( $dixie_moderna_page ) ); ?>"><?php echo esc_html( $dixie_moderna_page->post_title ); ?></a>
					<?php endforeach; ?>
					<a href="<?php bloginfo( 'rss2_url' ); ?>">RSS</a>
				</nav>
				<div class="foot-col">
					<h4>Síguenos</h4>
					<div class="social">
						<?php foreach ( dixie_moderna_social_links() as $network => $url ) : if ( '' === $url ) { continue; } ?>
						<a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( ucfirst( $network ) ); ?>"><?php echo dixie_moderna_social_icon( $network ); // phpcs:ignore WordPress.Security.EscapeOutput -- SVG fijo del tema. ?></a>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="wrap foot-bottom">
		<span>© <?php echo esc_html( date_i18n( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?> · <span class="gold">Fuerza · Verdad · Decisión</span></span>
		<span>Designed by <a href="https://duck-hack.cloud" target="_blank" rel="noopener">Duck-Hack</a></span>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
