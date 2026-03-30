<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo("charset"); ?>">
  <meta name="viewport" content="width=device-width">
  <link rel="profile" href="http://gmpg.org/xfn/11">
  <link rel="pingback" href="<?php bloginfo("pingback_url"); ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="preconnect" href="https://cdn.jsdelivr.net">
  <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
  <link href="https://cdn.jsdelivr.net/npm/remixicon@2.2.0/fonts/remixicon.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@100;200;300;400;500;600;700;800&display=swap" rel="stylesheet">
  <?php wp_head(); ?>
  <style>
    .page-template-filmography-index, .tax-category_photography, .page-template-photography-single {
      background: linear-gradient(180deg, #F7F4F2 45.16%, #FED 110.92%) !important;
    }
  </style>
</head>

<body <?php body_class("text-gray-900 antialiased bg-[#F7F4F2]"); ?>>

<?php do_action("tailpress_site_before"); ?>

<div id="page" class="font-sans text-black overflow-x-hidden">

  <?php do_action("tailpress_header"); ?>
  <div class="max-w-[1390px] xl:px-[25px] 2xl:px-0 w-full mx-auto min-h-screen xl:grid xl:grid-cols-[262px_minmax(900px,_1fr)] xl:gap-[89px]">
  <!-- MOBILE NAV -->
  <header class="header fixed top-0 left-0 xl:hidden p-[25px] w-full z-[10000] flex items-center justify-between [&.scrolled]:bg-white [&.scrolled]:py-3 [&.scrolled]:shadow-sm transition-all ease-in-out duration-150">
    <?php if (has_custom_logo()) { ?>
          <div class="w-16 h-[50px]">
            <?php the_custom_logo(); ?>
          </div>
        <?php } else { ?>
                                  <a href="<?php echo get_bloginfo(
                                      "url"
                                  ); ?>" class="font-extrabold text-lg uppercase">
                                    <?php echo get_bloginfo("name"); ?>
                                  </a>

                                  <p class="text-sm font-light text-gray-600">
                                    <?php echo get_bloginfo("description"); ?>
                                  </p>

            <?php } ?>
    <button id="nav-toggle" class="cursor-pointer">
      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
        <path d="M3 4H21V6H3V4ZM3 11H15V13H3V11ZM3 18H21V20H3V18Z" fill="black"/>
      </svg>
    </button>
  </header>
  <!-- END OF MOBILE NAV -->
  <!-- DESKTOP NAV -->
  <sidebar class="[&.toggled]:!flex hidden z-[10001] px-[25px] xl:px-0 bg-white xl:bg-transparent w-full top-0 left-0 xl:left-auto xl:flex fixed max-h-screen overflow-y-auto xl:w-[262px] flex-col justify-between h-full pt-[38px] pb-[25px] xl:pt-15 xl:pb-15 transition-all ease-in-out duration-200 transform -translate-x-10 opacity-0 xl:opacity-100 xl:translate-x-0 [&.toggled]:opacity-100 [&.toggled]:translate-x-0">
    <button id="nav-toggle-close" class="xl:hidden fixed top-[25px] right-[25px] text-2xl cursor-pointer">
      <i class="ri-close-line"></i>
    </button>
    <div>
      <div class="mb-[50px]">
        <?php if (has_custom_logo()) { ?>
          <div class="w-[111px] h-[86px]">
            <?php the_custom_logo(); ?>
          </div>
        <?php } else { ?>
                                  <a href="<?php echo get_bloginfo(
                                      "url"
                                  ); ?>" class="font-extrabold text-lg uppercase">
                                    <?php echo get_bloginfo("name"); ?>
                                  </a>

                                  <p class="text-sm font-light text-gray-600">
                                    <?php echo get_bloginfo("description"); ?>
                                  </p>

            <?php } ?>
      </div>
      <div>
          <?php wp_nav_menu([
              "container_id" => "primary",
              'menu' => 'Internal',
              "theme_location" => "primary",
              "li_class" => "text-2xl xl:text-lg font-light mb-[30px] xl:mb-[15px] leading-tight hover:font-bold [&.current-menu-item]:font-bold",
          ]); ?>
      </div>
    </div>
    <div class="site-footer mt-[100px] xl:mt-0" role="contentinfo">
      <?php do_action("tailpress_footer"); ?>
      <?php wp_nav_menu([
              "container_id" => "social-media",
              "menu_class" => "flex mb-5",
              "li_class" => "text-xl mr-3 leading-none",
              "theme_location" => "social-media",
              "walker" => new Social_Media_Nav_Menu(),
              "fallback_cb" => false,
          ]); ?>
      <p class="text-[13px] font-light"><?php echo get_bloginfo("name"); ?> &copy; <?php echo date_i18n("Y"); ?></p>
    </div>
  </sidebar>
  <!-- END OF DESKTOP NAV -->
  <div></div>
  
  <?php
  $homeclass = 'xl:pt-15';
  if (is_page_template('templates/home.php')) { 
    $homeclass = 'xl:pt-[120px]';
   } ?>
  <div id="content" class="site-content  pt-[100px] <?php echo $homeclass;?> pb-[45px] md:pb-15 px-[25px] xl:px-0 relative">

    <?php if (is_front_page()) { ?>
    <?php } ?>

    <?php do_action("tailpress_content_start"); ?>

    <main>
		
