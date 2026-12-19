<?php
/**
 * Fallback template.
 *
 * @package Nexora_Technologies
 */

get_header();
?>
<div class="nx-site-wrap">
	<?php if ( have_posts() ) : ?>
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article <?php post_class( 'nx-entry' ); ?>>
				<h1 class="nx-entry__title">
					<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
				</h1>
				<div class="nx-entry__content">
					<?php the_content(); ?>
				</div>
			</article>
		<?php endwhile; ?>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p><?php esc_html_e( 'Nothing found.', 'nexora-technologies' ); ?></p>
	<?php endif; ?>
</div>
<?php
get_footer();
