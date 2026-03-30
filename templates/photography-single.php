<?php
/*
Template Name: Photography Single
*/
?>
<?php get_header(); ?>
<div class="">
    <p class="block text-sm md:text-base">Photography <span class="mx-1 inline-block">/</span> <strong><?php the_title(); ?></strong></p>
</div>
<div id="primary" class="the_content mt-2">
        <?php the_content();?>
</div>
<div class="hidden fixed top-0 left-0 z-[1000000] bg-black/70 w-full h-full backdrop-blur-sm flex items-center justify-center" id="modal-image-detail">
    <button class="absolute top-8 right-8 text-white text-3xl"><i class="ri-close-fill"></i>
    </button>
    <div id="image-result">
            
    </div>
</div>
<script>
  // Get all the .item elements
  const items = document.querySelectorAll('.bwg-item');

  // Iterate through each .item element
  items.forEach(item => {
    // Find the img element inside the current .item
    const img = item.querySelector('img');
    
    // Check if img has alt attribute equal to "image-wide"
    if (img && img.getAttribute('alt') === 'image-wide') {
      // Add the "image-wide" class to the current .item
      item.classList.add('image-wide');
    } else if (img && img.getAttribute('alt') === 'image-tall') {
        item.classList.add('image-tall');
    }
  });
	
var loadButton = document.querySelector('.bwg_load_btn');
var isLoadMore = false;

window.addEventListener('scroll', function() {
  // Check if the user has scrolled to the bottom of the page
  if (!isLoadMore && isScrolledToBottom() && document.querySelector('.bwg_load_btn')) {
    // If yes, show the button and click it
   document.querySelector('.bwg_load_btn').click();
    isLoadMore = true;
  }
});

function isScrolledToBottom() {
  // Calculate the scroll position and window height
  var scrollPosition = window.innerHeight + window.scrollY;
  // Calculate the scrollable content height with a buffer of 100 pixels
  var scrollableHeight = document.documentElement.scrollHeight - 100;
  
  // Check if the scroll position is close to the scrollable content height
  return scrollPosition >= scrollableHeight;
}

setInterval(function() {
  var loadingIcon = document.querySelector('.bwg_load_more_ajax_loading');
  if (loadingIcon) {
    if (loadingIcon.classList.contains("bwg-hidden")) {
      isLoadMore = false;
    }
  }
}, 1000);


</script>
<?php get_footer(); ?>
