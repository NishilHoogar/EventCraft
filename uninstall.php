<?php
/**
 * Fired when the plugin is uninstalled.
 *
 * @link       https://fossasia.org
 * @since      1.0.0
 *
 * @package    Fossasia_Landing
 */

// If uninstall not called from WordPress, then exit.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

require_once plugin_dir_path( __FILE__ ) . 'includes/class-fossasia-uninstaller.php';
FOSSASIA_Uninstaller::uninstall();
