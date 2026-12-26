<?php
/**
 * Fallback template.
 */
get_header();
?>
<article class="entry">
	<?php
	if ( have_posts() ) :
		while ( have_posts() ) : the_post();
			echo '<h1>' . esc_html( get_the_title() ) . '</h1>';
			the_content();
		endwhile;
	else :
		echo '<h1>Nothing found</h1><p><a href="' . esc_url( home_url( '/' ) ) . '">Return home</a>.</p>';
	endif;
	?>
</article>
<?php get_footer(); ?>
