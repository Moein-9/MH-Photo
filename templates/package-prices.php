<?php
/*
Template Name: Package prices
*/
?>
<?php get_header(); ?>
<div class="absolute -top-[140px] md:top-0 -right-[140px] xl:-right-[220px] w-auto -z-[10]">
  <img width="891" height="422" class="min-w-[891px] h-[422px] relative" src="<?php echo get_template_directory_uri(); ?>/assets/ornaments/about.png" />
  
</div>
	<div class="entry-content">

  <h1 class="font-bold text-center !mb-[30px] lg:!mb-[50px]"><?php the_title();?></h1>

  <?php the_content();?>

  <?php
  if (function_exists('have_rows') && have_rows('packages')) {
    while (have_rows('packages')) {
        the_row(); // Iterate through each repeater row
        $packageName = get_sub_field('package_name');
        $coverImage = get_sub_field('cover_image');
        $packageDescription = get_sub_field('package_description');
        // $packagePrices get_sub_field 
        // Add more subfields as needed
?>
        <div>
          <img width="1039" height="693" class="w-full" src="<?php echo $coverImage['url'];?>"/>
          <h1 class="font-bold text-center mt-7 mb-0"><?php echo $packageName;?></h1>
          <hr class="my-8 border-b border-b-black"/>
          <?php if ($packageDescription):?>
          <div>
            <p class="text-base max-w-lg text-center mx-auto"><?php echo $packageDescription;?></p>
            <hr class="my-8 border-b border-b-black"/>
          </div>
          <?php endif;?>

          <?php 
          if (have_rows('package_prices')) {
            while (have_rows('package_prices')) {
              the_row();
              $packagePriceName = get_sub_field('package_name');
              $packageDesc = get_sub_field('package_description');
              $price = get_sub_field('price');

              ?>
              <div class="flex border-b border-b-black mb-8">
                <div class="w-2/3">
                  <h2 class="!text-xl mb-5 font-bold"><?php echo $packagePriceName;?></h2>
                  <div>
                    <?php echo $packageDesc;?>
                  </div>
                </div>
                <div class="w-1/3 pl-5 !text-right lg:!text-left">
                  <h2 class="!text-2xl lg:!text-3xl font-bold"><?php echo $price;?></h2>
                </div>
              </div>

              <?php
            }
          }
          ?>
        </div>

        <?php
    }
}
  ?>
	</div>

<?php
get_footer();
