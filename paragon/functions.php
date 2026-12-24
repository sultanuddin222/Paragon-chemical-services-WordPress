<?php
/**
 * Paragon Chemical Services theme bootstrap.
 *
 * @package Paragon
 */

defined( 'ABSPATH' ) || exit;

define( 'PCS_VERSION', '1.2.5' );
define( 'PCS_DIR', get_template_directory() );
define( 'PCS_URI', get_template_directory_uri() );

require PCS_DIR . '/inc/helpers.php';
require PCS_DIR . '/inc/rest-login.php';
require PCS_DIR . '/inc/setup.php';
require PCS_DIR . '/inc/customizer.php';
require PCS_DIR . '/inc/seo.php';
require PCS_DIR . '/inc/schema.php';
require PCS_DIR . '/inc/landing.php';
require PCS_DIR . '/inc/live-safety.php';
require PCS_DIR . '/inc/importer.php';
require PCS_DIR . '/inc/redirects.php';
require PCS_DIR . '/inc/blog.php';
require PCS_DIR . '/inc/blog-import.php';
require PCS_DIR . '/inc/seo-fixes.php';
