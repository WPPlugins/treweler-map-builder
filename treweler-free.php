<?php
/**
 * Plugin Name: Treweler Map Builder
 * Description: Create interactive, customizable maps using the full power of the Mapbox mapping platform.
 * Version: 1.03.2
 * Author: Aisconverse
 * Plugin URI: https://treweler.com/
 * Author URI: https://aisconverse.com/
 * License: GPLv3
 * License URI: https://www.gnu.org/licenses/gpl-3.0.html
 * Text Domain: treweler
 * Domain Path: /languages/
 * Requires at least: 5.7
 * Requires PHP: 7.4
 * Tested up to: 7.2
 *
 * @package Treweler
 */

defined( 'ABSPATH' ) || exit;

@ini_set('memory_limit', '4000M');

if ( ! defined( 'TWER_VERSION' ) ) {
  define( 'TWER_VERSION', '1.03.2' );
}

if ( ! defined( 'TWER_PLUGIN_FILE' ) ) {
  define( 'TWER_PLUGIN_FILE', __FILE__ );
}

if ( ! defined( 'TWER_OLD_POPUP_FIELDS' ) ) {
  define( 'TWER_OLD_POPUP_FIELDS', true );
}

/**
 * Block Pro-only GeoJSON generation endpoints in Free.
 */
function twer_free_block_geojson_ajax() {
  wp_send_json_error( [ 'message' => 'This feature requires Treweler Pro.' ], 403 );
}
add_action( 'wp_ajax_twer_generate_geojson', 'twer_free_block_geojson_ajax', 0 );
add_action( 'wp_ajax_twer_stop_generate_geojson', 'twer_free_block_geojson_ajax', 0 );
add_action( 'wp_ajax_twer_generate_geojson_status', 'twer_free_block_geojson_ajax', 0 );

// Load core packages and the autoloader.
require __DIR__ . '/libs/autoload.php';


// Include the main Treweler class.
if ( ! class_exists( 'Treweler', false ) ) {
  include_once dirname( TWER_PLUGIN_FILE ) . '/includes/class-treweler.php';
}

/**
 * Returns the main instance of TW.
 *
 * @since  0.23
 * @return Treweler
 */
function TWER() { // phpcs:ignore WordPress.NamingConventions.ValidFunctionName.FunctionNameInvalid
  return Treweler::instance();
}

// Global for backwards compatibility.
$GLOBALS['treweler'] = TWER();
