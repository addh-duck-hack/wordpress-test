<?php
/**
 * Página estática — Conservadora.
 */
get_header();
?>

<?php while ( have_posts() ) : the_post(); ?>
<article class="article">
	<header class="article-head wrap-narrow">
		<h1><?php the_title(); ?></h1>
	</header>
	<div class="wrap-narrow content">
		<?php the_content(); ?>
	</div>
</article>
<?php endwhile; ?>

<?php get_footer(); ?>
