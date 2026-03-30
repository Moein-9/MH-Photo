<?php get_header(); ?>
<style>
@import url('https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&display=swap');
.mh-blog-grid{display:grid;grid-template-columns:1fr;gap:24px;max-width:1100px;margin:0 auto;padding:24px 16px 48px}
@media(min-width:640px){.mh-blog-grid{grid-template-columns:repeat(2,1fr);gap:24px;padding:32px 24px 56px}}
@media(min-width:1024px){.mh-blog-grid{grid-template-columns:repeat(3,1fr);gap:28px;padding:40px 32px 64px}}
.mh-card{background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 2px 12px rgba(26,22,20,.08);transition:box-shadow .35s ease,transform .35s ease;display:flex;flex-direction:column}
.mh-card:hover{box-shadow:0 8px 32px rgba(26,22,20,.14);transform:translateY(-4px)}
.mh-card-img{width:100%;height:260px;object-fit:cover;display:block;transition:transform .6s cubic-bezier(.25,.46,.45,.94)}
@media(max-width:639px){.mh-card-img{height:220px}}
.mh-card:hover .mh-card-img{transform:scale(1.04)}
.mh-card-body{padding:16px 20px 20px;display:flex;flex-direction:column;gap:6px;flex:1}
.mh-card-cat{display:inline-block;background:#c9a86c;color:#1a1614;font-family:-apple-system,"Segoe UI",sans-serif;font-size:10px;font-weight:600;letter-spacing:.08em;text-transform:uppercase;padding:3px 10px;border-radius:20px;text-decoration:none;align-self:flex-start;transition:background .2s}
.mh-card-cat:hover{background:#d4b87d}
.mh-card-title{font-family:"Cormorant Garamond",Georgia,serif;font-size:1.25rem;font-weight:600;line-height:1.35;color:#1a1614;text-decoration:none;transition:color .3s;margin:0}
.mh-card-title:hover{color:#c9a86c}
.mh-card-date{font-family:-apple-system,"Segoe UI",sans-serif;font-size:12px;color:#8a827a;letter-spacing:.03em}
.mh-card-excerpt{font-family:-apple-system,"Segoe UI",sans-serif;font-size:14px;line-height:1.65;color:#5a544e;margin:4px 0 0}
.mh-blog-bg{background:#f9f6f2}
.mh-blog-pagination{display:flex;justify-content:center;gap:8px;padding:16px 16px 48px}
.mh-blog-pagination a,.mh-blog-pagination span{display:inline-flex;align-items:center;justify-content:center;min-width:40px;height:40px;padding:0 12px;border-radius:6px;font-size:14px;font-weight:500;color:#1a1614;background:#fff;border:1px solid rgba(201,168,108,.25);text-decoration:none;transition:all .25s}
.mh-blog-pagination .current{background:#1a1614;color:#f9f6f2;border-color:#1a1614}
.mh-blog-pagination a:hover{border-color:#c9a86c;color:#c9a86c}
</style>

<div class="mh-blog-bg">
<div class="mh-blog-grid">

	<?php if ( have_posts() ) : ?>
		<?php
		while ( have_posts() ) :
			the_post();
			?>

			<article class="mh-card" id="post-<?php the_ID(); ?>">
				<?php
				$thumb = get_the_post_thumbnail_url(get_the_ID(), 'large');
				if ($thumb) : ?>
					<a href="<?php the_permalink(); ?>">
						<img class="mh-card-img" src="<?php echo esc_url($thumb); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" loading="lazy">
					</a>
				<?php else : ?>
					<a href="<?php the_permalink(); ?>">
						<div class="mh-card-img" style="background:linear-gradient(135deg,#1a1614,#2a2422)"></div>
					</a>
				<?php endif; ?>

				<div class="mh-card-body">
					<?php
					$categories = get_the_category();
					if ($categories) :
						$cat = $categories[0];
						?>
						<a href="<?php echo esc_url(get_category_link($cat->term_id)); ?>" class="mh-card-cat"><?php echo esc_html($cat->name); ?></a>
					<?php endif; ?>

					<a href="<?php the_permalink(); ?>" class="mh-card-title"><?php the_title(); ?></a>

					<time class="mh-card-date" datetime="<?php echo get_the_date('c'); ?>"><?php echo get_the_date(); ?></time>
				</div>
			</article>

		<?php endwhile; ?>

	<?php endif; ?>

</div>

<?php if (function_exists('the_posts_pagination')) : ?>
<div class="mh-blog-pagination">
	<?php
	the_posts_pagination(array(
		'mid_size'  => 2,
		'prev_text' => '&laquo;',
		'next_text' => '&raquo;',
	));
	?>
</div>
<?php endif; ?>

</div>

<?php
get_footer();
