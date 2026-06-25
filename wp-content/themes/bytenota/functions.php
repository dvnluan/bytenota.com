<?php
/**
 * Bezel functions and definitions
 *
 * @package Bezel
 */

if ( ! function_exists( 'bezel_setup' ) ) :
/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function bezel_setup() {

	/*
	 * Make theme available for translation.
	 * Translations can be filed in the /languages/ directory.
	 * If you're building a theme based on Bezel, use a find and replace
	 * to change 'bezel' to the name of your theme in all the template files
	 */
	load_theme_textdomain( 'bezel', get_template_directory() . '/languages' );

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
	 * Enable support for custom logo.
	 *
	 * @see https://developer.wordpress.org/reference/functions/add_theme_support/#custom-logo
	 */
	add_theme_support( 'custom-logo', array(
		'height'      => 400,
		'width'       => 560,
		'flex-height' => true,
		'flex-width'  => true,
		'header-text' => array( 'site-title', 'site-description' ),
	) );

	/*
	 * Enable support for Post Thumbnails on posts and pages.
	 *
	 * @link http://codex.wordpress.org/Function_Reference/add_theme_support#Post_Thumbnails
	 */
	add_theme_support( 'post-thumbnails' );

	// Theme Image Sizes
	add_image_size( 'bezel-featured', 754, 566, true );

	// This theme uses wp_nav_menu() in four locations.
	register_nav_menus( array (
		'primary'   => esc_html__( 'Primary Menu', 'bezel' ),
	) );

	// This theme styles the visual editor to resemble the theme style.
	add_editor_style( array ( 'css/editor-style.css', bezel_fonts_url() ) );

	/*
	 * Switch default core markup for search form, comment form, and comments
	 * to output valid HTML5.
	 */
	add_theme_support( 'html5', array (
		'comment-form', 'comment-list', 'gallery', 'caption'
	) );

	// Setup the WordPress core custom background feature.
	add_theme_support( 'custom-background', apply_filters( 'bezel_custom_background_args', array (
		'default-color' => 'f2f2f0',
		'default-image' => '',
	) ) );

}
endif; // bezel_setup
add_action( 'after_setup_theme', 'bezel_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function bezel_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'bezel_content_width', 317 );
}
add_action( 'after_setup_theme', 'bezel_content_width', 0 );

/**
 * Register widget area.
 *
 * @link http://codex.wordpress.org/Function_Reference/register_sidebar
 */
function bezel_widgets_init() {

	// Widget Areas
	register_sidebar( array(
		'name'          => esc_html__( 'Main Sidebar', 'bezel' ),
		'id'            => 'sidebar-1',
		'before_widget' => '<aside id="%1$s" class="widget %2$s">',
		'after_widget'  => '</aside>',
		'before_title'  => '<h2 class="widget-title">',
		'after_title'   => '</h2>',
	) );

}
add_action( 'widgets_init', 'bezel_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function bezel_scripts() {

	// Custom Script
	wp_enqueue_script( 'bytenota-stickyjs', get_template_directory_uri() . '/js/sticky.min.js', array( 'jquery' ), '1.3', true );
	wp_enqueue_script( 'bytenota-custom', get_template_directory_uri() . '/js/custom.min.js', array( 'jquery' ), '4.4', true );

	// Bootstrap
	wp_enqueue_style( 'bytenota-bootstrap-grid', get_template_directory_uri() . '/css/bootstrap-grid.css', array(), '5.0' );

	// Fontawesome
	wp_enqueue_style( 'font-awesome', get_template_directory_uri() . '/css/font-awesome.css', array(), '5.0' );

	// Google Fonts
	wp_enqueue_style( 'bytenota-fonts', bezel_fonts_url(), array(), null );

	// Theme Stylesheet
	wp_enqueue_style( 'bytenota-style', get_stylesheet_uri(), array(), '4.2.8' );
	
	// bytenota: load highlighting js and css
	if ( is_single() ) {
		wp_enqueue_script( 'bytenota-prism-js', get_template_directory_uri() . '/js/prism.js', array( 'jquery' ), '1.14.0', true );
		wp_enqueue_style( 'bytenota-prism-css', get_template_directory_uri() . '/css/prism.css', array(), '1.14.1' );
	}
	
	// Sticky Google ads
}
add_action( 'wp_enqueue_scripts', 'bezel_scripts' );


/**
 * Custom functions that act independently of the theme templates.
 */
require get_template_directory() . '/inc/extras.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Google Ads Processing
 */
require get_template_directory() . '/google-ads/google-ads-processing.php';


/**
 * Custom search form
 */
require get_template_directory() . '/searchform-customized.php';


/**
 * Show Other Recent Posts in the same the category.
 */
require get_template_directory() . '/widgets/category_widget.php';

