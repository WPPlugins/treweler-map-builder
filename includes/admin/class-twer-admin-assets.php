<?php
/**
 * Load assets
 *
 * @package Treweler/Admin
 * @version 0.24
 */

if ( ! defined( 'ABSPATH' ) ) {
  exit;
}

if ( ! class_exists( 'TWER_Admin_Assets', false ) ) :

  /**
   * TWER_Admin_Assets Class.
   */
  class TWER_Admin_Assets {

    /**
     * Hook in tabs.
     */
    public function __construct() {
      add_action( 'admin_enqueue_scripts', [ $this, 'admin_styles' ] );
      add_action( 'admin_enqueue_scripts', [ $this, 'admin_scripts' ] );
      add_action( 'admin_head', [ $this, 'printAdminHeadStyles' ], 1 );

      add_action( 'admin_enqueue_scripts', [ $this, 'admin_scripts_unloader' ], 999 );

    }



    function admin_scripts_unloader() {
      $screen = get_current_screen();
      $screen_id = $screen->id ?? '';

      if ( in_array( $screen_id, twer_get_screen_ids(), true ) ) {

//        wp_deregister_script('wp-lists');
//        wp_dequeue_script('wp-lists');

        wp_dequeue_style( 'select2' );
        wp_deregister_style( 'select2' );

        wp_dequeue_script( 'select2' );
        wp_deregister_script( 'select2' );

      }
    }

    function printAdminHeadStyles() {
      $screen = get_current_screen();
      $screen_id = $screen ? $screen->id : '';

      if ( $screen_id === 'plugins' && TWER_IS_FREE ) { ?>
          <style>
            [data-slug="treweler"] .row-actions {
              white-space: nowrap;
            }
          </style>
        <?php
      }
    }


    /**
     * Enqueue styles.
     */
    public function admin_styles() {
      global $wp_scripts;

      $screen = get_current_screen();
      $screen_id = $screen ? $screen->id : '';


      if ( in_array( $screen_id, twerGetScreenIdsUsedMapbox(), true ) ) {
        wp_enqueue_style( 'treweler-mapbox-lib-style', TWER()->plugin_url() . '/libs/assets/mapbox-gl.css', [], '3.17.0' );
        wp_enqueue_style( 'treweler-mapbox-lib-geocoder-style', TWER()->plugin_url() . '/libs/assets/mapbox-gl-geocoder.css', [], TWER_VERSION );
        wp_enqueue_style( 'treweler-mapbox-lib-draw-style', TWER()->plugin_url() . '/libs/assets/mapbox-gl-draw.css', [], TWER_VERSION );
      }

      $ignore_pages = ['treweler_page_treweler-settings', 'treweler-import'];

      wp_enqueue_style( 'treweler-fonticonpicker-style', TWER()->plugin_url() . '/libs/assets/fonticonpicker/jquery.fonticonpicker.min.css', null, '3.1.1' );
      wp_enqueue_style( 'treweler-fonticonpicker-theme-style', TWER()->plugin_url() . '/libs/assets/fonticonpicker/jquery.fonticonpicker.grey.min.css', null, '3.1.1' );
      wp_enqueue_style( 'treweler-select2-style', TWER()->plugin_url() . '/libs/assets/select2.min.css', null, '4.1.0' );

      if ( TWER_IS_FREE && in_array( $screen_id, twer_get_free_screen_ids() ) ) {
        wp_enqueue_style( 'treweler-free', TWER()->plugin_url() . '/assets/css/treweler-free.css', [], TWER_VERSION );
      }

      if ( in_array( $screen_id, twerGetScreenIdsUsedMaterialIcons(), true ) ) {
        wp_enqueue_style( 'treweler-icons', 'https://fonts.googleapis.com/css2?family=Material+Icons&display=block', [], TWER_VERSION );
      }



      if ($screen_id === 'page' ) {
        wp_enqueue_style( 'treweler-style', TWER()->plugin_url() . '/assets/css/treweler-admin-new.css', [], TWER_VERSION );
      }

      if ( $screen_id === 'marker' ) {
        wp_enqueue_style( 'treweler-style', TWER()->plugin_url() . '/assets/css/treweler-admin-markers.css', [], TWER_VERSION );
      }

      if ( $screen_id === 'treweler_page_treweler-settings' || $screen_id === 'route' ) {
        wp_enqueue_style( 'treweler-codemirror-style', TWER()->plugin_url() . '/libs/assets/codemirror/codemirror.min.css', null, '5.62.3');
        wp_enqueue_style( 'treweler-codemirror-hint-style', TWER()->plugin_url() . '/libs/assets/codemirror/show-hint.min.css', null, '5.62.3');

        wp_enqueue_style( 'treweler-style', TWER()->plugin_url() . '/assets/styles/admin/treweler-admin-pro.css', [], TWER_VERSION );
      }

      if ( $screen_id === 'treweler_page_treweler-addons') {
        wp_enqueue_style( 'treweler-style', TWER()->plugin_url() . '/assets/styles/admin/treweler-admin-pro.css', [], TWER_VERSION );
      }

      // Register admin styles.
      if ( $screen_id === 'map' ||  $screen_id === 'marker' ) {
          wp_enqueue_style( 'treweler-style', TWER()->plugin_url() . '/assets/css/treweler-admin.css', [], TWER_VERSION );
      }

    }


    /**
     * Enqueue scripts.
     */
    public function admin_scripts() {

      $screen = get_current_screen();
      $screen_id = $screen->id ?? '';
      $suffix = defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ? '' : '.min';

      $custom_color = get_option( 'treweler_mapbox_colorpicker_custom_color' );
      $defaultColors = '#F44336|#EC407A|#E046C6|#B94AEF|#8559FF|#317DFC|#426D7E|#027F71|#008A43|#238C28|#4B7715|#756B11|#C06018|#9B5A45|#505050|#00B0F6|#00C5AF|#00BC5B|#18AF1F|#5DA900|#A19100|#FF7814|#FF5D28|#FFFFFF|#000000|';



      wp_register_script( 'treweler-color-picker-script', TWER()->plugin_url() . '/libs/assets/acolorpicker.min.js', null, '1.2.1', [ 'in_footer' => false ] );
      wp_register_script( 'treweler-select2-script', TWER()->plugin_url() . '/libs/assets/select2.min.js', null, '4.1.0', [ 'in_footer' => false ] );

      wp_register_script( 'treweler-core', TWER()->plugin_url() . '/assets/scripts/admin/treweler-core.js', [ 'treweler-color-picker-script', 'treweler-select2-script', 'jquery', 'jquery-ui-sortable' ], TWER_VERSION, [ 'in_footer' => true ] );

      $wp_localize_script = [
        'url'              => admin_url( 'admin-ajax.php' ),
        'api_key'          => twer_get_api_key(),
        'post_id'          => get_the_ID(),
        'default_map_category' => get_option( 'default_map_category', 0 ),
        'api_key_is_valid' => twer_is_valid_apikey(),
        'fonts_url'        => TWER()->plugin_url() . '/assets/fonts/',
        'strings'          => [
          'unlim' => esc_html__( 'Unlimited', 'treweler' )
        ],
        'custom_colors'    => $custom_color,
        'default_colors'   => $defaultColors
      ];

	    if ( in_array( $screen_id, twerGetScreenIdsUsedMapbox(), true ) ) {

            wp_enqueue_script( 'treweler-mapbox-lib', TWER()->plugin_url() . '/libs/assets/mapbox-gl.js', [ 'jquery' ], '3.17.0', true );

		    wp_enqueue_script( 'treweler-mapbox-lib-geocoder', TWER()->plugin_url() . '/libs/assets/mapbox-gl-geocoder.min.js', [ 'jquery' ], TWER_VERSION, true );
		    wp_enqueue_script( 'treweler-mapbox-lib-draw', TWER()->plugin_url() . '/libs/assets/mapbox-gl-draw.js', [ 'jquery' ], TWER_VERSION, true );
	    }

      // Register scripts.
      if ( in_array( $screen_id, twer_get_screen_ids() ) ) {

        wp_enqueue_media();
        wp_enqueue_script( 'jquery-ui-slider' );
        wp_enqueue_script( 'jquery-ui-sortable' );

        $ignore_pages = ['treweler_page_treweler-settings', 'treweler-import', 'twer-import'];


        wp_enqueue_script( 'treweler-icon-picker-script', TWER()->plugin_url() . '/libs/assets/fonticonpicker/jquery.fonticonpicker.min.js', null, '3.1.1', [ 'in_footer' => false ] );
        wp_enqueue_script( 'treweler-color-picker-script');
        wp_enqueue_script( 'treweler-select2-script');

        if($screen_id === 'map' || $screen_id === 'marker') {
          wp_enqueue_script( 'treweler-helpers', TWER()->plugin_url() . '/assets/scripts/admin/treweler-helpers.js', [ 'jquery' ], TWER_VERSION, true );
        }



        if ( $screen_id === 'map' ) {
          wp_enqueue_script( 'treweler-script', TWER()->plugin_url() . '/assets/scripts/admin/treweler-map.js', [ 'jquery', 'jquery-ui-sortable' ], TWER_VERSION, true );
          wp_enqueue_script( 'treweler-shortcode', TWER()->plugin_url() . '/assets/scripts/admin/treweler-manage-shortcode.js', [ 'treweler-script' ], TWER_VERSION, true );
        } elseif ( $screen_id === 'marker' ) {

          $cpt_templates = get_posts( [
            'post_status'    => 'publish',
            'post_type'      => 'twer-templates',
            'numberposts'    => - 1,
            'posts_per_page' => - 1,
            'order'          => 'ASC',
            'fields' => 'ids'
          ] );

          if ( ! empty( $cpt_templates ) ) {
            $templates = [];
            foreach ( $cpt_templates as $id ) {
              $meta = (object) wp_parse_args(twer_get_data( $id ), [
                'popup_position' => 'above',
                'popup_position_options' => 'top_left',
                'popup_offset' => ['x' => '', 'y' => ''],
                'template' => [
                    'popup_display_breakpoint' => '',
                    'offset_breakpoint' => ''
                ]
              ]);
              $meta->uniqueTemplateCustomFieldsIds = twerGetUniqueCustomFieldsIds( $id );
              $templates[ $id ] = $meta;
            }

            $wp_localize_script['templates'] = $templates;
          }


          $wp_localize_script['order'] = [
              'title' => esc_html__('Store Locator Order', 'treweler')
          ];

          wp_enqueue_script( 'treweler-script', TWER()->plugin_url() . '/assets/scripts/admin/treweler-marker.js', [ 'jquery', 'jquery-ui-sortable' ], TWER_VERSION, true );
        } elseif ( $screen_id === 'route' ) {
          wp_enqueue_script( 'treweler-script', TWER()->plugin_url() . '/assets/scripts/admin/treweler-manage-routes.js', [ 'jquery', 'jquery-ui-slider', 'jquery-ui-sortable', 'wp-i18n' ], TWER_VERSION, true );
          wp_enqueue_script( 'treweler-core');

        } elseif ( $screen_id === 'treweler_page_treweler-settings' ) {

          wp_enqueue_script( 'treweler-codemirror-script', TWER()->plugin_url() . '/libs/assets/codemirror/codemirror.min.js', null, '5.62.3', [ 'in_footer' => false ] );
          wp_enqueue_script( 'treweler-codemirror-css-mode-script', TWER()->plugin_url() . '/libs/assets/codemirror/modes/css.min.js', null, '5.62.3',  [ 'in_footer' => false ]);
          wp_enqueue_script( 'treweler-codemirror-js-mode-script', TWER()->plugin_url() . '/libs/assets/codemirror/modes/javascript.min.js', null, '5.62.3',  [ 'in_footer' => false ]);
          wp_enqueue_script( 'treweler-codemirror-hint-script', TWER()->plugin_url() . '/libs/assets/codemirror/show-hint.min.js', null, '5.62.3',  [ 'in_footer' => false ]);



          wp_enqueue_script( 'treweler-script', TWER()->plugin_url() . '/assets/scripts/admin/treweler-settings.js', [ 'jquery', 'wp-i18n' ], TWER_VERSION, true );
        }



        wp_localize_script( 'treweler-script', 'twer_ajax', $wp_localize_script );

        wp_set_script_translations( 'treweler-script', 'treweler', TWER()->plugin_path() . '/languages' );
      }


      if ( $screen_id === 'page' ) {
        wp_enqueue_script( 'treweler-script', TWER()->plugin_url() . '/assets/scripts/admin/treweler-manage-page-map.js', [ 'jquery', 'wp-i18n' ], TWER_VERSION, true );
      }




      wp_set_script_translations( 'treweler-script', 'treweler' );
    }


  }

endif;

return new TWER_Admin_Assets();
