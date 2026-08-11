<?php
/**
 * Treweler Conditional Functions
 *
 * Various logical functions for determining the current query/page etc.
 *
 * @package     Treweler\Functions
 * @version     1.13
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'twer_is_image_url' ) ) {
	/**
	 * Checks if a given URL points to an image file based on its extension.
	 *
	 * @param string $url The URL to check.
	 *
	 * @return bool True if the URL ends with an image file extension, false otherwise.
	 */
	function twer_is_image_url( string $url ): bool {
		$parsed_url = parse_url( $url, PHP_URL_PATH );

		return (bool) preg_match( '/\.(jpeg|jpg|gif|png|bmp|webp|svg|heif|heic|tiff|tif)$/i', $parsed_url );
	}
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


function twerStoreLocatorIsEnable( $mapId = null ) {
	if ( empty( $mapId ) ) {
		$mapId = twer_get_map_id();
	}
	$storeLocatorEnable = get_post_meta( $mapId, '_treweler_store_locator', true );

	return (bool) $storeLocatorEnable;
}


function twerStoreLocatorIsExtended( $map_id = 0 ) {
  $map_id = $map_id ?: twer_get_map_id();

	return twerStoreLocatorIsEnable( $map_id ) && 'extended' === twerGetStoreLocatorType( $map_id );
}


function twerCustomFieldsIsExist(): bool {
	return ! empty( twerGetAllPublishedCustomFields() );
}

if ( ! function_exists( 'twer_is_store_locator_has_filters' ) ) {
  /**
   * Determine if the store locator map has filters or if filter options are enabled.
   *
   * This function checks if a map identified by $mapId has associated store locator filters
   * or if the filter options are enabled. If $mapId is not provided or is empty, the function
   * will use the default map ID from twer_get_map_id().
   *
   * @param int $mapId The ID of the map to check. Defaults to 0.
   * @return bool True if filters are available or enabled, false otherwise.
   */
  function twer_is_store_locator_has_filters( int $map_id = 0 ): bool {
    $map_id = $map_id ?: twer_get_map_id();

    $storeLocatorFilters = get_post_meta( $map_id, '_treweler_store_locator_filters', true );

    return 'no' !== $storeLocatorFilters && twerStoreLocatorIsExtended( $map_id ) && twer_get_store_locator_map_filters_ids( $map_id );
  }
}

function twer_is_store_locator_search_and_geolocation_show( $map_id = 0 ) {
  $map_id = $map_id ?: twer_get_map_id();
  $meta_data = twer_get_data($map_id);
  $store_locator_search_and_geolocation = false;
  if(isset( $meta_data->store_locator_search_and_geolocation['show'])) {
    $store_locator_search_and_geolocation = isset( $meta_data->store_locator_search_and_geolocation['show'] ) ? (bool) $meta_data->store_locator_search_and_geolocation['show'] : true;
  } else {
    $store_locator_search_and_geolocation = isset( $meta_data->store_locator_search_and_geolocation ) ? (bool) $meta_data->store_locator_search_and_geolocation : true;
  }

  return $store_locator_search_and_geolocation;
}

function twer_is_store_locator_radius($map_id = 0){
  $map_id = $map_id ?: twer_get_map_id();
  $meta_data = twer_get_data($map_id);
  $store_locator_radius = false;
  if ( isset( $meta_data->store_locator_radius['show'] ) ) {
    $store_locator_radius = in_array( 'show', (array) $meta_data->store_locator_radius['show'] ) ? true : false;
  }

  return $store_locator_radius;
}

function twerIsCustomFieldTextShowAsTitle( int $fieldId ): string {
	$result = 'no';
	if ( 'text' === twerGetCustomFieldType( $fieldId ) ) {
		$customField = twerGetCustomFieldPost( $fieldId );
		$result      = $customField['outputAsTitle'];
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
		return 'yes' === twerGetNormalMetaCheckboxValue( get_post_meta( $mapId, TWER_META_PREFIX . 'enable_directions', true ) ) && twerIsHasDirectionsFeature();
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

		return ! empty( $geoPositionValue ) || ! empty( $geolocate ) ? 'yes' : 'no';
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


function twerIsHasDirectionsFeature() {
	return apply_filters( 'twerHasDirectionsFeature', false );
}


function twerIsHasImportFeature() {
	return apply_filters( 'twerHasImportFeature', true );
}

if ( ! function_exists( 'twerIsStoreLocatorSidebarCloseByDefault' ) ) {
	/**
	 * Check if the Store Locator sidebar is closed by default for a given map.
	 *
	 * @param int $mapId
	 *
	 * @return bool
	 * @since 1.14
	 * @uses twer_get_map_id() To get the current map ID if not provided.
	 * @uses twerGetNormalMetaCheckboxValue() To normalize the checkbox meta value.
	 * @uses twer_get_meta() To get meta data for the map post.
	 */
	function twerIsStoreLocatorSidebarCloseByDefault( int $mapId = 0 ): bool {
		$mapId     = empty( $mapId ) ? twer_get_map_id() : $mapId;
		$metaValue = twer_get_meta( 'store_locator_close', $mapId );

		return 'yes' === twerGetNormalMetaCheckboxValue( $metaValue );
	}
}


if ( ! function_exists( 'twerIsUploadsFileExist' ) ) {
	/**
	 * Checks if an uploaded file exists.
	 * This function verifies whether a file exists in the WordPress upload directory,
	 * based on a given path. It can accept different types of path formats and normalizes
	 * them to check for the file's existence.
	 *
	 * @param string $path The path to the file to be checked. Examples of path:
	 *                       - 'https://example.com/wp-content/uploads/1993/07/scrubs.png'
	 *                       - 'uploads/1993/07/scrubs.png'
	 *                       - '/uploads/1993/07/scrubs.png'
	 *                       - 'example.com/wp-content/uploads/1993/07/scrubs.png'
	 *                       - 'www.example.com/wp-content/uploads/1993/07/scrubs.png'
	 *
	 * @return bool         True if the file exists, False otherwise.
	 * @author Aisconverse
	 * @version 1.14
	 */
	function twerIsUploadsFileExist( string $path ): bool {
		if ( empty( $path ) ) {
			return false;
		}

		return file_exists( twerGetAbsPathForUploadsFile($path) );
	}
}

if ( ! function_exists( 'twerIsMaybeRegex' ) ) {
	/**
	 * Check if the given string could potentially be a valid regular expression.
	 *
	 * @param string $string The string to check.
	 *
	 * @return bool True if the string is potentially a regex, false otherwise.
	 */
	function twerIsMaybeRegex( string $string ): bool {
		// Try to use the string as a regex pattern with preg_match
		// If it doesn't produce any warnings, it's potentially a valid regex
		return @preg_match( $string, '' ) !== false;
	}
}


function twer_is_enable_copy_marker_link_id( int $map_id = 0 ): bool {
  if ( empty( $map_id ) ) {
    $map_id = twer_get_map_id();
  }

  $map_permalink = get_post_meta( $map_id, '_treweler_map_permalink', true );
  $marker_id = $map_permalink['marker_id'] ?? false;
  $enable_copy_marker_id = twerGetNormalMetaCheckboxValue( $marker_id ) ?? 'no';

  return 'yes' === $enable_copy_marker_id;
}

function twer_is_membership_addon_active() : bool {
  $plugin = 'treweler-membership-addon/treweler-membership-addon.php';

  return in_array( $plugin, (array) get_option( 'active_plugins', array() ), true );
}
