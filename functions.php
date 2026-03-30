<?php

/**
 * Theme setup.
 */
function tailpress_setup() {
	add_theme_support( 'title-tag' );

	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'tailpress' ),
			'social-media' => __( 'Social Media', 'tailpress' )
		)
	);

	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
		)
	);

    add_theme_support( 'custom-logo' );
	add_theme_support( 'post-thumbnails' );

	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );

	add_theme_support( 'editor-styles' );
	add_editor_style( 'css/editor-style.css' );
}

add_action( 'after_setup_theme', 'tailpress_setup' );

/**
 * Enqueue theme assets.
 */
function tailpress_enqueue_scripts() {
	$theme = wp_get_theme();

	wp_enqueue_style( 'tailpress', tailpress_asset( 'css/app.css' ), array(), $theme->get( 'Version' ) );
	wp_enqueue_script( 'tailpress', tailpress_asset( 'js/app.js' ), array(), $theme->get( 'Version' ) );
}

add_action( 'wp_enqueue_scripts', 'tailpress_enqueue_scripts' );

/**
 * Get asset path.
 *
 * @param string  $path Path to asset.
 *
 * @return string
 */
function tailpress_asset( $path ) {
	if ( wp_get_environment_type() === 'production' ) {
		return get_stylesheet_directory_uri() . '/' . $path;
	}

	return add_query_arg( 'time', time(),  get_stylesheet_directory_uri() . '/' . $path );
}

/**
 * Adds option 'li_class' to 'wp_nav_menu'.
 *
 * @param string  $classes String of classes.
 * @param mixed   $item The current item.
 * @param WP_Term $args Holds the nav menu arguments.
 *
 * @return array
 */
function tailpress_nav_menu_add_li_class( $classes, $item, $args, $depth ) {
	if ( isset( $args->li_class ) ) {
		$classes[] = $args->li_class;
	}

	if ( isset( $args->{"li_class_$depth"} ) ) {
		$classes[] = $args->{"li_class_$depth"};
	}

	return $classes;
}

add_filter( 'nav_menu_css_class', 'tailpress_nav_menu_add_li_class', 10, 4 );

/**
 * Adds option 'submenu_class' to 'wp_nav_menu'.
 *
 * @param string  $classes String of classes.
 * @param mixed   $item The current item.
 * @param WP_Term $args Holds the nav menu arguments.
 *
 * @return array
 */
function tailpress_nav_menu_add_submenu_class( $classes, $args, $depth ) {
	if ( isset( $args->submenu_class ) ) {
		$classes[] = $args->submenu_class;
	}

	if ( isset( $args->{"submenu_class_$depth"} ) ) {
		$classes[] = $args->{"submenu_class_$depth"};
	}

	return $classes;
}

add_filter( 'nav_menu_submenu_css_class', 'tailpress_nav_menu_add_submenu_class', 10, 3 );


function nav_menu_add_li_class( $classes, $item, $args, $depth ) {
	if ( isset( $args->li_class ) ) {
		$classes[] = $args->li_class;
	}

	if ( isset( $args->{"li_class_$depth"} ) ) {
		$classes[] = $args->{"li_class_$depth"};
	}

	return $classes;
}

add_filter( 'nav_menu_li_css_class', 'nav_menu_add_li_class', 10, 4 );

class Social_Media_Nav_Menu extends Walker_Nav_Menu {
	function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
			$classes = empty($item->classes) ? array() : (array) $item->classes;
			$class_names = join(' ', apply_filters('nav_menu_li_css_class', array_filter($classes), $item, $args, 3));

			$output .= '<li id="menu-item-' . $item->ID . '" class="' . esc_attr($class_names) . '">';
			$output .= '<a href="' . esc_attr($item->url) . '" class="' . esc_attr($item->title) . '"></a>';
	}
}


// function createPhotographyPostType() {
// 	register_post_type('photography_post', array(
// 			'labels' => array(
// 					'name' => 'Photography', // Plural name
// 					'singular_name' => 'Photography', // Singular name
// 					'menu_name' => 'Photography',
// 					'add_new' => 'Add New Photo',
// 					'add_new_item' => 'Add New Photo',
// 					'edit_item' => 'Edit Photo',
// 					'new_item' => 'New Photo',
// 					'view_item' => 'View Photo',
// 					'search_items' => 'Search Photo',
// 					'not_found' => 'No photos found',
// 					'not_found_in_trash' => 'No photos found in Trash',
// 			),
// 			'public' => true,
// 			'has_archive' => true,
// 			'supports' => array('title', 'thumbnail'), // Customize supported features
// 			'show_in_rest' => true, // Enable the REST API for Block Editor
// 			'rewrite' => array('slug' => 'image-uploads')
// 	));
// }
// add_action('init', 'createPhotographyPostType');

// function custom_taxonomy_registration() {
// 	$args = array(
// 			'hierarchical'      => true,
// 			'labels'            => array(
// 					'name'              => 'Categories',
// 					'singular_name'     => 'Category',
// 					'add_new_item'      => 'Add New Category',
// 					'search_items'      => 'Search Categories',
// 			),
// 			'public'            => true,
// 			'rewrite'           => array('slug' => 'photography'), // Set your desired category slug
// 	);
// 	register_taxonomy('category_photography', 'photography_post', $args);
// }
// add_action('init', 'custom_taxonomy_registration');


function custom_css_template() {
	if (is_page_template('templates/filmography-index.php')) {
			// Code to execute for the custom template
			// For example, you can add specific styles or content
			echo '<style>.epyt-gallery-list{margin:0;}.fluid-width-video-wrapper{border-radius:20px; overflow:hidden;} .epyt-gallery-thumb { width: auto!important; padding:0 !important; border-radius:20px;} .epyt-gallery-allthumbs {margin-top:10px;display: grid;grid-gap:30px;} @media (min-width: 960px){.epyt-gallery-allthumbs{grid-template-columns: 1fr 1fr 1fr;}} .epyt-gallery-notitle{padding: 0 !important;} .epyt-gallery-rowbreak{display:none;}</style>';
	}
}
add_action('wp_head', 'custom_css_template');

