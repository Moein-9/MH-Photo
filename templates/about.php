<?php
/*
Template Name: About page
*/
?>
<?php get_header(); ?>
<div class="absolute -top-[140px] md:top-0 -right-[140px] xl:-right-[220px] w-auto -z-[10]">
  <img width="891" height="422" class="min-w-[891px] h-[422px] relative" src="<?php echo get_template_directory_uri(); ?>/assets/ornaments/about.png" />
  
</div>
<div class="the_content">
  <h1 class="max-w-[623px] !mb-[30px] lg:!mb-[50px]"><?php the_title();?></h1>
  <div class="flex lg:flex-row flex-col">
    <div class="lg:min-w-[369px] relative lg:-left-[50px]">
      <a href="<?php echo get_field('cta_link');?>" class="absolute z-10 top-[90px] -left-1/2 right-0 mx-auto lg:right-auto lg:left-9 transition-bg ease-in-out duration-200 hover:shadow-lg w-36 h-11 px-5 py-3.5 bg-black rounded border border-black flex-col justify-center items-center gap-2.5 inline-flex text-white text-xs font-bold uppercase tracking-wider">
          Let’s Talk
      </a>
      <?php 
      $image = get_field('image');
      // echo #
      if ($image['url']):
      ?>
        <img class="w-[80%] mx-auto lg:w-full relative -left-8 lg:left-0" width="369" height="461" alt="<?php echo $image['alt'];?>" src="<?php echo $image['url'];?>" />
      <?php
      endif;
      ?>
    </div>
    <div class="lg:pl-5 lg:pt-7 [&>p]:text-base [&>p]:font-normal [&>p]:leading-normal [&>p]:mb-5">
      <?php the_content();?>  
    </div>
</div>
<?php
get_footer();