<?php
/**
 * Entrada individual — Clásica: columna de lectura centrada, capitular en
 * fucsia y créditos estilo periódico.
 */
get_header();
?>

<?php while ( have_posts() ) : the_post(); ?>
<article class="article wrap-narrow">
	<header class="article-head">
		<a class="kicker" href="<?php echo esc_url( dixie_clasica_category_link( get_the_ID() ) ); ?>"><?php echo esc_html( dixie_clasica_category_name( get_the_ID() ) ); ?></a>
		<h1><?php the_title(); ?></h1>
		<?php if ( has_excerpt() ) : ?>
		<p class="dek"><?php echo esc_html( get_the_excerpt() ); ?></p>
		<?php endif; ?>
		<div class="article-byline">
			<span>Por <a href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ); ?>"><?php the_author(); ?></a></span>
			<span><?php echo esc_html( ucfirst( dixie_clasica_fecha_larga( get_the_time( 'U' ) ) ) ); ?></span>
		</div>
	</header>

	<?php if ( has_post_thumbnail() ) : ?>
	<figure class="article-figure">
		<?php the_post_thumbnail( 'large' ); ?>
		<?php if ( get_the_post_thumbnail_caption() ) : ?>
		<figcaption><?php the_post_thumbnail_caption(); ?></figcaption>
		<?php endif; ?>
	</figure>
	<?php endif; ?>

	<div class="content dropcap">
		<?php the_content(); ?>
	</div>

	<footer class="article-end">
		<span aria-hidden="true">■</span>
	</footer>
</article>
<?php endwhile; ?>

<?php get_footer(); ?>
