<?php
/**
 * Treweler Core Functions
 * General core functions available on both the front-end and admin.
 *
 * @package Treweler\Functions
 * @version 0.23
 */

if ( ! defined( 'ABSPATH' ) ) {
  exit;
}


// Include core functions (available in both admin and frontend).
require TWER_ABSPATH . 'includes/twer-conditional-functions.php';
require TWER_ABSPATH . 'includes/twer-deprecated-functions.php';
require TWER_ABSPATH . 'includes/twer-formatting-functions.php';
require TWER_ABSPATH . 'includes/twer-page-functions.php';


function twer_get_map_raw_feature( int $map_id ): array {
  $meta = get_post_meta( $map_id );


  $style = $meta['_treweler_map_styles'][0];
  $customStyle = $meta['_treweler_map_custom_style'][0];


  $mapLightPresetMeta = get_post_meta( $map_id, '_treweler_map_light_preset', true );

  $map_light_preset = false;
  if ( $style === twerGetDefaultMapStyle() && trim( $customStyle ) === '' ) {
    $map_light_preset = empty( $mapLightPresetMeta ) ? 'day' : $mapLightPresetMeta;
  }

  $iniBearing = $meta['_treweler_camera_initial_bearing'][0] ?? false;
  $iniPitch = $meta['_treweler_camera_initial_pitch'][0] ?? false;
  $allowBearing = (bool) $meta['_treweler_camera_bearing'][0] ?? false;
  $minPitch = $allowBearing ? ( $meta['_treweler_camera_min_pitch'][0] ?? 0 ) : 0;
  $maxPitch = $allowBearing ? ( $meta['_treweler_camera_max_pitch'][0] ?? 85 ) : 85;
  $languanges = $meta['_treweler_map_languanges'][0] ?? 'browser';


  $projectionMeta = isset( $meta['_treweler_map_projection'][0] ) ? $meta['_treweler_map_projection'][0] : '';
  $projection = trim( $projectionMeta ) != "" ? $projectionMeta : 'mercator';


  $meta_data = twer_get_data( $map_id );


  $cluster_color = isset( $meta['_treweler_map_cluster_color'][0] ) ? $meta['_treweler_map_cluster_color'][0] : '#4b7715';

  $cluster_marker_color = twer_get_data_value( $meta_data, '#4b7715', 'map_optimized_cluster_marker', 'color' );
  $cluster_marker_size = (int) twer_get_data_value( $meta_data, 14, 'map_optimized_cluster_marker', 'size' );
  $cluster_marker_border_color = twer_get_data_value( $meta_data, 'rgba(75, 119, 21, 0.2)', 'map_cluster_border', 'color' );
  $cluster_marker_border_size = (int) twer_get_data_value( $meta_data, 8, 'map_cluster_border', 'size' );
  $cluster_marker_font_size = (int) twer_get_data_value( $meta_data, 10, 'map_cluster_font', 'size' );
  $cluster_marker_font_color = twer_get_data_value( $meta_data, '#fff', 'map_cluster_font', 'color' );


  $cluster_max_zoom = isset( $meta['_treweler_map_cluster_max_zoom'][0] ) ? $meta['_treweler_map_cluster_max_zoom'][0] : '14';
  if ( ! is_numeric( $cluster_max_zoom ) && empty( $cluster_max_zoom ) ) {
    $cluster_max_zoom = '14';
  }

  $cluster_radius = isset( $meta['_treweler_map_cluster_radius'][0] ) ? $meta['_treweler_map_cluster_radius'][0] : 50;

  if ( ! is_numeric( $cluster_radius ) || $cluster_radius === '' ) {
    $cluster_radius = 50;
  }


  $api_key = twer_get_api_key();
  $cluster_features = $init_data = $circle_features = [];

  $tour_offsets = [];
  $tour_offset_top = isset( $meta_data->tour_offset['top'] ) ? $meta_data->tour_offset['top'] : '0';
  if ( ! is_numeric( $tour_offset_top ) && empty( $tour_offset_top ) ) {
    $tour_offset_top = '0';
  }
  $tour_offset_bottom = isset( $meta_data->tour_offset['bottom'] ) ? $meta_data->tour_offset['bottom'] : '0';
  if ( ! is_numeric( $tour_offset_bottom ) && empty( $tour_offset_bottom ) ) {
    $tour_offset_bottom = '0';
  }
  $tour_offset_left = isset( $meta_data->tour_offset['left'] ) ? $meta_data->tour_offset['left'] : '0';
  if ( ! is_numeric( $tour_offset_left ) && empty( $tour_offset_left ) ) {
    $tour_offset_left = '0';
  }
  $tour_offset_right = isset( $meta_data->tour_offset['right'] ) ? $meta_data->tour_offset['right'] : '0';
  if ( ! is_numeric( $tour_offset_right ) && empty( $tour_offset_right ) ) {
    $tour_offset_right = '0';
  }

  $tour_offsets = [ $tour_offset_top, $tour_offset_bottom, $tour_offset_left, $tour_offset_right ];

  $distance_scale = false;
  $distance_scale_position = 'bottom-right';
  $distance_scale_unit = 'imperial';
  if ( isset( $meta_data->map_controls['distance_scale'] ) ) {
    $distance_scale = in_array( 'distance_scale', (array) $meta_data->map_controls['distance_scale'] ) ? true : false;
  }
  if ( isset( $meta_data->map_controls['distance_position'] ) ) {
    $distance_scale_position = $meta_data->map_controls['distance_position'];
  }
  if ( isset( $meta_data->map_controls['distance_unit'] ) ) {
    $distance_scale_unit = $meta_data->map_controls['distance_unit'];
  }


  $allLayers = [ 'boundaries', 'showPlaceLabels', 'showPointOfInterestLabels', 'natural_features', 'showTransitLabels', 'transit', 'building_labels', 'buildings', 'pedestrian_labels', 'pedestrian_roads', 'showRoadLabels', 'roads', 'contour_lines', 'hillshade', 'land_structure', 'water_depth' ];
  $layers = isset( $meta_data->map_layers ) ? $meta_data->map_layers : [
    'boundaries'         => 'boundaries',
    'place_labels'       => 'place_labels',
    'points_of_interest' => 'points_of_interest',
    'natural_features'   => 'natural_features',
    'transit_labels'     => 'transit_labels',
    'transit'            => 'transit',
    'building_labels'    => 'building_labels',
    'buildings'          => 'buildings',
    'pedestrian_labels'  => 'pedestrian_labels',
    'pedestrian_roads'   => 'pedestrian_roads',
    'road_labels'        => 'road_labels',
    'roads'              => 'roads',
    'contour_lines'      => 'contour_lines',
    'hillshade'          => 'hillshade',
    'land_structure'     => 'land_structure',
    'water_depth'        => 'water_depth'
  ];


  $filteredLayers = array_keys( array_filter( $layers, static function( $value ) {
    return is_array( $value ) ? ! empty( $value ) : ! empty( trim( $value ) );
  } ) );
  $mapLayers = array_map( static function( $key ) {
    switch ( $key ) {
      case 'place_labels':
        return 'showPlaceLabels';
      case 'road_labels':
        return 'showRoadLabels';
      case 'points_of_interest':
        return 'showPointOfInterestLabels';
      case 'transit_labels':
        return 'showTransitLabels';
      default:
        return $key;
    }
  }, $filteredLayers );


  $fullscreen = false;
  $fullscreen_position = 'top-right';
  $fullscreen_style = 'mapbox-style';
  if ( isset( $meta_data->map_controls['fullscreen'] ) ) {
    $fullscreen = in_array( 'fullscreen', (array) $meta_data->map_controls['fullscreen'] ) ? true : false;
  }
  if ( isset( $meta_data->map_controls['fullscreen_position'] ) ) {
    $fullscreen_position = $meta_data->map_controls['fullscreen_position'];
  }
    if ( isset( $meta_data->map_controls['fullscreen_style'] ) ) {
        $fullscreen_style = $meta_data->map_controls['fullscreen_style'];
    }


  $search = false;
  $search_position = 'top-left';
    $search_style = 'mapbox-style';
  if ( isset( $meta_data->map_controls['search'] ) ) {
    $search = in_array( 'search', (array) $meta_data->map_controls['search'] ) ? true : false;
  }
  if ( isset( $meta_data->map_controls['search_position'] ) ) {
    $search_position = $meta_data->map_controls['search_position'];
  }
    if ( isset( $meta_data->map_controls['search_style'] ) ) {
        $search_style= $meta_data->map_controls['search_style'];
    }


  $zoom_pan = false;
  $zoom_pan_position = 'top-left';
  $zoom_pan_elements = 'zoom_compass';
  $zoom_pan_style = 'mapbox-style';

  if ( isset( $meta_data->map_controls['zoom_pan'] ) ) {
    $zoom_pan = in_array( 'zoom_pan', (array) $meta_data->map_controls['zoom_pan'] ) ? true : false;
  }

  if ( isset( $meta_data->map_controls['zoom_pan_position'] ) ) {
    $zoom_pan_position = $meta_data->map_controls['zoom_pan_position'];
  }

  if ( isset( $meta_data->map_controls['zoom_pan_elements'] ) ) {
    $zoom_pan_elements = $meta_data->map_controls['zoom_pan_elements'];
  }
    if ( isset( $meta_data->map_controls['zoom_pan_style'] ) ) {
        $zoom_pan_style = $meta_data->map_controls['zoom_pan_style'];
    }


  $geolocate = false;
  $geolocate_position = 'top-right';
  $geolocate_style = 'mapbox-style';
  if ( isset( $meta_data->map_controls['geolocate'] ) ) {
    $geolocate = in_array( 'geolocate', (array) $meta_data->map_controls['geolocate'] ) ? true : false;
  }
  if ( isset( $meta_data->map_controls['geolocate_position'] ) ) {
    $geolocate_position = $meta_data->map_controls['geolocate_position'];
  }

  if ( isset( $meta_data->map_controls['geolocate_style'] ) ) {
    $geolocate_style = $meta_data->map_controls['geolocate_style'];
  }


  $centeredMapOnLoadUserGeolocation = isset( $meta_data->map_center_geolocation_on_load ) ? (bool) $meta_data->map_center_geolocation_on_load : true;

  $store_locator = isset( $meta_data->store_locator ) ? (bool) $meta_data->store_locator : false;

  $store_locator_close = isset( $meta_data->store_locator_close ) ? (bool) $meta_data->store_locator_close : false;

  $store_locator_type = isset( $meta_data->store_locator_type ) ? $meta_data->store_locator_type : 'extended';
  $store_locator_sidebar_open_button_position = isset( $meta_data->store_locator_sidebar_open_button_position ) ? $meta_data->store_locator_sidebar_open_button_position : 'middle';

  $store_locator_card_image_position = isset( $meta_data->store_locator_card_image_position ) ? $meta_data->store_locator_card_image_position : 'top';

  $store_locator_sidebar_position = isset( $meta_data->store_locator_sidebar_position ) ? $meta_data->store_locator_sidebar_position : 'left';


  $store_locator_card_fields_main_value = '';
  $store_locator_marker_fields_main_value = '';

  $store_locator_marker_click_event = isset( $meta_data->store_locator_marker_click_event ) ? $meta_data->store_locator_marker_click_event : 'marker_details';
  $store_locator_card_click_event = isset( $meta_data->store_locator_card_click_event ) ? $meta_data->store_locator_card_click_event : 'marker_details';
  $store_locator_zoom_on_click = isset( $meta_data->store_locator_zoom_on_click ) ? $meta_data->store_locator_zoom_on_click : '';

  $store_locator_card_sorting = isset( $meta_data->store_locator_card_sorting ) ? $meta_data->store_locator_card_sorting : 'new_first';

  $map_location_marker = false;
  if ( isset( $meta_data->map_location_marker['show'] ) ) {
    $map_location_marker = in_array( 'show', (array) $meta_data->map_location_marker['show'] ) ? true : false;
  }


  $map_location_geolocation_marker = false;
  if ( isset( $meta_data->map_location_geolocation_marker['show'] ) ) {
    $map_location_geolocation_marker = in_array( 'show', (array) $meta_data->map_location_geolocation_marker['show'] ) ? true : false;
  }


  $map_location_focused_marker = false;
  if ( isset( $meta_data->map_location_focused_marker['show'] ) ) {
    $map_location_focused_marker = in_array( 'show', (array) $meta_data->map_location_focused_marker['show'] ) ? true : false;
  }


  $map_center_on_click = isset( $meta_data->map_center_on_click ) ? (bool) $meta_data->map_center_on_click : true;
  $map_antialiasing = isset( $meta_data->map_antialiasing ) ? (bool) $meta_data->map_antialiasing : false;
  $store_locator_search = isset( $meta_data->store_locator_search ) ? (bool) $meta_data->store_locator_search : true;
  $store_locator_geolocation = isset( $meta_data->store_locator_geolocation ) ? (bool) $meta_data->store_locator_geolocation : true;

  if ( isset( $meta_data->store_locator_search_and_geolocation['show'] ) ) {
    $store_locator_search_and_geolocation = isset( $meta_data->store_locator_search_and_geolocation['show'] ) ? (bool) $meta_data->store_locator_search_and_geolocation['show'] : true;
  } else {
    $store_locator_search_and_geolocation = isset( $meta_data->store_locator_search_and_geolocation ) ? (bool) $meta_data->store_locator_search_and_geolocation : true;
  }

  $store_locator_search_and_geolocation_output_type = isset( $meta_data->store_locator_search_and_geolocation['output_type'] ) ? $meta_data->store_locator_search_and_geolocation['output_type'] : 'locations';


  $store_locator_filters = isset( $meta_data->store_locator_filters ) ? $meta_data->store_locator_filters : true;

  if ( $store_locator_filters === 'yes' ) {
    $store_locator_filters = true;
  } else if ( $store_locator_filters === 'no' ) {
    $store_locator_filters = false;
  }

  $store_locator_filters_list = isset( $meta_data->filters_list ) ? $meta_data->filters_list : '';

  $store_locator_controls_position = isset( $meta_data->store_locator_positions ) ? $meta_data->store_locator_positions : 'top_right';

  $store_locator_radius = false;
  if ( isset( $meta_data->store_locator_radius['show'] ) ) {
    $store_locator_radius = in_array( 'show', (array) $meta_data->store_locator_radius['show'] ) ? true : false;
  }

  $store_locator_radius_size = isset( $meta_data->store_locator_radius['size'] ) ? $meta_data->store_locator_radius['size'] : [];
  $store_locator_radius_distance = isset( $meta_data->store_locator_radius['distance'] ) ? $meta_data->store_locator_radius['distance'] : '';
  $store_locator_radius_default = isset( $meta_data->store_locator_radius_default ) ? $meta_data->store_locator_radius_default : '';


  $store_locator_radius_size = ! empty( $store_locator_radius_size ) ? wp_json_encode( $store_locator_radius_size ) : wp_json_encode( [ $store_locator_radius_default ] );


  $bg_overlay = isset( $meta_data->bg_overlay ) ? $meta_data->bg_overlay : 'rgba(255,255,255,0)';
  $boundaries = isset( $meta_data->boundaries ) ? (bool) $meta_data->boundaries : false;


  $regions_cap = isset( $meta_data->boundaries_regions ) ? $meta_data->boundaries_regions : 'world';
  if ( is_array( $regions_cap ) ) {
    $boundaries_regions = isset( $meta_data->boundaries_regions['region'] ) ? $meta_data->boundaries_regions['region'] : 'world';
  } else {
    $boundaries_regions = $regions_cap;
  }

  $boundaries_regions_selected = isset( $meta_data->boundaries_regions_selected ) ? $meta_data->boundaries_regions_selected : '';
  $boundaries_fill_main = isset( $meta_data->boundaries_fill['main'] ) ? $meta_data->boundaries_fill['main'] : 'rgba(161, 191, 227, 0.5)';
  $boundaries_fill_hover = isset( $meta_data->boundaries_fill['hover'] ) ? $meta_data->boundaries_fill['hover'] : '#6B89AD';
  $boundaries_fill_selected = isset( $meta_data->boundaries_fill['selected'] ) ? $meta_data->boundaries_fill['selected'] : '#3384E4';

  $boundaries_stroke_color = isset( $meta_data->boundaries_stroke['color'] ) ? $meta_data->boundaries_stroke['color'] : '#203146';
  $boundaries_stroke_width = isset( $meta_data->boundaries_stroke['width'] ) ? $meta_data->boundaries_stroke['width'] : '1';
  if ( ! is_numeric( $boundaries_stroke_width ) && empty( $boundaries_stroke_width ) ) {
    $boundaries_stroke_width = 1;
  }

  $boundaries_accuracy = isset( $meta_data->boundaries_regions['accuracy'] ) ? $meta_data->boundaries_regions['accuracy'] : 'medium';

  $boundaries_regions_hide = isset( $meta_data->boundaries_regions_hide ) ? $meta_data->boundaries_regions_hide : '';
  $boundaries_regions_custom_colors = isset( $meta_data->boundaries_regions_custom_colors ) ? $meta_data->boundaries_regions_custom_colors : '';


  $disable_drag_pan = isset( $meta_data->disable_drag_pan ) ? (bool) $meta_data->disable_drag_pan : false;
  $restrict_panning = isset( $meta_data->restrict_panning ) ? (bool) $meta_data->restrict_panning : false;
  $restrict_panning_southwest_lat = isset( $meta_data->restrict_panning_southwest['lat'] ) ? $meta_data->restrict_panning_southwest['lat'] : 0;
  $restrict_panning_southwest_lon = isset( $meta_data->restrict_panning_southwest['lon'] ) ? $meta_data->restrict_panning_southwest['lon'] : 0;

  $restrict_panning_northeast_lat = isset( $meta_data->restrict_panning_northeast['lat'] ) ? $meta_data->restrict_panning_northeast['lat'] : 0;
  $restrict_panning_northeast_lon = isset( $meta_data->restrict_panning_northeast['lon'] ) ? $meta_data->restrict_panning_northeast['lon'] : 0;

  if ( empty( $restrict_panning_southwest_lat ) && ! is_numeric( $restrict_panning_southwest_lat ) ) {
    $restrict_panning_southwest_lat = 0;
  }
  if ( empty( $restrict_panning_southwest_lon ) && ! is_numeric( $restrict_panning_southwest_lon ) ) {
    $restrict_panning_southwest_lon = 0;
  }

  if ( empty( $restrict_panning_northeast_lat ) && ! is_numeric( $restrict_panning_northeast_lat ) ) {
    $restrict_panning_northeast_lat = 0;
  }
  if ( empty( $restrict_panning_northeast_lon ) && ! is_numeric( $restrict_panning_northeast_lon ) ) {
    $restrict_panning_northeast_lon = 0;
  }


  $restrict_panning_data = [
    [ $restrict_panning_southwest_lon, $restrict_panning_southwest_lat ],
    [ $restrict_panning_northeast_lon, $restrict_panning_northeast_lat ],
  ];


  $action_on_click = isset( $meta_data->boundaries_onclick ) ? $meta_data->boundaries_onclick : 'none';
  $boundaries_links = isset( $meta_data->boundaries_links ) ? $meta_data->boundaries_links : '';


  $boundaries_onhover = isset( $meta_data->boundaries_onhover['type'] ) ? $meta_data->boundaries_onhover['type'] : 'none';
  $boundaries_onhover_prefix = isset( $meta_data->boundaries_onhover['prefix'] ) ? $meta_data->boundaries_onhover['prefix'] : '';
  $boundaries_values_regions = isset( $meta_data->boundaries_values_regions ) ? $meta_data->boundaries_values_regions : '';


  $tourShowMarkerNames = twer_get_meta( 'tour_show_marker_names', $map_id );
  if ( is_array( $tourShowMarkerNames ) ) {
    $tourShowMarkerNames = reset( $tourShowMarkerNames );
  }
  $tour_show_name = empty( $tourShowMarkerNames ) ? false : true;


  $tourIndexNumberStyle = get_post_meta( $map_id, '_treweler_tour_numbered_markers_style', true );

  $tourIndexNumberOffset = get_post_meta( $map_id, '_treweler_tour_numbered_markers_offset', true );
  $tourIndexNumberSettings = [
    'fontColor'  => $tourIndexNumberStyle['color'] ?? '#000000',
    'fontSize'   => ! empty( $tourIndexNumberStyle['font_size'] ) && is_numeric( $tourIndexNumberStyle['font_size'] ) ? (int) $tourIndexNumberStyle['font_size'] : 12,
    'fontWeight' => ! empty( $tourIndexNumberStyle['font_weight'] ) && is_numeric( $tourIndexNumberStyle['font_weight'] ) ? (int) $tourIndexNumberStyle['font_weight'] : 400,
    'offset'     => [
      'top'    => ! empty( $tourIndexNumberOffset['top'] ) && is_numeric( $tourIndexNumberOffset['top'] ) ? (int) $tourIndexNumberOffset['top'] : 0,
      'bottom' => ! empty( $tourIndexNumberOffset['bottom'] ) && is_numeric( $tourIndexNumberOffset['bottom'] ) ? (int) $tourIndexNumberOffset['bottom'] : 0,
      'left'   => ! empty( $tourIndexNumberOffset['left'] ) && is_numeric( $tourIndexNumberOffset['left'] ) ? (int) $tourIndexNumberOffset['left'] : 0,
      'right'  => ! empty( $tourIndexNumberOffset['right'] ) && is_numeric( $tourIndexNumberOffset['right'] ) ? (int) $tourIndexNumberOffset['right'] : 0
    ]
  ];


  $showUncategorized = twerGetNormalMetaCheckboxValue( get_post_meta( $map_id, '_treweler_show_uncategorized', true ) );
  $uncategorizedId = (int) get_option( 'default_map_category' );


  $directions = [
    'enable' => false
  ];
  if ( twerIsEnableDirections( $map_id ) ) {
    $directions = [
      'enable'                => isset( $meta_data->enable_directions ) && (bool) $meta_data->enable_directions,
      'profile'               => $meta_data->directions_routing_profile ?? 'traffic',
      'resetIconPosition'     => $meta_data->directions_reset_position ?? 'top-left',
      'startDirectionsMarker' => $meta_data->directions_start_marker ?? 'user-geolocation',
    ];
  }

  $categories = twer_get_map_categories( $map_id );
  $category_mapping = [];

  if ( ! empty( $categories ) ) {
    foreach ( $categories as $category_single ) {
      if ( isset( $category_single->slug ) ) {
        $category_mapping[ $category_single->term_id ] = $category_single->name;
      }
    }
  }

  $selection_method = twer_get_meta( 'category_selection_method', $map_id, 'inverted' );

  $upload_dir = wp_upload_dir();
  $upload_baseurl = $upload_dir['baseurl'];


  $store_locator_view_post_search = [
    'enable' => false
  ];
  $store_locator_visible_search = false;
  if ( isset( $meta_data->store_locator_visible_search['show'] ) ) {
    $store_locator_visible_search = in_array( 'show', (array) $meta_data->store_locator_visible_search['show'] ) ? true : false;
  }


  $store_locator_search_and_geolocation_params = [
    'enable' => false
  ];

  if ( twerStoreLocatorIsExtended( $map_id ) ) {
    if ( $store_locator_visible_search ) {
      $store_locator_view_post_search = [
        'enable'   => true,
        'label'    => esc_html__( 'Search visible area', 'treweler' ),
        'checked'  => false,
        'position' => $meta_data->store_locator_visible_search['position'] ?? 'top-center'
      ];

    }


    if ( $store_locator_search_and_geolocation ) {
      $store_locator_search_and_geolocation_params = [
        'enable'     => true,
        'outputType' => $store_locator_search_and_geolocation_output_type
      ];
    }
  }


  return [
    'uploadsBaseUrl'                        => $upload_baseurl,
    'mapPageId'                             => $map_id,
    'accessToken'                           => esc_js( $api_key ),
    'container'                             => 'twer-map',
    'style'                                 => trim( $customStyle ) != '' ? $customStyle : $style,
    'customStyle'                           => trim( $customStyle ),
    'mapLightPreset'                        => $map_light_preset,
    'uncat_id'                              => (int) get_option( 'default_map_category', 0 ),
    'categories'                            => [
      'selection_method' => $selection_method
    ],
    'projection'                            => esc_js( $projection ),
    'allowTour'                             => twer_isset( twer_get_meta( 'enable_tour', $map_id ) ),
    'tourData'                              => twer_map_marker_data( $map_id ) ? wp_json_encode( twer_map_marker_data( $map_id ), JSON_NUMERIC_CHECK ) : '{}',
    'tourPopUp'                             => twer_isset( twer_get_meta( 'tour_show_marker_popups', $map_id ) ),
    'tourNumberSettings'                    => $tourIndexNumberSettings,
    'tourLabelMarker'                       => $tour_show_name,
    'tourAutoRun'                           => twer_isset( twer_get_meta( 'tour_auto_run', $map_id ) ),
    'tourType'                              => esc_js( $meta_data->tour_type ?? 'jump' ),
    'tourFlySpeed'                          => esc_js( $meta_data->tour_fly_speed ?? '1.2' ),
    'tourOffsets'                           => $tour_offsets,
    'tourFlyCurve'                          => esc_js( $meta_data->tour_fly_curve ?? '1.42' ),
    'allowBearing'                          => esc_js( $allowBearing ),
    'iniBearing'                            => esc_js( $iniBearing ),
    'iniPitch'                              => esc_js( $iniPitch ),
    'maxPitch'                              => esc_js( $maxPitch ),
    'minPitch'                              => esc_js( $minPitch ),
    'mapLanguange'                          => esc_js( $languanges ),
    'showUncategorized'                     => $showUncategorized,
    'uncategorizedId'                       => $uncategorizedId,
    'allowCluster'                          => (bool) twer_isset( twer_get_meta( 'map_enable_clustering', $map_id ) ),
    'cluster'                               => [
      'clusterColor' => $cluster_marker_color,
      'radius'       => $cluster_marker_size,
      'borderColor'  => $cluster_marker_border_color,
      'borderSize'   => $cluster_marker_border_size,
      'fontSize'     => $cluster_marker_font_size,
      'fontColor'    => $cluster_marker_font_color
    ],
    'storeLocatorViewPortSearch'            => $store_locator_view_post_search,
    'allowStoreLocator'                     => $store_locator,
    'storeLocatorControlsPosition'          => $store_locator_controls_position,
    'storeLocatorMarker'                    => $map_location_marker,
    'storeLocatorGeolocationMarker'         => $map_location_geolocation_marker,
    'storeLocatorFocusedMarker'             => $map_location_focused_marker,
    'storeLocatorFilters'                   => $store_locator_filters,
    'storeLocatorFiltersList'               => $store_locator_filters_list,
    'mapCenterOnClick'                      => $map_center_on_click,
    'mapAntialiasing'                       => $map_antialiasing,
    'storeLocatorSearch'                    => $store_locator_search,
    'storeLocatorGeolocation'               => $store_locator_geolocation,
    'storeLocatorType'                      => $store_locator_type,
    'storeLocatorSidebarOpenButtonPosition' => $store_locator_sidebar_open_button_position,
    'storeLocatorCardImagePosition'         => $store_locator_card_image_position,
    'storeLocatorSidebarClose'              => $store_locator_close,
    'storeLocatorSidebarPosition'           => $store_locator_sidebar_position,
    'storeLocatorCardFieldsMainValue'       => $store_locator_card_fields_main_value,
    'storeLocatorMarkerFieldsMainValue'     => $store_locator_marker_fields_main_value,
    'storeLocatorSearchAndGeolocation'      => $store_locator_search_and_geolocation_params,

    'storeLocatorRadius'            => $store_locator_radius,
    'storeLocatorRadiusSize'        => $store_locator_radius_size,
    'storeLocatorRadiusDistance'    => $store_locator_radius_distance,
    'storeLocatorRadiusDefault'     => $store_locator_radius_default,
    'storeLocatorMarkerClickEvent'  => $store_locator_marker_click_event,
    'storeLocatorCardClickEvent'    => $store_locator_card_click_event,
    'storeLocatorCardSorting'       => $store_locator_card_sorting,
    'storeLocatorZoomOnClick'       => $store_locator_zoom_on_click,
    'storeLocatorStrings'           => wp_json_encode( [
      'unlim' => esc_html__( 'Unlimited', 'treweler' ),
      'km'    => esc_html__( 'km', 'treweler' ),
      'mi'    => esc_html__( 'mi', 'treweler' )
    ] ),
    'storeLocatorSearchPlaceholder' => esc_html__( 'Search by location or address', 'treweler' ),
    'storeLocatorSearchNoResults'   => esc_html__( 'No results found', 'treweler' ),

    'actionOnHoverBoundaries' => $boundaries_onhover,
    'boundariesValuesPrefix'  => $boundaries_onhover_prefix,
    'boundariesValues'        => $boundaries_values_regions,

    'disableDragPan'      => $disable_drag_pan,
    'restrictPanning'     => $restrict_panning,
    'restrictPanningData' => $restrict_panning_data,


    'actionOnClickBoundaries' => $action_on_click,
    'boundariesLinks'         => $boundaries_links,

    'boundaries'         => $boundaries,
    'boundariesRegions'  => $boundaries_regions,
    'boundariesAccuracy' => $boundaries_accuracy,

    'boundariesRegionsHide'         => $boundaries_regions_hide,
    'boundariesRegionsCustomColors' => $boundaries_regions_custom_colors,

    'boundariesRegionsSelected' => $boundaries_regions_selected,
    'boundariesFillMain'        => $boundaries_fill_main,
    'boundariesFillHover'       => $boundaries_fill_hover,
    'boundariesFillSelected'    => $boundaries_fill_selected,
    'boundariesStrokeColor'     => $boundaries_stroke_color,
    'boundariesStrokeWidth'     => $boundaries_stroke_width,


    'categoryMapping' => $category_mapping,


    'bgOverlay'                 => esc_js( $bg_overlay ),
    'clusterColor'              => esc_js( $cluster_color ),
    'clusterMaxZoom'            => esc_js( $cluster_max_zoom ),
    'clusterRadius'             => (float) $cluster_radius,
    'wordmarkPosition'          => ! empty( $meta_data->wordmark_position ) ? esc_js( $meta_data->wordmark_position ) : 'bottom-left',
    'attributionPosition'       => ! empty( $meta_data->attribution_position ) ? esc_js( $meta_data->attribution_position ) : 'bottom-right',
    'compactAttribution'        => twer_isset( $meta_data->compact_attribution ),
    'scaleControl'              => $distance_scale,
    'scaleControlPosition'      => esc_js( $distance_scale_position ),
    'scaleControlUnit'          => esc_js( $distance_scale_unit ),
    'layers'                    => $mapLayers,
    'fullscreenControl'         => $fullscreen,
    'fullscreenControlPosition' => esc_js( $fullscreen_position ),
    'searchControl'             => $search,
    'searchControlPlaceholder'  => esc_html__( 'Enter search...', 'treweler' ),
    'searchControlPosition'     => esc_js( $search_position ),
    'zoomControl'               => $zoom_pan,
    'zoomControlPosition'       => esc_js( $zoom_pan_position ),
    'zoomControlElements'       => esc_js( $zoom_pan_elements ),
    'geolocateControl'          => $geolocate,
    'geolocateControlPosition'  => esc_js( $geolocate_position ),
    'geolocateControlStyle'     => esc_js( $geolocate_style ),

      'fullscreenControlStyle'     => esc_js( $fullscreen_style ),
    'zoomPanControlStyle'     => esc_js( $zoom_pan_style ),
    'searchControlStyle'     => esc_js( $search_style ),

    'userGeolocationCenteredMapOnLoad' => $centeredMapOnLoadUserGeolocation,

    'directions' => $directions

  ];
}


function twer_generate_map_geojson_files( int $map_id, array $args = [] ): void {

  $args = wp_parse_args( $args, [
    'scopes' => [ 'markers', 'preview_cards', 'popups', 'filters' ],
    'cache'  => false
  ] );

  $uploads_dir = wp_upload_dir();
  $basedir = $uploads_dir['basedir'] . '/treweler/map-' . $map_id . '/';

  if ( ! file_exists( $basedir ) ) {
    wp_mkdir_p( $basedir );
  }

  $circle_clusters = 'treweler-map-' . $map_id . '-in-clusters.geojson';
  $circle_not_cluster = 'treweler-map-' . $map_id . '-not-clusters.geojson';
  $other_data = 'treweler-map-' . $map_id . '-other-data.json';

  $html_clusters = 'treweler-map-' . $map_id . '-html-markers.geojson';
  $html_not_cluster = 'treweler-map-' . $map_id . '-html-markers-not-clusters.geojson';

  $cards = 'treweler-map-' . $map_id . '-cards.json';

  $popups = 'treweler-map-' . $map_id . '-popups.json';

  $filters = 'treweler-map-' . $map_id . '-filters.json';

  if ( in_array( 'markers', $args['scopes'], true ) ) {
    $markers = TWER_Marker::get( $map_id, $args );

    if ( $markers ) {
      foreach ( $markers as $type => $marker_data ) {
        switch ( $type ) {
          case 'other' :
            file_put_contents( $basedir . $other_data, wp_json_encode( $marker_data ) );
            break;
          case 'html' :
            file_put_contents( $basedir . $html_clusters, wp_json_encode( $marker_data['clustering'] ) );

            file_put_contents( $basedir . $html_not_cluster, wp_json_encode( $marker_data['declustering'] ) );
            break;
          case 'circles' :
            file_put_contents( $basedir . $circle_clusters, wp_json_encode( $marker_data['clustering'] ) );

            file_put_contents( $basedir . $circle_not_cluster, wp_json_encode( $marker_data['declustering'] ) );
            break;
        }
      }
    }
  }


  if ( in_array( 'preview_cards', $args['scopes'], true ) ) {
    $cards_features = twer_get_store_locator_cards_data( $map_id, $args );
    file_put_contents( $basedir . $cards, wp_json_encode( $cards_features ) );
  }


  if ( in_array( 'filters', $args['scopes'], true ) ) {
    $filter_features = twer_get_filtered_fields( $map_id );
    file_put_contents( $basedir . $filters, wp_json_encode( $filter_features ) );
  }


  if ( in_array( 'popups', $args['scopes'], true ) ) {
    $popups_features = twer_get_popups( $map_id, $args );
    file_put_contents( $basedir . $popups, wp_json_encode( $popups_features ) );
  }
}

function twer_get_filtered_fields( int $map_id, array $markers = [] ): array {
  $filtered_fields = [];

  if ( empty( $markers ) ) {
    $markers = twer_get_markers_ids_for_map( $map_id );
  }
  if ( ! empty( $markers ) ) {
    foreach ( $markers as $marker_id ) {
      $filtered_fields[ $marker_id ] = twerGetFilteredCustomFieldsForMarker( $marker_id );
    }
  }

  return $filtered_fields;
}


function twerGetFilteredCustomFieldsForMarker( int $markerId ) {
  if ( 'yes' === twerIsPostTemplateApplied( $markerId ) ) {
    $templateId = twerGetTemplateIdForPost( $markerId );
    $customFieldsIds = twerGetUniqueCustomFieldsIds( $templateId );
  } else {
    $customFieldsIds = twerGetUniqueCustomFieldsIds( $markerId );
  }

  $filteredFieldsIds = [];

  if ( ! empty( $customFieldsIds ) ) {
    foreach ( $customFieldsIds as $fieldId ) {
      $field = twerGetCustomFieldPost( $fieldId );
      if ( 'yes' === twerIsMarkerHasCustomFieldId( $markerId, $fieldId ) && ( $field['type'] === 'number' || $field['type'] === 'true_false' || $field['type'] === 'multiselect' || $field['type'] === 'rating' ) ) {

        $filteredFieldsIds[] = [
          'name'  => $field['name'],
          'key'   => $field['key'],
          'value' => twerGetCustomFieldValueInMarker( $fieldId, $markerId )
        ];
      }
    }
  }


  return $filteredFieldsIds;
}


function twerGetCustomFieldValueInMarker( int $fieldId, int $markerId, bool $sanitize = true )  {
	$defaultCustomField = twerGetCustomFieldPost( $fieldId );

	if ( 'yes' === twerIsPostTemplateApplied( $markerId ) ) {

		if ( 'yes' === twerIsCustomFieldLocked( $fieldId, $markerId ) ) {
			if ( $defaultCustomField['type'] === 'multiselect' ) {
				$customFieldMarkerValue = $defaultCustomField['selectedCleaned'];
			} elseif ( $defaultCustomField['type'] === 'rating' ) {
				$customFieldMarkerValue = $defaultCustomField['defaultRate'];
			} else {
				$customFieldMarkerValue = $defaultCustomField['value'];
			}
		} else {
			$customFieldMarkerValue = get_post_meta( $markerId, '_treweler_' . $defaultCustomField['key'], true );

			if ( $defaultCustomField['type'] === 'rating' ) {
				$customFieldMarkerValue = $customFieldMarkerValue['rate'];
			} elseif ( $defaultCustomField['type'] === 'text' ) {

				$customFieldMarkerValue = $customFieldMarkerValue;
			} elseif ( $defaultCustomField['type'] === 'phone' || $defaultCustomField['type'] === 'email' ) {
				$customFieldMarkerValue = [
					'label' => $customFieldMarkerValue['text'],
					'value' => $customFieldMarkerValue['url']
				];
			} else {
				$customFieldMarkerValue = $customFieldMarkerValue[ $defaultCustomField['type'] ];
			}
		}
	} else {
		if ( 'yes' === twerIsCustomFieldLocked( $fieldId, $markerId ) ) {
			if ( $defaultCustomField['type'] === 'multiselect' ) {
				$customFieldMarkerValue = $defaultCustomField['selectedCleaned'];
			} elseif ( $defaultCustomField['type'] === 'rating' ) {
				$customFieldMarkerValue = $defaultCustomField['defaultRate'];
			} else {
				$customFieldMarkerValue = $defaultCustomField['value'];
			}
		} else {
			$customFieldMarkerValue = get_post_meta( $markerId, '_treweler_' . $defaultCustomField['key'], true );
			if ( $defaultCustomField['type'] === 'rating' ) {
				$customFieldMarkerValue = $customFieldMarkerValue['rate'];
			} else {
				$customFieldMarkerValue = $customFieldMarkerValue[ $defaultCustomField['type'] ];
			}

		}
	}

	switch ( $defaultCustomField['type'] ) {

        case 'number':
            if ( $sanitize ) {

                $raw = is_scalar( $customFieldMarkerValue ) ? trim( (string) $customFieldMarkerValue ) : '';

                if ( $raw === '' ) {
                    $customFieldMarkerValue = '';
                    break;
                }

                $normalized = str_replace( ',', '.', $raw );

                $customFieldMarkerValue = is_numeric( $normalized )
                        ? (string) round( (float) $normalized )
                        : '';
            }
            break;
		case 'multiselect' :
			$customFieldMarkerValue = ! empty( $customFieldMarkerValue ) ? array_map( 'intval', $customFieldMarkerValue ) : [];
			break;
		case 'rating' :
			$customFieldMarkerValue = (int) $customFieldMarkerValue;
			break;
		case 'true_false' :
			$customFieldMarkerValue = twerGetNormalMetaCheckboxValue( $customFieldMarkerValue );
			break;
		case 'text' :
			break;
	}

	return $customFieldMarkerValue;
}




function twerIsCustomFieldLocked( int $fieldId, int $markerId ): string {
  $field = twerGetCustomFieldPost( $fieldId );
  $lockStatus = get_post_meta( $markerId, '_treweler_' . $field['key'] . '_lock', true );

  if ( empty( $lockStatus ) ) {
    return 'yes';
  }

  switch ( $field['type'] ) {
      case 'email' :
	  case 'phone' :
	      $lockStatus = $lockStatus['text'] === 'open' && $lockStatus['url'] === 'open' ? 'open' : 'close';
          break;
    case 'number' :
      $lockStatus = $lockStatus['number'];
      break;
    case 'multiselect' :
      $lockStatus = $lockStatus['multiselect'];
      break;
    case 'rating' :
      $lockStatus = $lockStatus['rate'];
      break;
    case 'true_false' :
      $lockStatus = $lockStatus['true_false'];
      break;
  }


  return $lockStatus === 'open' ? 'no' : 'yes';
}


function twerGetTemplateIdForPost( int $postId = null ): int {
  global $post;
  $postId = $postId ?? $post->ID;

  $templateId = get_post_meta( $postId, '_treweler_templates', true );

  return $templateId === 'none' ? 0 : (int) $templateId;
}

function twer_update_marker_feature( int $marker_id ) {
  update_post_meta( $marker_id, '_treweler_marker_feature', twer_get_marker_raw_feature( $marker_id ) );
}

function twer_update_marker_card( int $marker_id ) {
  update_post_meta( $marker_id, '_treweler_marker_card_feature', twer_get_marker_raw_feature( $marker_id, 'card' ) );
}

function twer_update_marker_popup( int $marker_id ) {
  update_post_meta( $marker_id, '_treweler_marker_popup_feature', twer_get_marker_raw_feature( $marker_id, 'popup' ) );
}

function twer_update_marker_data( int $marker_id ) {
  twer_update_marker_feature( $marker_id );
  twer_update_marker_card( $marker_id );
  twer_update_marker_popup( $marker_id );
}

function twer_update_map_data( int $map_id ) {
  update_post_meta( $map_id, '_treweler_map_feature', twer_get_map_raw_feature( $map_id ) );
}

function twerUpdateMetaForMarkerWithTemplate( $markerID, $templateId, $ignoreTemplateMeta = [] ) {
  $marker_meta_data = twer_get_data( $markerID );
  $template_data = twerTemplateMetaDiff( twer_get_data( $templateId ) );
  $marker_meta_data = twerTemplateMerge( $marker_meta_data, $template_data );

  if ( ! empty( $marker_meta_data ) ) {
    foreach ( $marker_meta_data as $metaKey => $metaValue ) {
      if ( in_array( $metaKey, $ignoreTemplateMeta, true ) ) {
        continue;
      }

      switch ( $metaKey ) {
        case 'marker_enable_clustering' :
        case 'marker_enable_center_on_click' :
        case 'marker_hide_in_locator' :
        case 'marker_ignore_filters' :
        case 'marker_style' :
        case 'marker_ignore_radius_filter' :
        case 'marker_click_offset' :
        case 'picker_dot' :
        case 'dot_icon_picker' :
        case 'dot_icon_color' :
        case 'dot_icon_size' :
        case 'marker_dotcenter_color' :
        case 'circle_marker_color' :
        case 'circle_marker_size' :
        case 'circle_marker_use_category_color' :
        case 'circle_marker_border_color' :
        case 'circle_marker_border_width' :
        case 'circle_marker_border_use_category_color' :
        case 'marker_color_balloon' :
        case 'marker_color' :
        case 'marker_halo_color' :
        case 'marker_halo_opacity' :
        case 'marker_size_balloon' :
        case 'marker_border_color_balloon' :
        case 'marker_border_width_balloon' :
        case 'balloon_icon_picker' :
          case 'balloon_icon_color' :
          case 'balloon_icon_size' :
        case 'picker' :
        case 'marker_size' :
        case 'marker_dot_color' :
        case 'marker_dot_size' :
        case 'marker_border_color' :
        case 'marker_border_width' :
        case 'marker_corner_radius' :
        case 'marker_color_triangle' :
        case 'marker_width_triangle' :
        case 'marker_height_triangle' :
        case 'marker_corner_radius_units' :
        case 'popup_show' :
        case 'popup_gallery_show' :

        case 'popup_position' :
        case 'popup_offset' :
        case 'popup_position_options' :

        case 'popup_image_position' :
        case 'popup_image' :
        case 'popup_image_width' :
        case 'popup_content_align' :
        case 'popup_size' :
        case 'popup_border_radius' :
        case 'popup_style' :
        case 'popup_open_group' :
        case 'marker_enable_labels' :
        case 'label_description' :
        case 'label_has_bg' :
        case 'label_border_radius' :
        case 'label_padding' :
        case 'label_position' :
        case 'label_font_color' :
        case 'label_font_size' :
        case 'label_font_weight' :
        case 'label_letter_spacing' :
        case 'label_line_height' :
        case 'label_margin' :
        case 'marker_hide' :

          update_post_meta( $markerID, '_treweler_' . $metaKey, $metaValue );
          update_post_meta( $markerID, '_treweler_' . $metaKey . '_lock', 'close' );
          break;
      }
    }
  }

  update_post_meta( $markerID, '_treweler_label_padding_top_lock', 'close' );
  update_post_meta( $markerID, '_treweler_label_padding_bottom_lock', 'close' );
  update_post_meta( $markerID, '_treweler_label_padding_left_lock', 'close' );
  update_post_meta( $markerID, '_treweler_label_padding_right_lock', 'close' );
  update_post_meta( $markerID, '_treweler_popup_open_group_open_on_lock', 'close' );
  update_post_meta( $markerID, '_treweler_popup_open_group_open_default_lock', 'close' );

  update_post_meta( $markerID, '_treweler_popup_size_height_lock', 'close' );
  update_post_meta( $markerID, '_treweler_popup_size_width_lock', 'close' );


  update_post_meta( $markerID, 'marker_click_offset_top_lock', 'close' );
  update_post_meta( $markerID, 'marker_click_offset_bottom_lock', 'close' );
  update_post_meta( $markerID, 'marker_click_offset_left_lock', 'close' );
  update_post_meta( $markerID, 'marker_click_offset_right_lock', 'close' );
}


/**
 * Get data if set, otherwise return a default value or null. Prevents notices when data is not set.
 *
 * @param mixed $var Variable.
 * @param string $default Default value.
 *
 * @return mixed
 * @since  1.16
 */
function twer_get_var( &$var, $default = null ) {
  return isset( $var ) ? $var : $default;
}


/**
 * Retrieves unvalidated referer from '_wp_http_referer' or HTTP referer.
 * Do not use for redirects, use {@see wp_get_referer()} instead.
 *
 * @return string|false Referer URL on success, false on failure.
 * @since 1.16
 */
function twer_get_raw_referer() {
  if ( function_exists( 'wp_get_raw_referer' ) ) {
    return wp_get_raw_referer();
  }

  if ( ! empty( $_REQUEST['_wp_http_referer'] ) ) { // WPCS: input var ok, CSRF ok.
    return wp_unslash( $_REQUEST['_wp_http_referer'] ); // WPCS: input var ok, CSRF ok, sanitization ok.
  } elseif ( ! empty( $_SERVER['HTTP_REFERER'] ) ) { // WPCS: input var ok, CSRF ok.
    return wp_unslash( $_SERVER['HTTP_REFERER'] ); // WPCS: input var ok, CSRF ok, sanitization ok.
  }

  return false;
}


function twerGetDefaultMapStyle(): string {
  return apply_filters( 'twerSetDefaultMapStyle', 'mapbox://styles/mapbox/standard-beta' );
}

function twerIsPostTemplateApplied( int $postId = null ): string {
  global $post;
  $postId = $postId ?? $post->ID;

  $templateId = twerGetTemplateIdForPost( $postId );

  return empty( $templateId ) || 'publish' !== get_post_status( $templateId ) ? 'no' : 'yes';
}

function twerGetUniqueCustomFieldsIds( $postId, $ignoreNotEditableFields = true ) {
  if ( 'none' === $postId || empty( $postId ) || 'publish' !== get_post_status( $postId ) ) {
    return false;
  }

  $customFieldsPositions = [ 'popup', 'locator_preview', 'locator' ];
  $templateCustomFieldsIds = [];
  foreach ( $customFieldsPositions as $customFieldsListNamePostfix1 ) {
    $prefix1 = '';
    if ( $customFieldsListNamePostfix1 !== 'popup' ) {
      $prefix1 = '_' . $customFieldsListNamePostfix1;
    }

    $meta = get_post_meta( $postId, '_treweler_custom_fields_list' . $prefix1, true );
    $customFieldsIds = ! empty( $meta ) ? array_map( 'intval', explode( ',', $meta ) ) : [];

    if ( ! empty( $customFieldsIds ) ) {
      foreach ( $customFieldsIds as $customFieldId ) {

        if ( $ignoreNotEditableFields && ( 'category' === twerGetCustomFieldType( $customFieldId ) || 'yes' === twerIsCustomFieldTextShowAsTitle( $customFieldId ) ) ) {
          continue;
        }
        $templateCustomFieldsIds[] = $customFieldId;
      }
    }
  }

  return array_values( array_unique( $templateCustomFieldsIds, SORT_NUMERIC ) );
}


function template_locks( $current_template, $field, $lock_meta ) {
  if ( TWER_IS_FREE ) {
    return;
  }


  ?>
    <div class="twer-defaults js-twer-defaults <?php echo $current_template === 'none' || 'publish' !== get_post_status( $current_template ) ? 'd-none' : ''; ?>" style="right:0;">
      <?php
      if ( $field['type'] === 'group' || $field['type'] === 'group_simple' ) {
        foreach ( $field['value'] as $group_field ) {
          $lock_input = '<input type="hidden" name="%s" value="%s">';
          $lock_link = '<a href="#" class="twer-lock js-twer-lock-default %s" title="">%s</a>';

          if ( isset( $group_field['name'] ) ) {
            $lock_name = strpos( $group_field['name'], '_treweler_' ) !== false ? $group_field['name'] . '_lock' : $field['name'] . '_' . $group_field['name'] . '_lock';
          } else {
            $lock_name = '';
          }
          $lock_meta_name = str_replace( '_treweler_', '', $lock_name );

          if ( $current_template === 'none' ) {
            $lock_value = 'open';
          } else {
            $lock_value = isset( $lock_meta->$lock_meta_name ) ? $lock_meta->$lock_meta_name : 'close';
          }

          $lock_input = sprintf( $lock_input, $lock_name, $lock_value );
          echo sprintf( $lock_link, 'twer-lock--' . $lock_value, $lock_input );
        }
      } else {
        //var_dump($lock_meta);
        $lock_input = '<input type="hidden" name="%s" value="%s">';
        $lock_link = '<a href="#" class="twer-lock js-twer-lock-default %s" title="">%s</a>';
        $lock_name = $field['name'] . '_lock';
        $lock_meta_name = str_replace( '_treweler_', '', $lock_name );

        if ( $current_template === 'none' ) {
          $lock_value = 'open';
        } else {
          $lock_value = isset( $lock_meta->$lock_meta_name ) ? $lock_meta->$lock_meta_name : 'close'; // $lock_meta->$lock_meta_name; //
        }

        $lock_input = sprintf( $lock_input, $lock_name, $lock_value );
        echo sprintf( $lock_link, 'twer-lock--' . $lock_value, $lock_input );
      } ?>
    </div>
  <?php
}


function twerIsMarkerHasCustomFieldId( int $markerId, int $fieldId ): string {
  if ( 'yes' === twerIsPostTemplateApplied( $markerId ) ) {
    $templateId = twerGetTemplateIdForPost( $markerId );
    $customFieldsIds = twerGetUniqueCustomFieldsIds( $templateId );
  } else {
    $customFieldsIds = twerGetUniqueCustomFieldsIds( $markerId );
  }

  if ( ! is_array( $customFieldsIds ) ) {
    $customFieldsIds = [];
  }

  return in_array( $fieldId, $customFieldsIds, true ) ? 'yes' : 'no';
}

function template_meta_diff( $data ) {

  $new_data = [];
  foreach ( $data as $data_key => $data_item ) {
    switch ( $data_key ) {
      case 'label_marker_hide' :
        $new_data['marker_hide'] = $data_item;
        break;
      case 'label_weight' :
        $new_data['label_font_weight'] = $data_item;
        break;
      case 'label_size' :
        $new_data['label_font_size'] = $data_item;
        break;
      case 'label_color' :
        $new_data['label_font_color'] = $data_item;
        break;
      case 'label_enable' :
        $new_data['marker_enable_labels'] = $data_item;
        break;
      case 'template' :

        $new_data['marker']['popup_display_breakpoint'] = isset($data_item['popup_display_breakpoint']) ? $data_item['popup_display_breakpoint'] : '';

        $new_data['marker']['offset_breakpoint'] = isset($data_item['offset_breakpoint']) ? $data_item['offset_breakpoint'] : '';
        break;
      case 'popup_open_on' :
        $new_data['popup_open_group']['open_on'] = $data_item['action'];
        $new_data['popup_open_group']['open_default'] = $data_item['default'];
        break;
      case 'popup_gallery' :
        $new_data['popup_image'] = $data_item;
        break;
      case 'popup_gallery_position' :
        $new_data['popup_image_position'] = $data_item;
        break;
      case 'popup_gallery_width' :
        $new_data['popup_image_width'] = $data_item;
        break;
      case 'point_color' :
        $new_data['marker_color'] = $data_item;
        break;
      case 'point_halo_color' :
        $new_data['marker_halo_color'] = $data_item;
        break;
      case 'circle' :
        $new_data['circle_marker_color'] = $data_item['color'];
        $new_data['circle_marker_size'] = $data_item['size'];
        $new_data['circle_marker_use_category_color'] = isset($data_item['use_category_color']) ? $data_item['use_category_color'] : '';
        break;
      case 'circle_border' :
        $new_data['circle_marker_border_color'] = $data_item['color'];
        $new_data['circle_marker_border_width'] = $data_item['size'];
        $new_data['circle_marker_border_use_category_color'] = isset($data_item['use_category_color']) ? $data_item['use_category_color'] : '';
        break;
      case 'dot_icon_show' :
        $new_data['picker_dot'] = $data_item;
        break;
      case 'dot_icon' :
        $new_data['dot_icon_color'] = $data_item['color'];
        $new_data['dot_icon_size'] = $data_item['size'];
        break;
      case 'dot' :
        $new_data['marker_dotcenter_color'] = $data_item['color'];
        $new_data['marker_size'] = $data_item['size'];
        break;
      case 'dot_border' :
        $new_data['marker_border_color'] = $data_item['color'];
        $new_data['marker_border_width'] = $data_item['size'];
        break;
      case 'dot_corner_radius' :
        $new_data['marker_corner_radius'] = $data_item['size'];
        $new_data['marker_corner_radius_units'] = $data_item['units'];
        break;
      case 'balloon_icon_show' :
        $new_data['picker'] = $data_item;
        break;
      case 'balloon_icon' :
        $new_data['balloon_icon_color'] = $data_item['color'];
        $new_data['balloon_icon_size'] = $data_item['size'];
        break;
      case 'balloon' :
        $new_data['marker_color_balloon'] = $data_item['color'];
        $new_data['marker_size_balloon'] = $data_item['size'];
        break;
      case 'balloon_border' :
        $new_data['marker_border_color_balloon'] = $data_item['color'];
        $new_data['marker_border_width_balloon'] = $data_item['size'];
        break;
      case 'balloon_dot' :
        $new_data['marker_dot_color'] = $data_item['color'];
        $new_data['marker_dot_size'] = $data_item['size'];
        break;
      case 'triangle_color' :
        $new_data['marker_color_triangle'] = $data_item;
        break;
      case 'triangle_width' :
        $new_data['marker_width_triangle'] = $data_item;
        break;
      case 'triangle_height' :
        $new_data['marker_height_triangle'] = $data_item;
        break;
      case 'custom_marker_img' :
        $new_data['thumbnail_id'] = $data_item;
        break;
      case 'custom_marker_position' :
        $new_data['marker_position'] = $data_item;
        break;
      case 'custom_fields_font' :
        $new_data['custom_field_size'] = $data_item['size'];
        $new_data['custom_field_weight'] = $data_item['weight'];
        break;
      case 'popup_heading' :
        $new_data['popup_heading'] = $data_item['text'];
        $new_data['popup_heading_size'] = $data_item['size'];
        $new_data['popup_heading_font_weight'] = $data_item['weight'];
        break;
      case 'popup_subheading' :
        $new_data['popup_subheading'] = $data_item['text'];
        $new_data['popup_subheading_size'] = $data_item['size'];
        $new_data['popup_subheading_font_weight'] = $data_item['weight'];
        break;
      case 'popup_description' :
        $new_data['popup_description'] = $data_item['text'];
        $new_data['popup_description_size'] = $data_item['size'];
        $new_data['popup_description_font_weight'] = $data_item['weight'];
        break;
      case 'custom_marker_size' :
        $new_data['marker_img_size'] = $data_item;
        break;
      case 'custom_marker_cursor' :
        $new_data['marker_cursor'] = $data_item;
        break;
      case 'point_halo_opacity' :
        $new_data['marker_halo_opacity'] = $data_item;
        break;
      default :
        $new_data[ $data_key ] = $data_item;
        break;
    }
  }

  return (object) $new_data;
}

function template_apply( $fields, $meta_data, $template_data, $params = [] ) {
  if ( TWER_IS_FREE ) {
    return $fields;
  }

  $current_template = isset( $meta_data->templates ) ? $meta_data->templates : 'none';

  if ( 'none' !== $current_template ) {
    if ( 'publish' === get_post_status( $current_template ) ) {
      foreach ( $fields as &$field ) {
        if ( $field['type'] === 'group' || $field['type'] === 'group_simple' ) {
          $field['value'] = template_apply( $field['value'], $meta_data, $template_data, [ 'is_group' => true, 'group_name' => $field['name'] ] );
        } else {
          $group_name = isset( $params['group_name'] ) ? $params['group_name'] : '';
          $is_group = isset( $params['is_group'] ) ? $params['is_group'] : false;
          $format = strpos( $field['name'], '_treweler_' ) !== false && $is_group ? 'old' : 'new';

          if ( 'old' === $format && $is_group ) {
            $meta_key = str_replace( '_treweler_', '', $field['name'] );
            $template_value = isset( $template_data->$meta_key ) ? $template_data->$meta_key : '';
            $lock_name = $meta_key . '_lock';
            $lock_value = isset( $meta_data->$lock_name ) ? $meta_data->$lock_name : '';
          } else if ( 'new' === $format && $is_group ) {
            $meta_name = $is_group ? [ $group_name => $field['name'] ] : [ $field['name'] => '' ];
            $meta_key = str_replace( '_treweler_', '', array_keys( $meta_name )[0] );
            $meta_value = reset( $meta_name );

            $template_value = isset( $template_data->$meta_key[ $meta_value ] ) ? $template_data->$meta_key[ $meta_value ] : '';

            $lock_name = $meta_key . '_' . $meta_value . '_lock';
            $lock_value = isset( $meta_data->$lock_name ) ? $meta_data->$lock_name : 'close';
          } else {
            $meta_key = str_replace( '_treweler_', '', $field['name'] );
            $template_value = isset( $template_data->$meta_key ) ? $template_data->$meta_key : '';
            $lock_name = $meta_key . '_lock';
            $lock_value = isset( $meta_data->$lock_name ) ? $meta_data->$lock_name : 'close';
          }


          if ( is_array( $template_value ) && $field['type'] === 'checkbox' ) {
            $template_value = reset( $template_value );
          }

          $atts = [ 'data-default="' . $template_value . '"' ];

          if ( $field['type'] === 'image_custom' ) {
            $attachment = wp_get_attachment_image_src( $template_value, 'full' );
            $attachment = isset( $attachment[0] ) ? $attachment[0] : $template_value;
            $atts = [ 'data-default="' . $attachment . '"' ];
          }

          if ( 'close' === $lock_value || '' === $lock_value ) {
            $atts[] = 'data-readonly="true"';
            switch ( $field['type'] ) {
              case 'checkbox' :
                $field['value'][0]['checked'] = $template_value;
                break;
              case 'select' :
                foreach ( $field['value'] as $select_key => $select_value ) {
                  if ( $select_value['value'] === $template_value ) {
                    $field['value'][ $select_key ]['selected'] = true;
                  } else {
                    $field['value'][ $select_key ]['selected'] = false;
                  }
                }
                break;
              case 'categories' :
                $field['value'] = $template_value;
                break;
              case 'image_custom' :
                $attachment = wp_get_attachment_image_src( $template_value, 'full' );
                $field['value'] = isset( $attachment[0] ) ? $attachment[0] : $template_value;
                $atts = [ 'data-default="' . $field['value'] . '"', 'data-readonly="true"' ];
                break;
              case 'text' :
              case 'url' :
              case 'textarea' :
              case 'colorpicker_default' :
              case 'colorpicker' :
              case 'picker' :
              case 'gallery' :

                $field['value'] = $template_value;
                break;
            }
          }

          if ( ! empty( $atts ) ) {
            $field['data_template'] = $atts;
          }


        }
      }
    }
  }

  return $fields;
}

function fill_custom_fields( $includes_custom_fields_posts, $prefix, $meta_data, $hidden = false, $customFieldsListNamePostfix = '', $locksBehaviour = 'default' ) {
  $current_custom_fields = [];
  if ( ! empty( $includes_custom_fields_posts ) ) {
    foreach ( $includes_custom_fields_posts as $field_post ) {
      $field_post_ID = isset( $field_post->ID ) ? $field_post->ID : 0;
      $field_post_title = isset( $field_post->post_title ) ? $field_post->post_title : '';
      $meta = twer_get_data( $field_post_ID );

      $field_post_type = isset( $meta->custom_field_type ) ? $meta->custom_field_type : 'text';
      $field_post_key = isset( $meta->custom_field_key ) ? $meta->custom_field_key : 'field-1488228';
      //$field_post_show = isset($meta->custom_field_show) ? $meta->custom_field_show : '';


      $tr_class = ! $hidden ? 'js-ui-slider-item' : 'js-hidden-item d-none';
      $disabled = ! $hidden ? '' : 'disabled';



      switch ( $field_post_type ) {
        case 'separator' :
          $default = isset( $meta->{$field_post_key} ) ? $meta->{$field_post_key} : '';
          $current = isset( $meta_data->{$field_post_key . $customFieldsListNamePostfix} ) ? $meta_data->{$field_post_key . $customFieldsListNamePostfix} : '';

          if ( $locksBehaviour !== 'default' ) {
            $lock_value = $locksBehaviour;
          } else {
            $lock_value = isset( $meta_data->{$field_post_key . $customFieldsListNamePostfix . '_lock'} ) ? $meta_data->{$field_post_key . $customFieldsListNamePostfix . '_lock'} : 'close';
          }

          if ( ! $hidden && empty( $lock_value ) ) {
            $lock_value = 'open';
          }

          if ( ! $hidden && 'close' === $lock_value && $default !== $current ) {
            $current = $default;
          }

          $current_custom_fields[] = [
            'tr-class'    => $tr_class,
            'tr-id'       => $field_post_ID,
            'label'       => $field_post_title,
            'type'        => 'number',
            'postfix'     => 'px',
            'size'        => 'small-2',
            'placeholder' => '0',
            'id'          => uniqid( 'separator-' ),
            'disabled'    => $disabled,
            'readonly'    => $lock_value === 'open' ? '' : 'readonly',
            'lock_fields' => 1,
            'lock_name'   => $prefix . $field_post_key . $customFieldsListNamePostfix . '_lock',
            'lock_value'  => $lock_value,
            'lock_open'   => $lock_value === 'open',
            'data_atts'   => 'min="0" step="1" data-default="' . $default . '" data-current=""',
            'name'        => $prefix . $field_post_key . $customFieldsListNamePostfix,
            'value'       => $current,
          ];
          break;
        case 'html' :
          $default = isset( $meta->{$field_post_key} ) ? $meta->{$field_post_key} : [];
          $html_default = isset( $default['html'] ) ? $default['html'] : '';

          $lock_value = isset( $meta_data->{$field_post_key . $customFieldsListNamePostfix . '_lock'} ) ? $meta_data->{$field_post_key . $customFieldsListNamePostfix . '_lock'} : '';

          if ( $locksBehaviour !== 'default' ) {
            $lock_value_html = $locksBehaviour;
          } else {
            $lock_value_html = isset( $lock_value['html'] ) ? $lock_value['html'] : 'close';
          }

          $html_current = isset( $meta_data->{$field_post_key . $customFieldsListNamePostfix}['html'] ) ? $meta_data->{$field_post_key . $customFieldsListNamePostfix}['html'] : '';

          if ( ! $hidden && empty( $lock_value_html ) ) {
            $lock_value_html = 'open';
          }

          if ( ! $hidden && 'close' === $lock_value_html && $html_default !== $html_current ) {
            $html_current = $html_default;
          }


          $value = [
            [
              'type'        => 'textarea',
              'name'        => 'html',
              'label'       => '',
              'lock_fields' => 1,
              'size'        => 'small-1',
              'id'          => uniqid( 'html-' ),
              'disabled'    => $disabled,
              'lock_open'   => $lock_value_html === 'open',
              'lock_name'   => $prefix . $field_post_key . $customFieldsListNamePostfix . '_lock[html]',
              'lock_value'  => $lock_value_html,
              'readonly'    => $lock_value_html === 'open' ? '' : 'readonly',
              'data_atts'   => 'data-default="' . esc_attr( $html_default ) . '" data-current=""',
              'value'       => $html_current
            ],
          ];

          $current_custom_fields[] = [
            'tr-class'    => $tr_class . ' vert-top-align ',
            'tr-id'       => $field_post_ID,
            'lock_fields' => count( $value ),
            'type'        => 'group',
            'name'        => $prefix . $field_post_key . $customFieldsListNamePostfix,
            'label'       => $field_post_title,
            'value'       => $value
          ];

          break;
        case 'number' :
          $default = isset( $meta->{$field_post_key} ) ? $meta->{$field_post_key} : [];
          $number_default = isset( $default['number'] ) ? $default['number'] : '';

          $lock_value = isset( $meta_data->{$field_post_key . $customFieldsListNamePostfix . '_lock'} ) ? $meta_data->{$field_post_key . $customFieldsListNamePostfix . '_lock'} : '';

          if ( $locksBehaviour !== 'default' ) {
            $lock_value_number = $locksBehaviour;
          } else {
            $lock_value_number = isset( $lock_value['number'] ) ? $lock_value['number'] : 'close';
          }

          $number_current = isset( $meta_data->{$field_post_key . $customFieldsListNamePostfix}['number'] ) ? $meta_data->{$field_post_key . $customFieldsListNamePostfix}['number'] : '';

          if ( ! $hidden && empty( $lock_value_number ) ) {
            $lock_value_number = 'open';
          }

          if ( ! $hidden && 'close' === $lock_value_number && $number_default !== $number_current ) {
            $number_current = $number_default;
          }

          $number_default = str_replace( ',', '.', $number_default );

          $value = [
            [
              'type'        => 'number',
              'name'        => 'number',
              'label'       => '',
              'lock_fields' => 1,
              'id'          => uniqid( 'number-' ),
              'disabled'    => $disabled,
              'lock_open'   => $lock_value_number === 'open',
              'lock_name'   => $prefix . $field_post_key . $customFieldsListNamePostfix . '_lock[number]',
              'lock_value'  => $lock_value_number,
              'readonly'    => $lock_value_number === 'open' ? '' : 'readonly',
              'data_atts'   => 'step="any" data-default="' . $number_default . '" data-current=""',
              'value'       => str_replace( ',', '.', $number_current )
            ],
          ];

          $current_custom_fields[] = [
            'tr-class'    => $tr_class,
            'tr-id'       => $field_post_ID,
            'lock_fields' => count( $value ),
            'type'        => 'group',
            'name'        => $prefix . $field_post_key . $customFieldsListNamePostfix,
            'label'       => $field_post_title,
            'value'       => $value
          ];

          break;
        case 'rating' :
          $default = isset( $meta->{$field_post_key} ) ? $meta->{$field_post_key} : [];
          $rate_default = isset( $default['rate'] ) ? $default['rate'] : '';

          $lock_value = isset( $meta_data->{$field_post_key . $customFieldsListNamePostfix . '_lock'} ) ? $meta_data->{$field_post_key . $customFieldsListNamePostfix . '_lock'} : '';

          if ( $locksBehaviour !== 'default' ) {
            $lock_value_rate = $locksBehaviour;
          } else {
            $lock_value_rate = isset( $lock_value['rate'] ) ? $lock_value['rate'] : 'close';
          }

          $rate_current = isset( $meta_data->{$field_post_key . $customFieldsListNamePostfix}['rate'] ) ? $meta_data->{$field_post_key . $customFieldsListNamePostfix}['rate'] : '';

          if ( ! $hidden && empty( $lock_value_rate ) ) {
            $lock_value_rate = 'open';
          }

          if ( ! $hidden && 'close' === $lock_value_rate && $rate_default !== $rate_current ) {
            $rate_current = $rate_default;
          }

          $rate_default = str_replace( ',', '.', $rate_default );

          $value = [
            [
              'type'        => 'select',
              'name'        => 'rate',
              'label'       => '',
              'lock_fields' => 1,
              'id'          => uniqid( 'rate-' ),
              'disabled'    => $disabled,
              'lock_open'   => $lock_value_rate === 'open',
              'lock_name'   => $prefix . $field_post_key . $customFieldsListNamePostfix . '_lock[rate]',
              'lock_value'  => $lock_value_rate,
              'readonly'    => $lock_value_rate === 'open' ? '' : 'readonly',
              'data_atts'   => 'data-default="' . $rate_default . '" data-current=""',
              'value'       => [
                [ 'label' => 0, 'selected' => (int) $rate_current === 0, 'value' => 0 ],
                [ 'label' => 1, 'selected' => (int) $rate_current === 1, 'value' => 1 ],
                [ 'label' => 2, 'selected' => (int) $rate_current === 2, 'value' => 2 ],
                [ 'label' => 3, 'selected' => (int) $rate_current === 3, 'value' => 3 ],
                [ 'label' => 4, 'selected' => (int) $rate_current === 4, 'value' => 4 ],
                [ 'label' => 5, 'selected' => (int) $rate_current === 5, 'value' => 5 ],
              ]
            ],
          ];

          $current_custom_fields[] = [
            'tr-class'    => $tr_class,
            'tr-id'       => $field_post_ID,
            'lock_fields' => count( $value ),
            'type'        => 'group',
            'name'        => $prefix . $field_post_key . $customFieldsListNamePostfix,
            'label'       => $field_post_title,
            'value'       => $value
          ];

          break;
        case 'multiselect' :
	      $multiselect_default_data = twerGetCustomFieldMultiselectData( (int) $field_post_ID, true );

          $multiselectListNew = $multiselect_default_data['options'] ?? [];
          $multiselectDefaultIds = $multiselect_default_data['selectedCleaned'] ?? [];

          $lock_value = isset( $meta_data->{$field_post_key . $customFieldsListNamePostfix . '_lock'} ) ? $meta_data->{$field_post_key . $customFieldsListNamePostfix . '_lock'} : '';

          if ( $locksBehaviour !== 'default' ) {
            $lock_value_multiselect = $locksBehaviour;
          } else {
            $lock_value_multiselect = isset( $lock_value['multiselect'] ) ? $lock_value['multiselect'] : 'close';
          }


          if ( ! $hidden && empty( $lock_value_multiselect ) ) {
            $lock_value_multiselect = 'open';
          }

          $multiselectCurrentIds = isset( $meta_data->{$field_post_key . $customFieldsListNamePostfix}['multiselect'] ) ? $meta_data->{$field_post_key . $customFieldsListNamePostfix}['multiselect'] : [];

          if ( ! empty( $multiselectCurrentIds ) ) {
            foreach ( $multiselectCurrentIds as &$multiselectCurrentId ) {
              $multiselectCurrentId = (int) $multiselectCurrentId;
            }
            unset( $multiselectCurrentId );
          }

          if ( ! $hidden && 'close' === $lock_value_multiselect && $multiselectCurrentIds !== $multiselectDefaultIds ) {
            $multiselectCurrentIds = $multiselectDefaultIds;
          }


          if ( is_array( $multiselectListNew ) && ! empty( $multiselectListNew ) ) {
            foreach ( $multiselectListNew as &$multiselectOption ) {

              if ( is_array( $multiselectCurrentIds ) && ! empty( $multiselectCurrentIds ) ) {
                if ( in_array( $multiselectOption['value'], $multiselectCurrentIds, true ) ) {
                  $multiselectOption['selected'] = true;
                }
              }
            }
            unset( $multiselectOption );
          }


          $value = [
            [
              'type'          => 'select',
              'name'          => 'multiselect',
              'id'            => uniqid( 'multiselect-' ),
              'class'         => [ 'js-field-multiselect' ],
              'label'         => '',
              'lock_fields'   => 1,
              'disabled'      => $disabled,
              'lock_open'     => $lock_value_multiselect === 'open',
              'lock_name'     => $prefix . $field_post_key . $customFieldsListNamePostfix . '_lock[multiselect]',
              'lock_value'    => $lock_value_multiselect,
              'readonly'      => $lock_value_multiselect === 'open' ? '' : 'readonly',
              'data_atts'     => 'multiple data-default="' . htmlspecialchars( json_encode( $multiselectDefaultIds ) ) . '" data-current=""',
              'value'         => $multiselectListNew,
              'isMultiselect' => true
            ],
          ];

          $current_custom_fields[] = [
            'tr-class'    => $tr_class,
            'tr-id'       => $field_post_ID,
            'lock_fields' => count( $value ),
            'type'        => 'group',
            'name'        => $prefix . $field_post_key . $customFieldsListNamePostfix,
            'label'       => $field_post_title,
            'value'       => $value
          ];


          break;
        case 'line' :
          $default = isset( $meta->{$field_post_key} ) ? $meta->{$field_post_key} : [];
          $margin_top_default = isset( $default['margin_top'] ) ? $default['margin_top'] : '';
          $margin_bottom_default = isset( $default['margin_bottom'] ) ? $default['margin_bottom'] : '';

          $lock_value = isset( $meta_data->{$field_post_key . $customFieldsListNamePostfix . '_lock'} ) ? $meta_data->{$field_post_key . $customFieldsListNamePostfix . '_lock'} : '';

          if ( $locksBehaviour !== 'default' ) {
            $lock_value_margin_top = $locksBehaviour;
            $lock_value_margin_bottom = $locksBehaviour;
          } else {
            $lock_value_margin_top = isset( $lock_value['margin_top'] ) ? $lock_value['margin_top'] : 'close';
            $lock_value_margin_bottom = isset( $lock_value['margin_bottom'] ) ? $lock_value['margin_bottom'] : 'close';
          }

          $margin_top_current = isset( $meta_data->{$field_post_key . $customFieldsListNamePostfix}['margin_top'] ) ? $meta_data->{$field_post_key . $customFieldsListNamePostfix}['margin_top'] : '';
          $margin_bottom_current = isset( $meta_data->{$field_post_key . $customFieldsListNamePostfix}['margin_bottom'] ) ? $meta_data->{$field_post_key . $customFieldsListNamePostfix}['margin_bottom'] : '';

          if ( ! $hidden && empty( $lock_value_margin_top ) ) {
            $lock_value_margin_top = 'open';
          }

          if ( ! $hidden && empty( $lock_value_margin_bottom ) ) {
            $lock_value_margin_bottom = 'open';
          }

          if ( ! $hidden && 'close' === $lock_value_margin_top && $margin_top_default !== $margin_top_current ) {
            $margin_top_current = $margin_top_default;
          }
          if ( ! $hidden && 'close' === $lock_value_margin_bottom && $margin_bottom_default !== $margin_bottom_current ) {
            $margin_bottom_current = $margin_bottom_default;
          }

          $value = [
            [
              'type'        => 'number',
              'name'        => 'margin_top',
              'label'       => '',
              'lock_fields' => 1,
              'id'          => uniqid( 'line-margin-top', true ),
              'disabled'    => $disabled,
              'postfix'     => 'px',
              'lock_open'   => $lock_value_margin_top === 'open',
              'lock_name'   => $prefix . $field_post_key . $customFieldsListNamePostfix . '_lock[margin_top]',
              'lock_value'  => $lock_value_margin_top,
              'readonly'    => $lock_value_margin_top === 'open' ? '' : 'readonly',
              'placeholder' => '14',
              'data_atts'   => 'step="1" data-default="' . $margin_top_default . '" data-current=""',
              'value'       => $margin_top_current
            ],
            [
              'type'        => 'number',
              'name'        => 'margin_bottom',
              'disabled'    => $disabled,
              'postfix'     => 'px',
              'label'       => '',
              'lock_fields' => 1,
              'id'          => uniqid( 'line-margin-bottom', true ),
              'lock_open'   => $lock_value_margin_bottom === 'open',
              'lock_name'   => $prefix . $field_post_key . $customFieldsListNamePostfix . '_lock[margin_bottom]',
              'lock_value'  => $lock_value_margin_bottom,
              'readonly'    => $lock_value_margin_bottom === 'open' ? '' : 'readonly',
              'placeholder' => '14',
              'data_atts'   => 'step="1" data-default="' . $margin_bottom_default . '" data-current=""',
              'value'       => $margin_bottom_current
            ],
          ];

          $current_custom_fields[] = [
            'tr-class'    => $tr_class,
            'tr-id'       => $field_post_ID,
            'lock_fields' => count( $value ),
            'type'        => 'group',
            'name'        => $prefix . $field_post_key . $customFieldsListNamePostfix,
            'label'       => $field_post_title,
            'value'       => $value
          ];

          break;
        case 'text' :
          $default = isset( $meta->{$field_post_key} ) ? $meta->{$field_post_key} : '';
          $showAsMarkerTitle = false;
          if ( is_array( $default ) ) {
            $showAsMarkerTitle = isset( $default['showTitle'] ) ? $default['showTitle'] : '';
            $showAsMarkerTitle = is_array( $showAsMarkerTitle ) ? reset( $showAsMarkerTitle ) : $showAsMarkerTitle;
            $default = isset( $default['text'] ) ? $default['text'] : '';
          }

          $current = isset( $meta_data->{$field_post_key . $customFieldsListNamePostfix} ) ? $meta_data->{$field_post_key . $customFieldsListNamePostfix} : '';

          if ( $locksBehaviour !== 'default' ) {
            $lock_value = $locksBehaviour;
          } else {
            $lock_value = isset( $meta_data->{$field_post_key . $customFieldsListNamePostfix . '_lock'} ) ? $meta_data->{$field_post_key . $customFieldsListNamePostfix . '_lock'} : 'close';
          }

          if ( ! $hidden && empty( $lock_value ) ) {
            $lock_value = 'open';
          }


          if ( ! $hidden && 'close' === $lock_value && $default !== $current ) {
            $current = $default;
          }

          $current_custom_fields[] = [
            'tr-class'     => $tr_class,
            'tr-id'        => $field_post_ID,
            'label'        => $field_post_title,
            'type'         => 'textarea',
            'size'         => 'small-1',
            'id'           => uniqid( 'text-' ),
            'classFieldTh' => $showAsMarkerTitle ? 'hide-lock' : 'vert-top-align',
            'lock_fields'  => 1,
            'lock_name'    => $prefix . $field_post_key . $customFieldsListNamePostfix . '_lock',
            'lock_value'   => $lock_value,
            'lock_open'    => $lock_value === 'open',
            'disabled'     => $disabled,
            'readonly'     => $lock_value === 'open' ? '' : 'readonly',
            'data_atts'    => 'data-default="' . $default . '" data-current=""',
            'name'         => $prefix . $field_post_key . $customFieldsListNamePostfix,
            'class'        => $showAsMarkerTitle ? 'hide-field' : '',
            'value'        => $current,
          ];
          break;
        case 'category' :
          $default = isset( $meta->{$field_post_key} ) ? $meta->{$field_post_key} : '';
          if ( is_array( $default ) ) {
            $default = isset( $default['style'] ) ? $default['style'] : '';
          }

          $current = isset( $meta_data->{$field_post_key . $customFieldsListNamePostfix} ) ? $meta_data->{$field_post_key . $customFieldsListNamePostfix} : '';

          if ( $locksBehaviour !== 'default' ) {
            $lock_value = $locksBehaviour;
          } else {
            $lock_value = isset( $meta_data->{$field_post_key . $customFieldsListNamePostfix . '_lock'} ) ? $meta_data->{$field_post_key . $customFieldsListNamePostfix . '_lock'} : 'close';
          }

          if ( ! $hidden && empty( $lock_value ) ) {
            $lock_value = 'open';
          }


          if ( ! $hidden && 'close' === $lock_value && $default !== $current ) {
            $current = $default;
          }

          $current_custom_fields[] = [
            'tr-class'     => $tr_class,
            'tr-id'        => $field_post_ID,
            'label'        => $field_post_title,
            'type'         => 'textarea',
            'size'         => 'small-1',
            'id'           => uniqid( 'category-' ),
            'classFieldTh' => 'hide-lock',
            'lock_fields'  => 1,
            'lock_name'    => $prefix . $field_post_key . $customFieldsListNamePostfix . '_lock',
            'lock_value'   => $lock_value,
            'lock_open'    => $lock_value === 'open',
            'disabled'     => $disabled,
            'readonly'     => $lock_value === 'open' ? '' : 'readonly',
            'data_atts'    => 'data-default="' . $default . '" data-current=""',
            'name'         => $prefix . $field_post_key . $customFieldsListNamePostfix,
            'class'        => 'hide-field',
            'value'        => $current,
          ];
          break;
        case 'true_false' :
          $default = isset( $meta->{$field_post_key} ) ? $meta->{$field_post_key} : [];
          $true_false_default = isset( $default['true_false'] ) ? $default['true_false'] : [];
          $true_false_default = is_array( $true_false_default ) ? reset( $true_false_default ) : $true_false_default;

          $lock_value = isset( $meta_data->{$field_post_key . $customFieldsListNamePostfix . '_lock'} ) ? $meta_data->{$field_post_key . $customFieldsListNamePostfix . '_lock'} : '';

          if ( $locksBehaviour !== 'default' ) {
            $lock_value_true_false = $locksBehaviour;
          } else {
            $lock_value_true_false = isset( $lock_value['true_false'] ) ? $lock_value['true_false'] : 'close';
          }
          $true_false_current = in_array( 'true_false', isset( $meta_data->{$field_post_key . $customFieldsListNamePostfix}['true_false'] ) ? (array) $meta_data->{$field_post_key . $customFieldsListNamePostfix}['true_false'] : [] );

          if ( ! $hidden && empty( $lock_value_true_false ) ) {
            $lock_value_true_false = 'open';
          }

          if ( ! $hidden && 'close' === $lock_value_true_false && $true_false_default !== $true_false_current ) {
            $true_false_current = $true_false_default;
          }

          $value = [
            [
              'type'        => 'checkbox',
              'name'        => 'true_false',
              'disabled'    => $disabled,
              'lock_fields' => 1,
              'id'          => uniqid( 'true-false-' ),
              'lock_open'   => $lock_value_true_false === 'open',
              'lock_name'   => $prefix . $field_post_key . $customFieldsListNamePostfix . '_lock[true_false]',
              'lock_value'  => $lock_value_true_false,
              'readonly'    => $lock_value_true_false === 'open' ? '' : 'readonly',
              'data_atts'   => 'data-default="' . $true_false_default . '" data-current=""',
              'value'       => [
                [
                  'label'   => '',
                  'checked' => $true_false_current,
                  'value'   => 'true_false'
                ]
              ]
            ]
          ];

          $current_custom_fields[] = [
            'tr-class'    => $tr_class,
            'tr-id'       => $field_post_ID,
            'lock_fields' => count( $value ),
            'type'        => 'group',
            'name'        => $prefix . $field_post_key . $customFieldsListNamePostfix,
            'label'       => $field_post_title,
            'value'       => $value
          ];

          break;
        case 'email' :
        case 'link' :
        case 'phone' :
        case 'button' :
          $default = isset( $meta->{$field_post_key} ) ? $meta->{$field_post_key} : [];

          $text_placeholder = esc_html__( 'URL', 'treweler' );
          $stype = '';
          $fieldType = '';
          $urlKey = '';
          $targetKey = 'target';
          if ( $field_post_type === 'email' ) {
            $stype = $fieldType = $urlKey = 'email';
            $text_placeholder = esc_html__( 'Email', 'treweler' );
          } elseif ( $field_post_type === 'phone' ) {
            $stype = $fieldType = $urlKey = 'tel';
            $text_placeholder = esc_html__( 'Phone Number', 'treweler' );
          } elseif ( $field_post_type === 'link' ) {
            $stype = $fieldType = $urlKey = 'url';
          } elseif ( $field_post_type === 'button' ) {
            $stype = 'btn';
            $urlKey = 'btn_url';
            $targetKey = 'btn_target';
            $fieldType = 'url';
          }
          $key_default = $stype . '_label';


          $text_default = isset( $default[ $key_default ] ) ? $default[ $key_default ] : '';
          $url_default = isset( $default[ $urlKey ] ) ? $default[ $urlKey ] : '';
          $target_default = isset( $default[ $targetKey ] ) ? $default[ $targetKey ] : [];
          $target_default = is_array( $target_default ) ? reset( $target_default ) : $target_default;

          $lock_value = isset( $meta_data->{$field_post_key . $customFieldsListNamePostfix . '_lock'} ) ? $meta_data->{$field_post_key . $customFieldsListNamePostfix . '_lock'} : '';

          if ( $locksBehaviour !== 'default' ) {
            $lock_value_text = $locksBehaviour;
            $lock_value_url = $locksBehaviour;
            $lock_value_target = $locksBehaviour;
          } else {
            $lock_value_text = isset( $lock_value['text'] ) ? $lock_value['text'] : 'close';
            $lock_value_url = isset( $lock_value['url'] ) ? $lock_value['url'] : 'close';
            $lock_value_target = isset( $lock_value[ $targetKey ] ) ? $lock_value[ $targetKey ] : 'close';
          }


          $text_current = isset( $meta_data->{$field_post_key . $customFieldsListNamePostfix}['text'] ) ? $meta_data->{$field_post_key . $customFieldsListNamePostfix}['text'] : '';
          $url_current = isset( $meta_data->{$field_post_key . $customFieldsListNamePostfix}['url'] ) ? $meta_data->{$field_post_key . $customFieldsListNamePostfix}['url'] : '';
          $target_current = false;
          if ( $field_post_type === 'link' ) {
            $target_current = in_array( 'target', isset( $meta_data->{$field_post_key . $customFieldsListNamePostfix}[ $targetKey ] ) ? (array) $meta_data->{$field_post_key . $customFieldsListNamePostfix}[ $targetKey ] : [] );
          } elseif ( $field_post_type === 'button' ) {
            $target_current = in_array( 'btn_target', isset( $meta_data->{$field_post_key . $customFieldsListNamePostfix}[ $targetKey ] ) ? (array) $meta_data->{$field_post_key . $customFieldsListNamePostfix}[ $targetKey ] : [] );
          }


          if ( ! $hidden && empty( $lock_value_text ) ) {
            $lock_value_text = 'open';
          }

          if ( ! $hidden && empty( $lock_value_url ) ) {
            $lock_value_url = 'open';
          }

          if ( ! $hidden && empty( $lock_value_target ) ) {
            $lock_value_target = 'open';
          }

          if ( ! $hidden && 'close' === $lock_value_text && $text_default !== $text_current ) {
            $text_current = $text_default;
          }
          if ( ! $hidden && 'close' === $lock_value_url && $url_default !== $url_current ) {
            $url_current = $url_default;
          }
          if ( ! $hidden && 'close' === $lock_value_target && $target_default !== $target_current ) {
            $target_current = $target_default;
          }

          $value = [
            [
              'type'        => 'text',
              'name'        => 'text',
              'label'       => '',
              'lock_fields' => 1,
              'disabled'    => $disabled,
              'lock_open'   => $lock_value_text === 'open',
              'lock_name'   => $prefix . $field_post_key . $customFieldsListNamePostfix . '_lock[text]',
              'lock_value'  => $lock_value_text,
              'id'          => uniqid( 'group-', true ),
              'readonly'    => $lock_value_text === 'open' ? '' : 'readonly',
              'placeholder' => esc_html__( 'Text', 'treweler' ),
              'data_atts'   => 'data-default="' . $text_default . '" data-current=""',
              'value'       => $text_current
            ],
            [
              'type'        => $fieldType,
              'name'        => 'url',
              'disabled'    => $disabled,
              'label'       => '',
              'lock_fields' => 1,
              'lock_open'   => $lock_value_url === 'open',
              'lock_name'   => $prefix . $field_post_key . $customFieldsListNamePostfix . '_lock[url]',
              'lock_value'  => $lock_value_url,
              'id'          => uniqid( 'group-', true ),
              'readonly'    => $lock_value_url === 'open' ? '' : 'readonly',
              'placeholder' => $text_placeholder,
              'data_atts'   => 'data-default="' . $url_default . '" data-current=""',
              'value'       => $url_current
            ],
          ];


          if ( $field_post_type === 'link' ) {
            $value[] = [
              'type'        => 'checkbox',
              'name'        => 'target',
              'place'       => 'inline',
              'disabled'    => $disabled,
              'lock_fields' => 1,
              'id'          => uniqid( 'group-', true ),
              'lock_open'   => $lock_value_target === 'open',
              'lock_name'   => $prefix . $field_post_key . $customFieldsListNamePostfix . '_lock[target]',
              'lock_value'  => $lock_value_target,
              'readonly'    => $lock_value_target === 'open' ? '' : 'readonly',
              'data_atts'   => 'data-default="' . $target_default . '" data-current=""',
              'label'       => esc_html__( 'Open in new tab', 'treweler' ),
              'value'       => [
                [
                  'label'   => '',
                  'checked' => $target_current,
                  'value'   => 'target'
                ]
              ]
            ];
          } elseif ( $field_post_type === 'button' ) {
            $value[] = [
              'type'        => 'checkbox',
              'name'        => 'btn_target',
              'place'       => 'inline',
              'disabled'    => $disabled,
              'lock_fields' => 1,
              'id'          => uniqid( 'group-', true ),
              'lock_open'   => $lock_value_target === 'open',
              'lock_name'   => $prefix . $field_post_key . $customFieldsListNamePostfix . '_lock[btn_target]',
              'lock_value'  => $lock_value_target,
              'readonly'    => $lock_value_target === 'open' ? '' : 'readonly',
              'data_atts'   => 'data-default="' . $target_default . '" data-current=""',
              'label'       => esc_html__( 'Open in new tab', 'treweler' ),
              'value'       => [
                [
                  'label'   => '',
                  'checked' => $target_current,
                  'value'   => 'btn_target'
                ]
              ]
            ];
          }

          $current_custom_fields[] = [
            'tr-class'    => $tr_class,
            'tr-id'       => $field_post_ID,
            'lock_fields' => count( $value ),
            'type'        => 'group',
            'name'        => $prefix . $field_post_key . $customFieldsListNamePostfix,
            'label'       => $field_post_title,
            'value'       => $value
          ];
          break;
      }
    }
  }

  return $current_custom_fields;
}


function twerGetCustomFieldIdBy( string $field, string $value ) {
  global $wpdb;

  switch ( $field ) {
    case 'key':
      $meta_key = '_treweler_custom_field_key';
      break;
    case 'type':
      $meta_key = '_treweler_custom_field_type';
      break;
    default:
      return [];
  }

  $query = $wpdb->prepare( "
        SELECT p.ID 
        FROM {$wpdb->posts} p
        INNER JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id
        WHERE p.post_type = 'twer-custom-fields' 
        AND pm.meta_key = %s 
        AND pm.meta_value = %s
    ", $meta_key, $value );

  return $field === 'key' ? $wpdb->get_var( $query ) : $wpdb->get_col( $query );
}

function twerGetCustomFieldType( $fieldId ) {
  return get_post_meta( $fieldId, '_treweler_custom_field_type', true );
}

function twerGetCustomFieldKey( $fieldId ) {
  return get_post_meta( $fieldId, '_treweler_custom_field_key', true );
}


function twerGetShowNameStatusForCustomField( $fieldId ) {
  $showNameStatus = get_post_meta( $fieldId, '_treweler_custom_field_show', true );

  return twerGetNormalMetaCheckboxValue( $showNameStatus );
}

function twerGetWidthFieldName( $fieldId ) {
  $width = get_post_meta( $fieldId, '_treweler_custom_field_name_width', true );

  return empty( $width ) && ! is_numeric( $width ) ? twerGetDefaultCustomFieldNameWidth() : (int) $width;
}


  /**
   * Retrieves the default data for a custom field based on its ID.
   * This function fetches the key, type, and default data for a specified custom field.
   * If the default data is an array and not empty, it merges it with the key and type.
   * An `apply_filters` hook is used to allow modification of the returned data.
   *
   * @param int|mixed $fieldId The ID of the custom field.
   *
   * @return array Filtered array of custom field data, including:
   *               - `type` (string): The type of the custom field.
   *               - `key` (string): The key of the custom field.
   *               - Additional default data, if present and valid.
   * @hook twer_get_custom_field_default_data Allows filtering of the custom field default data array.
   */
  function twerGetCustomFieldAllDefaultData( $fieldId ): array {
    $field = get_post( $fieldId );

    if ( empty( $field ) ) {
      return [];
    }
    $key = twerGetCustomFieldKey( $fieldId );
    $type = twerGetCustomFieldType( $fieldId );
    $default_data = get_post_meta( $fieldId, '_treweler_' . $key, true );

    $data = [
      'field_id'   => (int) $fieldId,
      'post_title' => $field->post_title,
      'post_name'  => $field->post_name,
      'override_name' => get_post_meta( $fieldId, '_treweler_custom_field_override_name', true ),
      'type'       => $type,
      'key'        => $key,
    ];
    if ( is_array( $default_data ) && ! empty( $default_data ) ) {
      $data += $default_data;
    }

    return apply_filters( 'twer_get_custom_field_default_data', $data, $fieldId );
  }


function twerGetCustomFieldMultiselectData( int $fieldId, bool $strip_shortcodes = false ): array {
  $fieldData = twerGetCustomFieldAllDefaultData( $fieldId );
  $multiselectValue = ! empty( $fieldData['multiselect'] ) ? explode( "\n", str_replace( "\r", "", $fieldData['multiselect'] ) ) : [];

  $multiselectSelectedValues = [];
  $multiselectCleanedValues = [];
  $multiselectSelectedCleanedValues = [];
  $optons = [];
  if ( is_array( $multiselectValue ) && ! empty( $multiselectValue ) ) {
    foreach ( $multiselectValue as $id => $value ) {
      $selectValueLabel = $value;
      if ( ( empty( $selectValueLabel ) && !is_numeric($selectValueLabel) ) || trim($selectValueLabel) === '' ) {
        continue;
      }

      $is_selected = $selectValueLabel[0] === '"' && $selectValueLabel[ strlen( $selectValueLabel ) - 1 ] === '"';

      if ( $is_selected ) {
        $StrRepFirst = substr( $selectValueLabel, 1 );
        $StrRepLast = substr( $StrRepFirst, 0, - 1 );
        $selectValueLabel = $StrRepLast;
        $multiselectCleanedValues[] = $strip_shortcodes ? trim(twer_remove_shortcodes_from_data($selectValueLabel)) : $selectValueLabel;
        $multiselectSelectedValues[] = [
          'label' => $strip_shortcodes ? trim(twer_remove_shortcodes_from_data($selectValueLabel)) : $selectValueLabel,
          'value' => (int) $id
        ];
        $multiselectSelectedCleanedValues[] = (int) $id;
      } else {
        $multiselectCleanedValues[] = $strip_shortcodes ? trim(twer_remove_shortcodes_from_data($selectValueLabel)) : $selectValueLabel;
      }

      $optons[] = [
        'label'    => $strip_shortcodes ? trim(twer_remove_shortcodes_from_data($selectValueLabel)) : $selectValueLabel,
        'selected' => $is_selected,
        'value'    => (int) $id
      ];

    }
  }

  return [
    'options'         => $optons,
    'valueCleaned'    => $multiselectCleanedValues,
    'value'           => $multiselectValue,
    'selectedCleaned' => $multiselectSelectedCleanedValues,
    'selected'        => $multiselectSelectedValues
  ];
}

function twerGetNormalMetaCheckboxValue( $metaValue ) {
  $result = '';
  if ( empty( $metaValue ) ) {
    $result = 'no';
  } elseif ( is_array( $metaValue ) ) {
    $result = 'yes';
  }

  return '' === $result ? $metaValue : $result;
}


function twerTemplateMetaDiff( $data ) {
  $new_data = [];
  foreach ( $data as $data_key => $data_item ) {

    switch ( $data_key ) {
      case 'label_marker_hide' :
        $new_data['marker_hide'] = $data_item;
        break;
      case 'label_weight' :
        $new_data['label_font_weight'] = $data_item;
        break;
      case 'custom_fields_font' :
        $new_data['custom_field_size'] = $data_item['size'];
        $new_data['custom_field_weight'] = $data_item['weight'];
        break;
      case 'popup_heading' :
        $new_data['popup_heading'] = $data_item['text'];
        $new_data['popup_heading_size'] = $data_item['size'];
        $new_data['popup_heading_font_weight'] = $data_item['weight'];
        break;
      case 'popup_subheading' :
        $new_data['popup_subheading'] = $data_item['text'];
        $new_data['popup_subheading_size'] = $data_item['size'];
        $new_data['popup_subheading_font_weight'] = $data_item['weight'];
        break;
      case 'popup_description' :
        $new_data['popup_description'] = $data_item['text'];
        $new_data['popup_description_size'] = $data_item['size'];
        $new_data['popup_description_font_weight'] = $data_item['weight'];
        break;
      case 'label_size' :
        $new_data['label_font_size'] = $data_item;
        break;
      case 'label_color' :
        $new_data['label_font_color'] = $data_item;
        break;
      case 'label_enable' :
        $new_data['marker_enable_labels'] = $data_item;
        break;
      case 'popup_open_on' :
        $new_data['popup_open_group']['open_on']      = $data_item['action'];
        $new_data['popup_open_group']['open_default'] = $data_item['default'];
        break;
      case 'popup_gallery' :
        $new_data['popup_image'] = $data_item;
        break;
      case 'popup_gallery_position' :
        $new_data['popup_image_position'] = $data_item;
        break;
      case 'popup_gallery_width' :
        $new_data['popup_image_width'] = $data_item;
        break;
      case 'point_color' :
        $new_data['marker_color'] = $data_item;
        break;
      case 'point_halo_color' :
        $new_data['marker_halo_color'] = $data_item;
        break;
      case 'dot_icon_show' :
        $new_data['picker_dot'] = $data_item;
        break;
      case 'dot_icon' :
        $new_data['dot_icon_color'] = $data_item['color'];
        $new_data['dot_icon_size']  = $data_item['size'];
        break;
      case 'dot' :
        $new_data['marker_dotcenter_color'] = $data_item['color'];
        $new_data['marker_size']            = $data_item['size'];
        break;
      case 'circle' :
        $new_data['circle_marker_color'] = $data_item['color'];
        $new_data['circle_marker_size']            = $data_item['size'];
        $new_data['circle_marker_use_category_color'] = isset($data_item['use_category_color']) ? $data_item['use_category_color'] : '';
        break;
      case 'circle_border' :
        $new_data['circle_marker_border_color'] = $data_item['color'];
        $new_data['circle_marker_border_width'] = $data_item['size'];
        $new_data['circle_marker_border_use_category_color'] = isset($data_item['use_category_color']) ? $data_item['use_category_color'] : '';
        break;
      case 'dot_border' :
        $new_data['marker_border_color'] = $data_item['color'];
        $new_data['marker_border_width'] = $data_item['size'];
        break;
      case 'dot_corner_radius' :
        $new_data['marker_corner_radius']       = $data_item['size'];
        $new_data['marker_corner_radius_units'] = $data_item['units'];
        break;
      case 'balloon_icon_show' :
        $new_data['picker'] = $data_item;
        break;
      case 'balloon_icon' :
        $new_data['balloon_icon_color'] = $data_item['color'];
        $new_data['balloon_icon_size']  = $data_item['size'];
        break;
      case 'balloon' :
        $new_data['marker_color_balloon'] = $data_item['color'];
        $new_data['marker_size_balloon']  = $data_item['size'];
        break;
      case 'balloon_border' :
        $new_data['marker_border_color_balloon'] = $data_item['color'];
        $new_data['marker_border_width_balloon'] = $data_item['size'];
        break;
      case 'balloon_dot' :
        $new_data['marker_dot_color'] = $data_item['color'];
        $new_data['marker_dot_size']  = $data_item['size'];
        break;
      case 'triangle_color' :
        $new_data['marker_color_triangle'] = $data_item;
        break;
      case 'triangle_width' :
        $new_data['marker_width_triangle'] = $data_item;
        break;
      case 'triangle_height' :
        $new_data['marker_height_triangle'] = $data_item;
        break;
      case 'custom_marker_img' :
        if ( is_numeric( $data_item ) ) {
          $data_item = wp_get_attachment_image_src( $data_item, 'full' );
          $data_item = isset( $data_item[0] ) ? $data_item[0] : $data_item;
        }
        $new_data['thumbnail_id'] = $data_item;
        break;
      case 'custom_marker_position' :
        $new_data['marker_position'] = $data_item;
        break;
      case 'custom_marker_size' :
        $new_data['marker_img_size'] = $data_item;
        break;
      case 'custom_marker_cursor' :
        $new_data['marker_cursor'] = $data_item;
        break;
      case 'point_halo_opacity' :
        $new_data['marker_halo_opacity'] = $data_item;
        break;
      default :
        $new_data[ $data_key ] = $data_item;
        break;
    }
  }

  return (object) $new_data;
}



function twerGetCustomFieldPost( int $fieldId ): array {
  $fieldData = twerGetCustomFieldAllDefaultData( $fieldId );
  $fieldType = twerGetCustomFieldType( $fieldId );
  $showName = twerGetShowNameStatusForCustomField( $fieldId );
  $nameWidth = 'yes' === $showName ? twerGetWidthFieldName( $fieldId ) : twerGetDefaultCustomFieldNameWidth();
  $defaultData = [
    'override_name' => $fieldData['override_name'] ?? '',
    'showName' => $showName,
    'key'      => twerGetCustomFieldKey( $fieldId ),
    'name'     => get_the_title( $fieldId ),
    'type'     => $fieldType
  ];
  $fieldDataBasedOfType = [];
  switch ( $fieldType ) {
    case 'text' :
      $fieldDataBasedOfType = [
        'align'         => $fieldData['align'] ?? 'left',
        'value'         => $fieldData['text'] ?? '',
        'size'          => $fieldData['size'] ?? 14,
        'weight'        => $fieldData['weight'] ?? 400,
        'marginTop'     => $fieldData['marginTop'] ?? 10,
        'marginBottom'  => $fieldData['marginBottom'] ?? 10,
        'nameWidth'     => $nameWidth,
        'outputAsTitle' => twerGetNormalMetaCheckboxValue( $fieldData['showTitle'] ?? 'no' )
      ];
      break;
	  case 'email' :
		  $fieldDataBasedOfType = [
			  'value'         => [ 'label' => $fieldData['email_label'], 'value' => $fieldData['email']]
		  ];
		  break;
	  case 'phone' :
		  $fieldDataBasedOfType = [
			  'value'         => [ 'label' => $fieldData['tel_label'], 'value' => $fieldData['tel']]
		  ];
		  break;
    case 'multiselect' :
      $values = twerGetCustomFieldMultiselectData( $fieldId );
      $filter_style = [ 'filter_style' => $fieldData['multiselect_filter_style'] ?? 'multiple' ];
      $fieldDataBasedOfType = array_merge( $values, $filter_style );

      $fieldDataBasedOfType['marginTop'] = $fieldData['marginTop'] ?? 0;
      $fieldDataBasedOfType['marginBottom'] = $fieldData['marginBottom'] ?? 0;

      break;
    case 'rating' :
      $fieldDataBasedOfType = [
        'value'        => [ 5, 4, 3, 2, 1 ],
        'defaultRate'  => $fieldData['rate'] ?? 0,
        'marginTop'    => $fieldData['marginTop'] ?? 10,
        'marginBottom' => $fieldData['marginBottom'] ?? 10,
      ];
      break;
    case 'number' :
        $histogram = false;

      if ( $fieldData['display_histogram'] ) {
        $histogram = [
          'height' => trim( $fieldData['histogram_height'] ) === '' ? 75 : (int) sanitize_text_field( $fieldData['histogram_height'] ),
          'bins'   => [
            'length'        => trim( $fieldData['histogram_bin'] ) === '' ? 50 : (int) sanitize_text_field( $fieldData['histogram_bin'] ),
            'gap'           => trim( $fieldData['histogram_bin_gap'] ) === '' ? 1 : (int) sanitize_text_field( $fieldData['histogram_bin_gap'] ),
            'border_radius' => trim( $fieldData['histogram_border_radius'] ) === '' ? 5 : (int) sanitize_text_field( $fieldData['histogram_border_radius'] ),
          ],
          'color'  => [
            'in'  => trim( $fieldData['histogram_color_in_range'] ) === '' ? '#374151' : $fieldData['histogram_color_in_range'],
            'out' => trim( $fieldData['histogram_color_out_range'] ) === '' ? '#D1D5DB' : $fieldData['histogram_color_out_range'],
          ]
        ];
      }

      $start_from_zero = isset($fieldData['start_from_zero']) ? $fieldData['start_from_zero'] : 'no';

      $fieldDataBasedOfType = [
        'prefix'       => $fieldData['prefix'] ?? '',
        'suffix'       => $fieldData['suffix'] ?? '',
        'nameWidth'    => $nameWidth,
        'value'        => $fieldData['number'] ?? 0,
        'marginTop'    => $fieldData['marginTop'] ?? 0,
        'marginBottom' => $fieldData['marginBottom'] ?? 0,
        'histogram' => $histogram,
        'start_from_zero' => twerGetNormalMetaCheckboxValue( $start_from_zero ) ?? 'no',
      ];
      break;
    case 'true_false' :
      $fieldDataBasedOfType = [
        'value'        => twerGetNormalMetaCheckboxValue( $fieldData['true_false'] ?? 'no' ),
        'marginTop'    => $fieldData['marginTop'] ?? 0,
        'marginBottom' => $fieldData['marginBottom'] ?? 0,
      ];
      break;
  }

  return apply_filters( 'twerSetCustomFieldEntry', wp_parse_args( $fieldDataBasedOfType, $defaultData ), $fieldId, $fieldData, $fieldType );
}



/**
 * Wrapper for _doing_it_wrong().
 *
 * @param string $function Function used.
 * @param string $message Message to log.
 * @param string $version Version the message was added in.
 *
 * @since  0.23
 */
function twer_doing_it_wrong( $function, $message, $version ) {
  // @codingStandardsIgnoreStart
  $message .= esc_html__( ' Backtrace: ', 'treweler' ) . wp_debug_backtrace_summary();

  if ( is_ajax() || TWER()->is_rest_api_request() ) {
    do_action( 'doing_it_wrong_run', $function, $message, $version );
    error_log( esc_html__( "{$function} was called incorrectly. {$message}. This message was added in version {$version}." ) );
  } else {
    _doing_it_wrong( $function, $message, $version );
  }
  // @codingStandardsIgnoreEnd
}


if ( ! function_exists( 'is_ajax' ) ) {

  /**
   * Is_ajax - Returns true when the page is loaded via ajax.
   *
   * @return bool
   */
  function is_ajax() {
    return function_exists( 'wp_doing_ajax' ) ? wp_doing_ajax() : defined( 'DOING_AJAX' );
  }
}

if ( ! function_exists( 'twer_clean' ) ) {
  /**
   * Clean variables using sanitize_text_field. Arrays are cleaned recursively.
   * Non-scalar values are ignored.
   *
   * @param string|array $var Data to sanitize.
   *
   * @return string|array
   */
  function twer_clean( $var ) {
    if ( is_array( $var ) ) {
      return array_map( 'twer_clean', $var );
    } else {
      return is_scalar( $var ) ? sanitize_text_field( $var ) : $var;
    }
  }
}

function twer_unique_filename_cb( $dir, $name, $ext ) {
  $time = microtime( true );
  $uniqName = wp_unique_id( 'i' . $name . $time );

  return hash( 'ripemd160', $uniqName ) . $ext;
}

if ( ! function_exists( 'twer_get_data' ) ) {
  /**
   * Parse all meta data and store it
   *
   * @param $post_id
   * @param string $prefix
   *
   * @return object
   */
  function twer_get_data( $post_id = null, $prefix = '_treweler_' ) {
    global $post;

    if ( empty( $post_id ) ) {
      $post_id = isset( $post->ID ) ? $post->ID : 0;
    }

    $post_meta = get_post_meta( $post_id );
    $meta_data = [];

    if ( 'publish' !== get_post_status( $post_id ) && 'pending' !== get_post_status( $post_id ) ) {
      return (object) $meta_data;
    }

    if ( $post_meta ) {
      foreach ( $post_meta as $meta_key => $meta_value ) {
        if ( strpos( $meta_key, $prefix ) !== false ) {

          if ( is_array( $meta_value ) && count( $meta_value ) === 1 ) {
            $meta_value = maybe_unserialize( reset( $meta_value ) );
          }
          $meta_data[ str_replace( $prefix, '', $meta_key ) ] = $meta_value;
        }
      }
    }

    return (object) $meta_data;
  }
}

/**
 * Define a constant if it is not already defined.
 *
 * @param string $name Constant name.
 * @param mixed $value Value.
 *
 * @since 1.03
 */
function twer_maybe_define_constant( $name, $value ) {
  if ( ! defined( $name ) ) {
    define( $name, $value );
  }
}

/**
 * Wrapper for nocache_headers which also disables page caching.
 *
 * @since 1.13
 */
function twer_nocache_headers() {
  TWER_Cache_Helper::set_nocache_constants();
  nocache_headers();
}

/**
 * Flushes rewrite rules when the map page (or it's children) gets saved.
 */
function flush_rewrite_rules_on_map_page_save() {
  $screen = get_current_screen();
  $screen_id = $screen ? $screen->id : '';

  // Check if this is the edit page.
  if ( 'page' !== $screen_id ) {
    return;
  }

  // Check if page is edited.
  if ( empty( $_GET['post'] ) || empty( $_GET['action'] ) || ( isset( $_GET['action'] ) && 'edit' !== $_GET['action'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
    return;
  }

  $post_id = intval( $_GET['post'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
  $setMap = get_post_meta( $post_id, '_treweler_cpt_dd_box_fullscreen', true );

  if ( ! empty( $setMap ) ) {
    do_action( 'treweler_flush_rewrite_rules' );
  }
}

add_action( 'admin_footer', 'flush_rewrite_rules_on_map_page_save' );


if ( ! function_exists( 'twer_get_meta' ) ) {
  /**
   * Get meta data
   *
   * @param string $meta_name
   * @param string|int $post_id
   * @param string $prefix
   *
   * @return mixed
   */
  function twer_get_meta( string $meta_name, int $post_id = 0, $default = '' ) {
    $value = get_post_meta( $post_id, '_treweler_' . $meta_name, true );
    if ( $value === '' || is_null( $value ) ) {
      $value = $default;
    }

    return $value;
  }
}


if ( ! function_exists( 'twer_get_api_key' ) ) {
  /**
   * Get Mapbox API key
   *
   * @return mixed
   */
  function twer_get_api_key() {
    $option = get_option( 'treweler' );

    return isset( $option['api_key'] ) ? $option['api_key'] : '';
  }
}

if ( ! function_exists( 'twer_is_valid_apikey' ) ) {
  /**
   * Check if current API key is valid
   *
   * @return bool
   */
  function twer_is_valid_apikey() {
    $option = get_option( 'treweler' );

    return empty( $option['api_key_invalid'] );
  }
}

if ( ! function_exists( 'twer_minify_html_markup' ) ) {
  /**
   * Minify HTML markup
   *
   * @param $text
   *
   * @return string|string[]|null
   */
  function twer_minify_html_markup( $text ) {
    $search = array(
      '/\>[^\S ]+/s',     // strip whitespaces after tags, except space
      '/[^\S ]+\</s',     // strip whitespaces before tags, except space
      '/(\s)+/s',         // shorten multiple whitespace sequences
      '/<!--(.|\s)*?-->/' // Remove HTML comments
    );

    $replace = array(
      '>',
      '<',
      '\\1',
      ''
    );

    return preg_replace( $search, $replace, $text );
  }
}

if ( ! function_exists( 'twer_fix_html_markup' ) ) {
  /**
   * Fix HTML markup
   *
   * @param $text
   *
   * @return string|string[]
   */
  function twer_fix_html_markup( $text ) {
    $tagstack = array();
    $stacksize = 0;
    $tagqueue = '';
    $newtext = '';
    // Known single-entity/self-closing tags.
    $single_tags = array(
      'area',
      'base',
      'basefont',
      'br',
      'col',
      'command',
      'embed',
      'frame',
      'hr',
      'img',
      'input',
      'isindex',
      'link',
      'meta',
      'param',
      'source'
    );
    // Tags that can be immediately nested within themselves.
    $nestable_tags = array( 'blockquote', 'div', 'object', 'q', 'span' );

    // WP bug fix for comments - in case you REALLY meant to type '< !--'.
    $text = str_replace( '< !--', '<    !--', $text );
    // WP bug fix for LOVE <3 (and other situations with '<' before a number).
    $text = preg_replace( '#<([0-9]{1})#', '&lt;$1', $text );

    /**
     * Matches supported tags.
     * To get the pattern as a string without the comments paste into a PHP
     * REPL like `php -a`.
     *
     * @see https://html.spec.whatwg.org/#elements-2
     * @see https://w3c.github.io/webcomponents/spec/custom/#valid-custom-element-name
     * @example
     * ~# php -a
     * php > $s = [paste copied contents of expression below including parentheses];
     */
    $tag_pattern = (
      '#<' . // Start with an opening bracket.
      '(/?)' . // Group 1 - If it's a closing tag it'll have a leading slash.
      '(' . // Group 2 - Tag name.
      // Custom element tags have more lenient rules than HTML tag names.
      '(?:[a-z](?:[a-z0-9._]*)-(?:[a-z0-9._-]+)+)' .
      '|' .
      // Traditional tag rules approximate HTML tag names.
      '(?:[\w:]+)' .
      ')' .
      '(?:' .
      // We either immediately close the tag with its '>' and have nothing here.
      '\s*' .
      '(/?)' . // Group 3 - "attributes" for empty tag.
      '|' .
      // Or we must start with space characters to separate the tag name from the attributes (or whitespace).
      '(\s+)' . // Group 4 - Pre-attribute whitespace.
      '([^>]*)' . // Group 5 - Attributes.
      ')' .
      '>#' // End with a closing bracket.
    );

    while ( preg_match( $tag_pattern, $text, $regex ) ) {
      $full_match = $regex[0];
      $has_leading_slash = ! empty( $regex[1] );
      $tag_name = $regex[2];
      $tag = strtolower( $tag_name );
      $is_single_tag = in_array( $tag, $single_tags, true );
      $pre_attribute_ws = isset( $regex[4] ) ? $regex[4] : '';
      $attributes = trim( isset( $regex[5] ) ? $regex[5] : $regex[3] );
      $has_self_closer = '/' === substr( $attributes, - 1 );

      $newtext .= $tagqueue;

      $i = strpos( $text, $full_match );
      $l = strlen( $full_match );

      // Clear the shifter.
      $tagqueue = '';
      if ( $has_leading_slash ) { // End tag.
        // If too many closing tags.
        if ( $stacksize <= 0 ) {
          $tag = '';
          // Or close to be safe $tag = '/' . $tag.

          // If stacktop value = tag close value, then pop.
        } elseif ( $tagstack[ $stacksize - 1 ] === $tag ) { // Found closing tag.
          $tag = '</' . $tag . '>'; // Close tag.
          array_pop( $tagstack );
          $stacksize --;
        } else { // Closing tag not at top, search for it.
          for ( $j = $stacksize - 1; $j >= 0; $j -- ) {
            if ( $tagstack[ $j ] === $tag ) {
              // Add tag to tagqueue.
              for ( $k = $stacksize - 1; $k >= $j; $k -- ) {
                $tagqueue .= '</' . array_pop( $tagstack ) . '>';
                $stacksize --;
              }
              break;
            }
          }
          $tag = '';
        }
      } else { // Begin tag.
        if ( $has_self_closer ) { // If it presents itself as a self-closing tag...
          // ...but it isn't a known single-entity self-closing tag, then don't let it be treated as such
          // and immediately close it with a closing tag (the tag will encapsulate no text as a result).
          if ( ! $is_single_tag ) {
            $attributes = trim( substr( $attributes, 0, - 1 ) ) . "></$tag";
          }
        } elseif ( $is_single_tag ) { // Else if it's a known single-entity tag but it doesn't close itself, do so.
          $pre_attribute_ws = ' ';
          $attributes .= '/';
        } else { // It's not a single-entity tag.
          // If the top of the stack is the same as the tag we want to push, close previous tag.
          if ( $stacksize > 0 && ! in_array( $tag, $nestable_tags,
              true ) && $tagstack[ $stacksize - 1 ] === $tag ) {
            $tagqueue = '</' . array_pop( $tagstack ) . '>';
            $stacksize --;
          }
          $stacksize = array_push( $tagstack, $tag );
        }

        // Attributes.
        if ( $has_self_closer && $is_single_tag ) {
          // We need some space - avoid <br/> and prefer <br />.
          $pre_attribute_ws = ' ';
        }

        $tag = '<' . $tag . $pre_attribute_ws . $attributes . '>';
        // If already queuing a close tag, then put this tag on too.
        if ( ! empty( $tagqueue ) ) {
          $tagqueue .= $tag;
          $tag = '';
        }
      }
      $newtext .= substr( $text, 0, $i ) . $tag;
      $text = substr( $text, $i + $l );
    }

    // Clear tag queue.
    $newtext .= $tagqueue;

    // Add remaining text.
    $newtext .= $text;

    while ( $x = array_pop( $tagstack ) ) {
      $newtext .= '</' . $x . '>'; // Add remaining tags to close.
    }

    // WP fix for the bug with HTML comments.
    $newtext = str_replace( '< !--', '<!--', $newtext );
    $newtext = str_replace( '<    !--', '< !--', $newtext );

    return $newtext;
  }
}


if ( ! function_exists( 'twer_is_map_in_page' ) ) {

  /**
   * Is_map_on_page - Returns true when viewing the full screen map page OR iframe map.
   *
   * @param string $id
   *
   * @return bool
   */
  function twer_is_map_in_page( $id = null ) {
    return twer_is_map_fullscreen( $id ) || twer_is_map_iframe();
  }
}

if ( ! function_exists( 'twer_is_map_fullscreen' ) ) {
  /**
   * Check if current map is fullscreen in show on single page
   *
   * @param null $id
   *
   * @return bool
   */
  function twer_is_map_fullscreen( $id = null ) {
    if ( ! $id ) {
      $id = get_the_ID();
    }
    $fs_meta = get_post_meta( $id, '_treweler_cpt_dd_box_fullscreen', true );

    return ( trim( $fs_meta ) !== '' && $fs_meta > 0 );
  }
}

if ( ! function_exists( 'twer_get_map_id' ) ) {
  /**
   * Get showed current Map ID
   *
   * @return int
   */
  function twer_get_map_id(): int {
    $map_id = 0;
    if ( twer_is_map_iframe() ) {
      $map_id = twer_get_iframe_map_id();
    } else {
      $map_id = get_post_meta( get_the_ID(), '_treweler_cpt_dd_box_fullscreen', true );
    }

    return (int) $map_id;
  }
}

if ( ! function_exists( 'twer_hex_to_rgb' ) ) {
  /**
   * Convert HEX color to RGB(A)
   *
   * @param      $hex_color
   * @param bool $normal
   * @param int $opacity
   *
   * @return array|string
   */
  function twer_hex_to_rgb( $hex_color, $normal = false, $opacity = 1 ) {
    $hex_color = $hex_color['0'] !== '#' ? '#' . $hex_color : $hex_color;
    $hex_int = hexdec( ltrim( sanitize_hex_color( $hex_color ), '#' ) );
    $rgb = array(
      'red'   => 0xFF & ( $hex_int >> 0x10 ),
      'green' => 0xFF & ( $hex_int >> 0x8 ),
      'blue'  => 0xFF & $hex_int
    );
    if ( $normal ) {
      $opacity_value = is_numeric( $opacity ) ? $opacity : 1;
      $rgb = 'rgba(' . implode( ',', array_values( $rgb ) ) . ',' . $opacity_value . ')';
    }

    return $rgb;
  }
}


if ( ! function_exists( 'twer_is_map_iframe' ) ) {
  /**
   * Check if current map show via ONLY iframe
   *
   * @return bool
   */
  function twer_is_map_iframe() {
    $params = twer_get_iframe_params();
    $is_iframe = ! empty( $params['tw'] ) ? $params['tw'] : '';

    return $is_iframe === 'iframe';
  }
}


if ( ! function_exists( 'twer_get_iframe_params' ) ) {
  /**
   * Get all shortcode iframe params via GET request
   *
   * @return array
   */
  function twer_get_iframe_params() {
    $params = [];
    if ( ! empty( $_GET ) ) {
      foreach ( $_GET as $key => $value ) {
        if ( strpos( $key, 'tw' ) !== false ) {
          $params[ str_replace( 'twer-', '', $key ) ] = $value;
        }
      }
    }

    return $params;
  }
}

if ( ! function_exists( 'twer_get_iframe_map_id' ) ) {
  /**
   * Get map id from iframe shortcode
   *
   * @return mixed|string
   */
  function twer_get_iframe_map_id() {
    $params = twer_get_iframe_params();

    return ! empty( $params['map-id'] ) ? $params['map-id'] : '';
  }
}


if ( ! function_exists( 'twer_load_template' ) ) {
  /**
   * Loads template from `treweler` child/main theme folder, if not exist from - PLUGIN_NAME/includes/ path
   *
   * @param null $file
   *
   * @return string
   */
  function twer_load_template( $file = null ) {
    $file_path = get_theme_file_path( 'treweler/' . $file );

    return file_exists( $file_path ) ? $file_path : untrailingslashit( plugin_dir_path( TWER_PLUGIN_FILE ) ) . '/includes/' . $file;
  }
}

if ( ! function_exists( 'twer_get_categories' ) ) {
  /**
   * Get Category List by Post ID
   *
   * @return mixed
   */
  function twer_get_categories( $post_id, $encode = true ) {
    $mask_results = [];
    $terms = get_the_terms( $post_id, 'map-category' );
    $i = 0;

    if ( isset( $terms ) && is_array( $terms ) ) {
      foreach ( $terms as $t ) {
        $mask_results[ $i ]['id'] = $t->term_id;
        $mask_results[ $i ]['name'] = $t->name;
        $mask_results[ $i ]['slug'] = $t->slug;
        $i ++;
      }
    } else {
      return 0;
    }


    if ( $encode ) {
      return htmlspecialchars( json_encode( $mask_results ), ENT_QUOTES, 'UTF-8' );
    }

    return $mask_results;

  }
}

if ( ! function_exists( 'twer_build_category_classes' ) ) {
  /**
   * Build Category Classes
   *
   * @return mixed
   */
  function twer_build_category_classes( $post_id, $selector = 'id', $separator = ' ' ) {

    if ( $post_id === 0 ) {
      return implode( $separator, [ 'twer-no-category' ] );
    }

    $cat = twer_get_categories( $post_id, false );

    if ( $cat >= 1 ) {
      $ids = [ 'twer-has-category' ];
      foreach ( $cat as $c ) {
        $ids[] = 'category-' . $c[ $selector ];
      }
    } else {
      $ids = [ 'twer-no-category' ];
    }


    return implode( $separator, $ids );
  }
}

if ( ! function_exists( 'twer_get_categories_ids' ) ) {
  /**
   * Get categories id's
   *
   * @return mixed
   */
  function twer_get_categories_ids( $post_id, $selector = 'id', $format = 'json' ) {

    $ids = [];
    if ( $post_id === 0 ) {
      return '';
    }

    $cat = twer_get_categories( $post_id, false );

    if ( $cat >= 1 ) {
      foreach ( $cat as $c ) {
        $ids[] = $c[ $selector ];
      }
    }


    return $format === 'array' ? $ids : wp_json_encode( $ids );
  }
}

if ( ! function_exists( 'wp_dropdown_cpt' ) ) {
  function wp_dropdown_cpt( $args = '' ) {

    $defaults = array(
      'show_option_all'       => esc_html__( "Show All Maps", 'treweler' ),
      'numberposts'           => - 1,
      'category'              => 0,
      'orderby'               => 'title',
      'order'                 => 'ASC',
      'include'               => array(),
      'exclude'               => array(),
      'meta_key'              => '',
      'meta_value'            => '',
      'post_type'             => 'map',
      'suppress_filters'      => true,
      'depth'                 => 0,
      'child_of'              => 0,
      'selected'              => 0,
      'echo'                  => 1,
      'name_filter'           => 'map_filter',
      'id'                    => '',
      'class'                 => '',
      'show_option_none'      => '',
      'show_option_no_change' => '',
      'option_none_value'     => '',
      'value_field'           => 'ID',
    );

    $parsed_args = wp_parse_args( $args, $defaults );

    $cpts = get_posts( array(
      'category'         => 0,
      'orderby'          => 'title',
      'order'            => 'ASC',
      'post__in'         => $parsed_args['include'],
      'exclude'          => array(),
      'post_type'        => $parsed_args['post_type'],
      'post_status'      => 'publish',
      'meta_key'         => '',
      'meta_value'       => '',
      'posts_per_page'   => $parsed_args['numberposts'],
      'suppress_filters' => $parsed_args['suppress_filters'],
    ) );

    // bypass if post__in parameter exist
    $cache_name = sanitize_title( 'twer_cpt_' . $parsed_args['post_type'] . '__list' );
    if ( ! isset( $parsed_args['include'] ) || isset( $_GET['post_type'] ) || isset( $_GET['map_filter'] ) ) {
      if ( isset( $cpts ) && is_array( $cpts ) ) {
        if ( count( $cpts ) >= 1 ) {
          set_transient( $cache_name, $cpts, 3500 );
        }
      }
      $cpts = get_transient( $cache_name );
    }

    $output = '';
    // Back-compat with old system where both id and name were based on $name argument.
    if ( empty( $parsed_args['id'] ) ) {
      $parsed_args['id'] = $parsed_args['name_filter'];
    }

    //if ( ! empty( $cpts ) ) {
    $class = '';
    if ( ! empty( $parsed_args['class'] ) ) {
      $class = " class='" . esc_attr( $parsed_args['class'] ) . "'";
    }
    $selected = ( '0' === (string) $parsed_args['selected'] ) ? " selected='selected'" : '';

    $output = "<select name='" . esc_attr( $parsed_args['name_filter'] ) . "'" . $class . " id='" . esc_attr( $parsed_args['id'] ) . "'>\n";
    if ( $parsed_args['show_option_all'] ) {
      $output .= "\t<option value='0'$selected>" . $parsed_args['show_option_all'] . "</option>\n";
    }

    if ( $parsed_args['show_option_no_change'] ) {
      $output .= "\t<option value=\"-1\"$selected>" . $parsed_args['show_option_no_change'] . "</option>\n";
    }
    if ( $parsed_args['show_option_none'] ) {
      $output .= "\t<option value=\"" . esc_attr( $parsed_args['option_none_value'] ) . '$selected">' . $parsed_args['show_option_none'] . "</option>\n";
    }
    $output .= walk_page_dropdown_tree( $cpts, $parsed_args['depth'], $parsed_args );
    $output .= "</select>\n";
    //}

    $html = $output;

    if ( $parsed_args['echo'] ) {
      echo $html;
    }

    return $html;
  }
}


/**
 * Isset and set default value if data empty or not valid
 *
 * @var $type string | array  | int | boolean
 * @var $return string boolean |
 */
if ( ! function_exists( 'twer_isset' ) ) {
  function twer_isset( $var = "", $default = false, $return = 'boolean', $type = 'array' ) {
    if ( $type === 'array' && is_array( $var ) ) {
      if ( isset( $var[0] ) ) {
        if ( $return === 'boolean' ) {
          return true;
        } else {
          return $var;
        }

      } else {
        return false;
      }
    } else {
      return $default;
    }

  }
}
/**
 * Internal Debugging Tools
 */

if ( ! function_exists( 'twer_write_log' ) ) {

  function twer_write_log( $log ) {
    if ( true === WP_DEBUG ) {
      if ( is_array( $log ) || is_object( $log ) ) {
        error_log( print_r( $log, true ) );
      } else {
        error_log( $log );
      }
    }
  }

}

if ( ! function_exists( 'twer_untrash_post_status' ) ) {
  /**
   * Remove trash status for some CPT
   *
   * @param $new_status
   * @param $post_id
   * @param $previous_status
   *
   * @return mixed|string
   */
  function twer_untrash_post_status( $new_status, $post_id, $previous_status ) {
    $post_type = get_post_type( $post_id );
    if ( $post_type === 'twer-custom-fields' || $post_type === 'twer-templates' || $post_type === 'treweler-import' ) {
      $new_status = 'publish';
    }

    return $new_status;
  }

  add_filter( 'wp_untrash_post_status', 'twer_untrash_post_status', 3, 10 );
}

if ( ! function_exists( 'twer_implode_r' ) ) {
  /**
   * Improved recursive function
   *
   * @param $glue
   * @param array $arr
   *
   * @return string
   */
  function twer_implode_r( $glue, array $arr ) {
    $ret = '';

    foreach ( $arr as $piece ) {
      if ( is_array( $piece ) ) {
        $ret .= $glue . twer_implode_r( $glue, $piece );
      } else {
        $ret .= $glue . $piece;
      }
    }

    return $ret;
  }
}

if ( ! function_exists( 'twer_get_marker_styles' ) ) {
  function twer_get_marker_styles( $post_id ) {
    $meta_data = twer_get_data( $post_id );
    $marker_size_default = get_post_meta( $post_id, '_treweler_marker_icon_size', true );
    $marker_styles = [];
    $need_fields = [
      'marker_style'       => 'default',
      'point_color'        => '#4b7715',
      'point_halo_color'   => '#ffffff',
      'point_halo_opacity' => '0.5',
      'circle'             => [
        'color' => '#f44336',
        'size'  => '5',
        'use_category_color' => false,
      ],
      'circle_border'      => [
        'color' => '#fff',
        'size'  => '5',
        'use_category_color' => false,
      ],

      'dot_icon_show'                    => false,
      'dot_icon_picker'                  => '',
      'dot_icon'                         => [
        'color' => '#ffffff',
        'size'  => '15',
      ],
      'dot'                              => [
        'color' => '#4b7715',
        'size'  => '12',

      ],
      'dot_border'                       => [
        'color' => '#ffffff',
        'size'  => '0',
      ],
      'dot_corner_radius'                => [
        'size'  => '50',
        'units' => '%'
      ],
      'balloon_icon_show'                => false,
      'balloon_icon_picker'              => '',
      'balloon_icon'                     => [
        'color' => '#ffffff',
        'size'  => '15',
      ],
      'balloon'                          => [
        'color' => '#4b7715',
        'size'  => '18',
      ],
      'balloon_border'                   => [
        'color' => '#4b7715',
        'size'  => '4',
      ],
      'balloon_dot'                      => [
        'color' => '#ffffff',
        'size'  => '8',
      ],
      'triangle_color'                   => '#4b7715',
      'triangle_width'                   => '12',
      'triangle_height'                  => '10',
      'custom_marker_img'                => '',
      'custom_marker_position'           => 'center',
      'custom_marker_size'               => '42',
      'custom_marker_cursor'             => 'pointer',
      'custom_marker_image_file'         => '',
      'custom_marker_use_category_image' => false,
      'custom_marker_image_position'     => 'center',
      'custom_marker_image_size'         => 1,
      'custom_marker_image_cursor'       => 'pointer'
    ];


    foreach ( $need_fields as $key => $default_value ) {
      $value = isset( $meta_data->{$key} ) ? $meta_data->{$key} : '';


      if ( empty( $value ) && ! is_numeric( $value ) && ! is_bool( $value ) && ! is_array( $value ) ) {
        $value = $default_value;
      }

      if ( is_array( $value ) ) {
        foreach ( $value as $value_child_key => $value_child ) {
          if ( empty( $value_child ) && ! is_numeric( $value_child ) && ! is_bool( $value_child ) && ! is_array( $value_child ) ) {
            $default_value_child = isset( $default_value[ $value_child_key ] ) ? $default_value[ $value_child_key ] : '';
            $value[ $value_child_key ] = $default_value_child;
          }
        }
      }

      $marker_styles[ $key ] = $value;
    }


    if ( is_numeric( $marker_styles['custom_marker_img'] ) ) {
      $data_item = wp_get_attachment_image_src( $marker_styles['custom_marker_img'], 'full' );
      $marker_styles['custom_marker_img'] = isset( $data_item[0] ) ? $data_item[0] : $data_item;
    }


    if ( is_numeric( $marker_styles['custom_marker_image_file'] ) ) {
      $data_item = wp_get_attachment_image_src( $marker_styles['custom_marker_image_file'], 'full' );
      $marker_styles['custom_marker_image_file'] = isset( $data_item[0] ) ? $data_item[0] : $data_item;

      $marker_styles['custom_marker_image_size_calc'] = [
        'width'  => isset( $data_item[1] ) ? $data_item[1] : '',
        'height' => isset( $data_item[2] ) ? $data_item[2] : '',
      ];
    }


    $marker_styles['custom_marker_size_default'] = $marker_size_default;

    return $marker_styles;
  }
}

if ( ! function_exists( 'twer_map_has_shapes' ) ) {
  /**
   * Detect if map has any shape
   *
   * @param int $map_id
   *
   * @return bool
   */
  function twer_map_has_shapes( int $map_id ) {
    global $post;
    $map_has_shapes = false;

    $tmp_post = $post;
    $shapes = get_posts( [
      'posts_per_page' => - 1,
      'numberposts'    => - 1,
      'post_type'      => 'twer-shapes',
    ] );
    foreach ( $shapes as $post ) {
      setup_postdata( $post );
      $shape_id = get_the_ID();

      $maps_ids = get_post_meta( $shape_id, '_treweler_map_id', true );

      if ( ! empty( $maps_ids ) && is_array( $maps_ids ) ) {
        $maps_ids = array_map( static function( $value ) {
          return (int) $value;
        }, $maps_ids );

        if ( in_array( $map_id, $maps_ids, true ) ) {
          $map_has_shapes = true;
          break;
        }
      }
    }

    $post = $tmp_post;

    return $map_has_shapes;
  }
}

if ( ! function_exists( 'twer_map_has_routes' ) ) {
  /**
   * Detect if map has any route
   *
   * @param int $map_id
   *
   * @return bool
   */
  function twer_map_has_routes( int $map_id ) {
    global $post;
    $map_has_routes = false;

    $tmp_post = $post;
    $routes = get_posts( [
      'posts_per_page' => - 1,
      'numberposts'    => - 1,
      'post_type'      => 'route',
    ] );
    foreach ( $routes as $post ) {
      setup_postdata( $post );
      $route_id = get_the_ID();

      $maps_ids = get_post_meta( $route_id, '_treweler_route_map_id', true );

      if ( ! empty( $maps_ids ) ) {
        if ( ! is_array( $maps_ids ) ) {
          $maps_ids = [ $maps_ids ];
        }

        $maps_ids = array_map( static function( $value ) {
          return (int) $value;
        }, $maps_ids );

        if ( in_array( $map_id, $maps_ids, true ) ) {
          $map_has_routes = true;
          break;
        }
      }
    }

    $post = $tmp_post;

    return $map_has_routes;
  }
}


function twerGetAllPublishedMaps() {
  $allMapsForOutput = [];

  $allMaps = get_posts( apply_filters( 'treweler_get_all_published_maps', [
    'post_type'      => 'map',
    'post_status'    => 'publish',
    'posts_per_page' => - 1,
    'orderby'        => 'title',
    'order'          => 'ASC',
    'fields'         => 'ids'
  ] ) );

  if ( ! empty( $allMaps ) ) {
    foreach ( $allMaps as $mapId ) {
      $allMapsForOutput[ $mapId ] = get_the_title( $mapId );
    }
  }

  return $allMapsForOutput;
}

function twerGetAllPublishedMarkersIds() {
  return get_posts( apply_filters( 'treweler_get_all_published_markers_ids', [
    'post_type'      => 'marker',
    'post_status'    => 'publish',
    'posts_per_page' => - 1,
    'fields'         => 'ids'
  ] ) );
}

function twerGetAllPublishedCustomFields(): array {
  return get_posts( [
    'post_status'    => 'publish',
    'post_type'      => 'twer-custom-fields',
    'numberposts'    => - 1,
    'posts_per_page' => - 1,
    'order'          => 'ASC',
    'fields'         => 'ids'
  ] );

}

/**
 * Locate a template and return the path for inclusion.
 * This is the load order:
 * yourtheme/$template_path/$template_name
 * yourtheme/$template_name
 * $default_path/$template_name
 *
 * @param string $template_name Template name.
 * @param string $template_path Template path. (default: '').
 * @param string $default_path Default path. (default: '').
 *
 * @return string
 */
function twer_locate_template( $template_name, $template_path = '', $default_path = '' ) {
  if ( ! $template_path ) {
    $template_path = TWER()->template_path();
  }

  if ( ! $default_path ) {
    $default_path = TWER()->plugin_path() . '/templates/';
  }

  // Look within passed path within the theme - this is priority.
  if ( false !== strpos( $template_name, 'map-category' ) ) {
    $cs_template = str_replace( '_', '-', $template_name );
    $template = locate_template(
      array(
        trailingslashit( $template_path ) . $cs_template,
        $cs_template,
      )
    );
  }

  if ( empty( $template ) ) {
    $template = locate_template(
      array(
        trailingslashit( $template_path ) . $template_name,
        $template_name,
      )
    );
  }

  // Get default template/.
  if ( ! $template || TWER_TEMPLATE_DEBUG_MODE ) {
    if ( empty( $cs_template ) ) {
      $template = $default_path . $template_name;
    } else {
      $template = $default_path . $cs_template;
    }
  }

  // Return what we found.
  return apply_filters( 'treweler_locate_template', $template, $template_name, $template_path );
}

/**
 * Given a path, this will convert any of the subpaths into their corresponding tokens.
 *
 * @param string $path The absolute path to tokenize.
 * @param array $path_tokens An array keyed with the token, containing paths that should be replaced.
 *
 * @return string The tokenized path.
 * @since 1.13
 */
function twer_tokenize_path( $path, $path_tokens ) {
  // Order most to least specific so that the token can encompass as much of the path as possible.
  uasort(
    $path_tokens,
    function( $a, $b ) {
      $a = strlen( $a );
      $b = strlen( $b );

      if ( $a > $b ) {
        return - 1;
      }

      if ( $b > $a ) {
        return 1;
      }

      return 0;
    }
  );

  foreach ( $path_tokens as $token => $token_path ) {
    if ( 0 !== strpos( $path, $token_path ) ) {
      continue;
    }

    $path = str_replace( $token_path, '{{' . $token . '}}', $path );
  }

  return $path;
}

/**
 * Fetches an array containing all of the configurable path constants to be used in tokenization.
 *
 * @return array The key is the define and the path is the constant.
 */
function twer_get_path_define_tokens() {
  $defines = array(
    'ABSPATH',
    'WP_CONTENT_DIR',
    'WP_PLUGIN_DIR',
    'WPMU_PLUGIN_DIR',
    'PLUGINDIR',
    'WP_THEME_DIR',
  );

  $path_tokens = array();
  foreach ( $defines as $define ) {
    if ( defined( $define ) ) {
      $path_tokens[ $define ] = constant( $define );
    }
  }

  return apply_filters( 'treweler_get_path_define_tokens', $path_tokens );
}

/**
 * Add a template to the template cache.
 *
 * @param string $cache_key Object cache key.
 * @param string $template Located template.
 *
 * @since 1.12
 */
function twer_set_template_cache( $cache_key, $template ) {
  wp_cache_set( $cache_key, $template, 'treweler' );

  $cached_templates = wp_cache_get( 'cached_templates', 'treweler' );
  if ( is_array( $cached_templates ) ) {
    $cached_templates[] = $cache_key;
  } else {
    $cached_templates = array( $cache_key );
  }

  wp_cache_set( 'cached_templates', $cached_templates, 'treweler' );
}

/**
 * Given a tokenized path, this will expand the tokens to their full path.
 *
 * @param string $path The absolute path to expand.
 * @param array $path_tokens An array keyed with the token, containing paths that should be expanded.
 *
 * @return string The absolute path.
 * @since 1.13
 */
function twer_untokenize_path( $path, $path_tokens ) {
  foreach ( $path_tokens as $token => $token_path ) {
    $path = str_replace( '{{' . $token . '}}', $token_path, $path );
  }

  return $path;
}

/**
 * Get other templates (e.g. map elements) passing attributes and including the file.
 *
 * @param string $template_name Template name.
 * @param array $args Arguments. (default: array).
 * @param string $template_path Template path. (default: '').
 * @param string $default_path Default path. (default: '').
 */
function twer_get_template( $template_name, $args = array(), $template_path = '', $default_path = '' ) {


  $cache_key = sanitize_key( implode( '-', array( 'template', $template_name, $template_path, $default_path, TWER_VERSION ) ) );
  $template = (string) wp_cache_get( $cache_key, 'treweler' );

  if ( ! $template ) {
    $template = twer_locate_template( $template_name, $template_path, $default_path );

    // Don't cache the absolute path so that it can be shared between web servers with different paths.
    $cache_path = twer_tokenize_path( $template, twer_get_path_define_tokens() );

    twer_set_template_cache( $cache_key, $cache_path );
  } else {
    // Make sure that the absolute path to the template is resolved.
    $template = twer_untokenize_path( $template, twer_get_path_define_tokens() );
  }

  // Allow 3rd party plugin filter template file from their plugin.
  $filter_template = apply_filters( 'twer_get_template', $template, $template_name, $args, $template_path, $default_path );

  if ( $filter_template !== $template ) {
    if ( ! file_exists( $filter_template ) ) {
      /* translators: %s template */
      twer_doing_it_wrong( __FUNCTION__, sprintf( __( '%s does not exist.', 'treweler' ), '<code>' . $filter_template . '</code>' ), '1.13' );

      return;
    }
    $template = $filter_template;
  }


  $action_args = array(
    'template_name' => $template_name,
    'template_path' => $template_path,
    'located'       => $template,
    'args'          => $args,
  );

  if ( ! empty( $args ) && is_array( $args ) ) {
    if ( isset( $args['action_args'] ) ) {
      twer_doing_it_wrong(
        __FUNCTION__,
        __( 'action_args should not be overwritten when calling twer_get_template.', 'treweler' ),
        '3.6.0'
      );
      unset( $args['action_args'] );
    }
    extract( $args ); // @codingStandardsIgnoreLine
  }

  do_action( 'treweler_before_template_part', $action_args['template_name'], $action_args['template_path'], $action_args['located'], $action_args['args'] );

  include $action_args['located'];

  do_action( 'treweler_after_template_part', $action_args['template_name'], $action_args['template_path'], $action_args['located'], $action_args['args'] );
}

if ( ! function_exists( 'twerGetAbsPathForUploadsFile' ) ) {
  /**
   * Retrieves the absolute file path for an uploaded file in WordPress.
   * This function takes a relative or absolute path and transforms it into
   * an absolute path that points to the WordPress upload directory.
   * It normalizes various types of paths to generate a consistent absolute path.
   *
   * @param string $path The relative or absolute path to the file. Examples of path:
   * - 'https://example.com/wp-content/uploads/1993/07/scrubs.png'
   * - 'uploads/1993/07/scrubs.png'
   * - '/uploads/1993/07/scrubs.png'
   * - 'example.com/wp-content/uploads/1993/07/scrubs.png'
   * - 'www.example.com/wp-content/uploads/1993/07/scrubs.png'
   *
   * @return string        The absolute path to the file in the WordPress upload directory.
   * @author Aisconverse
   * @version 1.14
   */
  function twerGetAbsPathForUploadsFile( string $path ): string {

    $upload_dir = wp_upload_dir( null, false );

    return rtrim( $upload_dir['basedir'], '/' ) . '/' . twerCleanUploadsFilePath( $path );
  }
}

function twerCleanUploadsFilePath( string $path ): string {
  $pattern = '/^.*?uploads\//';
  if ( preg_match( $pattern, $path ) ) {
    $path = preg_replace( $pattern, '', $path );
  }

  return $path;
}

function twerGetUploadsFileUrlFromPath( string $path ): string {
  $upload_dir = wp_upload_dir( null, false );
  $base_url = $upload_dir['baseurl'];

  return trailingslashit( $base_url ) . ltrim( twerCleanUploadsFilePath( $path ), '/' );
}

function twerGetUploadsFileIdFromPath( string $path ): int {
  return attachment_url_to_postid( twerGetUploadsFileUrlFromPath( $path ) );
}


/**
 * Wrapper for set_time_limit to see if it is enabled.
 *
 * @param int $limit Time limit.
 *
 * @since 1.14
 */
function twer_set_time_limit( $limit = 0 ) {
  if ( function_exists( 'set_time_limit' ) && false === strpos( ini_get( 'disable_functions' ), 'set_time_limit' ) && ! ini_get( 'safe_mode' ) ) { // phpcs:ignore PHPCompatibility.IniDirectives.RemovedIniDirectives.safe_modeDeprecatedRemoved
    @set_time_limit( $limit ); // @codingStandardsIgnoreLine
  }
}


function twerYieldLoop( $array ) {
  foreach ( $array as $value ) {
    yield $value;
  }
}

function twer_get_sql_query_for_markers_for_map( int $mapId ) {
  global $wpdb;
  $prefix = '_treweler_';

  return $wpdb->prepare(
    "SELECT * FROM {$wpdb->posts} p
         LEFT JOIN {$wpdb->postmeta} pm1 ON p.ID = pm1.post_id AND pm1.meta_key = %s
         LEFT JOIN {$wpdb->postmeta} pm2 ON p.ID = pm2.post_id AND pm2.meta_key = %s
         WHERE p.post_type = 'marker'
         AND p.post_status = 'publish'
         AND (pm1.meta_value = %s OR pm2.meta_value LIKE %s)
         ORDER BY p.menu_order DESC, p.post_date DESC",
    $prefix . 'marker_map_id',
    $prefix . 'marker_map_id',
    $mapId,
    '%' . $wpdb->esc_like( serialize( (string) $mapId ) ) . '%'
  );
}

function twer_get_all_markers_ids(): array {
  return get_posts( [
    'post_type'      => 'marker',
    'post_status'    => 'publish',
    'fields'         => 'ids',
    'posts_per_page' => - 1,
  ] );
}

function twer_get_all_maps_ids(): array {
  return get_posts( [
    'post_type'      => 'map',
    'post_status'    => 'publish',
    'fields'         => 'ids',
    'posts_per_page' => - 1,
  ] );
}

function twer_get_markers_ids_for_map( int $map_id, array $args = [] ): array {

  $markers_ids = get_posts( apply_filters( 'twer_set_markers_args_query_ids_for_map', wp_parse_args( $args, [
    'post_type'      => 'marker',
    'post_status'    => 'publish',
    'fields'         => 'ids',
    'posts_per_page' => - 1,
    'meta_query'     => [
      'relation' => 'OR',
      [
        'key'     => TWER_META_PREFIX . 'marker_map_id',
        'value'   => $map_id,
        'compare' => '='
      ],
      [
        'key'     => TWER_META_PREFIX . 'marker_map_id',
        'value'   => serialize( strval( $map_id ) ),
        'compare' => 'LIKE'
      ]
    ]
  ] ) ) );

  return apply_filters( 'twer_set_markers_ids_for_map', $markers_ids, $map_id, $args );
}


function twer_get_store_locator_cards_data( $mapId, array $args = [] ) {
  $category = $args['category'] ?? '';
  $cache = $args['cache'] ?? false;

  $mapMarkers = twer_get_markers_ids_for_map( $mapId );
  $markersData = [];
  if ( ! empty( $mapMarkers ) ) {

    foreach ( $mapMarkers as $mapMarkerId ) {

      if ( ! empty( $category ) && ! has_term( $category, 'map-category', $mapMarkerId ) ) {
        continue;
      }

      if ( $cache ) {
        $marker_feature_meta = get_post_meta( $mapMarkerId, '_treweler_marker_card_feature', true );
        $feature = ! empty( $marker_feature_meta ) ? $marker_feature_meta : twer_get_marker_raw_feature( $mapMarkerId, 'card' );
      } else {
        $feature = twer_get_marker_raw_feature( $mapMarkerId, 'card' );
      }

      $markersData[] = $feature;
    }
  }

  return $markersData;
}


function twerGetMarkersMap( int $mapId ): array {
  global $wpdb;

  return $wpdb->get_results( twer_get_sql_query_for_markers_for_map( $mapId ) );
}


function twer_remove_all_geojson_files() {
//  $uploads_dir = wp_upload_dir();
//  $upload_path = $uploads_dir['basedir'];
//
//  $files = glob($upload_path . '/treweler-map-*');
//
//  foreach ($files as $file) {
//    if (is_file($file)) {
//      unlink($file);
//    }
//  }
}

function twer_remove_all_cache_options() {

}


function twer_get_data_value( $data, $default, ...$keys ) {
  foreach ( $keys as $key ) {
    if (
      ( is_array( $data ) && array_key_exists( $key, $data ) && $data[ $key ] !== '' ) ||
      ( is_object( $data ) && property_exists( $data, $key ) && $data->{$key} !== '' )
    ) {
      $data = is_array( $data ) ? $data[ $key ] : $data->{$key};
    } else {
      return $default;
    }
  }

  return $data;
}


function twer_get_taxonomy_hierarchy( $taxonomy, $parent = 0 ) {
  $taxonomy = is_array( $taxonomy ) ? array_shift( $taxonomy ) : $taxonomy;
  $terms = get_terms( $taxonomy, array( 'parent' => $parent, 'hide_empty' => false ) );
  $children = array();
  if(!empty( $terms )) {
	  foreach ( $terms as $term ) {
          if(!isset($term->term_id)) {
              continue;
          }
		  $term->children  = twer_get_taxonomy_hierarchy( $taxonomy, $term->term_id );
		  $children[ $term->term_id ] = $term;
	  }
  }

  return $children;
}

function twer_collect_terms( $terms, &$result, $level ) {
  foreach ( $terms as $term ) {
    $result[ $level ][] = $term;
    if ( isset( $term->children ) && is_array( $term->children ) ) {
      twer_collect_terms( $term->children, $result, $level + 1 );
    }
  }
}


function twer_sort_terms_by_level( $all_terms ) {
  $result = [];

  twer_collect_terms( $all_terms, $result, 0 );

  foreach ( $result as &$terms ) {
    usort( $terms, static function( $a, $b ) {
      return strcmp( $a->slug, $b->slug );
    } );
  }
  unset( $terms );

  $sorted_terms = [];
  foreach ( $result as $terms ) {
    foreach ( $terms as $term ) {
      $sorted_terms[] = $term->slug;
    }
  }

  return $sorted_terms;
}


if ( ! function_exists( 'twer_array_insert_before' ) ) {
  /**
   * Helper function for insert value before in array
   *
   * @param $key
   * @param array $array
   * @param $new_key
   * @param $new_value
   *
   * @return array|false
   */
  function twer_array_insert_before( $key, array &$array, $new_key, $new_value ) {
    if ( array_key_exists( $key, $array ) ) {
      $new = array();
      foreach ( $array as $k => $value ) {
        if ( $k === $key ) {
          $new[ $new_key ] = $new_value;
        }
        $new[ $k ] = $value;
      }

      return $new;
    }

    return false;
  }
}

if ( ! function_exists( 'twer_array_insert_after' ) ) {
  /**
   * Helper function for insert value after in array
   *
   * @param $key
   * @param array $array
   * @param $new_key
   * @param $new_value
   *
   * @return array|false
   */
  function twer_array_insert_after( $key, array &$array, $new_key, $new_value ) {
    if ( array_key_exists( $key, $array ) ) {
      $new = array();
      foreach ( $array as $k => $value ) {
        $new[ $k ] = $value;
        if ( $k === $key ) {
          $new[ $new_key ] = $new_value;
        }
      }

      return $new;
    }

    return false;
  }
}


function twer_remove_shortcodes_from_data( $data ) {
  if ( is_array( $data ) ) {
    foreach ( $data as $key => $value ) {
      $data[ $key ] = twer_remove_shortcodes_from_data( $value );
    }
  } elseif ( is_string( $data ) ) {
    $data = trim( strip_shortcodes( $data ) );
  }

  return $data;
}


function twerUpdateMarkerCustomField( int $customFieldId, $customFieldValue, int $markerID ) {
  $customFieldType = twerGetCustomFieldType( $customFieldId );
  $customFieldKey = twerGetCustomFieldKey( $customFieldId );

  switch ( $customFieldType ) {
    case 'text' :
      if ( 'no' === twerIsCustomFieldTextShowAsTitle( $customFieldId ) ) {
        update_post_meta( $markerID, '_treweler_' . $customFieldKey, $customFieldValue );
        update_post_meta( $markerID, '_treweler_' . $customFieldKey . '_lock', trim( $customFieldValue ) === '' ? 'close' : 'open' );
      }
      break;
    case 'separator' :
      update_post_meta( $markerID, '_treweler_' . $customFieldKey, (int) $customFieldValue );
      update_post_meta( $markerID, '_treweler_' . $customFieldKey . '_lock', trim( $customFieldValue ) === '' ? 'close' : 'open' );
      break;
    case 'html' :
      update_post_meta( $markerID, '_treweler_' . $customFieldKey, [ 'html' => $customFieldValue ] );
      update_post_meta( $markerID, '_treweler_' . $customFieldKey . '_lock', [ 'html' => trim( $customFieldValue ) === '' ? 'close' : 'open' ] );
      break;
    case 'number' :
      update_post_meta( $markerID, '_treweler_' . $customFieldKey, [ 'number' => (float) preg_replace( "/[^0-9.]/", "", $customFieldValue ) ] );
      update_post_meta( $markerID, '_treweler_' . $customFieldKey . '_lock', [ 'number' => trim( $customFieldValue ) === '' ? 'close' : 'open' ] );
      break;
    case 'rating' :
      update_post_meta( $markerID, '_treweler_' . $customFieldKey, [ 'rate' => $customFieldValue ] );
      update_post_meta( $markerID, '_treweler_' . $customFieldKey . '_lock', [ 'rate' => trim( $customFieldValue ) === '' ? 'close' : 'open' ] );
      break;
    case 'true_false' :
      if ( is_array( $customFieldValue ) ) {
        $customFieldValue = reset( $customFieldValue );
      }
      $trueFalseImportValue = twerStrToLower( trim( $customFieldValue ) );
      $trueFalseValue = '';
      if ( $trueFalseImportValue === 'yes' ) {
        $trueFalseValue = [ 'true_false' ];
      }

      update_post_meta( $markerID, '_treweler_' . $customFieldKey, [ 'true_false' => $trueFalseValue ] );
      //update_post_meta( $markerID, '_treweler_' . $customFieldKey . '_lock', [ 'true_false' => trim( $trueFalseImportValue ) === '' ? 'close' : 'open' ] );
      update_post_meta( $markerID, '_treweler_' . $customFieldKey . '_lock', [ 'true_false' => 'open' ] );
      break;
    case 'multiselect' :

      if ( is_array( $customFieldValue ) ) {
        $result = $customFieldValue;
        $customFieldValue = implode( ',', $customFieldValue );
      } else {
        $customFieldValueDefault = twerGetCustomFieldMultiselectData( $customFieldId );
        $customFieldValueDefaultCleaned = twer_remove_shortcodes_from_data( $customFieldValueDefault['valueCleaned'] ) ?? [];

        $importedValue = trim( $customFieldValue ) === '' ? [] : explode( ',', $customFieldValue );
        $result = [];


        if ( $importedValue && $customFieldValueDefaultCleaned ) {
          foreach ( $importedValue as $item ) {
            $index = array_search( trim( $item ), $customFieldValueDefaultCleaned, true );
            if ( $index !== false ) {
              $result[] = $index;
            }
          }

        }
      }

      update_post_meta( $markerID, '_treweler_' . $customFieldKey, [ 'multiselect' => $result ] );
      update_post_meta( $markerID, '_treweler_' . $customFieldKey . '_lock', [ 'multiselect' => trim( $customFieldValue ) === '' ? 'close' : 'open' ] );

      break;
    case 'link' :
    case 'button' :
    case 'email' :
    case 'phone' :
    $text = $url = $email = $number = $customFieldValue;
    $target = '';

    if(is_array($customFieldValue)) {
      $text = $customFieldValue['text'] ?? '';
      $url = $customFieldValue['url'] ?? '';
      $email = $customFieldValue['email'] ?? '';
      $number = $customFieldValue['number'] ?? '';
      $target = $customFieldValue['new-tab'] ?? '';
    }


      $newValue = [];
      $newClosedValues = [];
      if ( ! empty( $text ) ) {
        $newValue['text'] = esc_html( $text );
      }
      $newClosedValues['text'] = trim( $text ) === '' ? 'close' : 'open';

      if ( $customFieldType === 'link' || $customFieldType === 'button' ) {
        $newValue['url'] = $url;
        $newClosedValues['url'] = trim( $url ) === '' ? 'close' : 'open';


        $metaTargetKey = 'target';
        if ( $customFieldType === 'button' ) {
          $metaTargetKey = 'btn_target';
        }

        $targetValue = '';
        $targetImportValue = twerStrToLower( trim( $target ) );
        if ( $targetImportValue === 'yes' ) {
          $targetValue = [ $metaTargetKey ];
        }

        $newValue[ $metaTargetKey ] = $targetValue;
        $newClosedValues[ $metaTargetKey ] = trim( $target ) === '' ? 'close' : 'open';

      } elseif ( $customFieldType === 'email' ) {

        $newValue['url'] = sanitize_email( $email );


        $newClosedValues['url'] = trim( $email ) === '' ? 'close' : 'open';
      } elseif ( $customFieldType === 'phone' ) {

        $newValue['url'] = twerSanitizePhoneNumber( $number );
        $newClosedValues['url'] = trim( $number ) === '' ? 'close' : 'open';
      }


      update_post_meta( $markerID, '_treweler_' . $customFieldKey, $newValue );
      update_post_meta( $markerID, '_treweler_' . $customFieldKey . '_lock', $newClosedValues );
      break;
  }
}


function twerUpdateMarkerCustomFields( array $customFields, int $markerID ) {
  if ( empty( $customFields ) ) {
    return;
  }

  foreach ( $customFields as $customFieldKey => $customFieldValue ) {
    $customFieldId = twerGetCustomFieldIdBy( 'key', $customFieldKey );

    if ( $customFieldId ) {
      if ( 'no' === twerIsMarkerHasCustomFieldId( $markerID, $customFieldId ) ) {
        continue;
      }

      twerUpdateMarkerCustomField( $customFieldId, $customFieldValue, $markerID );
    }
  }
}

if ( ! function_exists( 'twer_get_admin_id' ) ) {
  /**
   * Retrieves the ID of the first available administrator.
   *
   * This function first attempts to get the administrator ID based on the
   * email set in the WordPress option 'admin_email'. If no user is found with
   * that email, it retrieves the first administrator user sorted by ID in
   * ascending order.
   *
   * @return int The administrator's user ID if found, or 0 if no administrator exists.
   */
  function twer_get_admin_id(): int {
    $admin_email = get_option( 'admin_email' );
    $admin = get_user_by( 'email', $admin_email );

    if ( $admin ) {
      return $admin->ID;
    }

    $admin = get_users( [
      'role'    => 'administrator',
      'orderby' => 'ID',
      'order'   => 'ASC',
      'number'  => 1,
      'fields'  => [ 'ID' ],
    ] );

    return $admin[0]->ID ?? 0;
  }
}



function twerGetOption($optionName) {
  $option = get_option('treweler');
  return $option[ $optionName ] ?? null;
}



function twerTemplateMerge( $marker_data, $template_data ) {

  foreach ( $marker_data as $key => $value ) {
    if ( strpos( $key, '_lock' ) !== false ) {
      if ( $value === 'close' ) {
        if ( $key === 'custom_fields_all_lock' || $key === 'custom_field_add__lock' ) {
          continue;
        }
        $key_value = substr( $key, 0, - 5 );


        if (!isset($template_data->label_padding) || !is_array($template_data->label_padding)) {
          if (is_string($template_data->label_padding ?? null)) {
            $decoded = json_decode($template_data->label_padding, true);
            $template_data->label_padding = is_array($decoded) ? $decoded : [];
          } else {
            $template_data->label_padding = [];
          }
        }

        if (!isset($template_data->popup_size) || !is_array($template_data->popup_size)) {
          if (is_string($template_data->popup_size ?? null)) {
            $decoded = json_decode($template_data->popup_size, true);
            $template_data->popup_size = is_array($decoded) ? $decoded : [];
          } else {
            $template_data->popup_size = [];
          }
        }

        if (!isset($template_data->popup_open_group) || !is_array($template_data->popup_open_group)) {
          if (is_string($template_data->popup_open_group ?? null)) {
            $decoded = json_decode($template_data->popup_open_group, true);
            $template_data->popup_open_group = is_array($decoded) ? $decoded : [];
          } else {
            $template_data->popup_open_group = [];
          }
        }


        switch ( $key_value ) {

          case 'marker_link_url' :
            $marker_data->marker_link['url'] = $template_data->marker_link['url'] ?? '';
            break;
          case 'marker_link_target' :
            $marker_data->marker_link['target'] = $template_data->marker_link['target'];
            break;
          case 'popup_close_button_show' :
            $marker_data->popup_close_button['show'] = $template_data->popup_close_button['show'];
            break;
          case 'popup_close_button_style' :
            $marker_data->popup_close_button['style'] = $template_data->popup_close_button['style'];
            break;
          case 'label_padding_top' :
            $marker_data->label_padding['top'] = isset($template_data->label_padding['top']) ? $template_data->label_padding['top'] : '';
            break;
          case 'label_padding_bottom' :
            $marker_data->label_padding['bottom'] =  isset($template_data->label_padding['bottom']) ? $template_data->label_padding['bottom'] : '';
            break;
          case 'label_padding_left' :
            $marker_data->label_padding['left'] = isset($template_data->label_padding['left']) ? $template_data->label_padding['left'] : '';
            break;
          case 'label_padding_right' :
            $marker_data->label_padding['right'] = isset($template_data->label_padding['right']) ? $template_data->label_padding['right'] : '';
            break;
          case 'popup_size_height' :
            $marker_data->popup_size['height'] = isset($template_data->popup_size['height']) ? $template_data->popup_size['height'] : '';
            break;
          case 'popup_size_width' :
            $marker_data->popup_size['width'] = isset($template_data->popup_size['width']) ? $template_data->popup_size['width'] : '';
            break;
          case 'popup_open_group_open_on' :
            $marker_data->popup_open_group['open_on'] = isset($template_data->popup_open_group['open_on']) ? $template_data->popup_open_group['open_on'] : '';
            break;
          case 'popup_button_text' :
            $marker_data->popup_button['text'] = $template_data->popup_button['text'] ?? '';
            break;
          case 'popup_button_url' :
            $marker_data->popup_button['url'] = $template_data->popup_button['url'] ?? '';
            break;
          case 'popup_button_color' :
            $marker_data->popup_button['color'] = $template_data->popup_button['color'] ?? '';
            break;
          case 'popup_button_target' :
            $marker_data->popup_button['target'] = $template_data->popup_button['target'] ?? '';
            break;
          case 'popup_open_group_open_default' :
            $marker_data->popup_open_group['open_default'] = isset($template_data->popup_open_group['open_default']) ? $template_data->popup_open_group['open_default'] : '';
            break;
          case 'marker_click_offset_top' :
            $marker_data->marker_click_offset['top'] = $template_data->marker_click_offset['top'];
            break;
          case 'marker_click_offset_bottom' :
            $marker_data->marker_click_offset['bottom'] = $template_data->marker_click_offset['bottom'];
            break;
          case 'marker_click_offset_left' :
            $marker_data->marker_click_offset['left'] = $template_data->marker_click_offset['left'];
            break;
          case 'marker_click_offset_right' :
            $marker_data->marker_click_offset['right'] = $template_data->marker_click_offset['right'];
            break;
          default :
            $marker_data->$key_value = isset( $template_data->$key_value ) ? $template_data->$key_value : '';
            break;
        }
      }
    }
  }

  if ( ! empty( $template_data ) ) {
    foreach ( $template_data as $template_data_key => $template_data_value ) {
      if ( ! isset( $marker_data->$template_data_key ) ) {
        $marker_data->$template_data_key = $template_data_value;
      }
    }
  }

  return $marker_data;
}


function twerGetCustomFieldsForMarker( int $markerId, string $destination = '' ): array {
  $markerCustomFields = [];
  $markerMetaData     = twer_get_data( $markerId );

  $uploads_dir    = wp_upload_dir();
  $upload_baseurl = $uploads_dir['baseurl'];

  $template_data    = [];
  $current_template = isset( $markerMetaData->templates ) ? $markerMetaData->templates : 'none';

  if ( 'none' !== $current_template && ! empty( $current_template ) && 'publish' === get_post_status( $current_template ) ) {
    $template_data = twerTemplateMetaDiff( twer_get_data( $current_template ) );
  }

  if ( ! empty( (array) $template_data ) ) {
    $markerMetaData = twerTemplateMerge( $markerMetaData, $template_data );

  }


  $popupStyle = $markerMetaData->popup_style ?? 'light';

  $destinationPrefix  = '';
  $destinationPrefix1 = ! empty( $destination ) ? '_' . $destination : '';


  $location = 'popup';
  if ( empty( $destination ) ) {
    $location = 'popup';
  } elseif ( $destination === 'locator_preview' ) {
    $location = 'locator_preview';
  } elseif ( $destination === 'locator' ) {
    $location = 'locator';
  }


  $customFieldsShowMetaName = 'custom_field_show' . $destinationPrefix1;
  $customFieldsListMetaName = 'custom_fields_list' . $destinationPrefix1;
  $showCustomFields         = 'no';
  $customFieldsIds          = [];

  if ( 'none' !== $current_template && ! empty( $current_template ) && 'publish' === get_post_status( $current_template ) ) {
    $showCustomFields = ! empty( $template_data->$customFieldsShowMetaName ) ? 'yes' : 'no';
    $customFieldsIds  = isset( $template_data->$customFieldsListMetaName ) ? explode( ',', $template_data->$customFieldsListMetaName ) : [];

    $post_meta     = get_post_meta( $current_template, '_treweler_template', true );
    $hidden_fields = isset( $post_meta['hidden_fields'] ) ? (array) $post_meta['hidden_fields'] : [];

  } else {
    $showCustomFields = ! empty( $markerMetaData->$customFieldsShowMetaName ) ? 'yes' : 'no';
    $customFieldsIds  = isset( $markerMetaData->$customFieldsListMetaName ) ? explode( ',', $markerMetaData->$customFieldsListMetaName ) : [];

    $post_meta     = get_post_meta( $markerId, '_treweler_marker', true );
    $hidden_fields = isset( $post_meta['hidden_fields'] ) ? (array) $post_meta['hidden_fields'] : [];

  }

  $badge_id     = $post_meta['badge_id'] ?? '';
  $badge_enable = isset( $post_meta['badge_enable'] ) ? twerGetNormalMetaCheckboxValue( $post_meta['badge_enable'] ) : 'no';
  if ( ! empty( $badge_id ) && 'yes' === $badge_enable ) {
    $badge_data  = twerGetCustomFieldAllDefaultData( $badge_id );
    $badge_value = twerGetCustomFieldValueInMarker( $badge_id, $markerId, false );

    $show = isset( $post_meta[ 'badge_' . $location ] ) ? twerGetNormalMetaCheckboxValue( $post_meta[ 'badge_' . $location ] ) : 'no';

    if ( ! empty( $badge_data ) && $show === 'yes' ) {

      $atts = [];

      $custom_field_number = '';
      $decimals            = 2;

      $final_badge_value = twer_safe_number_format( $badge_value );
        $badge_num = is_numeric( str_replace(',', '.', (string) $badge_value ) ) ? (float) str_replace(',', '.', (string) $badge_value ) : 0.0;

      $font_size   = isset( $post_meta['badge_size'] ) && trim( $post_meta['badge_size'] ) !== '' && is_numeric( $post_meta['badge_size'] ) ? (int) $post_meta['badge_size'] : 14;
      $font_weight = isset( $post_meta['badge_weight'] ) && trim( $post_meta['badge_weight'] ) !== '' && is_numeric( $post_meta['badge_weight'] ) ? (int) $post_meta['badge_weight'] : 400;

      $color_positive = isset( $post_meta['badge_color_positive'] ) && trim( $post_meta['badge_color_positive'] ) !== '' ? $post_meta['badge_color_positive'] : '#135315';
      $color_negative = isset( $post_meta['badge_color_negative'] ) && trim( $post_meta['badge_color_negative'] ) !== '' ? $post_meta['badge_color_negative'] : '#6F2020';
        $color = $badge_num < 0 ? $color_negative : $color_positive;


      $color_bg_positive = isset( $post_meta['badge_bg_color_positive'] ) && trim( $post_meta['badge_bg_color_positive'] ) !== '' ? $post_meta['badge_bg_color_positive'] : '#DAF2DA';
      $color_bg_negative = isset( $post_meta['badge_bg_color_negative'] ) && trim( $post_meta['badge_bg_color_negative'] ) !== '' ? $post_meta['badge_bg_color_negative'] : '#FCE3E3';
        $bg    = $badge_num < 0 ? $color_bg_negative : $color_bg_positive;

      $padding_top    = isset( $post_meta['badge_padding_top'] ) && trim( $post_meta['badge_padding_top'] ) !== '' && is_numeric( $post_meta['badge_padding_top'] ) ? (int) $post_meta['badge_padding_top'] : 6;
      $padding_bottom = isset( $post_meta['badge_padding_bottom'] ) && trim( $post_meta['badge_padding_bottom'] ) !== '' && is_numeric( $post_meta['badge_padding_bottom'] ) ? (int) $post_meta['badge_padding_bottom'] : 6;
      $padding_left   = isset( $post_meta['badge_padding_left'] ) && trim( $post_meta['badge_padding_left'] ) !== '' && is_numeric( $post_meta['badge_padding_left'] ) ? (int) $post_meta['badge_padding_left'] : 10;
      $padding_right  = isset( $post_meta['badge_padding_right'] ) && trim( $post_meta['badge_padding_right'] ) !== '' && is_numeric( $post_meta['badge_padding_right'] ) ? (int) $post_meta['badge_padding_right'] : 10;

      $margin_top    = isset( $post_meta['badge_margin_top'] ) && trim( $post_meta['badge_margin_top'] ) !== '' && is_numeric( $post_meta['badge_margin_top'] ) ? (int) $post_meta['badge_margin_top'] : 0;
      $margin_bottom = isset( $post_meta['badge_margin_bottom'] ) && trim( $post_meta['badge_margin_bottom'] ) !== '' && is_numeric( $post_meta['badge_margin_bottom'] ) ? (int) $post_meta['badge_margin_bottom'] : 0;
      $margin_left   = isset( $post_meta['badge_margin_left'] ) && trim( $post_meta['badge_margin_left'] ) !== '' && is_numeric( $post_meta['badge_margin_left'] ) ? (int) $post_meta['badge_margin_left'] : 0;
      $margin_right  = isset( $post_meta['badge_margin_right'] ) && trim( $post_meta['badge_margin_right'] ) !== '' && is_numeric( $post_meta['badge_margin_right'] ) ? (int) $post_meta['badge_margin_right'] : 0;


      $border_radius = isset( $post_meta['badge_corner_radius_size'] ) && trim( $post_meta['badge_corner_radius_size'] ) !== '' && is_numeric( $post_meta['badge_corner_radius_size'] ) ? (int) $post_meta['badge_corner_radius_size'] : 3;

      $style = implode( '', [
        sprintf( 'color:%s;', $color ),
        sprintf( 'background-color:%s;', $bg ),
        $font_size === 14 ? '' : sprintf( 'font-size:%dpx;', $font_size ),
        $font_weight === 400 ? '' : sprintf( 'font-weight:%d;', $font_weight ),
        $border_radius === 3 ? '' : sprintf( 'border-radius:%dpx;', $border_radius ),
        $padding_top === 6 && $padding_bottom === 6 && $padding_left === 10 && $padding_right === 10 ? '' : sprintf( 'padding:%s;', implode( ' ', [ $padding_top . 'px', $padding_right . 'px', $padding_bottom . 'px', $padding_left . 'px' ] ) ),
        $margin_top === 0 && $margin_bottom === 0 && $margin_left === 0 && $margin_right === 0 ? '' : sprintf( 'margin:%s;', implode( ' ', [ $margin_top . 'px', $margin_right . 'px', $margin_bottom . 'px', $margin_left . 'px' ] ) )
      ] );

      if ( ! empty( trim( $style ) ) ) {
        $atts['style'] = $style;
      }


      $numberValue = [
        $badge_data['prefix'],
        is_numeric( $badge_value ) ? $final_badge_value : '',
        $badge_data['suffix'],
      ];

      $markerCustomFields[] = [
        'id'        => $badge_id,
        'type'      => 'badge',
        'name'      => $badge_data['post_title'],
        'value'     => implode( '', $numberValue ),
        'raw_value' => [ $badge_data['prefix'], $badge_value, $badge_data['suffix'] ],
        'atts'      => $atts
      ];
    }
  }


  if ( 'yes' === $showCustomFields && ! empty( $customFieldsIds ) ) {
    foreach ( $customFieldsIds as $cf ) {

      $hidden_field_value = isset( $hidden_fields[ $location ][ $cf ] ) ? twerGetNormalMetaCheckboxValue( $hidden_fields[ $location ][ $cf ] ) : 'no';

      if ( $hidden_field_value === 'yes' ) {
        continue;
      }

      $cf_meta = twer_get_data( $cf );

      $cf_type      = isset( $cf_meta->custom_field_type ) ? $cf_meta->custom_field_type : 'text';
      $cf_key       = isset( $cf_meta->custom_field_key ) ? $cf_meta->custom_field_key : 'field-1488228';
      $cf_show_name = ! empty( $cf_meta->custom_field_show ) ? 'yes' : 'no';
      $cf_override_name = isset( $cf_meta->custom_field_override_name ) ? $cf_meta->custom_field_override_name : '';

      $nameWidthValue = isset( $cf_meta->custom_field_name_width ) ? $cf_meta->custom_field_name_width : twerGetDefaultCustomFieldNameWidth();
      $cf_name_width  = empty( $nameWidthValue ) && ! is_numeric( $nameWidthValue ) ? twerGetDefaultCustomFieldNameWidth() : (int) $nameWidthValue;
      $nameWidth      = 'yes' === $cf_show_name ? $cf_name_width : twerGetDefaultCustomFieldNameWidth();

      $cf_default = isset( $cf_meta->{$cf_key} ) ? $cf_meta->{$cf_key} : '';


      $custom_field      = isset( $markerMetaData->{$cf_key . $destinationPrefix} ) ? $markerMetaData->{$cf_key . $destinationPrefix} : '';
      $custom_field_lock = isset( $markerMetaData->{$cf_key . $destinationPrefix . '_lock'} ) ? $markerMetaData->{$cf_key . $destinationPrefix . '_lock'} : 'close';


      $cfName = $cf_override_name === '' ? get_the_title( $cf ) : $cf_override_name;

      if ( 'close' === $custom_field_lock ) {
        $custom_field = $cf_default;
      }

      if ( ! empty( $custom_field ) ) {
        switch ( $cf_type ) {
          case 'number' :
            $cf_default     = isset( $cf_meta->{$cf_key} ) ? $cf_meta->{$cf_key} : '';
            $number_default = isset( $cf_default['number'] ) ? $cf_default['number'] : '';

            $custom_field_lock = isset( $markerMetaData->{$cf_key . $destinationPrefix . '_lock'} ) ? $markerMetaData->{$cf_key . $destinationPrefix . '_lock'} : '';

            $lock_value_number = isset( $custom_field_lock['number'] ) ? $custom_field_lock['number'] : 'close';

            $custom_field_number = isset( $custom_field['number'] ) ? $custom_field['number'] : '';

            if ( 'close' === $lock_value_number ) {
              $custom_field_number = $number_default;
            }
            $prefix = isset( $cf_default['prefix'] ) ? $cf_default['prefix'] : '';
            $suffix = isset( $cf_default['suffix'] ) ? $cf_default['suffix'] : '';

            $style = isset( $cf_default['style'] ) ? $cf_default['style'] : 'table';
            $image = isset( $cf_default['image'] ) ? $cf_default['image'] : '';
            if ( $image ) {
              $image_src = wp_get_attachment_image_url( $image, 'full' );
              $image     = str_replace( $upload_baseurl, '', $image_src );
            }

            $raw_number = $custom_field_number;


            $formatted = twer_safe_number_format( $custom_field_number );

            $numberValue = [
              ! empty( $prefix ) ? $prefix : '',
               $formatted !== null ? $formatted : '',
              ! empty( $suffix ) ? $suffix : '',
            ];

            $atts = [];


            $marginTop    = isset( $cf_default['marginTop'] ) ? $cf_default['marginTop'] : '';
            $marginBottom = isset( $cf_default['marginBottom'] ) ? $cf_default['marginBottom'] : '';

            $textStyle = [];

            if ( is_numeric( $marginTop ) ) {
              $textStyle[] = sprintf( 'margin-top:%dpx;', $marginTop );
            }
            if ( is_numeric( $marginBottom ) ) {
              $textStyle[] = sprintf( 'margin-bottom:%dpx;', $marginBottom );
            }

            if ( ! empty( $textStyle ) ) {
              $atts['style'] = sprintf( '%s', esc_attr( implode( '', $textStyle ) ) );
            }


            if ( 'yes' === $cf_show_name ) {
              $atts['data-name-width'] = $nameWidth;
            }

            $markerCustomFields[] = [
              'id'        => $cf,
              'type'      => $cf_type,
              'name'      => $cfName,
              'image'     => $image,
              'style'     => $style,
              'showName'  => $cf_show_name,
              'atts'      => $atts,
              'value'     => implode( '', $numberValue ),
              'raw_value' => [ $prefix, $raw_number, $suffix ]
            ];
            break;
          case 'rating' :
            $cf_default   = isset( $cf_meta->{$cf_key} ) ? $cf_meta->{$cf_key} : '';
            $rate_default = isset( $cf_default['rate'] ) ? $cf_default['rate'] : '';

            $custom_field_lock = isset( $markerMetaData->{$cf_key . $destinationPrefix . '_lock'} ) ? $markerMetaData->{$cf_key . $destinationPrefix . '_lock'} : '';

            $lock_value_rate = isset( $custom_field_lock['rate'] ) ? $custom_field_lock['rate'] : 'close';

            $custom_field_rate = isset( $custom_field['rate'] ) ? $custom_field['rate'] : '';

            if ( 'close' === $lock_value_rate ) {
              $custom_field_rate = $rate_default;
            }

            $marginTop    = isset( $cf_default['marginTop'] ) ? $cf_default['marginTop'] : '';
            $marginBottom = isset( $cf_default['marginBottom'] ) ? $cf_default['marginBottom'] : '';

            $textStyle = [];

            if ( is_numeric( $marginTop ) ) {
              $textStyle[] = sprintf( 'margin-top:%dpx;', $marginTop );
            }
            if ( is_numeric( $marginBottom ) ) {
              $textStyle[] = sprintf( 'margin-bottom:%dpx;', $marginBottom );
            }
            $atts = [];
            if ( ! empty( $textStyle ) ) {
              $atts['style'] = sprintf( '%s', esc_attr( implode( '', $textStyle ) ) );
            }


            $markerCustomFields[] = [
              'id'       => $cf,
              'type'     => $cf_type,
              'name'     => $cfName,
              'atts'     => $atts,
              'showName' => $cf_show_name,
              'value'    => $custom_field_rate
            ];
            break;
          case 'html' :
            $cf_default   = isset( $cf_meta->{$cf_key} ) ? $cf_meta->{$cf_key} : '';
            $html_default = isset( $cf_default['html'] ) ? $cf_default['html'] : '';

            $custom_field_lock = isset( $markerMetaData->{$cf_key . $destinationPrefix . '_lock'} ) ? $markerMetaData->{$cf_key . $destinationPrefix . '_lock'} : '';

            $lock_value_html = isset( $custom_field_lock['html'] ) ? $custom_field_lock['html'] : 'close';

            $custom_field_html = isset( $custom_field['html'] ) ? $custom_field['html'] : '';

            if ( 'close' === $lock_value_html ) {
              $custom_field_html = $html_default;
            }

            $marginTop    = isset( $cf_default['marginTop'] ) ? $cf_default['marginTop'] : '';
            $marginBottom = isset( $cf_default['marginBottom'] ) ? $cf_default['marginBottom'] : '';

            $textStyle = [];

            if ( is_numeric( $marginTop ) ) {
              $textStyle[] = sprintf( 'margin-top:%dpx;', $marginTop );
            }
            if ( is_numeric( $marginBottom ) ) {
              $textStyle[] = sprintf( 'margin-bottom:%dpx;', $marginBottom );
            }
            $atts = [];
            if ( ! empty( $textStyle ) ) {
              $atts['style'] = sprintf( '%s', esc_attr( implode( '', $textStyle ) ) );
            }


            $markerCustomFields[] = [
              'id'       => $cf,
              'type'     => $cf_type,
              'name'     => $cfName,
              'atts'     => $atts,
              'showName' => $cf_show_name,
              'value'    => apply_filters( 'the_content', $custom_field_html )
            ];
            break;
          case 'multiselect' :
            $cf_default            = isset( $cf_meta->{$cf_key} ) ? $cf_meta->{$cf_key} : '';
            $multiselect_default   = isset( $cf_default['multiselect'] ) ? $cf_default['multiselect'] : '';
            $textAlign             = isset( $cf_default['multiselect_align'] ) ? $cf_default['multiselect_align'] : 'left';
            $style                 = isset( $cf_default['multiselect_style'] ) ? $cf_default['multiselect_style'] : 'tags';


            $multiselect_default_data = twerGetCustomFieldMultiselectData( (int)$cf);

            $multiselectListNew = $multiselect_default_data['options'] ?? [];
            $multiselectDefaultIds = $multiselect_default_data['selectedCleaned'] ?? [];


            $custom_field_lock        = isset( $markerMetaData->{$cf_key . $destinationPrefix . '_lock'} ) ? $markerMetaData->{$cf_key . $destinationPrefix . '_lock'} : '';
            $lock_value_multiselect   = isset( $custom_field_lock['multiselect'] ) ? $custom_field_lock['multiselect'] : 'close';
            $custom_field_multiselect = isset( $custom_field['multiselect'] ) ? $custom_field['multiselect'] : '';
            if ( ! empty( $custom_field_multiselect ) && is_array( $custom_field_multiselect ) ) {
              foreach ( $custom_field_multiselect as &$multiselectCurrentId ) {
                $multiselectCurrentId = (int) $multiselectCurrentId;
              }
              unset( $multiselectCurrentId );
            }
            if ( 'close' === $lock_value_multiselect ) {
              $custom_field_multiselect = $multiselectDefaultIds;
            }

            $tags  = [];
            $icons = [];

            if ( is_array( $multiselectListNew ) && ! empty( $multiselectListNew ) ) {
              foreach ( $multiselectListNew as $key => $multiselectTag ) {
                if ( is_array( $custom_field_multiselect ) ) {
                  if ( in_array( $multiselectTag['value'], $custom_field_multiselect, true ) ) {

                    $tag = $multiselectTag['label'];

                    $icon_src = preg_match( '/treweler[-_]img\s+src\s*=\s*"([^"]+)"/', $tag, $matches ) ? $matches[1] : '';

                    if ( preg_match( '/^\/?wp-content/', $icon_src ) ) {
                      $icon_src = preg_replace( '/^\/?wp-content\/uploads/', '', $icon_src );
                    } elseif ( preg_match( '/^\/?uploads/', $icon_src ) ) {
                      $icon_src = preg_replace( '/^\/?uploads/', '', $icon_src );
                    } elseif ( preg_match( '/^\/?\d{4}\/\d{2}\//', $icon_src ) && $icon_src[0] !== '/' ) {
                      $icon_src = '/' . $icon_src;
                    } else {
                      $icon_src = str_replace( $upload_baseurl, '', $icon_src );
                    }

                    $icons[] = $icon_src;
                    $tags[]  = twer_remove_shortcodes_from_data( $tag );
                  }
                }
              }
            }

            $textStyle = [];

            if ( ! empty( $textAlign ) ) {
              if ( $style === 'tags' ) {
                $textStyle[] = sprintf( 'text-align:%s;', $textAlign );
              }
            }


            switch ( $textAlign ) {
              case 'left' :
                $textAlign = 'flex-start';
                break;
              case 'right' :
                $textAlign = 'flex-end';
                break;
            }


            $atts = [];


            $marginTop    = isset( $cf_default['marginTop'] ) ? $cf_default['marginTop'] : '';
            $marginBottom = isset( $cf_default['marginBottom'] ) ? $cf_default['marginBottom'] : '';

            if ( is_numeric( $marginTop ) ) {
              $textStyle[] = sprintf( 'margin-top:%dpx;', $marginTop );
            }
            if ( is_numeric( $marginBottom ) ) {
              $textStyle[] = sprintf( 'margin-bottom:%dpx;', $marginBottom );
            }

            if ( ! empty( $textStyle ) ) {
              $atts['style'] = sprintf( '%s', esc_attr( implode( '', $textStyle ) ) );
            }

            if ( 'yes' === $cf_show_name ) {
              $atts['data-name-width'] = $nameWidth;
            }

            $markerCustomFields[] = [
              'id'         => $cf,
              'type'       => $cf_type,
              'name'       => $cfName,
              'atts'       => $atts,
              'align'      => $textAlign,
              'outputType' => $style,
              'showName'   => $cf_show_name,
              'value'      => $tags,
              'icons'      => $icons
            ];
            break;
          case 'line' :
            $cf_default = isset( $cf_meta->{$cf_key} ) ? $cf_meta->{$cf_key} : '';

            $margin_top_default    = isset( $cf_default['margin_top'] ) ? $cf_default['margin_top'] : '';
            $margin_bottom_default = isset( $cf_default['margin_bottom'] ) ? $cf_default['margin_bottom'] : '';

            $custom_field_lock = isset( $markerMetaData->{$cf_key . $destinationPrefix . '_lock'} ) ? $markerMetaData->{$cf_key . $destinationPrefix . '_lock'} : '';

            $lock_value_margin_top    = isset( $custom_field_lock['margin_top'] ) ? $custom_field_lock['margin_top'] : 'close';
            $lock_value_margin_bottom = isset( $custom_field_lock['margin_bottom'] ) ? $custom_field_lock['margin_bottom'] : 'close';

            $custom_field_margin_top    = isset( $custom_field['margin_top'] ) ? $custom_field['margin_top'] : '';
            $custom_field_margin_bottom = isset( $custom_field['margin_bottom'] ) ? $custom_field['margin_bottom'] : '';

            if ( 'close' === $lock_value_margin_top ) {
              $custom_field_margin_top = $margin_top_default;
            }

            if ( 'close' === $lock_value_margin_bottom ) {
              $custom_field_margin_bottom = $margin_bottom_default;
            }

            $lineColor = isset( $cf_default['line_color'] ) ? $cf_default['line_color'] : '';

            $lineStyle = [
              $custom_field_margin_top !== '' ? sprintf( 'margin-top:%dpx;', $custom_field_margin_top ) : '',
              $custom_field_margin_bottom !== '' ? sprintf( 'margin-bottom:%dpx;', $custom_field_margin_bottom ) : '',
              sprintf( 'background-color:%s;', $lineColor ),
            ];

            $atts          = [];
            $atts['style'] = implode( ' ', $lineStyle );

            $markerCustomFields[] = [
              'id'       => $cf,
              'type'     => $cf_type,
              'name'     => $cfName,
              'showName' => $cf_show_name,
              'value'    => $atts
            ];

            break;
          case 'link' :
          case 'email' :
          case 'phone' :
          case 'button' :
            $stype     = '';
            $fieldType = '';
            $urlKey    = '';
            $targetKey = 'target';
            if ( $cf_type === 'email' ) {
              $stype = $fieldType = $urlKey = 'email';
            } elseif ( $cf_type === 'phone' ) {
              $stype = $fieldType = $urlKey = 'tel';
            } elseif ( $cf_type === 'link' ) {
              $stype = $fieldType = $urlKey = 'url';
            } elseif ( $cf_type === 'button' ) {
              $stype     = 'btn';
              $urlKey    = 'btn_url';
              $targetKey = 'btn_target';
              $fieldType = 'url';
            }
            $key_default = $stype . '_label';

            $cf_default = isset( $cf_meta->{$cf_key} ) ? $cf_meta->{$cf_key} : '';

            $text_default   = isset( $cf_default[ $key_default ] ) ? $cf_default[ $key_default ] : '';
            $url_default    = isset( $cf_default[ $urlKey ] ) ? $cf_default[ $urlKey ] : '';
            $target_default = isset( $cf_default[ $targetKey ] ) ? $cf_default[ $targetKey ] : [];
            $target_default = is_array( $target_default ) ? reset( $target_default ) : $target_default;

            $custom_field_lock = isset( $markerMetaData->{$cf_key . $destinationPrefix . '_lock'} ) ? $markerMetaData->{$cf_key . $destinationPrefix . '_lock'} : '';

            $lock_value_text   = isset( $custom_field_lock['text'] ) ? $custom_field_lock['text'] : 'close';
            $lock_value_url    = isset( $custom_field_lock['url'] ) ? $custom_field_lock['url'] : 'close';
            $lock_value_target = isset( $custom_field_lock[ $targetKey ] ) ? $custom_field_lock[ $targetKey ] : 'close';

            $custom_field_text   = isset( $custom_field['text'] ) ? $custom_field['text'] : '';
            $custom_field_url    = isset( $custom_field['url'] ) ? $custom_field['url'] : '';
            $custom_field_target = isset( $custom_field[ $targetKey ] ) ? $custom_field[ $targetKey ] : '';

            if ( 'close' === $lock_value_text ) {
              $custom_field_text = $text_default;
            }

            if ( 'close' === $lock_value_url ) {
              $custom_field_url = $url_default;
            }

            if ( 'close' === $lock_value_target ) {
              $custom_field_target = $target_default;
            }

            $href   = '';
            $target = false;
            if ( $cf_type === 'link' ) {
              if ( ! empty( $custom_field_target ) ) {
                $target = true;
              }
              $href = $custom_field_url;
            } elseif ( $cf_type === 'email' ) {
              $href = 'mailto:' . sanitize_email( $custom_field_url );
            } elseif ( $cf_type === 'phone' ) {
              $href = 'tel:' . $custom_field_url;
            } elseif ( $cf_type === 'button' ) {
              if ( ! empty( $custom_field_target ) ) {
                $target = true;
              }
              $href = $custom_field_url;
            }

            $class = 'link';
            $atts  = [];


            $marginTop    = isset( $cf_default['marginTop'] ) ? $cf_default['marginTop'] : '';
            $marginBottom = isset( $cf_default['marginBottom'] ) ? $cf_default['marginBottom'] : '';


            if ( $target ) {
              $atts['target'] = "_blank";
            }

            if ( $cf_type === 'button' ) {
              $class = 'button';

              $btnBgColor     = isset( $cf_default['btn_bg_color'] ) ? $cf_default['btn_bg_color'] : '#000';
              $btnTextColor   = isset( $cf_default['btn_text_color'] ) ? $cf_default['btn_text_color'] : '#fff';
              $btnIsFullWidth = isset( $cf_default['btn_fullwidth'] ) ? $cf_default['btn_fullwidth'] : [];
              $btnIsFullWidth = is_array( $btnIsFullWidth ) ? reset( $btnIsFullWidth ) : $btnIsFullWidth;


              $btnHeight = isset( $cf_default['btn_height'] ) ? $cf_default['btn_height'] : 'auto';

              if ( $btnHeight === '' ) {
                $btnHeight = 'height: auto;';
              } else {
                $btnHeight = 'height:' . $btnHeight . 'px;';
              }

              $btnBorderRadius = isset( $cf_default['btn_border_radius'] ) ? $cf_default['btn_border_radius'] : '0';

              if ( $btnBorderRadius !== '' ) {
                $btnBorderRadius = 'border-radius:' . $btnBorderRadius . 'px;';
              }


              $width = '';
              if ( ! empty( $btnIsFullWidth ) ) {
                $width = 'width:100%;';
              }
              $styleLine = $width . ' background-color:' . $btnBgColor . '; color:' . $btnTextColor . '; ' . $btnBorderRadius . ' ' . $btnHeight . ' ';

              $textStyle = [];

              if ( is_numeric( $marginTop ) ) {
                $textStyle[] = sprintf( 'margin-top:%dpx;', $marginTop );
              }
              if ( is_numeric( $marginBottom ) ) {
                $textStyle[] = sprintf( 'margin-bottom:%dpx;', $marginBottom );
              }


              $atts['style']      = esc_attr( $styleLine );
              $atts['style-wrap'] = sprintf( '%s', esc_attr( implode( '', $textStyle ) ) );
            } else {


              $textStyle = [];

              if ( is_numeric( $marginTop ) ) {
                $textStyle[] = sprintf( 'margin-top:%dpx;', $marginTop );
              }
              if ( is_numeric( $marginBottom ) ) {
                $textStyle[] = sprintf( 'margin-bottom:%dpx;', $marginBottom );
              }


              $atts['style-wrap'] = sprintf( '%s', esc_attr( implode( '', $textStyle ) ) );

              $atts['data-align'] = isset( $cf_default[ $stype . '_align' ] ) ? $cf_default[ $stype . '_align' ] : 'left';
              if ( 'yes' === $cf_show_name ) {
                $atts['data-name-width'] = $nameWidth;
              }
            }

            //$atts['class'] =   esc_attr( $class );
            $atts['href']  = $href;
            $atts['title'] = esc_attr( $custom_field_text );


            $markerCustomFields[] = [
              'id'       => $cf,
              'type'     => 'link-universal',
              'name'     => $cfName,
              'subtype'  => $class,
              'showName' => $cf_show_name,
              'atts'     => $atts,
              'value'    => esc_html( $custom_field_text )
            ];

            break;
          case 'text' :
            $cf_default = isset( $cf_meta->{$cf_key} ) ? $cf_meta->{$cf_key} : '';
            $image      = isset( $cf_default['image'] ) ? $cf_default['image'] : '';
            if ( $image ) {
              $image_src = wp_get_attachment_image_url( $image, 'full' );
              $image     = str_replace( $upload_baseurl, '', $image_src );
            }


            if ( is_array( $custom_field ) ) {
              $custom_field = isset( $custom_field['text'] ) ? $custom_field['text'] : '';
            }
            $textAlign         = isset( $cf_default['align'] ) ? $cf_default['align'] : 'left';
            $textSize          = isset( $cf_default['size'] ) ? $cf_default['size'] : '';
            $textFontWeight    = isset( $cf_default['weight'] ) ? $cf_default['weight'] : '';
            $textMarginTop     = isset( $cf_default['marginTop'] ) ? $cf_default['marginTop'] : '';
            $textMarginBottom  = isset( $cf_default['marginBottom'] ) ? $cf_default['marginBottom'] : '';
            $textAsMarkerTitle = isset( $cf_default['showTitle'] ) ? $cf_default['showTitle'] : false;
            $textAsMarkerTitle = $textAsMarkerTitle ? 'yes' : 'no';
            $textStyle         = [];
            if ( is_numeric( $textSize ) ) {
              $textStyle[] = sprintf( 'font-size:%dpx;', $textSize );
            }
            if ( is_numeric( $textFontWeight ) ) {
              $textStyle[] = sprintf( 'font-weight:%d;', $textFontWeight );
            }
            if ( is_numeric( $textMarginTop ) ) {
              $textStyle[] = sprintf( 'margin-top:%dpx;', $textMarginTop );
            }
            if ( is_numeric( $textMarginBottom ) ) {
              $textStyle[] = sprintf( 'margin-bottom:%dpx;', $textMarginBottom );
            }
            if ( ! empty( $textAlign ) ) {
              $textStyle[] = sprintf( 'text-align:%s;', $textAlign );
            }


            if ( $textAsMarkerTitle === 'yes' ) {
              $custom_field = get_the_title( $markerId );
              if ( $popupStyle === 'light' && $destination === '' ) {
                $textStyle[] = 'color:#000;';
              }
              if ( $popupStyle === 'dark' && $destination === '' ) {
                $textStyle[] = 'color:#fff;';
              }

              if ( $destination !== '' ) {
                $textStyle[] = 'color:#000;';
              }
            }


            $atts = [];
            if ( ! empty( $textStyle ) ) {
              $atts['style'] = sprintf( '%s', esc_attr( implode( '', $textStyle ) ) );
            }

            if ( 'yes' === $cf_show_name ) {
              $atts['data-name-width'] = $nameWidth;
            }

            $markerCustomFields[] = [
              'id'          => $cf,
              'type'        => $cf_type,
              'name'        => $cfName,
              'image'       => $image,
              'atts'        => $atts,
              'showAsTitle' => $textAsMarkerTitle,
              'showName'    => $cf_show_name,
              'value'       => strip_tags( $custom_field, '<br>' )
            ];

            break;
          case 'category' :
            $cf_default = isset( $cf_meta->{$cf_key} ) ? $cf_meta->{$cf_key} : '';

            $textAlign        = isset( $cf_default['category_align'] ) ? $cf_default['category_align'] : 'left';
            $style            = isset( $cf_default['style'] ) ? $cf_default['style'] : 'text';
            $textSize         = isset( $cf_default['size'] ) ? $cf_default['size'] : '';
            $textFontWeight   = isset( $cf_default['weight'] ) ? $cf_default['weight'] : '';
            $textMarginTop    = isset( $cf_default['marginTop'] ) ? $cf_default['marginTop'] : '';
            $textMarginBottom = isset( $cf_default['marginBottom'] ) ? $cf_default['marginBottom'] : '';

            $textStyle = [];
            if ( is_numeric( $textSize ) ) {
              $textStyle[] = sprintf( 'font-size:%dpx;', $textSize );
            }
            if ( is_numeric( $textFontWeight ) ) {
              $textStyle[] = sprintf( 'font-weight:%d;', $textFontWeight );
            }
            if ( is_numeric( $textMarginTop ) ) {
              $textStyle[] = sprintf( 'margin-top:%dpx;', $textMarginTop );
            }
            if ( is_numeric( $textMarginBottom ) ) {
              $textStyle[] = sprintf( 'margin-bottom:%dpx;', $textMarginBottom );
            }


            if ( ! empty( $textAlign ) ) {
              $textStyle[] = sprintf( 'text-align:%s;', $textAlign );
            }
            if ( $style === 'tags' ) {
              switch ( $textAlign ) {
                case 'left' :
                  $textAlign = 'flex-start';
                  break;
                case 'right' :
                  $textAlign = 'flex-end';
                  break;
              }
            }


            $atts = [];
            if ( ! empty( $textStyle ) ) {
              $atts['style'] = sprintf( '%s', esc_attr( implode( '', $textStyle ) ) );
            }

            $terms     = get_the_terms( $markerId, 'map-category' );
            $cats      = [];
            $slugs     = [];
            $all_terms = twer_get_taxonomy_hierarchy( 'map-category' );

            if ( $all_terms ) {
              $sorted_terms = twer_sort_terms_by_level( $all_terms );
              if ( $sorted_terms && $terms ) {
                foreach ( $sorted_terms as $slug_key => $slug ) {
                  foreach ( $terms as $current_term ) {
                    if ( $slug === $current_term->slug ) {
                      $cats[ $slug_key ] = esc_html( $current_term->name );
                      $slugs[]           = esc_attr( $slug );
                      break;
                    }
                  }
                }
              }
            }

            $markerCustomFields[] = [
              'id'         => $cf,
              'type'       => $cf_type,
              'name'       => $cfName,
              'atts'       => $atts,
              'outputType' => $style,
              'showName'   => $cf_show_name,
              'align'      => $textAlign,
              'slugs'      => implode( ',', $slugs ),
              'value'      => $style === 'tags' ? $cats : implode( ', ', $cats ),
            ];

            break;
          case 'separator' :
            $atts = [];

            $atts['style'] = 'height:' . esc_attr( $custom_field ) . 'px;';

            $markerCustomFields[] = [
              'id'       => $cf,
              'type'     => $cf_type,
              'name'     => $cfName,
              'showName' => $cf_show_name,
              'value'    => $atts
            ];
            break;
          case 'true_false' :
            $cf_default              = isset( $cf_meta->{$cf_key} ) ? $cf_meta->{$cf_key} : '';
            $true_false_default      = isset( $cf_default['true_false'] ) ? $cf_default['true_false'] : [];
            $true_false_default      = is_array( $true_false_default ) ? reset( $true_false_default ) : $true_false_default;
            $lock_value_true_false   = isset( $custom_field_lock['true_false'] ) ? $custom_field_lock['true_false'] : 'close';
            $custom_field_true_false = isset( $custom_field['true_false'] ) ? $custom_field['true_false'] : '';

            $image = isset( $cf_default['image'] ) ? $cf_default['image'] : '';
            if ( $image ) {
              $image_src = wp_get_attachment_image_url( $image, 'full' );
              $image     = str_replace( $upload_baseurl, '', $image_src );
            }


            if ( 'close' === $lock_value_true_false ) {
              $custom_field_true_false = $true_false_default;
            }

            $checked = 'no';
            if ( ! empty( $custom_field_true_false ) ) {
              $checked = 'yes';
            }


            $atts = [];


            $marginTop    = isset( $cf_default['marginTop'] ) ? $cf_default['marginTop'] : '';
            $marginBottom = isset( $cf_default['marginBottom'] ) ? $cf_default['marginBottom'] : '';

            $textStyle = [];

            if ( is_numeric( $marginTop ) ) {
              $textStyle[] = sprintf( 'margin-top:%dpx;', $marginTop );
            }
            if ( is_numeric( $marginBottom ) ) {
              $textStyle[] = sprintf( 'margin-bottom:%dpx;', $marginBottom );
            }

            if ( ! empty( $textStyle ) ) {
              $atts['style'] = sprintf( '%s', esc_attr( implode( '', $textStyle ) ) );
            }


            $markerCustomFields[] = [
              'id'       => $cf,
              'type'     => $cf_type,
              'name'     => $cfName,
              'image'    => $image,
              'showName' => $cf_show_name,
              'atts'     => $atts,
              'value'    => $checked
            ];

            break;
        }
      }
    }
  }

  return apply_filters( 'twer_get_custom_fields_data', $markerCustomFields, $markerId, $destination, $post_meta );
}


