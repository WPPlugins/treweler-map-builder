<?php
/**
 * Routes Settings
 * Display the routes settings meta box.
 *
 * @author      Aisconverse
 * @category    Admin
 * @package     Treweler/Admin/Meta Boxes
 * @version     1.15.3
 */

if ( ! defined( 'ABSPATH' ) ) {
  exit;
}

if ( class_exists( 'TWER_Meta_Box_Route_Settings', false ) ) {
  return;
}

if ( ! class_exists( 'TWER_Meta_Boxes', false ) ) {
  include_once TWER_ABSPATH . 'includes/admin/meta-boxes/abstract-class-twer-meta-boxes.php';
}

/**
 * TWER_Meta_Box_Route_Settings Class.
 */
class TWER_Meta_Box_Route_Settings extends TWER_Meta_Boxes {

  protected function setNestedFields() {
  }
  protected function setNestedTabs() {
  }
  protected function set_tabs() {
  }

  protected function get_maps() {
	  global $wpdb;

	  $post_id = get_the_ID();

	  $setMap = $post_id ? get_post_meta($post_id, '_treweler_map_id', true) : [];

	  $maps_posts = $wpdb->get_results($wpdb->prepare("
        SELECT ID, post_title
        FROM {$wpdb->prefix}posts
        WHERE post_type = %s
        AND post_status = %s
        ORDER BY post_title ASC
    ", 'map', 'publish'));

	  $maps = [];
	  foreach ($maps_posts as $mapEntry) {
		  $maps[$mapEntry->ID] = $mapEntry->post_title;
	  }

	  if (is_array($setMap) && !empty($setMap)) {
		  $maps_sorted = [];
		  foreach ($setMap as $mapKey) {
			  if ('publish' !== get_post_status($mapKey)) {
				  continue;
			  }

			  $maps_sorted[$mapKey] = $maps[$mapKey];
			  unset($maps[$mapKey]);
		  }
		  $maps = $maps_sorted + $maps;
	  }

	  return $maps;
  }

  protected function set_fields() {

    global $post;
    $tmp_post = $post;
    $post_id = isset( $post->ID ) ? $post->ID : '';

    $setMap = get_post_meta( $post_id, '_treweler_route_map_id', true );

    $maps_posts = get_posts( [
      'post_type'      => 'map',
      'post_status'    => 'publish',
      'posts_per_page' => - 1,
      'orderby'        => 'title',
      'order'          => 'ASC'
    ] );
    $maps = [];
    if ( ! empty( $maps_posts ) ) {
      foreach ( $maps_posts as $post ) {
        setup_postdata( $post );
        $postId = get_the_ID();
        $post_title = get_the_title();
        $map_style = trim( get_post_meta( $postId, '_treweler_map_custom_style',
          true ) ) != "" ? get_post_meta( $postId, '_treweler_map_custom_style',
          true ) : get_post_meta( $postId, '_treweler_map_styles', true );

        $mapProjection = get_post_meta($postId, '_treweler_map_projection', true);
        $mapProjection = !empty($mapProjection) ? $mapProjection : 'mercator';

        $mapLightPreset = get_post_meta($postId, '_treweler_map_light_preset', true);
        $mapLightPreset = !empty($mapLightPreset) ? $mapLightPreset : 'day';
        $map_name = !empty($post_title) ? $post_title : __('Untitled Map', 'treweler');
        $maps[ $postId ] = [
          'title' => $map_name,
          'style' => $map_style,
          'projection' => $mapProjection,
          'light_preset' => $map_style === twerGetDefaultMapStyle() ? $mapLightPreset : ''
        ];
      }
      wp_reset_postdata();
    }


    $post = $tmp_post;

    if ( is_array( $setMap ) && ! empty( $setMap ) ) {
      $maps_sorted = [];
      foreach ( $setMap as $mapKey ) {
        if('publish' !== get_post_status($mapKey)) continue;

        $maps_sorted[ $mapKey ] = $maps[ $mapKey ];
        unset( $maps[ $mapKey ] );
      }
      $maps = $maps_sorted + $maps;
    }
    ob_start();

    ?>
    <input type="hidden" name="_treweler_route_map_id" value="">
    <select name="_treweler_route_map_id[]" id="map_id" class="form-control form-control-sm js-twer-select-2" multiple="multiple">
      <option value=""><?php echo esc_html__( 'No Maps Selected', 'treweler' ); ?></option>
      <?php
      if ( ! empty( $maps ) ) {
        foreach ( $maps as $map_id => $map_data ) {
          $selected = '';
          if ( is_array( $setMap ) ) {
            $selected = in_array( $map_id, $setMap ) ? 'selected' : '';
          } else {
            $selected = $setMap == $map_id ? 'selected' : '';
          }
          echo '<option value="' . esc_attr( $map_id ) . '" data-map-light-preset="' . esc_attr( $map_data['light_preset'] ) . '" data-map_style="' . esc_attr( $map_data['style'] ) . '" data-map-projection="' . esc_attr( $map_data['projection'] ) . '" ' . $selected . '>' . esc_html( $map_data['title'] ) . '</option>';
        }
      }

      ?>
    </select>
    <?php

    $html = ob_get_clean();

    $this->fields = [
      [
        'type' => 'html',
        'name' => 'route_map_id_html',
        'group_class' => 'form-group col',
        'label'       => esc_html__( 'Route Maps', 'treweler' ),
        'value' => $html
      ]
    ];
  }

}
