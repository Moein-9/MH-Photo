<?php
/*
Template Name: Filmography Index
*/
?>
<?php get_header(); ?>
<div class="absolute top-0 -right-[200px] xl:-right-[240px] w-auto -z-[10]">
  <img width="506" height="673" class="min-w-[506] h-[673px] relative" src="<?php echo get_template_directory_uri(); ?>/assets/ornaments/film.png" />
  
</div>

<div class="md:flex justify-between items-center">
  <div class="w-full the_content">
    
  <?php
  if (have_posts()):
    while (have_posts()) : the_post();
      echo apply_filters( 'the_content', $post->post_content );
    endwhile;
  else:
    echo '<p>Sorry, no posts matched your criteria.</p>';
  endif;
  ?>
  </div>
</div>
<div class="absolute bottom-0 left-0 lg:hidden">
  <img width="393" height="365" class="w-full h-auto relative -z-10" src="<?php echo get_template_directory_uri(); ?>/assets/ornaments/home-mobile-footer.png" />
</div>
<?php
get_footer();