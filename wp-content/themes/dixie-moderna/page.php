<?php
/**
 * Página estática — Moderna.
 */
get_header();
?>

<?php while ( have_posts() ) : the_post(); ?>
<article class="article">
	<header class="article-hero">
		<div class="article-hero-body wrap-narrow">
			<h1><?php the_title(); ?></h1>
		</div>
	</header>
	<div class="article-paper">
		<div class="wrap-narrow content">
			<?php the_content(); ?>
		</div>
	</div>
</article>
<?php endwhile; ?>

<?php get_footer(); ?>
