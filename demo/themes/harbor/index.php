<?php get_header(); ?>
<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
	<article <?php post_class(); ?>>
		<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
		<p class="entry-meta">Posted <?php echo esc_html( get_the_date() ); ?></p>
		<?php the_excerpt(); ?>
	</article>
<?php endwhile; the_posts_pagination(); endif; ?>
<?php get_footer(); ?>
