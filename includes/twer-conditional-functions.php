<?php
/**
 * Treweler Conditional Functions
 * Functions for determining the current query/page.
 *
 * @package     Treweler\Functions
 * @version     1.13
 */

if ( ! defined( 'ABSPATH' ) ) {
  exit;
}

/**
 * Check if the current theme has Treweler support or is a FSE theme.
 *
 * @return bool
 * @since x.x.x
 */
function twer_current_theme_supports_treweler_or_fse() {
  return (bool) current_theme_supports( 'treweler' ) || twer_current_theme_is_fse_theme();
}

/**
 * Check if the home URL is https. If it is, we don't need to do things such as 'force ssl'.
 *
 * @return bool
 * @since  1.13
 */
function twer_site_is_https() {
  return false !== strstr( get_option( 'home' ), 'https:' );
}


/**
 * Check if the current theme is a block theme.
 *
 * @return bool
 * @since x.x.x
 */
function twer_current_theme_is_fse_theme() {
  if ( function_exists( 'wp_is_block_theme' ) ) {
    return (bool) wp_is_block_theme();
  }
  if ( function_exists( 'gutenberg_is_fse_theme' ) ) {
    return (bool) gutenberg_is_fse_theme();
  }

  return false;
}


function twerStoreLocatorIsEnable( $mapId = null ) {
  if ( empty( $mapId ) ) {
    $mapId = twer_get_map_id();
  }
  $storeLocatorEnable = get_post_meta( $mapId, '_treweler_store_locator', true );

  return (bool) $storeLocatorEnable;
}


function twerStoreLocatorIsExtended( $mapId = null ) {
  if ( empty( $mapId ) ) {
    $mapId = twer_get_map_id();
  }

  return twerStoreLocatorIsEnable( $mapId ) && 'extended' === twerGetStoreLocatorType( $mapId );
}


function twerCustomFieldsIsExist(): bool {
  return ! empty( twerGetAllPublishedCustomFields() );
}

function twerStoreLocatorFiltersIsAvailable($mapId = null) {
  if ( empty( $mapId ) ) {
    $mapId = twer_get_map_id();
  }

  $storeLocatorFilters = get_post_meta( $mapId, '_treweler_store_locator_filters', true );

  return 'no' !== $storeLocatorFilters && twerStoreLocatorIsExtended($mapId) && twerGetStoreLocatorFiltersForMap($mapId);
}


function twerIsCustomFieldTextShowAsTitle( int $fieldId) : string {
  $result = 'no';
  if('text' === twerGetCustomFieldType( $fieldId ))  {
    $customField = twerGetCustomFieldPost($fieldId);
    $result = $customField['outputAsTitle'];
  }

  return $result;
}

if ( ! function_exists( 'twerIsEnableDirections' ) ) {
  /**
   * Checks if Directions API Enable in Map Settings
   * Also check global constant for quick shutdown
   *
   * @param int $mapId
   *
   * @return string
   */
  function twerIsEnableDirections( int $mapId ): string {
    return 'yes' === twerGetNormalMetaCheckboxValue( get_post_meta( $mapId, TWER_META_PREFIX . 'enable_directions', true ) ) && TWER_HAS_DIRECTIONS_FEATURE;
  }
}

if ( ! function_exists( 'twerIsEnableGeolocation' ) ) {
  /**
   * Checks if "Use user's current location" switcher is Enable or Enable Mapbox "Geolocation" control in Map Settings
   *
   * @param int $mapId
   *
   * @return string
   */
  function twerIsEnableGeolocation( int $mapId ): string {
    $meta_data = twer_get_data( $mapId );

    $geoPositionValue = isset( $meta_data->map_initial_point['geoposition'] ) ? $meta_data->map_initial_point['geoposition'] : '';

    if ( is_array( $geoPositionValue ) ) {
      $geoPositionValue = reset( $geoPositionValue );
    }


    $geolocate = false;

    if ( isset( $meta_data->map_controls['geolocate'] ) ) {
      $geolocate = in_array( 'geolocate', (array) $meta_data->map_controls['geolocate'] ) ? true : false;
    }

    return ! empty( $geoPositionValue ) || !empty($geolocate) ? 'yes' : 'no';
  }
}


if ( ! function_exists( 'twerIsEnableStoreLocator' ) ) {
  /**
   * Checks if Store Locator API Enable in Map Settings
   *
   * @param int $mapId
   *
   * @return string
   */
  function twerIsEnableStoreLocator( int $mapId ): string {
    return 'yes' === twerGetNormalMetaCheckboxValue( get_post_meta( $mapId, TWER_META_PREFIX . 'store_locator', true ) );
  }
}
