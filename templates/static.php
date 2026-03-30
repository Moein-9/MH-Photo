<?php
/*
Template Name: Static page
*/
?>
<?php get_header(); ?>
<div class="absolute -top-[140px] md:top-0 -right-[140px] xl:-right-[220px] w-auto -z-[10]">
  <img width="891" height="422" class="min-w-[891px] h-[422px] relative" src="<?php echo get_template_directory_uri(); ?>/assets/ornaments/about.png" />
  
</div>
	<div class="entry-content">

  <h1 class="font-bold text-center !mb-[30px] lg:!mb-[50px]"><?php the_title();?></h1>

  <?php the_content();?>
	</div>

<?php
get_footer();
