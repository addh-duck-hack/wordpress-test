<?php
/**
 * Entrada individual — Conservadora.
 */
get_header();
?>

<?php while ( have_posts() ) : the_post(); ?>
<article class="article">
	<header class="article-head wrap-narrow">
		<a class="pill" href="<?php echo esc_url( dixie_conservadora_category_link( get_the_ID() ) ); ?>"><?php echo esc_html( dixie_conservadora_category_name( get_the_ID() ) ); ?></a>
		<h1><?php the_title(); ?></h1>
		<?php if ( has_excerpt() ) : ?>
		<p class="dek"><?php echo esc_html( get_the_excerpt() ); ?></p>
		<?php endif; ?>
		<div class="article-byline">
			<?php echo get_avatar( get_the_author_meta( 'ID' ), 40, '', '', [ 'class' => 'byline-avatar' ] ); ?>
			<div>
				<a class="byline-name" href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ); ?>"><?php the_author(); ?></a>
				<span class="meta"><?php echo esc_html( ucfirst( dixie_conservadora_fecha_larga( get_the_time( 'U' ) ) ) ); ?> · <?php the_time( 'H:i' ); ?> h</span>
			</div>
		</div>
	</header>

	<?php if ( has_post_thumbnail() ) : ?>
	<figure class="article-figure wrap-wide">
		<?php the_post_thumbnail( 'large' ); ?>
		<?php if ( get_the_post_thumbnail_caption() ) : ?>
		<figcaption><?php the_post_thumbnail_caption(); ?></figcaption>
		<?php endif; ?>
	</figure>
	<?php endif; ?>

	<div class="wrap-narrow">
		<?php get_template_part( 'template-parts/share-bar' ); ?>
		<div class="content">
			<?php the_content(); ?>
		</div>
		<?php get_template_part( 'template-parts/share-bar' ); ?>
		<?php get_template_part( 'template-parts/comments' ); ?>
	</div>
</article>

<?php
get_template_part( 'template-parts/grid-section', null, [
	'title'   => 'También te puede interesar',
	'random'  => true,
	'exclude' => [ get_the_ID() ],
] );
?>
<?php endwhile; ?>

<?php get_footer(); ?>
