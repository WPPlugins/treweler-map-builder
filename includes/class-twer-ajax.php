<?php
/**
 * Treweler TWER_AJAX. AJAX Event Handlers.
 *
 * @class   TWER_AJAX
 * @package Treweler\Classes
 */

defined( 'ABSPATH' ) || exit;

/**
 * TWER_Ajax class.
 */
class TWER_AJAX {

  /**
   * Hook in ajax handlers.
   */
  public static function init() {
    add_action( 'init', array( __CLASS__, 'define_ajax' ), 0 );
    add_action( 'template_redirect', array( __CLASS__, 'do_twer_ajax' ), 0 );
    self::add_ajax_events();
  }

  /**
   * Get TWER Ajax Endpoint.
   *
   * @param string $request Optional.
   *
   * @return string
   */
  public static function get_endpoint( $request = '' ) {
    return esc_url_raw( apply_filters( 'twer_ajax_get_endpoint', add_query_arg( 'twer-ajax', $request, remove_query_arg( array( 'remove_item', 'add-to-cart', 'added-to-cart', 'order_again', '_wpnonce' ), home_url( '/', 'relative' ) ) ), $request ) );
  }

  /**
   * Set TWER AJAX constant and headers.
   */
  public static function define_ajax() {
    // phpcs:disable
    if ( ! empty( $_GET['twer-ajax'] ) ) {
      twer_maybe_define_constant( 'DOING_AJAX', true );
      twer_maybe_define_constant( 'TWER_DOING_AJAX', true );
      if ( ! WP_DEBUG || ( WP_DEBUG && ! WP_DEBUG_DISPLAY ) ) {
        @ini_set( 'display_errors', 0 ); // Turn off display_errors during AJAX events to prevent malformed JSON.
      }
      $GLOBALS['wpdb']->hide_errors();
    }
    // phpcs:enable
  }

  /**
   * Send headers for TWER Ajax Requests.
   *
   * @since 1.14
   */
  private static function twer_ajax_headers() {
    if ( ! headers_sent() ) {
      send_origin_headers();
      send_nosniff_header();
      twer_nocache_headers();
      header( 'Content-Type: text/html; charset=' . get_option( 'blog_charset' ) );
      header( 'X-Robots-Tag: noindex' );
      status_header( 200 );
    } elseif ( defined( WP_DEBUG ) && true === WP_DEBUG ) {
      headers_sent( $file, $line );
      trigger_error( "twer_ajax_headers cannot set headers - headers already sent by {$file} on line {$line}", E_USER_NOTICE ); // @codingStandardsIgnoreLine
    }
  }

  /**
   * Check for TWER Ajax request and fire action.
   */
  public static function do_twer_ajax() {
    global $wp_query;

    // phpcs:disable WordPress.Security.NonceVerification.Recommended
    if ( ! empty( $_GET['twer-ajax'] ) ) {
      $wp_query->set( 'twer-ajax', sanitize_text_field( wp_unslash( $_GET['twer-ajax'] ) ) );
    }

    $action = $wp_query->get( 'twer-ajax' );

    if ( $action ) {
      self::twer_ajax_headers();
      $action = sanitize_text_field( $action );
      do_action( 'twer_ajax_' . $action );
      wp_die();
    }
    // phpcs:enable
  }

  /**
   * Hook in methods - uses WordPress ajax handlers (admin-ajax).
   */
  public static function add_ajax_events() {
    $ajax_events_nopriv = [
      'get_markers',
      'get_popups'
    ];

    foreach ( $ajax_events_nopriv as $ajax_event ) {
      add_action( 'wp_ajax_twer_' . $ajax_event, array( __CLASS__, $ajax_event ) );
      add_action( 'wp_ajax_nopriv_twer_' . $ajax_event, array( __CLASS__, $ajax_event ) );

      // TWER AJAX can be used for frontend ajax requests.
      add_action( 'twer_ajax_' . $ajax_event, array( __CLASS__, $ajax_event ) );
    }

//		$ajax_events = array(
//			'feature_product',
//		);
//
//		foreach ( $ajax_events as $ajax_event ) {
//			add_action( 'wp_ajax_twer_' . $ajax_event, array( __CLASS__, $ajax_event ) );
//		}

		$ajax_private_events = array(
      'get_colorpicker_colors',
      'add_colorpicker_color',
      'delete_colorpicker_color',
      'stop_generate_geojson',
      'generate_geojson',
      'generate_geojson_status',
      'search_markers'
		);

		foreach ( $ajax_private_events as $ajax_event ) {
			add_action(
				'wp_ajax_twer_' . $ajax_event,
				function() use ( $ajax_event ) {
					call_user_func( array( __CLASS__, $ajax_event ) );
				}
			);
		}
  }

  private static function search_markers() {
    $search_phrase = $_GET['search'] ?? '';
    $paged = $_GET['page'] ?? 1;

    $args = [
      's'           => $search_phrase,
      'post_type'   => 'marker',
      'post_status' => 'publish',
      'posts_per_page' => 10,
      'paged'       => $paged,
      'fields'      => 'ids'
    ];

    $query = new WP_Query($args);

    $result = [];
    foreach ($query->posts as $id) {
      $result[] = [
        'id'   => $id,
        'text' => get_the_title($id)
      ];
    }

    wp_send_json([
      'results' => $result,
      'pagination' => [
        'more' => $paged < $query->max_num_pages
      ]
    ]);
  }

  private static function stop_generate_geojson() {
    @ini_set( 'memory_limit', '4000M' );
    if ( function_exists( 'gc_enable' ) ) {
      gc_enable(); // phpcs:ignore PHPCompatibility.FunctionUse.NewFunctions.gc_enableFound
    }
    twer_set_time_limit( 0 );
    @ob_flush();
    @flush();

    $uploads_dir = wp_upload_dir();
    $basedir     = $uploads_dir['basedir'] . '/treweler/';

    if ( ! file_exists( $basedir ) ) {
      wp_mkdir_p( $basedir );
    }

    file_put_contents( $basedir . 'treweler-stop-generate.dat', 'stop' );
    wp_send_json('ok test');
  }

  private static function generate_geojson_status() {
    @ini_set( 'memory_limit', '4000M' );
    if ( function_exists( 'gc_enable' ) ) {
      gc_enable(); // phpcs:ignore PHPCompatibility.FunctionUse.NewFunctions.gc_enableFound
    }
    twer_set_time_limit( 0 );
    @ob_flush();
    @flush();


    $page = isset( $_POST['page'] ) ?  twer_clean( wp_unslash( $_POST['page'] ) ) : '';
    $postfix = !empty($page) ? '_' . $page : '';

    wp_send_json( get_transient( "treweler_generate_geojson_progress" . $postfix ) );
  }

  /**
   * @throws \Random\RandomException
   */
  private static function generate_geojson() {
    @ini_set( 'memory_limit', '4000M' );
    if ( function_exists( 'gc_enable' ) ) {
      gc_enable(); // phpcs:ignore PHPCompatibility.FunctionUse.NewFunctions.gc_enableFound
    }
    twer_set_time_limit( 0 );
    @ob_flush();
    @flush();

    $map_ids = isset( $_POST['map_id'] ) ? [ (int) twer_clean( wp_unslash( $_POST['map_id'] ) ) ] : 0;
    $page = isset( $_POST['page'] ) ?  twer_clean( wp_unslash( $_POST['page'] ) ) : '';
    $postfix = !empty($page) ? '_' . $page : '';


    $transient_name = "treweler_generate_geojson_progress" . $postfix;
    delete_transient( $transient_name );
    $generate_info = [
      'process'         => true,
      'percent'         => 0,
      'generated'       => 0,
      'generated_maps'  => [],
      'start'           => current_time( 'timestamp' ),
      'start_formatted' => date( 'Y/m/d \a\t g:i:s a', current_time( 'timestamp' ) ),
      'end'             => '',
      'end_formatted'   => '',
      'errors'          => []
    ];
    set_transient( $transient_name, $generate_info, HOUR_IN_SECONDS );

    $total_percents = random_int( 90, 99 );

    $uploads_dir = wp_upload_dir();
    $basedir     = $uploads_dir['basedir'] . '/treweler/treweler-stop-generate.dat';



    if (file_exists($basedir)) {
      unlink($basedir);
    }

    try {
      if ( empty( $map_ids ) ) {
        $all_map_ids = twer_get_all_maps_ids();
        $map_ids = [];
        foreach ( $all_map_ids as $map_id ) {
          $meta_value = get_post_meta( $map_id, TWER_META_PREFIX . 'map_performance', true );
          $geojson = $meta_value['geojson'] ?: '';
          $enable_generation = twerGetNormalMetaCheckboxValue( $geojson );
          if ( 'yes' === $enable_generation ) {
            $map_ids[] = $map_id;
          }
        }
      }


      if(file_exists( $basedir)) {
        throw new Exception('Stop');
      }

      if ( empty( $map_ids ) ) {
        throw new Exception( "Empty maps ids" );
      }

      $total = 0;
      foreach ( $map_ids as $map_id ) {
        $total += count( twer_get_markers_ids_for_map( $map_id ) );
      }

      foreach ( $map_ids as $map_id ) {
        if(file_exists( $basedir)) {
          throw new Exception('Stop');
        }
        $markers_ids = twer_get_markers_ids_for_map( $map_id );
        if ( ! empty( $markers_ids ) ) {
          foreach ( $markers_ids as $marker_id ) {
            if(file_exists( $basedir)) {
              throw new Exception('Stop');
            }

            twer_update_marker_data( $marker_id );

            $generate_info['generated'] ++;
            $generate_info['percent'] = round( ( $generate_info['generated'] / $total ) * $total_percents );

            set_transient( $transient_name, $generate_info, HOUR_IN_SECONDS );
          }
          twer_generate_map_geojson_files( $map_id, [ 'cache' => true ] );

        }
        $generate_info['generated_maps'][] = $map_id;
        set_transient( $transient_name, $generate_info, HOUR_IN_SECONDS );
      }
    }catch ( \Exception $ex ) {
      $generate_info['errors'] = new WP_Error( 228, __( 'Generate GeoJson error' ) );
    }


    $generate_info['percent'] = 100;
    $generate_info['process'] = false;
    $generate_info['end'] = current_time( 'timestamp' );
    $generate_info['end_formatted'] = date( 'Y/m/d \a\t g:i:s a', current_time( 'timestamp' ) );
    set_transient( $transient_name, $generate_info, HOUR_IN_SECONDS );

    if (file_exists($basedir)) {
      unlink($basedir);
    }


    if ( ! empty( $map_ids ) ) {
      foreach ( $map_ids as $map_id ) {
        update_post_meta( $map_id, '_treweler_generated_geojson_data', $generate_info );
      }
    }


    wp_send_json( $generate_info );
  }

  public static function get_popups() {
    @ini_set( 'memory_limit', '4000M' );
    if ( function_exists( 'gc_enable' ) ) {
      gc_enable(); // phpcs:ignore PHPCompatibility.FunctionUse.NewFunctions.gc_enableFound
    }
    twer_set_time_limit( 0 );
    @ob_flush();
    @flush();

    $map_id = isset( $_POST['map_id'] ) ? (int) twer_clean( wp_unslash( $_POST['map_id'] ) ) : 0;

    $popups = twer_get_popups( $map_id );


    wp_send_json( $popups );
  }


  public static function get_markers() {
    @ini_set( 'memory_limit', '4000M' );
    if ( function_exists( 'gc_enable' ) ) {
      gc_enable(); // phpcs:ignore PHPCompatibility.FunctionUse.NewFunctions.gc_enableFound
    }
    twer_set_time_limit( 0 );
    @ob_flush();
    @flush();

    $map_id = isset( $_POST['map_id'] ) ? (int) twer_clean( wp_unslash( $_POST['map_id'] ) ) : 0;
    $category = $_POST['category'] ?? '';

    if ( empty( $map_id ) ) {
      wp_send_json_error( new WP_Error( 404, __( 'Map is not defined', 'treweler' ), 'undefined_map' ) );
    }

    $markers = TWER_Marker::get($map_id, [
        'category' => $category
    ]);

    wp_send_json_success( $markers );
  }

  private static function get_colorpicker_colors() {
    $colors = get_option( 'treweler_mapbox_colorpicker_custom_color', [] );
    $colors = !empty( $colors ) ? explode('|', $colors) : [];
    wp_send_json_success( $colors  );
  }

  private static function add_colorpicker_color() {
    $color = twer_clean( wp_unslash( $_POST['color'] ) );
    $colors = get_option( 'treweler_mapbox_colorpicker_custom_color', [] );

    $colors = ! empty( $colors ) ? explode( '|', $colors ) : [];
    $colors[] = $color;

    update_option( 'treweler_mapbox_colorpicker_custom_color', implode( '|', $colors ) );

    wp_send_json_success( $colors );
  }

  private static function delete_colorpicker_color() {
    $color = twer_clean( wp_unslash( $_POST['color'] ) );
    $colors = get_option( 'treweler_mapbox_colorpicker_custom_color', [] );
    $colors = ! empty( $colors ) ? explode( '|', $colors ) : [];
    $new_colors = array_values( array_filter( $colors, fn( $item ) => $item !== $color ) );
    update_option( 'treweler_mapbox_colorpicker_custom_color', implode( '|', $new_colors ) );

    wp_send_json_success( $new_colors );
  }
}

TWER_AJAX::init();
