
</main>

<?php do_action( 'tailpress_content_end' ); ?>

  <div class="site-footer flex justify-between items-center lg:hidden mt-[102px]" role="contentinfo">
      <?php do_action("tailpress_footer"); ?>
      <?php wp_nav_menu([
              "container_id" => "social-media",
              "menu_class" => "flex",
              "li_class" => "text-xl mr-3 leading-none",
              "theme_location" => "social-media",
              "walker" => new Social_Media_Nav_Menu(),
              "fallback_cb" => false,
          ]); ?>
      <p class="text-[13px] font-light"><?php echo get_bloginfo("name"); ?> &copy; <?php echo date_i18n("Y"); ?></p>
  </div>
</div>

<?php do_action( 'tailpress_content_after' ); ?>


</div>

<?php wp_footer(); ?>
<div>
</body>
</html>
