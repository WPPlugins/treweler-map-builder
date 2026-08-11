<?php
/**
 * Treweler Page Functions
 *
 * Functions related to pages and menus.
 *
 * @package  Treweler\Functions
 * @version  1.16
 */

defined( 'ABSPATH' ) || exit;

/**
 * Retrieve page ids - used for myaccount, map and etc. returns -1 if no page is found.
 *
 * @param string $page Page slug.
 * @return int
 */
function twer_get_page_id( $page ) {
	if ( 'change_password' === $page || 'lost_password' === $page ) {
		twer_deprecated_argument( __FUNCTION__, '1.16', 'The "change_password" and "lost_password" pages are no-longer used - an endpoint is added to the my-account instead. To get a valid link use the twer_customer_edit_account_url() function instead.' );

		$page = 'myaccount';
	}

	$page = apply_filters( 'treweler_get_' . $page . '_page_id', get_option( 'treweler_' . $page . '_page_id' ) );

	return $page ? absint( $page ) : -1;
}

/**
 * Retrieve page permalink.
 *
 * @param string      $page page slug.
 * @param string|bool $fallback Fallback URL if page is not set. Defaults to home URL. @since 1.16.
 * @return string
 */
function twer_get_page_permalink( $page, $fallback = null ) {
	$page_id   = twer_get_page_id( $page );
	$permalink = 0 < $page_id ? get_permalink( $page_id ) : '';

	if ( ! $permalink ) {
		$permalink = is_null( $fallback ) ? get_home_url() : $fallback;
	}

	return apply_filters( 'treweler_get_' . $page . '_page_permalink', $permalink );
}
