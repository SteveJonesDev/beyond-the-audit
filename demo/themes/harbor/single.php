<?php get_header(); ?>
<?php while ( have_posts() ) : the_post(); ?>
	<article <?php post_class(); ?>>
		<h1><?php the_title(); ?></h1>
		<p class="entry-meta">Posted <?php echo esc_html( get_the_date() ); ?> by <?php the_author(); ?></p>
		<div class="entry-content"><?php the_content(); ?></div>
	</article>
<?php endwhile; ?>
<?php get_footer(); ?>
