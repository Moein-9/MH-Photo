<?php
/*
Template Name: Home Page
*/
?>
<?php get_header(); ?>
<div class="absolute top-0 left-0 xl:left-auto w-full xl:w-auto -z-[10]">
  <img width="1462" height="673" class="min-w-[1462px] h-[673px] relative xl:-left-[130px] lg:left-0 hidden lg:block" src="<?php echo get_template_directory_uri(); ?>/assets/ornaments/home.png" />
  <img width="393" height="700" class="w-full h-auto relative lg:hidden" src="<?php echo get_template_directory_uri(); ?>/assets/ornaments/home-mobile.png" />
  
</div>
<div class="grid grid-cols-1 lg:grid-cols-2 gap-[25px] md:gap-[50px]">
    <div class="relative rounded-[20px] overflow-hidden hover:shadow-lg transition-all ease-in-out duration-200 flex items-center justify-center">
      <a href="<?php echo get_field('image_1_link');?>" class="absolute transform translate-y-[58px] left-0 right-0 mx-auto w-32 h-11 px-5 py-3.5 bg-white bg-opacity-20 hover:bg-opacity-100 text-white hover:text-black rounded shadow border border-white justify-center items-center gap-2.5 inline-flex">
        <div class=" text-xs font-bold uppercase tracking-wider">VIEW MORE</div>
      </a>
      <?php
        $image = get_field('image_1'); // Retrieve the ACF image field data
        if ($image) {
            echo '<img class="w-full" width="500" height="500" src="' . esc_url($image['url']) . '" alt="' . esc_attr($image['alt']) . '">';
        }
      ?>
    </div>
    <div class="relative rounded-[20px] overflow-hidden hover:shadow-lg transition-all ease-in-out duration-200 flex items-center justify-center">
      <a href="<?php echo get_field('image_2_link');?>" class="absolute transform translate-y-[58px] left-0 right-0 mx-auto w-32 h-11 px-5 py-3.5 bg-white bg-opacity-20 hover:bg-opacity-100 text-white hover:text-black rounded shadow border border-white justify-center items-center gap-2.5 inline-flex">
        <div class=" text-xs font-bold uppercase tracking-wider">VIEW MORE</div>
      </a>
      <?php
        $image = get_field('image_2'); // Retrieve the ACF image field data
        if ($image) {
            echo '<img class="w-full" width="500" height="500" src="' . esc_url($image['url']) . '" alt="' . esc_attr($image['alt']) . '">';
        }
      ?>
    </div>
</div>
<hr class="my-[25px] md:my-[50px] border-t border-t-black/50"/>
<div class="md:flex justify-between items-center">
  <div class="max-w-[641px] w-full">
    <div class="text-lg md:text-xl font-bold mb-[7px] leading-6">
      <?php the_title();?>
    </div>
    <div class="text-sm md:text-base">
      <?php the_content();?>
    </div>
  </div>
  <a href="<?php echo get_field('detail_link'); ?>" class="w-full mt-[25px] md:mt-0 md:w-44 h-11 px-5 py-3.5 bg-black rounded border border-black hover:bg-white text-white hover:text-black justify-center items-center gap-2.5 inline-flex">
    <span class=" text-xs font-bold uppercase tracking-wider">VIEW DETAILS</span>
  </a>
</div>
<div class="absolute bottom-0 left-0 lg:hidden -z-10">
  <img width="393" height="365" class="w-full h-auto relative" src="<?php echo get_template_directory_uri(); ?>/assets/ornaments/home-mobile-footer.png" />
</div>
<?php
get_footer();