<?php
/**
 * Plugin Name:       Clear default content for Genesis Sidebar Widget
 * Description:       Remove suggested content from the Sidebar Widget area outside the Admin Front End. For the theme: <a href="https://www.studiopress.com/themes/genesis/" target="_blank">Genesis</a>.
 * Version:           1.0
 * Requires at least: 5.2
 * Requires PHP:      7.2
 * Author:            Chout
 * Author URI:        https://profiles.wordpress.org/nmtnguyen56/
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       clear-default-content-for-genesis-sidebar-widget
 */

if ( ! defined( 'ABSPATH' ) ) {
   exit;
}

add_action( 'genesis_setup', 'err_clear_default_content_for_genesis_sidebar_widget', 15 );
function err_clear_default_content_for_genesis_sidebar_widget() {
	if ( ! function_exists( 'genesis' ) ) {
		return;
	}
	if ( has_action( 'genesis_sidebar', 'genesis_do_sidebar' ) ) {
		remove_action( 'genesis_sidebar', 'genesis_do_sidebar' );
		add_action( 'genesis_sidebar', 'wpse_genesis_do_sidebar' );
	}
}

function wpse_genesis_do_sidebar() {
   dynamic_sidebar( 'sidebar' );
}