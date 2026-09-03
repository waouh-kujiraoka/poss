<?php
/**
 * The header for our theme
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package POSS
 * @since 1.0.0
 */

?>
<?php
$poss_page_type = 'default';

if ( is_front_page() ) {
  $poss_page_type = 'home';
} elseif ( is_page() ) {
  $poss_page_type = sanitize_html_class( get_post_field( 'post_name', get_queried_object_id() ) );
}
?>
<!doctype html>
<html <?php language_attributes(); ?>>
  <head>
    <meta charset="<?php bloginfo( 'charset' ); ?>" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta
      name="description"
      content="<?php echo esc_attr( get_bloginfo( 'description' ) ); ?>"
    />
    <link rel="icon" href="<?php echo esc_url( get_template_directory_uri() . '/assets/img/logo-mark.svg' ); ?>" type="image/svg+xml" />

    <!-- OGP -->
    <meta property="og:title" content="<?php wp_title( '|', true, 'right' ); bloginfo( 'name' ); ?>" />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="<?php echo esc_url( home_url( $_SERVER['REQUEST_URI'] ) ); ?>" />
    <meta property="og:site_name" content="<?php bloginfo( 'name' ); ?>" />
    <meta
      property="og:description"
      content="<?php echo esc_attr( get_bloginfo( 'description' ) ); ?>"
    />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="<?php wp_title( '|', true, 'right' ); bloginfo( 'name' ); ?>" />
    <meta
      name="twitter:description"
      content="<?php echo esc_attr( get_bloginfo( 'description' ) ); ?>"
    />

    <?php wp_head(); ?>
  </head>

  <body <?php body_class(); ?> data-page-type="<?php echo esc_attr( $poss_page_type ); ?>" data-root-path="<?php echo esc_url( home_url( '/' ) ); ?>" data-theme-path="<?php echo esc_url( get_template_directory_uri() . '/' ); ?>">
    <?php wp_body_open(); ?>

    <div data-common-header></div>
