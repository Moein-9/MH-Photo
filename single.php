<?php get_header(); ?>
<div class="absolute -top-[140px] md:top-0 -right-[140px] xl:-right-[220px] w-auto -z-[10]">
  <img width="891" height="422" class="min-w-[891px] h-[422px] relative" src="<?php echo get_template_directory_uri(); ?>/assets/ornaments/about.png" />
  
</div>
	<div class="">

	<?php if ( have_posts() ) : ?>

		<?php
		while ( have_posts() ) :
			the_post();
			?>

			<?php get_template_part( 'template-parts/content', 'single' ); ?>

			<?php
			// If comments are open or we have at least one comment, load up the comment template.
			if ( comments_open() || get_comments_number() ) :
				comments_template();
			endif;
			?>

		<?php endwhile; ?>

	<?php endif; ?>

	</div>

<?php
get_footer();
