<?php
/**
 * Treweler Admin
 *
 * @class    TWER_Admin
 * @package  Treweler/Admin
 * @version  0.26
 */

if ( ! defined( 'ABSPATH' ) ) {
  exit; // Exit if accessed directly.
}


class TWER_Admin {

  public function __construct() {
    add_action( 'init', [ $this, 'includes' ] );
    add_action( 'admin_init', [ $this, 'register_settings' ] );

    add_action( 'wp_ajax_treweler_get_admin_token', [ $this, 'get_admin_token' ] );
    add_action( 'wp_ajax_treweler_add_colorpicker_custom_color', [ $this, 'add_colorpicker_custom_color' ] );

    add_filter( 'admin_body_class', [ $this, 'include_admin_body_class' ], 9999 );
    add_action( 'before_delete_post', [ $this, 'before_delete_map' ] );
  }


  public function before_delete_map( $post_id ) {
    if ( get_post_type( $post_id ) === 'map' ) {
      require_once ABSPATH . 'wp-admin/includes/class-wp-filesystem-base.php';
      require_once ABSPATH . 'wp-admin/includes/class-wp-filesystem-direct.php';

      $upload_dir   = wp_upload_dir();
      $dir_to_delete = $upload_dir['basedir'] . '/treweler/map-' . $post_id;

      $fs = new \WP_Filesystem_Direct( null );
      $fs->delete( $dir_to_delete, true );
    }
  }


  public function includes() {
    include_once __DIR__ . '/twer-admin-functions.php';
    include_once __DIR__ . '/class-twer-admin-post-types.php';
    include_once __DIR__ . '/class-twer-admin-menus.php';
    include_once __DIR__ . '/class-twer-admin-assets.php';
  }


  public function include_admin_body_class( $classes ) {
    $screen    = get_current_screen();
    $screen_id = $screen ? $screen->id : '';

    $pluginClasses   = [ 'treweler-active' ];
    $pluginClasses[] = ( defined( 'TWER_IS_FREE' ) && TWER_IS_FREE ) ? 'treweler-free' : 'treweler-pro';

    if ( ( defined( 'TWER_IS_FREE' ) && TWER_IS_FREE )
         && function_exists( 'twer_get_free_screen_ids' )
         && in_array( $screen_id, twer_get_free_screen_ids(), true ) ) {
      $pluginClasses[] = 'treweler-is-free-page';
    }

    $classes .= ' ' . implode( ' ', $pluginClasses );
    return $classes;
  }


  public function add_colorpicker_custom_color() {
    $color = isset( $_POST['cust_color'] ) ? trim( wp_unslash( $_POST['cust_color'] ) ) : '';
    update_option( 'treweler_mapbox_colorpicker_custom_color', $color );
    echo get_option( 'treweler_mapbox_colorpicker_custom_color' );
    wp_die();
  }


  public function register_settings() {

    register_setting(
      'treweler-options',
      'treweler',
      [ 'sanitize_callback' => [ $this, 'sanitize' ] ]
    );


    add_settings_section(
      'treweler-section',
      '',
      null,
      'treweler-settings'
    );

    add_settings_field(
      'api_key',
      esc_html__( 'Mapbox Access Token', 'treweler' ),
      [ $this, 'api_key_cb' ],
      'treweler-settings',
      'treweler-section',
      [ 'label_for' => 'api_key' ]
    );

    if ( defined( 'TWER_IS_FREE' ) && TWER_IS_FREE ) {
      add_settings_field(
        'google_sheets_api_json',
        esc_html__( 'Google Sheets Credentials ', 'treweler' ),
        [ $this, 'google_sheets_api_json_cb' ],
        'treweler-settings',
        'treweler-section'
      );

      add_settings_field(
        'generate_geojson',
        esc_html__( 'Generate GeoJSON ', 'treweler' ),
        [ $this, 'generate_geojson_cb' ],
        'treweler-settings',
        'treweler-section'
      );
    }


    add_settings_section(
      'treweler-section-css',
      '',
      null,
      'treweler-settings-css'
    );


    add_settings_field(
      'css',
      '',
      [ $this, 'css_cb' ],
      'treweler-settings-css',
      'treweler-section-css'
    );


    add_settings_section(
      'treweler-section-js',
      '',
      null,
      'treweler-settings-js'
    );

    add_settings_field(
      'js',
      '',
      [ $this, 'js_cb' ],
      'treweler-settings-js',
      'treweler-section-js'
    );

    do_action( 'treweler_register_settings_done' );
  }


  public function google_sheets_api_json_cb() { ?>
      <div class="form-row align-items-stretch">
          <div class="form-group col">
              <div class="twer-attach">
                  <div class="twer-attach__thumb js-twer-attach-thumb">
                      <button type="button" class="btn btn-outline-light twer-attach__add-media" style="display:block;"><?php _e( 'Select JSON File', 'treweler' ); ?></button>
                  </div>
              </div>
          </div>
      </div>
    <?php
    echo '<p style="font-size: 14px; margin-bottom: 0; margin-top: 5px; color: #6B7280; font-weight: 300;" class="description">';
    echo sprintf(
      '%s %s%s%s %s %s%s%s %s',
      esc_html__( 'Upload a valid', 'treweler' ),
      '<a  style="text-decoration: underline;" href="https://www.youtube.com/watch?v=k_Y4aiz1nt8" target="_blank">',
      esc_html__( 'Google Sheets API JSON File', 'treweler' ),
      '</a>',
      esc_html__( 'to enable the', 'treweler' ),
      '<a style="text-decoration: underline;" href="' . admin_url( 'edit.php?post_type=treweler-import' ) . '" target="_blank">',
      esc_html__( 'Import', 'treweler' ),
      '</a>',
      esc_html__( 'functionality', 'treweler' )
    );
    echo '</p>';
  }


  public function generate_geojson_cb() { ?>
      <div class="form-row align-items-stretch">
          <div class="form-group col">
              <button type="button" class="btn btn-sm btn-primary" disabled><?php esc_html_e( 'Generate Files', 'treweler' ); ?></button>
          </div>
      </div>
    <?php
    echo '<p style="font-size: 14px; margin-bottom: 0; margin-top: 10px; color: #6B7280; font-weight: 300;" class="description">';
    esc_html_e( 'Generate all GeoJSON files for maps with the GeoJSON Source setting enabled', 'treweler' );
    echo '</p>';
  }


  public function api_key_cb() {
    $options = get_option( 'treweler' );
    ?>
      <div class="form-row align-items-stretch">
          <div class="form-group col">
            <?php
            printf(
              '<input type="text" id="api_key" name="treweler[api_key]" value="%s" class="form-control form-control-sm">',
              isset( $options['api_key'] ) ? esc_attr( $options['api_key'] ) : ''
            );

            echo '<p style="font-size: 14px; margin-bottom: 0; margin-top: 7px; color: #6B7280; font-weight: 300;" class="description">';
            echo sprintf(
              '%s %s%s%s %s',
              esc_html__( 'Enter a valid', 'treweler' ),
              '<a style="text-decoration: underline;" href="https://account.mapbox.com/access-tokens/" target="_blank">',
              esc_html__( 'Mapbox Access Token', 'treweler' ),
              '</a>',
              esc_html__( 'to enable all plugin features', 'treweler' )
            );
            echo '</p>';
            ?>
          </div>
      </div>
    <?php
  }


  public function css_cb() {
    $options = get_option( 'treweler' );
    ?>
      <textarea id="js-twer-editor-textarea-css"
                class="d-none"
                rows="30"
                cols="8"
                name="treweler[css]"><?php echo isset( $options['css'] ) ? esc_textarea( $options['css'] ) : ''; ?></textarea>
    <?php
  }


  public function js_cb() {
    $options = get_option( 'treweler' );
    ?>
      <textarea id="js-twer-editor-textarea-js"
                class="d-none"
                rows="30"
                cols="8"
                name="treweler[js]"><?php echo isset( $options['js'] ) ? esc_textarea( $options['js'] ) : ''; ?></textarea>
    <?php
  }


  public function sanitize( $input ) {


    $old   = get_option( 'treweler', [] );
    $input = apply_filters( 'twer_settings_validation', $input, $old );


    $new = is_array($old) ? $old : [];


    if ( array_key_exists('api_key', $input) ) {
      $api_key = trim( (string) $input['api_key'] );
      if ( $api_key === '' ) {
        add_settings_error( 'treweler-options', 'treweler_invalid_api', esc_html__( 'API key cannot be empty.', 'treweler' ) );
      } else {
        $response = wp_remote_get( 'https://api.mapbox.com/tokens/v2?access_token=' . $api_key );
        if ( is_wp_error( $response ) ) {
          add_settings_error( 'treweler-options', 'treweler_error',
            sprintf( esc_html__( 'Something went wrong: %s', 'treweler' ), $response->get_error_message() )
          );
        } elseif ( wp_remote_retrieve_response_code( $response ) === 200 ) {
          $body = json_decode( wp_remote_retrieve_body( $response ), true );
          $code = isset( $body['code'] ) ? $body['code'] : '';
          if ( $code !== 'TokenValid' ) {
            add_settings_error( 'treweler-options', 'treweler_invalid_api',
              esc_html__( 'Enter a valid Mapbox Access Token.', 'treweler' ) );
          }
        }
      }

      $new['api_key'] = $api_key;
      unset($input['api_key']);
    }


    foreach ( ['css','js'] as $key ) {
      if ( array_key_exists($key, $input) ) {
        $new[$key] = $input[$key];
        unset($input[$key]);
      }
    }


    foreach ( $input as $k => $v ) {
      $new[$k] = $v;
    }

    return $new;
  }


  public function get_admin_token() {
    if ( function_exists( 'twer_get_api_key' ) ) {
      $api_key = twer_get_api_key();
    } else {
      $opts    = get_option( 'treweler', [] );
      $api_key = isset( $opts['api_key'] ) ? $opts['api_key'] : '';
    }
    echo base64_encode( "###" . $api_key . "###" );
    exit;
  }
}

return new TWER_Admin();
