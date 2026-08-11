<?php
/**
 * Treweler Formatting
 *
 * Functions for formatting data.
 *
 * @package Treweler\Functions
 * @version 1.14
 */

defined( 'ABSPATH' ) || exit;

/**
 * Sanitize phone number.
 * Allows only numbers and "+" (plus sign).
 *
 * @param string $phone Phone number.
 *
 * @return string
 * @since 1.14
 */
function twerSanitizePhoneNumber( string $phone ): string {
	return preg_replace( '/[^\d+]/', '', $phone ?? '' );
}


/**
 * Make a string lowercase.
 * Try to use mb_strtolower() when available.
 *
 * @param string $string String to format.
 *
 * @return string
 * @since 1.14
 */
function twerStrToLower( string $string ) : string {
	$string = $string ?? '';

	return function_exists( 'mb_strtolower' ) ? mb_strtolower( $string ) : strtolower( $string );
}


if ( ! function_exists( 'twer_safe_number_format' ) ) {
	function twer_safe_number_format( $value, ?int $force_decimals = null ): ?string {
		if ( is_array( $value ) || is_object( $value ) ) {
			return null;
		}

		$raw = trim( (string) $value );
		if ( $raw === '' ) {
			return null;
		}

		$normalized = str_replace( ',', '.', $raw );


		if ( ! is_numeric( $normalized ) ) {
			return null;
		}


		if ( $force_decimals === null ) {
			$pos = strpos( $normalized, '.' );
			$decimals = ( $pos === false ) ? 0 : strlen( substr( $normalized, $pos + 1 ) );
		} else {
			$decimals = max( 0, (int) $force_decimals );
		}

		$num = (float) $normalized;

		return number_format( $num, $decimals, '.', '' );
	}
}
