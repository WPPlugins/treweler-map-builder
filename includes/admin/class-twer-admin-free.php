<?php
/**
 * Treweler Admin
 *
 * @class    TWER_Admin
 * @package  Treweler/Admin
 * @version  1.0
 */

if ( ! defined( 'ABSPATH' ) ) {
  exit; // Exit if accessed directly.
}

/**
 * TWER_Admin class.
 */
class TWER_Admin {

  private $options = [];

  /**
   * Constructor.
   */
  public function __construct() {
    add_action( 'init', [ $this, 'includes' ] );
    add_action( 'admin_init', [ $this, 'register_settings' ] );


    add_action( 'wp_ajax_treweler_get_admin_token', [ $this, 'get_admin_token' ] );
    add_action( 'wp_ajax_treweler_add_colorpicker_custom_color', [ $this, 'add_colorpicker_custom_color' ] );

    add_action( 'admin_menu', [ $this, 'admin_menu' ], 9 );
    add_action( 'admin_menu', [ $this, 'settings_menu' ], 50 );
    add_action( 'admin_menu', [ $this, 'free_menu' ], 55 );
    add_action( 'admin_menu', [ $this, 'menu_order_count' ], 60 );
    add_action( 'admin_menu', [ $this, 'addTrewelerWebsiteMenuItem' ], 65 );
    add_filter( 'custom_menu_order', [ $this, 'custom_menu_order' ] );

    // Add body class for detect special treweler pages.
    add_filter( 'admin_body_class', array( $this, 'include_admin_body_class' ), 9999 );
  }

  public function include_admin_body_class( $classes ) {
    $screen = get_current_screen();
    $screen_id = $screen ? $screen->id : '';

    $pluginClasses = [ 'treweler-active' ];
    $pluginClasses[] = TWER_IS_FREE ? 'treweler-free' : 'treweler-pro';

    if ( in_array( $screen_id, twer_get_free_screen_ids() ) ) {
      $pluginClasses[] = 'treweler-is-free-page';
    }

    $classes .= implode( ' ', $pluginClasses );

    return $classes;
  }

  /**
   * Include any classes we need within admin.
   */
  public function includes() {
    include_once dirname( __FILE__ ) . '/twer-admin-functions.php';
    include_once dirname( __FILE__ ) . '/class-twer-admin-post-types'.TWER_FREE_FILE_SUFFIX.'.php';
    include_once dirname( __FILE__ ) . '/class-twer-admin-assets.php';
  }


  /**
   * Add menu items.
   */
  public function admin_menu() {
    global $menu;

    $treweler_icon = 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTgiIGhlaWdodD0iMTgiIHZpZXdCb3g9IjAgMCAxOCAxOCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4NCjxwYXRoIGZpbGwtcnVsZT0iZXZlbm9kZCIgY2xpcC1ydWxlPSJldmVub2RkIiBkPSJNOSAwQzEzLjk3MDYgMCAxOCA0LjAyOTQ0IDE4IDlDMTggMTMuOTcwNiAxMy45NzA2IDE4IDkgMThDNC4wMjk0NCAxOCAwIDEzLjk3MDYgMCA5QzAgNC4wMjk0NCA0LjAyOTQ0IDAgOSAwWk05LjUzNTcxIDQuNDI4MDdDOS40NzM1IDQuMjY3OTIgOS4yOTMxMyA0LjE4MTUyIDkuMTI0MDYgNC4yMzQxOEM5LjAyMTQ3IDQuMjY2MTQgOC45NDEwOCA0LjM0NDY3IDguOTA4MzcgNC40NDQ4OUw3Ljk0NTA0IDcuMzk2NjNDNy44OTIyNCA3LjQzMjExIDcuODI4OSA3LjQ1MjM3IDcuNzYxOTMgNy40NTIzN0g0LjgyNjg1TDQuODA5NDkgNy40NTI4MkM0LjYzNzA1IDcuNDYxNzggNC41IDcuNjAzNTMgNC41IDcuNzc3MDdDNC41IDcuODgwMzkgNC41NDk1IDcuOTc3NTUgNC42MzMzMSA4LjAzODczTDcuMDE5OTkgOS43ODA5M0w3LjAzNjk2IDkuNzk0MkM3LjA3NTMzIDkuODI2MjYgNy4xMDQ5NyA5Ljg2NTk3IDcuMTI0NzMgOS45MDk4Mkw3LjEyMTY1IDkuOTE5MDVMNi4wOTA4IDEzLjA3NjZMNi4wODU4OCAxMy4wOTMyQzYuMDQxMzQgMTMuMjU5MSA2LjEzNzIzIDEzLjQzMTkgNi4zMDY0OCAxMy40ODQ2QzYuNDExMzQgMTMuNTE3MyA2LjUyNTk0IDEzLjQ5NzEgNi42MTI1NiAxMy40MzA4TDkuMDE5OTYgMTEuNTg3TDkuMDM1OTQgMTEuNTc1NUM5LjE1NTAyIDExLjQ5NSA5LjMxNDk0IDExLjQ5ODggOS40MzAxMiAxMS41ODdMMTEuODM3NSAxMy40MzA4TDExLjg1MjcgMTMuNDQxOEMxMS45OTYzIDEzLjUzOTYgMTIuMTk0OCAxMy41MTE5IDEyLjMwNDIgMTMuMzc1NkMxMi4zNzIxIDEzLjI5MSAxMi4zOTI3IDEzLjE3OTEgMTIuMzU5MyAxMy4wNzY2TDkuNTQxNzIgNC40NDQ4OUw5LjUzNTcxIDQuNDI4MDdaIiBmaWxsPSJ3aGl0ZSIvPg0KPC9zdmc+DQo=';

    if ( current_user_can( 'edit_treweler' ) ) {
      $menu[] = array( '', 'read', 'separator-treweler', '', 'wp-menu-separator treweler' ); // WPCS: override ok.
    }

    add_menu_page( __( 'Treweler', 'treweler' ), __( 'Treweler', 'treweler' ), 'edit_treweler', 'treweler', null, $treweler_icon, '55.5' );
  }


  /**
   * Adds the order processing count to the menu.
   */
  public function menu_order_count() {
    global $submenu;

    if ( isset( $submenu['treweler'] ) ) {
      $menu_order = array( 0, 1, 2, 3, 5, 6, 7, 8, 4 );
      uksort( $submenu['treweler'], function( $key1, $key2 ) use ( $menu_order ) {
        return ( ( array_search( $key1, $menu_order, true ) > array_search( $key2, $menu_order, true ) ) ? 1 : - 1 );
      } );
      // Remove 'Treweler' sub menu item.
      unset( $submenu['treweler']['0'] );
    }
  }


  /**
   * Custom menu order.
   *
   * @param bool $enabled Whether custom menu ordering is already enabled.
   *
   * @return bool
   */
  public function custom_menu_order( $enabled ) {
    return $enabled || current_user_can( 'edit_treweler' );
  }


  /**
   * Save custom colors added by user - Colorpicker
   */
  public function add_colorpicker_custom_color() {
    $color = isset($_POST['cust_color']) ? sanitize_hex_color( trim( $_POST['cust_color'] ) ) : '';
    update_option( 'treweler_mapbox_colorpicker_custom_color', $color );
    echo get_option( 'treweler_mapbox_colorpicker_custom_color' );
    exit;
  }

  public function addTrewelerWebsiteMenuItem() {
    global $submenu;
    $permalinkLabel = sprintf( '<span style="color:#7ab44b;">%s</span>', esc_html__( 'Treweler Pro', 'treweler' ) );
    $submenu['treweler'][] = [ $permalinkLabel, 'edit_treweler', 'https://treweler.com' ];
  }

  /**
   * Add menu item.
   */
  public function settings_menu() {

    $settings_page = add_submenu_page( 'treweler', esc_html__( 'Treweler Settings', 'treweler' ),
      esc_html__( 'Settings', 'treweler' ), 'edit_treweler', 'treweler-settings', [ $this, 'settings_page' ] );

    add_action( 'load-' . $settings_page, [ $this, 'settings_page_init' ] );
  }

  public function free_menu() {
    $menuItems = [
      [
        'slug'  => 'shapes',
        'label' => esc_html__( 'Shapes', 'treweler' ),
      ],
      [
        'slug'  => 'categories',
        'label' => esc_html__( 'Categories', 'treweler' ),
      ],
      [
        'slug'  => 'custom-fields',
        'label' => esc_html__( 'Custom Fields', 'treweler' ),
      ],
      [
        'slug'  => 'templates',
        'label' => esc_html__( 'Templates', 'treweler' ),
      ]
    ];

    foreach ( $menuItems as $menuItem ) {
      add_submenu_page( 'treweler', $menuItem['label'], $menuItem['label'], 'edit_treweler', 'treweler-' . $menuItem['slug'], [ $this, 'output_free_fake_page' ] );
    }


  }

  public function output_free_fake_page() {
    $smarty = new TWER_Smarty();
    $smarty->assign( 'icon', 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNzIiIGhlaWdodD0iNzEiIHZpZXdCb3g9IjAgMCA3MiA3MSIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHBhdGggZmlsbC1ydWxlPSJldmVub2RkIiBjbGlwLXJ1bGU9ImV2ZW5vZGQiIGQ9Ik00My43MzM0IDcuOTkzN0M0MC4yMzI2IDYuNzA0MTQgMzYuNDQ4NSA2IDMyLjUgNkMxNC41NTA4IDYgMCAyMC41NTA4IDAgMzguNUMwIDU2LjQ0OTIgMTQuNTUwOCA3MSAzMi41IDcxQzUwLjQ0OTIgNzEgNjUgNTYuNDQ5MiA2NSAzOC41QzY1IDM1LjAyODQgNjQuNDU1NyAzMS42ODQgNjMuNDQ3OCAyOC41NDc0QzYzLjE0NiAyOC42OTEzIDYyLjgzODYgMjguODI1NCA2Mi41MjYxIDI4Ljk0OTNDNjMuNDgzNCAzMS45NjE3IDY0IDM1LjE3MDUgNjQgMzguNUM2NCA1NS44OTcgNDkuODk3IDcwIDMyLjUgNzBDMTUuMTAzIDcwIDEgNTUuODk3IDEgMzguNUMxIDIxLjEwMyAxNS4xMDMgNyAzMi41IDdDMzYuMjkxNSA3IDM5LjkyNjYgNy42Njk4NyA0My4yOTMzIDguODk3NzJDNDMuNDMwMSA4LjU5MDggNDMuNTc3IDguMjg5MzIgNDMuNzMzNCA3Ljk5MzdaTTQ1LjY2ODUgNTEuODM0TDQ1LjY2ODUgNTEuODMzOUwzNS4zMzI1IDIwLjkzNjdMMzUuMzMyNCAyMC45MzY1QzM0Ljk0NDggMTkuNzc4NCAzMy42ODY2IDE5LjIwMDkgMzIuNTYxMiAxOS41NDI4TDMyLjU2MSAxOS41NDI5QzMxLjg4OTggMTkuNzQ2OSAzMS4zMzk4IDIwLjI1NjQgMzEuMTEyNCAyMC45MzY3TDMxLjExMjMgMjAuOTM3TDI3LjczOTcgMzEuMDE5MkgxNy4wODc5QzE1LjkwMyAzMS4wMTkyIDE0Ljg4ODkgMzEuOTU4IDE0Ljg4ODkgMzMuMTgxNEMxNC44ODg5IDMzLjg4MjYgMTUuMjMzNCAzNC41MzA2IDE1Ljc5NzkgMzQuOTMyNkwyNC4zODQ4IDQxLjA0ODhMMjAuNzc2MyA1MS44MzM5TDIwLjc3NjIgNTEuODM0QzIwLjM4MTEgNTMuMDE1NCAyMS4wODE1IDU0LjIyMDcgMjIuMjI0OCA1NC41Njg0QzIyLjkwOTIgNTQuNzc2NSAyMy42NjA3IDU0LjY1MDkgMjQuMjM3MiA1NC4yMjAyTDI0LjIzNzIgNTQuMjIwMUwzMy4wNjg3IDQ3LjYyMDNMMzMuMDY4OCA0Ny42MjAyQzMzLjE1NTUgNDcuNTU1NCAzMy4yODkyIDQ3LjU1NTQgMzMuMzc1OSA0Ny42MjAyTDMzLjM3NiA0Ny42MjAzTDQyLjIwNzUgNTQuMjIwMUw0Mi4yMDc2IDU0LjIyMDJDNDMuMTU3MyA1NC45Mjk3IDQ0LjUyOSA1NC43ODIyIDQ1LjI5MDMgNTMuODU2OEw0NS4yOTA1IDUzLjg1NjVDNDUuNzU0NCA1My4yOTIzIDQ1LjkwMjIgNTIuNTMzIDQ1LjY2ODUgNTEuODM0Wk0yOC41MjYzIDMxLjgxOTlMMzIuMDYwNyAyMS4yNTM5QzMyLjE4MDYgMjAuODk1MSAzMi40NzU2IDIwLjYxNCAzMi44NTE5IDIwLjQ5OTZDMzMuNDkzNSAyMC4zMDQ3IDM0LjE3OTUgMjAuNjQyMyAzNC4zODQxIDIxLjI1MzlMNDQuNzIwMSA1Mi4xNTEyQzQ0Ljg0MjggNTIuNTE3OSA0NC43NjcxIDUyLjkxODYgNDQuNTE4MSA1My4yMjE1QzQ0LjEwMjUgNTMuNzI2NiA0My4zMzYxIDUzLjgxNSA0Mi44MDYxIDUzLjQxOTFMMzMuOTc0NiA0Ni44MTkzQzMzLjUzMjkgNDYuNDg5MSAzMi45MTE4IDQ2LjQ4OTEgMzIuNDcwMSA0Ni44MTkzTDIzLjYzODYgNTMuNDE5MUMyMy4zMjEgNTMuNjU2NCAyMi45MDA1IDUzLjcyODYgMjIuNTE1OSA1My42MTE2QzIxLjg3NDIgNTMuNDE2NiAyMS41MjAxIDUyLjc2MjcgMjEuNzI0NiA1Mi4xNTEyTDI1LjUwNjMgNDAuODQ4N0wyNS41MTc0IDQwLjgxNTNDMjUuNDM0NSA0MC42MzYgMjUuMzA0NCA0MC40NzYxIDI1LjEzMzMgNDAuMzU0MkwxNi4zNzggMzQuMTE4QzE2LjA3MDUgMzMuODk5IDE1Ljg4ODkgMzMuNTUxMyAxNS44ODg5IDMzLjE4MTRDMTUuODg4OSAzMi41Mzk1IDE2LjQyNTYgMzIuMDE5MiAxNy4wODc5IDMyLjAxOTJIMjcuODU1MUMyOC4xMDA1IDMyLjAxOTIgMjguMzMyOCAzMS45NDY3IDI4LjUyNjMgMzEuODE5OVoiIGZpbGw9IiM1NjlEMUEiLz4KPGNpcmNsZSBjeD0iNTciIGN5PSIxNSIgcj0iMTQuNSIgc3Ryb2tlPSIjNTY5RDFBIi8+CjxwYXRoIGQ9Ik00OS43MTkyIDE4VjEyLjU2SDUwLjYxNTJWMThINDkuNzE5MlpNNTEuNjcxMiAxNi4wNzJINTAuMzY3MlYxNS4zNTJINTEuNjIzMkM1MS45OTY1IDE1LjM1MiA1Mi4yODQ1IDE1LjI1ODcgNTIuNDg3MiAxNS4wNzJDNTIuNjg5OCAxNC44ODUzIDUyLjc5MTIgMTQuNjM0NyA1Mi43OTEyIDE0LjMyQzUyLjc5MTIgMTQgNTIuNjg5OCAxMy43NDY3IDUyLjQ4NzIgMTMuNTZDNTIuMjg0NSAxMy4zNzMzIDUyLjAwNDUgMTMuMjggNTEuNjQ3MiAxMy4yOEg1MC4zNjcyVjEyLjU2SDUxLjY1NTJDNTIuMDgxOCAxMi41NiA1Mi40NDcyIDEyLjYzMiA1Mi43NTEyIDEyLjc3NkM1My4wNjA1IDEyLjkxNDcgNTMuMjk3OCAxMy4xMTQ3IDUzLjQ2MzIgMTMuMzc2QzUzLjYyODUgMTMuNjMyIDUzLjcxMTIgMTMuOTQ0IDUzLjcxMTIgMTQuMzEyQzUzLjcxMTIgMTQuODcyIDUzLjUyNDUgMTUuMzA2NyA1My4xNTEyIDE1LjYxNkM1Mi43ODMyIDE1LjkyIDUyLjI4OTggMTYuMDcyIDUxLjY3MTIgMTYuMDcyWk01NS4wMDIgMThWMTIuNTZINTUuODk4VjE4SDU1LjAwMlpNNTcuMTIyIDE1LjYzMkg1NS42NVYxNS4wOEg1Ny4wMDJDNTcuMzM4IDE1LjA4IDU3LjU5NCAxNSA1Ny43NyAxNC44NEM1Ny45NTEzIDE0LjY3NDcgNTguMDQyIDE0LjQ1MzMgNTguMDQyIDE0LjE3NkM1OC4wNDIgMTMuOTA0IDU3Ljk1MTMgMTMuNjg4IDU3Ljc3IDEzLjUyOEM1Ny41OTQgMTMuMzYyNyA1Ny4zNDMzIDEzLjI4IDU3LjAxOCAxMy4yOEg1NS42NVYxMi41Nkg1Ny4wNDJDNTcuNjI4NiAxMi41NiA1OC4wOTUzIDEyLjcwMTMgNTguNDQyIDEyLjk4NEM1OC43ODg2IDEzLjI2MTMgNTguOTYyIDEzLjY0MjcgNTguOTYyIDE0LjEyOEM1OC45NjIgMTQuNjE4NyA1OC43OTQgMTQuOTkyIDU4LjQ1OCAxNS4yNDhDNTguMTI3MyAxNS41MDQgNTcuNjgyIDE1LjYzMiA1Ny4xMjIgMTUuNjMyWk01OC4yNzQgMThMNTcuOTQ2IDE2LjU0NEM1Ny44OTggMTYuMzM2IDU3LjgzNCAxNi4xNzg3IDU3Ljc1NCAxNi4wNzJDNTcuNjc5MyAxNS45NjUzIDU3LjU3OCAxNS44OTMzIDU3LjQ1IDE1Ljg1NkM1Ny4zMjIgMTUuODE4NyA1Ny4xNTkzIDE1LjggNTYuOTYyIDE1LjhINTUuODAyVjE1LjIyNEg1Ny4wOUM1Ny40NTI2IDE1LjIyNCA1Ny43NDYgMTUuMjU4NyA1Ny45NyAxNS4zMjhDNTguMTk5MyAxNS4zOTIgNTguMzc4IDE1LjUwNjcgNTguNTA2IDE1LjY3MkM1OC42MzQgMTUuODM3MyA1OC43MzUzIDE2LjA2OTMgNTguODEgMTYuMzY4TDU5LjIxOCAxOEg1OC4yNzRaTTYyLjg2NSAxOC4xMDRDNjIuMzI2NCAxOC4xMDQgNjEuODU5NyAxNy45OTIgNjEuNDY1IDE3Ljc2OEM2MS4wNzU3IDE3LjUzODcgNjAuNzc0NCAxNy4yMTMzIDYwLjU2MSAxNi43OTJDNjAuMzUzIDE2LjM3MDcgNjAuMjQ5IDE1Ljg2OTMgNjAuMjQ5IDE1LjI4OEM2MC4yNDkgMTQuNzA2NyA2MC4zNTMgMTQuMjA1MyA2MC41NjEgMTMuNzg0QzYwLjc3NDQgMTMuMzU3MyA2MS4wNzU3IDEzLjAyOTMgNjEuNDY1IDEyLjhDNjEuODU5NyAxMi41NzA3IDYyLjMyNjQgMTIuNDU2IDYyLjg2NSAxMi40NTZDNjMuMzk4NCAxMi40NTYgNjMuODU5NyAxMi41NzA3IDY0LjI0OSAxMi44QzY0LjY0MzcgMTMuMDI5MyA2NC45NDUgMTMuMzU3MyA2NS4xNTMgMTMuNzg0QzY1LjM2NjQgMTQuMjA1MyA2NS40NzMgMTQuNzA2NyA2NS40NzMgMTUuMjg4QzY1LjQ3MyAxNS44NjkzIDY1LjM2NjQgMTYuMzcwNyA2NS4xNTMgMTYuNzkyQzY0Ljk0NSAxNy4yMTMzIDY0LjY0MzcgMTcuNTM4NyA2NC4yNDkgMTcuNzY4QzYzLjg1OTcgMTcuOTkyIDYzLjM5ODQgMTguMTA0IDYyLjg2NSAxOC4xMDRaTTYyLjg2NSAxNy4zNTJDNjMuMjE3IDE3LjM1MiA2My41MTg0IDE3LjI2OTMgNjMuNzY5IDE3LjEwNEM2NC4wMjUgMTYuOTMzMyA2NC4yMTk3IDE2LjY5NiA2NC4zNTMgMTYuMzkyQzY0LjQ5MTcgMTYuMDgyNyA2NC41NjEgMTUuNzE0NyA2NC41NjEgMTUuMjg4QzY0LjU2MSAxNC44NTYgNjQuNDkxNyAxNC40ODUzIDY0LjM1MyAxNC4xNzZDNjQuMjE5NyAxMy44NjY3IDY0LjAyNSAxMy42MjkzIDYzLjc2OSAxMy40NjRDNjMuNTE4NCAxMy4yOTMzIDYzLjIxNyAxMy4yMDggNjIuODY1IDEzLjIwOEM2Mi41MDc3IDEzLjIwOCA2Mi4yMDEgMTMuMjkzMyA2MS45NDUgMTMuNDY0QzYxLjY5NDQgMTMuNjI5MyA2MS40OTk3IDEzLjg2NjcgNjEuMzYxIDE0LjE3NkM2MS4yMjc3IDE0LjQ4NTMgNjEuMTYxIDE0Ljg1NiA2MS4xNjEgMTUuMjg4QzYxLjE2MSAxNS43MTQ3IDYxLjIyNzcgMTYuMDgyNyA2MS4zNjEgMTYuMzkyQzYxLjQ5OTcgMTYuNjk2IDYxLjY5NDQgMTYuOTMzMyA2MS45NDUgMTcuMTA0QzYyLjIwMSAxNy4yNjkzIDYyLjUwNzcgMTcuMzUyIDYyLjg2NSAxNy4zNTJaIiBmaWxsPSIjNTY5RDFBIi8+Cjwvc3ZnPgo=' );
    $smarty->assign( 'title', esc_html__( 'Treweler Pro', 'treweler' ) );
    $smarty->assign( 'description', twerGetGoToProMessage() );
    $smarty->assign( 'link', [
      'title' => esc_html__( 'Upgrade Now', 'treweler' ),
      'url'   => esc_url( 'https://treweler.com/' )
    ] );
    $smarty->display( 'goto-pro-message.tpl' );
  }

  /**
   * Init the settings page.
   */
  public function settings_page() {
    $smarty = new TWER_Smarty();
    $this->options = get_option( 'treweler' );

    $css = isset( $this->options['css'] ) ? $this->options['css'] : '';

    $smarty->assign( 'css', $css );
    $smarty->display( 'settings.tpl' );
  }


  /**
   * Other methods into memory for use within settings.
   */
  public function settings_page_init() {
    do_action( 'treweler_settings_page_init' );
  }


  public function register_settings() {

    register_setting(
      'treweler-options', // Option group
      'treweler', // Option name
      [ $this, 'sanitize' ] // Sanitize
    );

    add_settings_section(
      'treweler-section', // ID
      '', // Title
      null, // Callback
      'treweler-settings' // Page
    );

    add_settings_field(
      'api_key',
      esc_html__( 'Access Token', 'treweler' ),
      [ $this, 'api_key_cb' ],
      'treweler-settings',
      'treweler-section',
      [
        'label_for' => 'api_key'
      ]
    );
  }


  /**
   * Get the settings option array and print one of its values
   */
  public function api_key_cb() {
    printf(
      '<input type="text" id="api_key" name="treweler[api_key]" value="%s" class="large-text">',
      isset( $this->options['api_key'] ) ? esc_attr( $this->options['api_key'] ) : ''
    );
    echo '<p class="description">';
    echo sprintf( '%s %s%s%s',
      esc_html__( 'Enter a valid', 'treweler' ),
      '<a href="https://account.mapbox.com/access-tokens/" target="_blank">',
      esc_html__( 'Mapbox access token', 'treweler' ),
      '</a>'
    );
    echo '</p>';
  }

  public function sanitize( $input ) {
    $new_input = [];
    $error = '';

    if ( isset( $input['api_key'] ) ) {
      $is_valid = true;

      $new_input['api_key'] = trim( $input['api_key'] );

      if ( ! empty( $new_input['api_key'] ) ) {
        $response = wp_remote_get( 'https://api.mapbox.com/tokens/v2?access_token=' . $new_input['api_key'] );
        if ( is_wp_error( $response ) ) {
          printf('%s',  $response->get_error_message());
          $is_valid = false;
          add_settings_error( 'treweler-options', 'treweler_error', sprintf( esc_html__( 'Something went wrong: %s', 'treweler' ), $response->get_error_message() ) );
        } elseif ( wp_remote_retrieve_response_code( $response ) === 200 ) {
          $body = json_decode( wp_remote_retrieve_body( $response ), true );
          $code = isset( $body['code'] ) ? $body['code'] : '';
          if ( $code !== 'TokenValid' ) {
            $is_valid = false;
            add_settings_error( 'treweler-options', 'treweler_invalid_api', esc_html__( 'Enter a valid Mapbox access token.', 'treweler' ) );
          }
        }
      } else {
        $is_valid = false;
        add_settings_error( 'treweler-options', 'treweler_invalid_api', esc_html__( 'API key cannot be empty.', 'treweler' ) );
      }

      if ( ! $is_valid ) {
        $new_input['api_key'] = '';
      }
    }

    if ( isset( $input['css'] ) ) {
      $new_input['css'] = $input['css'];
    }


    return $new_input;
  }


  public function get_admin_token() {
    $api_key = twer_get_api_key();
    echo base64_encode( "###" . $api_key . "###" );
    exit;
  }

}

return new TWER_Admin();
