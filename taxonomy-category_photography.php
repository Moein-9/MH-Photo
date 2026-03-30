<?php get_header(); ?>
<div class="">
    <p class="block text-sm md:text-base">Photography <span class="mx-1 inline-block">/</span> <strong><?php single_cat_title(); ?></strong></p>
    <?php
    $category_description = category_description();
    if (!empty($category_description)) {
        echo '<div class="text-2xl lg:text-[40px] font-bold uppercase leading-tight mt-4">' . wpautop($category_description) . '</div>';
    }
    ?>
</div>
<div id="primary" class="mt-[50px] columns-1 md:columns-2 lg:columns-3 gap-[30px]">
        <?php if (have_posts()): ?>
                    
                        <?php while (have_posts()):
                            the_post();
                            $image = get_field('image');
                            if ($image) {
                                ?>
                                <div class="relative mb-[30px] hover:opacity-80 transition ease-in-out duration-200">
                                    <button class="absolute appearance-none top-0 left-0 h-full w-full"></button>
                                    <?php echo '<img class="w-full" alt="' . $image['filename'] . '" width="' . $image['width'] . '" height="' . $image['height'] . '" src="' . $image['url'] . '"/>'; ?>
                                </div>
                                <?php
                            }
                            endwhile; ?>
        <?php else: ?>
                    <p>No posts found.</p>
        <?php endif; ?>
</div>
<div class="hidden fixed top-0 left-0 z-[1000000] bg-black/70 w-full h-full backdrop-blur-sm flex items-center justify-center" id="modal-image-detail">
    <button class="absolute top-8 right-8 text-white text-3xl"><i class="ri-close-fill"></i>
    </button>
    <div id="image-result">
            
    </div>
</div>
<?php get_footer(); ?>
