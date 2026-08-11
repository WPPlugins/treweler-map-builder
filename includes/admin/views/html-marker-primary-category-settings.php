<?php
/**
 * Marker primary category settings meta box.
 *
 * @package Treweler/Admin
 */

if ( ! defined( 'ABSPATH' ) ) {
  exit;
}

global $post;

?>

<div id="js-twer-marker-primary-category-settings" class="twer-marker-primary-category-settings">
  <p class="post-attributes-label-wrapper"><label class="post-attributes-label" for="js-twer-marker-primary-category"><?php esc_html_e('Primary Category', 'treweler'); ?></label></p>
  <?php
  $primary_category = get_post_meta($post->ID, '_treweler_marker_primary_category', true);
  wp_dropdown_categories(  array(
    'taxonomy'         =>  'map-category',
    'hide_empty'       => 0,
    'orderby'          => 'name',
    'hierarchical'     => 1,
    'class' => 'regular-text',
    'show_option_none'  => esc_html__('&mdash;&nbsp;Select a Category&nbsp;&mdash;', 'treweler'),
    'id' => 'js-twer-marker-primary-category',
    'name'              => '_treweler_marker_primary_category',
    'selected' => $primary_category
  ) );
  ?>
</div>



