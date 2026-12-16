<?php
/**
 * Pie — Conservadora.
 */
?>
</main><!-- .site-main -->

<footer class="site-footer">
	<div class="wrap foot-grid">
		<div class="foot-brand">
			<a class="foot-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( get_template_directory_uri() . '/images/logo-color.png' ); ?>" alt="<?php bloginfo( 'name' ); ?>"></a>
			<p>La noticia no tiene género. El periodismo tiene carácter.</p>
		</div>
		<nav class="foot-col" aria-label="Secciones">
			<h4>Secciones</h4>
			<?php foreach ( dixie_conservadora_sections() as $slug => $section ) : $cat = get_category_by_slug( $slug ); if ( ! $cat ) { continue; } ?>
			<a href="<?php echo esc_url( get_category_link( $cat ) ); ?>"><?php echo esc_html( $cat->name ); ?></a>
			<?php endforeach; ?>
		</nav>
		<nav class="foot-col" aria-label="Información">
			<h4>Nosotras</h4>
			<?php foreach ( get_pages( [ 'sort_column' => 'menu_order,post_title' ] ) as $dixie_conservadora_page ) : ?>
			<a href="<?php echo esc_url( get_permalink( $dixie_conservadora_page ) ); ?>"><?php echo esc_html( $dixie_conservadora_page->post_title ); ?></a>
			<?php endforeach; ?>
			<a href="<?php bloginfo( 'rss2_url' ); ?>">RSS</a>
		</nav>
		<?php $dixie_conservadora_social = array_filter( dixie_conservadora_social_links(), function ( $url ) { return '' !== $url; } ); ?>
		<?php if ( $dixie_conservadora_social ) : ?>
		<div class="foot-col">
			<h4>Síguenos</h4>
			<div class="foot-social">
				<?php foreach ( $dixie_conservadora_social as $network => $url ) : ?>
				<a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( ucfirst( $network ) ); ?>"><?php echo dixie_conservadora_social_icon( $network ); // phpcs:ignore WordPress.Security.EscapeOutput -- SVG fijo del tema. ?></a>
				<?php endforeach; ?>
			</div>
		</div>
		<?php endif; ?>
	</div>
	<div class="foot-bottom">
		<div class="wrap">
			<span>© <?php echo esc_html( date_i18n( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?> · Fuerza · Verdad · Decisión</span>
			<span>Designed by <a href="https://duck-hack.cloud" target="_blank" rel="noopener">Duck-Hack</a></span>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
