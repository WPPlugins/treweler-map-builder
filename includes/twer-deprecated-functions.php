<?php
/**
 * Deprecated functions
 *
 * Where functions come to die.
 *
 * @author   Aisconverse
 * @category Core
 * @package  Treweler\Functions
 * @version  1.16
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Wrapper for deprecated arguments so we can apply some extra logic.
 *
 * @since  1.16
 * @param  string $argument
 * @param  string $version
 * @param  string $replacement
 */
function twer_deprecated_argument( $argument, $version, $message = null ) {
	if ( wp_doing_ajax() || TWER()->is_rest_api_request() ) {
		do_action( 'deprecated_argument_run', $argument, $message, $version );
		error_log( "The {$argument} argument is deprecated since version {$version}. {$message}" );
	} else {
		_deprecated_argument( $argument, $version, $message );
	}
}
