<?php
/**
 * Lets the blog publisher log in with a WordPress application password.
 *
 * The hosting server removes the standard Authorization header before PHP runs, so
 * WordPress never sees the login. The publisher sends the same value in a second header,
 * and this file hands it to WordPress. WordPress still checks the user name and the
 * application password itself; nothing is accepted here.
 *
 * @package Paragon
 */

defined( 'ABSPATH' ) || exit;

/**
 * Copy the login from X-Publisher-Authorization when the server removed the standard one.
 */
function pcs_restore_rest_login() {
	if ( isset( $_SERVER['PHP_AUTH_USER'] ) || empty( $_SERVER['HTTP_X_PUBLISHER_AUTHORIZATION'] ) || ! is_ssl() ) {
		return;
	}
	$value = wp_unslash( $_SERVER['HTTP_X_PUBLISHER_AUTHORIZATION'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	if ( 0 !== stripos( $value, 'basic ' ) ) {
		return;
	}
	$login = explode( ':', (string) base64_decode( substr( $value, 6 ), true ), 2 ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions
	if ( 2 === count( $login ) ) {
		// WordPress reads exactly these two values when it checks application passwords.
		$_SERVER['PHP_AUTH_USER'] = $login[0];
		$_SERVER['PHP_AUTH_PW']   = $login[1];
	}
}
pcs_restore_rest_login();
