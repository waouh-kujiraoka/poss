<?php
/**
 * The template for displaying pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site may use a different template.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package POSS
 * @since 1.0.0
 */

get_header();

// Get page slug for page-specific styling
$page_slug = get_post_field( 'post_name', get_queried_object_id() );
?>

<main>
  <?php
  if ( have_posts() ) {
    while ( have_posts() ) {
      the_post();
      
      // Check if this is a custom page with specific template
      if ( 'about' === $page_slug ) {
        get_template_part( 'template-parts/page', 'about' );
      } elseif ( 'service' === $page_slug ) {
        get_template_part( 'template-parts/page', 'service' );
      } elseif ( 'contact' === $page_slug ) {
        get_template_part( 'template-parts/page', 'contact' );
      } elseif ( 'privacy-policy' === $page_slug ) {
        get_template_part( 'template-parts/page', 'privacy-policy' );
      } else {
        // Default page display
        get_template_part( 'template-parts/page', 'default' );
      }
    }
  } else {
    get_template_part( 'template-parts/content', 'none' );
  }
  ?>
</main>

<?php get_footer(); ?>
