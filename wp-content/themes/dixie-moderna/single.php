<?php
/**
 * Entrada individual — Moderna: portada a sangre con degradado, barra de
 * progreso de lectura (header.php), compartir, comentarios y
 * "Recomendado para ti".
 */
get_header();
?>

<?php while ( have_posts() ) : the_post(); ?>
<article class="article">
	<header class="article-hero<?php echo has_post_thumbnail() ? ' has-image' : ''; ?>">
		<?php if ( has_post_thumbnail() ) : ?>
		<?php the_post_thumbnail( 'full', [ 'class' => 'article-hero-img' ] ); ?>
		<div class="article-hero-scrim"></div>
		<?php endif; ?>
		<div class="article-hero-body wrap-narrow">
			<a class="pill" href="<?php echo esc_url( dixie_moderna_category_link( get_the_ID() ) ); ?>"><?php echo esc_html( dixie_moderna_category_name( get_the_ID() ) ); ?></a>
			<h1><?php the_title(); ?></h1>
			<?php if ( has_excerpt() ) : ?>
			<p class="dek"><?php echo esc_html( get_the_excerpt() ); ?></p>
			<?php endif; ?>
			<div class="article-byline">
				<?php echo get_avatar( get_the_author_meta( 'ID' ), 44, '', '', [ 'class' => 'byline-avatar' ] ); ?>
				<div>
					<a class="byline-name" href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ); ?>"><?php the_author(); ?></a>
					<span class="meta"><?php echo esc_html( ucfirst( dixie_moderna_fecha_larga( get_the_time( 'U' ) ) ) ); ?> · <?php echo esc_html( dixie_moderna_reading_minutes( get_the_ID() ) ); ?> min de lectura</span>
				</div>
			</div>
		</div>
	</header>

	<div class="article-paper">
		<div class="wrap-narrow">
			<?php if ( get_the_post_thumbnail_caption() ) : ?>
			<p class="article-caption"><?php the_post_thumbnail_caption(); ?></p>
			<?php endif; ?>
			<?php get_template_part( 'template-parts/share-bar' ); ?>
			<div class="content">
				<?php the_content(); ?>
			</div>
			<?php get_template_part( 'template-parts/share-bar', null, [ 'variant' => 'top' ] ); ?>
		</div>
	</div>

	<div class="wrap-narrow">
		<?php get_template_part( 'template-parts/comments' ); ?>
	</div>
</article>

<?php
get_template_part( 'template-parts/grid-section', null, [
	'title'   => 'Recomendado para ti',
	'random'  => true,
	'exclude' => [ get_the_ID() ],
	'narrow'  => true,
	'count'   => 3,
] );
?>
<?php endwhile; ?>

<script>
( function () {
	var bar = document.querySelector( '.read-progress span' );
	var article = document.querySelector( '.article-paper' );
	if ( ! bar || ! article ) { return; }
	var ticking = false;
	function update() {
		var rect = article.getBoundingClientRect();
		var total = rect.height - window.innerHeight;
		var pct = total > 0 ? Math.min( 1, Math.max( 0, -rect.top / total ) ) : ( rect.top < 0 ? 1 : 0 );
		bar.style.transform = 'scaleX(' + pct + ')';
		ticking = false;
	}
	window.addEventListener( 'scroll', function () {
		if ( ! ticking ) { window.requestAnimationFrame( update ); ticking = true; }
	}, { passive: true } );
	update();
} )();
</script>

<?php get_footer(); ?>
