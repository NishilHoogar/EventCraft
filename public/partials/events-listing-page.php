<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
// Proxy to existing events listing template
if ( ! defined( 'WPFAEVENT_PLUGIN_DIR' ) ) { define( 'WPFAEVENT_PLUGIN_DIR', plugin_dir_path( __FILE__ ) . '../../' ); }
$template = WPFAEVENT_PLUGIN_DIR . 'templates/events-listing-page.php';
if ( file_exists( $template ) ) {
    include_once $template;
} else {
    echo '<!-- events listing template missing -->';
}
