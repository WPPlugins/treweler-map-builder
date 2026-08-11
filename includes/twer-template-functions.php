<?php
/**
 * Treweler Template
 * Functions for the templating system.
 *
 * @package  Treweler\Functions
 * @version  0.24
 */

defined( 'ABSPATH' ) || exit;

use \Symfony\Component\DomCrawler\Crawler;

if ( ! function_exists( 'twer_wp_head' ) ) {
	/**
	 * Output custom filtered wp_head in map template
	 *
	 * @return void
	 */
	function twer_wp_head() {
		if ( TWER_TEMPLATE_DEBUG_MODE ) {
			do_action( 'wp_head' );
		}
		ob_start();
		do_action( 'wp_head' );
		$html = ob_get_clean();

		$crawler = new Crawler( $html );
    $html_nodes = [];

		$selectors = apply_filters('twerAllowedHeadSelectors', [
      '[id^="treweler"]',
      '[id^="basement"]',
      '[rel^="dns-"]',
	    '[rel^="preconnect"]',
      '[id^="dashicons-"]',
      '[id^="admin-bar-css"]',
      '[id^="jquery-core"]',
      '[id^="jquery-migrate"]',
      'title',
      '[id^="lodash-"]',
      'meta:not([name="viewport"])',
      'link[rel*="icon"]',
      'style[media="print"]',
      '[id*="mediaelement"]',
			'script'
    ], $html, $crawler );

    if($selectors) {
      $html_nodes = $crawler->filter( implode( ', ', $selectors ) )->each( function( Crawler $node, $i ) {
        return $node->outerHtml();
      } );
    }

		echo $html_nodes ? implode( '', $html_nodes ) : $html;
	}
}

if ( ! function_exists( 'twer_wp_footer' ) ) {
	/**
	 * Output custom wp_footer in map template
	 *
	 * @return void
	 */
	function twer_wp_footer() {
		if ( TWER_TEMPLATE_DEBUG_MODE ) {
			do_action( 'wp_footer' );
		}
		ob_start();
		do_action( 'wp_footer' );
		$html = ob_get_clean();
    $html_nodes = [];
		$crawler = new Crawler( $html );

    $selectors = apply_filters('twerAllowedFooterSelectors', [
      '[id^="treweler"]',
      '[id^="basement"]',
      '[id^="hoverintent-"]',
      '[id^="admin-"]',
      '[id^="jquery-"]',
      '#wpadminbar',
      '[id^="wp-i18n-"]',
      '[id^="lodash-"]',
      '[id^="regenerator-runtime-"]',
      '[id^="wp-polyfill-"]',
      '[id^="wp-hooks-"]',
      '[id*="mediaelement"]'
    ], $html, $crawler );

    if($selectors) {
      $html_nodes = $crawler->filter( implode( ', ', $selectors ) )->each( function( Crawler $node, $i ) {
        return $node->outerHtml();
      } );
    }

		echo $html_nodes ? implode( '', $html_nodes ) : $html;
	}
}

if ( ! function_exists( 'twer_generator_tag' ) ) {
	/**
	 * Output generator tag to aid debugging.
	 *
	 * @param string $gen Generator.
	 * @param string $type Type.
	 *
	 * @return string
	 */
	function twer_generator_tag( $gen, $type ) {
		$version = TWER_VERSION;

		switch ( $type ) {
			case 'html':
				$gen .= "\n" . '<meta id="treweler-generator" name="generator" content="Treweler ' . esc_attr( $version ) . '">';
				break;
			case 'xhtml':
				$gen .= "\n" . '<meta id="treweler-generator" name="generator" content="Treweler ' . esc_attr( $version ) . '" />';
				break;
		}

		return $gen;
	}
}

if ( ! function_exists( 'twer_body_class' ) ) {
  /**
   * Add body classes specific to Treweler pages based on various conditions.
   *
   * This function appends classes to the array based on whether the current page includes
   * a map, the map's iframe status, the store locator's activation, and the presence of filters.
   *
   * @param array $classes Existing body classes.
   * @return array Modified array of body classes with additional Treweler-specific classes.
   */
	function twer_body_class( array $classes ) : array {
		if ( twer_is_map_in_page() ) {
			$classes[] = twer_is_map_iframe() ? 'twer-page-iframe-map' : 'twer-page-fullscreen-map';
		}

		return array_unique( $classes );
	}
}

/**
 * Global
 */

if ( ! function_exists( 'twer_output_content_wrapper' ) ) {

	/**
	 * Output the start of the page wrapper.
	 */
	function twer_output_content_wrapper() {
		twer_get_template( 'global/wrapper-start.php' );
	}
}
if ( ! function_exists( 'twer_output_content_wrapper_end' ) ) {

	/**
	 * Output the end of the page wrapper.
	 */
	function twer_output_content_wrapper_end() {
		twer_get_template( 'global/wrapper-end.php' );
	}
}

if ( ! function_exists( 'twer_output_store_locator' ) ) {
	/**
	 * Output Extended Store Locator Panel
	 *
	 * @return void
	 */
	function twer_output_store_locator() {
		if ( twerStoreLocatorIsExtended() ) {
			twer_get_template( 'store-locator/section.php' );
		}
	}
}


function twer_output_store_locator_cards() {
	if ( twerStoreLocatorIsExtended() ) {
		twer_get_template( 'store-locator/cards/simple.php' );
		twer_get_template( 'store-locator/cards/image.php' );
		twer_get_template( 'store-locator/cards/gallery.php' );
	}
}



// Add a new menu item to the WP admin toolbar.
function wpexplorer_customize_admin_bar_menu( $admin_bar ) {
  if ( ! current_user_can( 'edit_treweler' ) ) {
    return; // security check.
  }
  if(!twer_is_map_in_page() || !twer_is_valid_apikey()) {
    return;
  }
  if(( ! is_admin() || defined( 'DOING_AJAX' ) ) && ! defined( 'DOING_CRON' )) {
    $map_id = twer_get_map_id();
    $admin_bar->add_menu( [
      'id'     => 'treweler-map-edit',
      'title' => '<span class="ab-icon dashicons-admin-site" style="top:3px"></span><span class="ab-label">'.__('Edit Map','treweler').'</span>',
      'href'   => esc_url( get_edit_post_link( $map_id ) ),
      'parent' => null,
      'group'  => false,
      'meta'   => '',
    ] );
  }
}
add_action( 'admin_bar_menu', 'wpexplorer_customize_admin_bar_menu', 1000 );


function twer_output_controls() {
  if(twerStoreLocatorIsExtended()) {
    twer_get_template( 'controls/search-in-viewport.php' );
  }

  twer_get_template( 'controls/download-gpx.php' );
}

function twer_output_popups() {
  twer_get_template( 'popups/simple.php' );
}
function twer_output_filters() {
	if ( twer_is_store_locator_has_filters() ) {
		$registeredFiltersSlugs = [
			'multiselect',
			'range',
			'true-false',
			'select',
			'categories',
			'rating',
		];
		foreach ( $registeredFiltersSlugs as $filterSlug ) {
			twer_get_template( 'filters/' . $filterSlug . '.php' );
		}
	}
}

function twer_output_custom_fields() {
	if ( twerStoreLocatorIsExtended() ) {
    twer_get_template( 'custom-fields/section.php' );
  }
		$registeredCustomFieldsSlugs = apply_filters('twer_registered_custom_fields_slugs', [
      'line',
      'link-universal',
      'multiselect',
      'rating',
      'number',
      'separator',
      'text',
      'true-false',
      'html',
      'category',
			'badge'
    ]);
		foreach ( $registeredCustomFieldsSlugs as $customFieldSlug ) {
			twer_get_template( 'custom-fields/elements/' . $customFieldSlug . '.php' );
		}

}

function twer_output_store_locator_filter_panel_footer(  ) {
  twer_get_template( 'store-locator/filter/footer.php' );
}

function twer_output_store_locator_no_results_message() {
	if ( twerStoreLocatorIsExtended() ) {
		twer_get_template( 'store-locator/no-results-message.php' );
	}
}

function twerGetCustomFieldsForMarkers( array $markerIds, string $destination = '' ): array {
	$markerCustomFields = [];
	if ( ! empty( $markerIds ) ) {
		foreach ( $markerIds as $markerId ) {
			$markerCustomFields[ $markerId ] = twerGetCustomFieldsForMarker( $markerId, $destination );
		}
	}

	return $markerCustomFields;
}

function twerGetDefaultCustomFieldNameWidth() {
	return apply_filters( 'twerSetDefaultCustomFieldNameWidth', 35 );
}


function twerOutputSvgSprites() {
	twer_get_template( 'svg-sprites.php' );
}



function twer_output_extended_store_locator_card_header(  ) {
  twer_get_template( 'store-locator/card-header.php', apply_filters( 'twer_get_template_args', [
    'enable_copy_link' => twer_is_map_fullscreen() && twer_is_enable_copy_marker_link_id(),
    'copy_message' => __( 'Copy Link', 'treweler' ),
    'copy_message_success' => __( 'Copied', 'treweler' ),
    'copy_message_error' => __('Unable to copy to clipboard', 'treweler'),
    'icon' => '<svg width="19" height="9"><use xlink:href="#link-icon"></use></svg>'
  ], 'card-header' ) );
}

function twer_wp_dropdown_cats_multiple($output, $r) {
  if ( ! empty( $r['multiple'] ) ) {
    $output = str_replace( '<select', '<select multiple="multiple"', $output );
  }

  if(!empty($r['select_all'])) {
    $output = str_replace( '<option', '<option selected="selected"', $output );
  }

  return $output;
}
function twerStoreLocatorGetSidebarPosition( int $mapId = 0 ): string {
	$mapId             = empty( $mapId ) ? twer_get_map_id() : $mapId;
	$defaultPosition   = 'left';
	$metaValuePosition = twer_get_meta( 'store_locator_sidebar_position', $mapId );

	return empty( $metaValuePosition ) ? $defaultPosition : $metaValuePosition;
}

function twerGetStoreLocatorSidebarOpenButtonPosition(int $mapId = 0 ) : string {
	$mapId             = empty( $mapId ) ? twer_get_map_id() : $mapId;
	$defaultPosition   = 'middle';
	$metaValuePosition = twer_get_meta( 'store_locator_sidebar_open_button_position', $mapId );
	return empty( $metaValuePosition ) ? $defaultPosition : $metaValuePosition;
}

function twerStoreLocatorGetSidebarClass( string $cssClass = '' ): array {
	$classes = [ 'twer-map-wrap__cell twer-store-locator-panel col-auto' ];

	if ( twerIsStoreLocatorSidebarCloseByDefault() ) {
		$classes[] = 'close';
	}

	$classes[] = sprintf( 'twer-store-locator-panel--%s', twerStoreLocatorGetSidebarPosition() );

	$classes = array_map( 'esc_attr', $classes );


  $classes[] = $cssClass;

	$classes = apply_filters( 'twerStoreLocatorSetSidebarClass', $classes, $cssClass );

	return array_unique( $classes );
}

function twerStoreLocatorSidebarClass( string $cssClass = '' ): void {
	// Separates class names with a single space, collates class names for body element.
	echo 'class="' . esc_attr( implode( ' ', twerStoreLocatorGetSidebarClass( $cssClass ) ) ) . '"';
}


