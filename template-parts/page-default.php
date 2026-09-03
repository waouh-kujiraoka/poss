<?php
/**
 * Template part for default page display
 *
 * @package POSS
 * @since 1.0.0
 */

?>

<section class="page-default">
  <div class="page-header">
    <h1><?php the_title(); ?></h1>
  </div>

  <div class="page-content">
    <?php the_content(); ?>
  </div>

  <?php
  // Display navigation to next/previous post pages if applicable.
  wp_link_pages(
    array(
      'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'poss-theme' ),
      'after'  => '</div>',
    )
  );
  ?>
</section>
