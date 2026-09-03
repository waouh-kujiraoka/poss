<?php
/**
 * POSS Theme Functions and Definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package POSS
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * @since 1.0.0
 * @return void
 */
function poss_setup() {
	// Make theme available for translation.
	load_theme_textdomain( 'poss-theme', get_template_directory() . '/languages' );

	// Add default posts and comments RSS feed links to head.
	add_theme_support( 'automatic-feed-links' );

	// Add support for post thumbnails.
	add_theme_support( 'post-thumbnails' );

	// Add support for title tag.
	add_theme_support( 'title-tag' );

	// Add support for HTML5 markup.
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

	// Add support for custom logo.
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 100,
			'width'       => 400,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	// Register navigation menus.
	register_nav_menus(
		array(
			'primary'   => esc_html__( 'Primary Menu', 'poss-theme' ),
			'footer'    => esc_html__( 'Footer Menu', 'poss-theme' ),
		)
	);
}
add_action( 'after_setup_theme', 'poss_setup' );

/**
 * Enqueue scripts and styles.
 *
 * @since 1.0.0
 * @return void
 */
function poss_scripts() {
	$theme_uri = get_template_directory_uri();

	// Load main stylesheet.
	wp_enqueue_style(
		'poss-main-style',
		$theme_uri . '/assets/css/style.css',
		array(),
		filemtime( get_template_directory() . '/assets/css/style.css' )
	);

	// Load Google Fonts.
	wp_enqueue_style(
		'poss-google-fonts',
		'https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700;800&family=Noto+Sans+JP:wght@400;500;700;800&family=Noto+Serif+JP:wght@300;400;500;600&display=swap',
		array(),
		null
	);

	// Load Font Awesome.
	wp_enqueue_style(
		'poss-font-awesome',
		'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css',
		array(),
		'6.4.0'
	);

	// Load common script.
	wp_enqueue_script(
		'poss-common',
		$theme_uri . '/assets/js/common.js',
		array(),
		filemtime( get_template_directory() . '/assets/js/common.js' ),
		true
	);

	// Load main minified script.
	wp_enqueue_script(
		'poss-main',
		$theme_uri . '/assets/js/main.min.js',
		array( 'poss-common' ),
		filemtime( get_template_directory() . '/assets/js/main.min.js' ),
		true
	);

	// Localize script data.
	wp_localize_script(
		'poss-main',
		'possTheme',
		array(
			'ajaxUrl'    => admin_url( 'admin-ajax.php' ),
			'siteUrl'    => home_url(),
			'templateUrl' => $theme_uri,
		)
	);
}
add_action( 'wp_enqueue_scripts', 'poss_scripts' );

/**
 * Enqueue admin scripts and styles.
 *
 * @since 1.0.0
 * @return void
 */
function poss_admin_scripts() {
	wp_enqueue_style(
		'poss-admin-style',
		get_template_directory_uri() . '/assets/css/admin.css',
		array(),
		filemtime( get_template_directory() . '/assets/css/admin.css' )
	);
}
// Uncomment if admin.css exists
// add_action( 'admin_enqueue_scripts', 'poss_admin_scripts' );

/**
 * Custom body classes.
 *
 * @since 1.0.0
 * @param array $classes Body classes.
 * @return array Modified body classes.
 */
function poss_body_classes( $classes ) {
	// Add page type class.
	if ( is_front_page() ) {
		$classes[] = 'page-type-home';
	} elseif ( is_page() ) {
		global $post;
		$classes[] = 'page-type-' . sanitize_html_class( $post->post_name );
	} elseif ( is_singular() ) {
		global $post;
		$classes[] = 'page-type-' . sanitize_html_class( $post->post_type );
	}

	return $classes;
}
add_filter( 'body_class', 'poss_body_classes' );

/**
 * Register custom post types and taxonomies.
 *
 * @since 1.0.0
 * @return void
 */
function poss_register_post_types() {
	// Add custom post types here if needed.
}
add_action( 'init', 'poss_register_post_types' );

/**
 * Helper function to get asset URL.
 *
 * @since 1.0.0
 * @param string $file Asset file path relative to assets directory.
 * @return string Asset URL.
 */
function poss_asset_url( $file ) {
	return get_template_directory_uri() . '/assets/' . $file;
}

/**
 * Get root path for relative URLs.
 *
 * @since 1.0.0
 * @return string Root path.
 */
function poss_root_path() {
	return is_front_page() ? './' : '../';
}
