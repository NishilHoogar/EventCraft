<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
// Proxy to existing past events template
if ( ! defined( 'WPFAEVENT_PLUGIN_DIR' ) ) { define( 'WPFAEVENT_PLUGIN_DIR', plugin_dir_path( __FILE__ ) . '../../' ); }
$template = WPFAEVENT_PLUGIN_DIR . 'templates/past-events-page.php';
if ( file_exists( $template ) ) {
    include_once $template;
} else {
    echo '<!-- past events template missing -->';
}
