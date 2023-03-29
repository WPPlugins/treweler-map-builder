<?php
if ( ! defined( 'ABSPATH' ) ) {
  exit;
}

?>
<!doctype html>
<?php if ( is_admin_bar_showing() ) { ?>
<html class="no-js <?php echo twer_is_map_iframe() ? 'twer-html-page-iframe-map' : 'twer-html-page-fullscreen-map' ?>" <?php language_attributes(); ?>>
<?php } else { ?>
<html class="no-js">
<?php } ?>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>"/>
    <!--[if IE]>
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1"><![endif]-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0, user-scalable=no, shrink-to-fit=no, viewport-fit=cover">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="format-detection" content="telephone=no">
    <link rel="profile" href="http://gmpg.org/xfn/11">
  <?php if ( is_singular() && pings_open( get_queried_object() ) ) : ?>
      <link rel="pingback" href="<?php bloginfo( 'pingback_url' ); ?>">
  <?php endif; ?>
  <?php twer_wp_head(); ?>
</head>
<body <?php body_class(); ?> id="js-twer-root">

<?php


$post_id = get_the_ID();
$map_id = get_post_meta( $post_id, '_treweler_cpt_dd_box_fullscreen', true );

if ( twer_is_map_iframe() ) {
  $map_id = twer_get_iframe_map_id();
}

$meta = get_post_meta( $map_id );
$meta_data = twer_get_data( $map_id );

$tourShowMarkerNames = twer_get_meta( 'tour_show_marker_names', $map_id );
if ( is_array( $tourShowMarkerNames ) ) {
  $tourShowMarkerNames = reset( $tourShowMarkerNames );
}
$tour_show_name = empty( $tourShowMarkerNames ) ? false : true;

$nonce = isset( $meta['_treweler_noncefield'][0] ) ? true : false;

if ( ! $nonce ) {
  $latlng = unserialize( $meta['_treweler_map_latlng'][0] );
} else {
  $_treweler_map_initial_point = unserialize( $meta['_treweler_map_initial_point'][0] );
  $latlng = [
    $_treweler_map_initial_point['lat'],
    $_treweler_map_initial_point['lon'],
  ];

}


if ( is_array( $latlng ) && ! empty( $latlng ) ) {
  foreach ( $latlng as $k => $v ) {
    ${"ll$k"} = $v;
  }
} else {
  $ll0 = 40.730610;
  $ll1 = - 73.935242;
}


$logo = isset( $meta_data->map_main_logo ) ? $meta_data->map_main_logo : '';
if ( is_numeric( $logo ) ) {
  $logo = wp_get_attachment_image_src( $logo, 'full' );
  $logo = isset( $logo[0] ) ? $logo[0] : $logo;
}

$category_loaded = false;
$title_loaded = false;
$tour_loaded = false;


?>
<div id="twer-map"></div>

<!-- TT v2 -->
<?php
$c_category_in_title = $category_loaded === false && ! empty( $meta_data->category_filter ) && str_ireplace( '_', '-',
    $meta_data->category_position ) === str_ireplace( '_', '-', $meta['_treweler_map_details_position'][0] );
$c_tour_in_title = $tour_loaded === false && ! empty( $meta_data->enable_tour ) && str_ireplace( '_', '-',
    $meta_data->tour_arrows_position ) === str_ireplace( '_', '-', $meta['_treweler_map_details_position'][0] );
if ( ! empty( $meta_data->show_map_desc ) && $title_loaded === false && ( $meta['_treweler_map_details_name'][0] != "" || $meta['_treweler_map_details_description'][0] != "" || $logo != "" ) ) { ?>
    <div class="twer-widget twer-widget-location twer-<?php echo esc_attr( str_ireplace( '_', '-',
      $meta['_treweler_map_details_position'][0] ) ); ?>">
        <ul>
            <li class="<?php printf('%s',  $c_category_in_title ? 'before-filter-cat' : ''); ?>">
                <div class="under-widget treweler-map-details logo">
                    <div class="logo-tw">
                      <?php


                      if ( $logo ) {
                      $logo_size = isset( $meta['_treweler_map_details_logo_size'][0] ) ? $meta['_treweler_map_details_logo_size'][0] : '40';

                      if ( ! is_numeric( $logo_size ) && empty( $logo_size ) ) {
                        $logo_size = '40';
                      }

                      $style_logo = '';

                      if ( $logo_size ) {
                        $style_logo = 'style="height:' . esc_attr( $logo_size ) . 'px;"';
                      }

                      $logo_url = isset( $meta['_treweler_map_logo_url'][0] ) ? $meta['_treweler_map_logo_url'][0] : '';
                      $logo_target = isset( $meta['_treweler_map_logo_target'][0] ) ? $meta['_treweler_map_logo_target'][0] : '';
                      if ( ! empty( $logo_target ) ) {
                        $logo_target = 'target="_blank"';
                      }
                      $tag_logo = 'div';
                      if ( ! empty( $logo_url ) ) {
                        $tag_logo = 'a';
                        $logo_url = 'href="' . esc_url( $logo_url ) . '"';
                      }

                      ?>
                        <<?php echo esc_html( $tag_logo ); ?> <?php printf('%s',  $style_logo); ?> <?php printf('%s',  $logo_url); ?> <?php printf('%s',  $logo_target); ?> class="logo-icon" >
                        <img <?php printf('%s',  $style_logo); ?> src="<?php echo esc_url( $logo ); ?>"
                                                        alt="<?php echo esc_attr__( 'Treweler', 'treweler' ); ?>">
                    </<?php echo esc_html( $tag_logo ); ?>>
                  <?php } ?>

                  <?php if ( $meta['_treweler_map_details_name'][0] != "" || $meta['_treweler_map_details_description'][0] != "" ) { ?>
                      <div class="logo-text">
                        <?php if ( $meta['_treweler_map_details_name'][0] != "" ) {
                          $style = ' style="';
                          $style .= ! empty( $meta['_treweler_map_details_name_color'][0] ) ? 'color:' . esc_attr( $meta['_treweler_map_details_name_color'][0] ) . ';' : '';
                          $style .= ! empty( $meta['_treweler_map_name_font_size'][0] ) ? 'font-size:' . esc_attr( $meta['_treweler_map_name_font_size'][0] ) . 'px;' : '';
                          $style .= ! empty( $meta['_treweler_map_name_font_weight'][0] ) ? 'font-weight:' . esc_attr( $meta['_treweler_map_name_font_weight'][0] ) . ';' : '';
                          $style .= '" ';
                          ?>

                            <div class="twer-logo-text-head" <?php printf('%s',  $style); ?>><?php echo esc_html( trim( $meta['_treweler_map_details_name'][0] ) ); ?></div>
                        <?php } ?>
                        <?php if ( $meta['_treweler_map_details_description'][0] != "" ) {

                          $style_desc = ' style="';
                          $style_desc .= ! empty( $meta['_treweler_map_details_description_color'][0] ) ? 'color:' . esc_attr( $meta['_treweler_map_details_description_color'][0] ) . ';' : '';
                          $style_desc .= ! empty( $meta['_treweler_map_desc_font_size'][0] ) ? 'font-size:' . esc_attr( $meta['_treweler_map_desc_font_size'][0] ) . 'px;' : '';
                          $style_desc .= ! empty( $meta['_treweler_map_desc_font_weight'][0] ) ? 'font-weight:' . esc_attr( $meta['_treweler_map_desc_font_weight'][0] ) . ';' : '';
                          $style_desc .= '" ';
                          ?>

                            <span <?php printf('%s',  $style_desc); ?>><?php echo esc_html( trim( $meta['_treweler_map_details_description'][0] ) ); ?></span>
                        <?php } ?>
                      </div>
                  <?php } ?>

                </div>
                </div>

    </li>
    </ul>

    </div>
  <?php $title_loaded = true;
} ?>
<!-- end of TT v2 -->


<?php if ( ! empty( $meta_data->enable_preloader ) ) { ?>
    <div class="twer-preloader"
         style="background-color: <?php echo esc_html( $meta_data->preloader_background_color ); ?>;">
        <div class="inner-container"
             style="margin-top: <?php printf('%s',  $meta_data->preloader_popup_image ? '40vh' : '47vh'); ?>;">
          <?php
          $preloader_img = isset( $meta_data->preloader_popup_image ) ? $meta_data->preloader_popup_image : '';
          if ( is_numeric( $preloader_img ) ) {
            $preloader_img = wp_get_attachment_image_src( $preloader_img, 'full' );
            $preloader_img = isset( $preloader_img[0] ) ? $preloader_img[0] : $preloader_img;
          }
          if ( $preloader_img ) { ?>
              <img class="img-progress" src="<?php echo esc_url( $preloader_img ); ?>" alt="<?php _e( 'Loading...', 'treweler' ); ?>">
          <?php } ?>

          <?php if ( $meta_data->preloader_text ) { ?>
              <h4 class="title-progress"
                  style="color: <?php echo esc_html( $meta_data->preloader_text_color ); ?>;"><?php echo esc_html( $meta_data->preloader_text ); ?></h4>
          <?php } ?>

          <?php if ( ! empty( $meta_data->preloader_enable_percentage ) ) { ?>
              <span class="loading-progress"
                    style="color: <?php echo esc_html( $meta_data->preloader_percentage_color ); ?>;">0%</span>
          <?php } ?>
        </div>
    </div>
<?php } ?>


<template id="js-twer-marker-label">
    <div class="twer-marker-label"></div>
</template>


<?php twer_wp_footer(); ?>

<div class="select2-map-filter"></div>
</body>
</html>
