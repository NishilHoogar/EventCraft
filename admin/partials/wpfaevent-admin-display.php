<?php
// Admin partial shim – include the existing admin dashboard template from templates/
if ( ! defined( 'ABSPATH' ) ) { exit; }
if ( ! defined( 'WPFAEVENT_PLUGIN_DIR' ) ) { define( 'WPFAEVENT_PLUGIN_DIR', plugin_dir_path( __FILE__ ) . '../../' ); }
$template = WPFAEVENT_PLUGIN_DIR . 'templates/admin-dashboard.php';
if ( file_exists( $template ) ) {
    include_once $template;
} else {
    echo '<div class="wrap"><h2>Admin Dashboard</h2><p>Admin template not found.</p></div>';
}
