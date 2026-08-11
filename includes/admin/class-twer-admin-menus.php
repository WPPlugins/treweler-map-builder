<?php
/**
 * Setup menus in WP admin (hook- & filter-friendly).
 *
 * @package Treweler\Admin
 * @version 1.16.1
 */

defined( 'ABSPATH' ) || exit;

if ( class_exists( 'TWER_Admin_Menus', false ) ) {
  return new TWER_Admin_Menus();
}


class TWER_Admin_Menus {

  const HIDE_CSS_CLASS = 'hide-if-js';

  public function __construct() {

    add_action( 'admin_menu', [ $this, 'admin_menu' ], 9 );
    add_action( 'admin_menu', [ $this, 'settings_menu' ], 50 );
    add_action( 'admin_menu', [ $this, 'addons_menu' ], 51 );
    add_action( 'admin_menu', [ $this, 'menu_order_count' ], 60 );
    add_filter( 'custom_menu_order', [ $this, 'custom_menu_order' ] );

    if ( defined('TWER_IS_FREE') && TWER_IS_FREE ) {
      add_action( 'admin_menu', [ $this, 'free_menu' ], 55 );
      add_action( 'admin_menu', [ $this, 'addTrewelerWebsiteMenuItem' ], 65 );
    }
  }


  public function free_menu() {
    $menuItems = [
      [ 'slug' => 'shapes',        'label' => esc_html__( 'Shapes', 'treweler' ) ],
      [ 'slug' => 'categories',    'label' => esc_html__( 'Categories', 'treweler' ) ],
      [ 'slug' => 'custom-fields', 'label' => esc_html__( 'Custom Fields', 'treweler' ) ],
      [ 'slug' => 'templates',     'label' => esc_html__( 'Templates', 'treweler' ) ],
      [ 'slug' => 'import',        'label' => esc_html__( 'Import', 'treweler' ) ],
    ];

    foreach ( $menuItems as $menuItem ) {
      add_submenu_page( 'treweler', $menuItem['label'], $menuItem['label'], 'edit_treweler', 'treweler-' . $menuItem['slug'],  'twerGoToProNotice' );
    }
  }


  public function addTrewelerWebsiteMenuItem() {
    global $submenu;
    $permalinkLabel = sprintf( '<span style="color:#7ab44b;">%s</span>', esc_html__( 'Treweler Pro', 'treweler' ) );
    $submenu['treweler'][] = [ $permalinkLabel, 'edit_treweler', 'https://treweler.com' ];
  }


  public function addons_menu() {
    $addons_page = add_submenu_page(
      'treweler',
      esc_html__( 'Addons', 'treweler' ),
      esc_html__( 'Addons', 'treweler' ),
      'edit_treweler',
      'treweler-addons',
      [ $this, 'addons_page' ]
    );
    add_action( 'load-' . $addons_page, [ $this, 'addons_page_init' ] );
  }

  public function settings_menu() {
    $settings_page = add_submenu_page(
      'treweler',
      esc_html__( 'Treweler Settings', 'treweler' ),
      esc_html__( 'Settings', 'treweler' ),
      'edit_treweler',
      'treweler-settings',
      [ $this, 'settings_page' ]
    );
    add_action( 'load-' . $settings_page, [ $this, 'settings_page_init' ] );
  }


  public function addons_page() {
    if ( ! function_exists( 'is_plugin_active' ) ) {
      require_once ABSPATH . 'wp-admin/includes/plugin.php';
    }

    $smarty = new TWER_Smarty();

    $addons = [
      [
        'image' => [ 'src' => TWER()->plugin_url() . '/assets/images/addons/geojson.jpg', 'alt' => '' ],
        'title' => esc_html__('GeoJSON', 'treweler'),
        'description' => esc_html__('Extends the Treweler plugin functionality by adding support for GeoJSON file loading, enabling the display and styling of geodata directly from GeoJSON file format.', 'treweler'),
        'link' => [ 'url' => 'https://codecanyon.net/item/treweler-geojson-addon/56024616' ],
        'plugin' => 'treweler-geojson-addon/treweler-geojson-addon.php',
      ],
      [
        'image' => [ 'src' => TWER()->plugin_url() . '/assets/images/addons/3d.jpg', 'alt' => '' ],
        'title' => esc_html__('3D Models', 'treweler'),
        'description' => esc_html__('Extends the Treweler plugin functionality by adding support for 3D model integration, enabling the addition, configuration, and interactivity with 3D models directly on the map.', 'treweler'),
        'link' => [ 'url' => 'https://codecanyon.net/item/treweler-3d-models-addon/56282910' ],
        'plugin' => 'treweler-3d-models-addon/treweler-3d-models-addon.php',
      ],
      [
        'image' => [ 'src' => TWER()->plugin_url() . '/assets/images/addons/marker-submission.jpg', 'alt' => '' ],
        'title' => esc_html__('Marker Submission', 'treweler'),
        'description' => esc_html__('Extends the functionality of the Treweler plugin by allowing users to easily submit locations and their associated data directly through the map interface, enabling effective collaboration to build a detailed and dynamic map.', 'treweler'),
        'link' => [ 'url' => 'https://codecanyon.net/item/treweler-marker-submission-addon/57276573' ],
        'plugin' => 'treweler-marker-submission-addon/treweler-marker-submission-addon.php',
      ],
    ];

    foreach ( $addons as &$addon ) {
      if ( ! file_exists( WP_PLUGIN_DIR . '/' . $addon['plugin'] ) ) {
        $addon['button'] = [
          'label'     => esc_html__( 'Download', 'treweler' ),
          'link'      => $addon['link']['url'],
          'target'    => 'target="_blank"',
          'css_class' => 'twer-addon__button--download',
        ];
      } elseif ( is_plugin_active( $addon['plugin'] ) ) {
        $addon['button'] = [
          'label'     => esc_html__( 'Active', 'treweler' ),
          'link'      => admin_url( 'plugins.php' ),
          'target'    => '',
          'css_class' => 'twer-addon__button--active',
        ];
      } else {
        $addon['button'] = [
          'label'     => esc_html__( 'Deactivated', 'treweler'),
          'link'      => admin_url( 'plugins.php' ),
          'target'    => '',
          'css_class' => 'twer-addon__button--deactivated',
        ];
      }
    }
    unset( $addon );

    $freeAddonsNotice = [];
    if ( defined( 'TWER_IS_FREE' ) && TWER_IS_FREE ) {
      $freeAddonsNotice = [
        'prefix' => esc_html__( 'These addons are compatible with', 'treweler' ),
        'label'  => esc_html__( 'Treweler Pro', 'treweler' ),
        'suffix' => esc_html__( 'only.', 'treweler' ),
        'url'    => esc_url( 'https://treweler.com/' ),
      ];
    }

    $smarty->assign( 'free_addons_notice', $freeAddonsNotice );
    $smarty->assign( 'addons', $addons );
    $smarty->display( 'addons.tpl' );
  }


  public function settings_page() {
    $smarty  = new TWER_Smarty();
    $options = get_option( 'treweler', [] );

    $tabs = $this->get_default_tabs( $options );

    $tabs = apply_filters( 'twer_settings_default_tabs', $tabs, $options );
    $tabs = apply_filters( 'twer_settings_tabs', $tabs, $options );


    $requested = isset( $_GET['twer_tab'] ) ? sanitize_key( wp_unslash( $_GET['twer_tab'] ) ) : '';
    $hasActive = false;
    if ( $requested ) {
      foreach ( $tabs as &$t ) {
        $t['active'] = ( $t['id'] === $requested );
        if ( $t['active'] ) { $hasActive = true; }
      }
      unset( $t );
    }
    if ( ! $hasActive ) {
      $activated = false;
      foreach ( $tabs as &$t ) {
        if ( ! $activated && ! empty( $t['active'] ) ) {
          $activated = true;
        } else {
          $t['active'] = false;
        }
      }
      unset( $t );
      if ( ! $activated && ! empty( $tabs ) ) {
        $tabs[0]['active'] = true;
      }
    }


    foreach ( $tabs as &$tab ) {
      if ( empty( $tab['content'] ) && ! empty( $tab['page'] ) ) {
        if ( in_array( $tab['page'], [ 'treweler-settings-css', 'treweler-settings-js' ], true ) ) {
          $tab['render_type'] = 'plain';
          $tab['content']     = $this->render_plain_editor( $tab['page'], $options );
        } else {
          $tab['render_type'] = 'table';
          $tab['content']     = $this->render_settings_page_sections( $tab['page'] );
        }
      }

      ob_start();
      do_action( 'twer_settings_tab_content_' . $tab['id'], $tab, $options );
      $extra = ob_get_clean();
      if ( $extra ) {
        $tab['content'] .= $extra;
      }
    }
    unset( $tab );

    $smarty->assign( 'tabs', $tabs );
    $smarty->assign( 'option_group', 'treweler-options' );
    $smarty->assign( 'form_action', 'options.php' );

    do_action( 'twer_settings_before_render', $tabs, $options );
    $smarty->display( 'settings.tpl' );
    do_action( 'twer_settings_rendered', $tabs, $options );
  }


  protected function get_default_tabs( array $options ) {
    return [
      [
        'id'      => 'general',
        'label'   => esc_html__( 'General', 'treweler' ),
        'active'  => true,
        'page'    => 'treweler-settings',
        // 'render_type'
      ],
      [
        'id'      => 'css',
        'label'   => esc_html__( 'Additional CSS', 'treweler' ),
        'active'  => false,
        'page'    => 'treweler-settings-css', // plain textarea
      ],
      [
        'id'      => 'js',
        'label'   => esc_html__( 'Additional JS', 'treweler' ),
        'active'  => false,
        'page'    => 'treweler-settings-js', // plain textarea
      ],
    ];
  }


  protected function render_settings_page_sections( $page_slug ) {
    ob_start();
    if ( function_exists( 'twer_do_settings_sections' ) ) {
      twer_do_settings_sections( $page_slug );
    } else {
      echo '<div class="table-responsive">';
      do_settings_sections( $page_slug );
      echo '</div>';
    }
    return ob_get_clean();
  }


  protected function render_plain_editor( $page_slug, $options ) {
    $val  = '';
    $id   = '';
    $name = '';

    if ( 'treweler-settings-css' === $page_slug ) {
      $val  = isset( $options['css'] ) ? $options['css'] : '';
      $id   = 'js-twer-editor-textarea-css';
      $name = 'treweler[css]';
    } elseif ( 'treweler-settings-js' === $page_slug ) {
      $val  = isset( $options['js'] ) ? $options['js'] : '';
      $id   = 'js-twer-editor-textarea-js';
      $name = 'treweler[js]';
    }

    $html  = '<textarea id="' . esc_attr( $id ) . '" class="d-none" rows="30" cols="8" name="' . esc_attr( $name ) . '">';
    $html .= esc_textarea( $val );
    $html .= '</textarea>';


    return apply_filters( 'twer_settings_plain_editor_html', $html, $page_slug, $options );
  }



  public function addons_page_init()   { do_action( 'treweler_addons_page_init' ); }
  public function settings_page_init() { do_action( 'treweler_settings_page_init' ); }



  public function admin_menu() {
    global $menu;

    $treweler_icon = 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTgiIGhlaWdodD0iMTgiIHZpZXdCb3g9IjAgMCAxOCAxOCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4NCjxwYXRoIGZpbGwtcnVsZT0iZXZlbm9kZCIgY2xpcC1ydWxlPSJldmVub2RkIiBkPSJNOSAwQzEzLjk3MDYgMCAxOCA0LjAyOTQ0IDE4IDlDMTggMTMuOTcwNiAxMy45NzA2IDE4IDkgMThDNC4wMjk0NCAxOCAwIDEzLjk3MDYgMCA5QzAgNC4wMjk0NCA0LjAyOTQ0IDAgOSAwWk05LjUzNTcxIDQuNDI4MDdDOS40NzM1IDQuMjY3OTIgOS4yOTMxMyA0LjE4MTUyIDkuMTI0MDYgNC4yMzQxOEM5LjAyMTQ3IDQuMjY2MTQgOC45NDEwOCA0LjM0NDY3IDguOTA4MzcgNC40NDQ4OUw3Ljk0NTA0IDcuMzk2NjNDNy44OTIyNCA3LjQzMjExIDcuODI4OSA3LjQ1MjM3IDcuNzYxOTMgNy40NTIzN0g0LjgyNjg1TDQuODA5NDkgNy40NTI4MkM0LjYzNzA1IDcuNDYxNzggNC41IDcuNjAzNTMgNC41IDcuNzc3MDdDNC41IDcuODgwMzkgNC41NDk1IDcuOTc3NTUgNC42MzMzMSA4LjAzODczTDcuMDE5OTkgOS43ODA5M0w3LjAzNjk2IDkuNzk0MkM3LjA3NTMzIDkuODI2MjYgNy4xMDQ5NyA5Ljg2NTk3IDcuMTI0NzMgOS45MDk4Mkw3LjEyMTY1IDkuOTE5MDVMNi4wOTA4IDEzLjA3NjZMNi4wODU4OCAxMy4wOTMyQzYuMDQxMzQgMTMuMjU5MSA2LjEzNzIzIDEzLjQzMTkgNi4zMDY0OCAxMy40ODQ2QzYuNDExMzQgMTMuNTE3MyA2LjUyNTk0IDEzLjQ5NzEgNi42MTI1NiAxMy40MzA4TDkuMDE5OTYgMTEuNTg3TDkuMDM1OTQgMTEuNTc1NUM5LjE1NTAyIDExLjQ5NSA5LjMxNDk0IDExLjQ5ODggOS40MzAxMiAxMS41ODdMMTEuODM3NSAxMy40MzA4TDExLjg1MjcgMTMuNDQxOEMxMS45OTYzIDEzLjUzOTYgMTIuMTk0OCAxMy41MTE5IDEyLjMwNDIgMTMuMzc1NkMxMi4zNzIxIDEzLjI5MSAxMi4zOTI3IDEzLjE3OTEgMTIuMzU5MyAxMy4wNzY2TDkuNTQxNzIgNC40NDQ4OUw5LjUzNTcxIDQuNDI4MDdaIiBmaWxsPSJ3aGl0ZSIvPg0KPC9zdmc+DQo=';

    $menu_position = apply_filters( 'twer_admin_menu_position', '55.5' );

    if ( current_user_can( 'edit_treweler' ) ) {
      $menu[] = [ '', 'read', 'separator-treweler', '', 'wp-menu-separator treweler' ];
    }

    add_menu_page(
      __( 'Treweler', 'treweler' ),
      'Treweler',
      'edit_treweler',
      'treweler',
      null,
      $treweler_icon,
      $menu_position
    );

    do_action( 'twerAdminMenu' );
  }


  public function menu_order_count() {
    global $submenu;

    if ( isset( $submenu['treweler'] ) ) {
      unset( $submenu['treweler']['0'] );
      $submenu['treweler'] = $this->menu_sort( $submenu['treweler'] );
    }
  }

  public function menu_sort( array $menu ) {
    $is_free = defined( 'TWER_IS_FREE' ) && TWER_IS_FREE;

    $base_order = [
      'edit.php?post_type=map',                         // Maps
      'edit.php?post_type=marker',                      // Markers
      'edit.php?post_type=route',                       // Routes
      $is_free ? 'treweler-shapes' : 'edit.php?post_type=twer-shapes',
      $is_free ? 'treweler-categories' : 'edit-tags.php?taxonomy=map-category&post_type=map',
      $is_free ? 'treweler-custom-fields' : 'edit.php?post_type=twer-custom-fields',
      $is_free ? 'treweler-templates' : 'edit.php?post_type=twer-templates',
      $is_free ? 'treweler-import' : 'edit.php?post_type=treweler-import',
      'treweler-addons',                                // Addons
      'treweler-settings',                              // Settings
    ];

    $base_order_map = [];
    foreach ( $base_order as $index => $slug ) {
      $base_order_map[ $slug ] = $index;
    }

    $custom_placements     = apply_filters( 'twer_admin_menu_custom_placements', [] );
    $custom_before_counts  = [];
    $custom_after_counts   = [];
    $order_values          = [];

    foreach ( $menu as $i => $item ) {
      $slug = isset( $item[2] ) ? $item[2] : '';

      if ( isset( $base_order_map[ $slug ] ) ) {
        $order_values[ $i ] = [ 'order' => $base_order_map[ $slug ], 'index' => $i ];
      } elseif ( isset( $custom_placements[ $slug ] ) ) {
        $placement = $custom_placements[ $slug ];

        if ( ! is_array( $placement ) ) {
          $placement = [
            'position' => 'after',
            'target'   => $placement,
            'priority' => 0,
          ];
        }

        if ( empty( $placement['target'] ) ) {
          $order_values[ $i ] = [ 'order' => PHP_INT_MAX, 'index' => $i ];
          continue;
        }

        if ( isset( $base_order_map[ $placement['target'] ] ) ) {
          $base     = $base_order_map[ $placement['target'] ];
          $priority = isset( $placement['priority'] ) ? (int) $placement['priority'] : 0;

          if ( isset( $placement['position'] ) && 'before' === $placement['position'] ) {
            if ( ! isset( $custom_before_counts[ $placement['target'] ] ) ) {
              $custom_before_counts[ $placement['target'] ] = 0;
            }
            $custom_before_counts[ $placement['target'] ]++;

            $offset = ( $priority * 0.001 ) + ( $custom_before_counts[ $placement['target'] ] * 0.0001 );
            $order  = $base - $offset;
          } else {
            if ( ! isset( $custom_after_counts[ $placement['target'] ] ) ) {
              $custom_after_counts[ $placement['target'] ] = 0;
            }
            $custom_after_counts[ $placement['target'] ]++;

            $offset = ( $priority * 0.001 ) + ( $custom_after_counts[ $placement['target'] ] * 0.0001 );
            $order  = $base + $offset;
          }

          $order_values[ $i ] = [ 'order' => $order, 'index' => $i ];
        } else {
          $order_values[ $i ] = [ 'order' => PHP_INT_MAX, 'index' => $i ];
        }
      } else {
        $order_values[ $i ] = [ 'order' => PHP_INT_MAX, 'index' => $i ];
      }
    }

    $sorted = [];
    foreach ( $menu as $key => $item ) {
      $sorted[] = [
        'item'  => $item,
        'order' => $order_values[ $key ]['order'],
        'index' => $order_values[ $key ]['index'],
      ];
    }

    usort( $sorted, function ( $a, $b ) {
      if ( $a['order'] === $b['order'] ) {
        return $a['index'] - $b['index'];
      }
      return ( $a['order'] < $b['order'] ) ? -1 : 1;
    } );

    $result = [];
    foreach ( $sorted as $entry ) {
      $result[] = $entry['item'];
    }

    return $result;
  }

  public function custom_menu_order( $enabled ) {
    return $enabled || current_user_can( 'edit_treweler' );
  }
}

return new TWER_Admin_Menus();
