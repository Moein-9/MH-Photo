<?php
/*
Template Name: Contact page
*/
?>
<?php get_header(); ?>
<div class="absolute top-0 right-0 lg:-right-[200px] xl:-right-[240px] w-auto -z-[10]">
  <img width="909" height="673" class="min-w-[909] h-[673px] relative hidden lg:block" src="<?php echo get_template_directory_uri(); ?>/assets/ornaments/packages.png" />
  <img width="393" height="494" class="min-w-[393px] h-[494px] relative lg:hidden" src="<?php echo get_template_directory_uri(); ?>/assets/ornaments/packages-mobile.png" />

</div>
<div class="the_content contact-form">
  <div class="lg:px-[50px] p-[20px] lg:py-[53px] bg-white drop-shadow-md rounded-[20px]">
  <?php the_content();?> 
  </div>
</div>
<?php
get_footer();