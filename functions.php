<?php
/**
 * project functions and definitions
 *
 * @package project
 */

add_filter('show_admin_bar', '__return_false');

remove_action('wp_head',             'print_emoji_detection_script', 7 );
remove_action('admin_print_scripts', 'print_emoji_detection_script' );
remove_action('wp_print_styles',     'print_emoji_styles' );
remove_action('admin_print_styles',  'print_emoji_styles' );

remove_action('wp_head', 'wp_resource_hints', 2); //remove dns-prefetch
remove_action('wp_head', 'wp_generator'); //remove meta name="generator"
remove_action('wp_head', 'wlwmanifest_link'); //remove wlwmanifest
remove_action('wp_head', 'rsd_link'); // remove EditURI
remove_action('wp_head', 'rest_output_link_wp_head');// remove 'https://api.w.org/
remove_action('wp_head', 'rel_canonical'); //remove canonical
remove_action('wp_head', 'wp_shortlink_wp_head', 10); //remove shortlink
remove_action('wp_head', 'wp_oembed_add_discovery_links'); //remove alternate
remove_action('wp_head', 'feed_links', 2); // remove /feed/
remove_action('wp_head', 'feed_links_extra', 3); // remove /feed/ for post, categories, tags

/* Start - Remove version Wordpress */

function remove_version_info() {
	return '';
}
add_filter('the_generator', 'remove_version_info');


remove_action('wp_head', 'wp_generator'); // Удалить версию в head

add_filter('the_generator', '__return_empty_string'); // Удалить версию из rss


function project_setup() {
	/*
		* Make theme available for translation.
		* Translations can be filed in the /languages/ directory.
		* If you're building a theme based on project, use a find and replace
		* to change 'project' to the name of your theme in all the template files.
		*/
	load_theme_textdomain( 'project', get_template_directory() . '/languages' );

	// Add default posts and comments RSS feed links to head.
	add_theme_support( 'automatic-feed-links' );

	/*
		* Let WordPress manage the document title.
		* By adding theme support, we declare that this theme does not use a
		* hard-coded <title> tag in the document head, and expect WordPress to
		* provide it for us.
		*/
	add_theme_support( 'title-tag' );

	/*
		* Enable support for Post Thumbnails on posts and pages.
		*
		* @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		*/
	add_theme_support( 'post-thumbnails' );

	// This theme uses wp_nav_menu() in one location.
  register_nav_menus(
		array(
			'main-menu' => esc_html__( 'Main menu', 'project' ),
      'home-menu' => esc_html__( 'Home menu', 'project' ),
			'footer-menu' => esc_html__( 'Footer menu', 'project' ),
		)
	);

	/*
		* Switch default core markup for search form, comment form, and comments
		* to output valid HTML5.
		*/
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Set up the WordPress core custom background feature.
	add_theme_support(
		'custom-background',
		apply_filters(
			'project_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support( 'customize-selective-refresh-widgets' );

	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);
}
add_action( 'after_setup_theme', 'project_setup' );


/* Remove micromarkup from Yoast SEO */
function wpcourses_remove_yoast_jsonld( $data ){
    $data = array();
    return $data;
}

add_filter( 'wpseo_json_ld_output', 'wpcourses_remove_yoast_jsonld', 10, 1 );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function project_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'project' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here.', 'project' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'project_widgets_init' );


/* Enqueue scripts and styles */
function project_styles() {

  $version = '1.1';
  
  $css_file = get_template_directory() . '/assets/css/main.css';
  $css_version = file_exists($css_file) ? filemtime($css_file) : $version;
  
  wp_dequeue_style( 'wp-block-library' );
  wp_deregister_script( 'wp-embed' );

  wp_enqueue_style('normalize', get_template_directory_uri() . '/assets/css/normalize.css', [], $version);
  wp_enqueue_style('swiper', get_template_directory_uri() . '/assets/css/swiper-bundle.min.css', [], $version);
  wp_enqueue_style('main', get_template_directory_uri() . '/assets/css/main.css', array(), $css_version);
}

add_action( 'wp_enqueue_scripts', 'project_styles' );


function project_scripts() {
  
  $version = '1.0';
  
  $js_file = get_template_directory() . '/assets/js/main.js';
  $js_version = file_exists($js_file) ? filemtime($js_file) : '1.0';
  
  // Canceling the registered jQuery
  wp_deregister_script('jquery-core');
  wp_deregister_script('jquery');

  // Registered jQuery
  wp_register_script( 'jquery-core', 'https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js', false, null, true );
  wp_register_script( 'jquery', false, array('jquery-core'), null, true );

  // Connecting
  wp_enqueue_script( 'jquery' );

  wp_enqueue_script('svgxuse', get_template_directory_uri() . '/assets/js/svgxuse.min.js', [], $version, true);
  wp_enqueue_script('swiper', get_template_directory_uri() . '/assets/js/swiper-bundle.min.js', [], $version, true);
//  wp_enqueue_script('hc-sticky', get_template_directory_uri() . '/assets/js/hc-sticky.js', [], $version, true);
  wp_enqueue_script('main', get_template_directory_uri() . '/assets/js/main.js', array(), $js_version, true);

  wp_localize_script('main', 'WPJS', [
    'siteUrl' => get_template_directory_uri(),
    'ajaxUrl' => admin_url('admin-ajax.php'),
  ]);
}
add_action( 'wp_enqueue_scripts', 'project_scripts' );

// Добавляем атрибут defer для некоторых скриптов
function change_my_script( $tag, $handle, $src ){

  $defer_scripts = ['svgxuse', 'swiper', 'main'];

  if (in_array($handle, $defer_scripts, true)) {
    return str_replace( ' src', ' defer src', $tag );
  }

  return $tag;
}

add_filter( 'script_loader_tag', 'change_my_script', 10, 3 );




/*  Themes Functions  */
// require_once( dirname(__FILE__) . '/template-blocks/register-blocks.php' );
// require_once( dirname(__FILE__) . '/template-functions/example.php' );



/* Page Settings */
function my_acf_op_init() {

	if( function_exists('acf_add_options_page') ) {

		// Add parent.
		$parent = acf_add_options_page(array(
			'page_title'  => 'Page Settings',
			'menu_title'  => 'Options ACF',
			'redirect'    => true,
		));

		// Add subpage.
		$child = acf_add_options_page(array(
			'page_title'  => 'Footer options',
			'menu_title'  => 'Footer options',
			'parent_slug' => $parent['menu_slug'],
		));
      
        // Add subpage.
		$child = acf_add_options_page(array(
			'page_title'  => 'Others options',
			'menu_title'  => 'Others options',
			'parent_slug' => $parent['menu_slug'],
		));
	}
}

add_action('acf/init', 'my_acf_op_init');

/* Contact form 7 - удалить теги <p> и <br> */
add_filter('wpcf7_autop_or_not', '__return_false');