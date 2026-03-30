<article class="relative rounded-[20px] overflow-hidden " id="post-<?php the_ID(); ?>" <?php post_class( 'mb-12' ); ?>>
	<?php $post_thumbnail_url = get_the_post_thumbnail_url(get_the_ID(), 'full');
	if (!$post_thumbnail_url) {
		$post_thumbnail_url = 'https://fakeimg.pl/300x200?text=+';
	}
	echo '<img width="300" height="200" class="w-full h-[200px] object-cover " src="' . esc_url($post_thumbnail_url) . '" alt="Featured Image">';
	?>
	
	<a rel="bookmark" href="<?php echo get_permalink();?>" class="hover:bg-black/20 hover:text-white text-transparent transition-all ease-in-out duration-200 entry-header  px-4 mb-4 absolute flex items-center justify-center text-center top-0 left-0 w-full h-full">
		<span>
		<?php the_title( sprintf( '<span class="entry-title text-lg font-semibold leading-tight mb-1 block">', esc_url( get_permalink() ) ), '</span>' ); ?>
		<time datetime="<?php echo get_the_date( 'c' ); ?>" itemprop="datePublished" class="text-xs "><?php echo get_the_date(); ?></time>
		</span>
</a>

</article>
