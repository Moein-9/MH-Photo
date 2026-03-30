<?php
/*
Template Name: Photography Index
*/
?>
<?php get_header(); ?>
<div class="absolute top-0 left-0 xl:left-auto w-full xl:w-auto -z-[10]">
  <img width="1462" height="673" class="min-w-[1462px] h-[673px] relative xl:-left-[130px] lg:left-0 hidden lg:block" src="<?php echo get_template_directory_uri(); ?>/assets/ornaments/home.png" />
  <img width="393" height="700" class="w-full h-auto relative lg:hidden" src="<?php echo get_template_directory_uri(); ?>/assets/ornaments/home-mobile.png" />
  
</div>

<div class="md:flex justify-between items-center">
  <div class="w-full grid lg:grid-cols-2 gap-[30px]">
    
    <?php the_content();?>
  </div>
</div>
<div class="absolute bottom-0 left-0 lg:hidden -z-[10]">
  <img width="393" height="365" class="w-full h-auto relative -z-10" src="<?php echo get_template_directory_uri(); ?>/assets/ornaments/home-mobile-footer.png" />
</div>
<?php
get_footer();