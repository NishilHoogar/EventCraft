<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
// Proxy to existing code of conduct template
if ( ! defined( 'WPFAEVENT_PLUGIN_DIR' ) ) { define( 'WPFAEVENT_PLUGIN_DIR', plugin_dir_path( __FILE__ ) . '../../' ); }
$template = WPFAEVENT_PLUGIN_DIR . 'templates/code-of-conduct-page.php';
if ( file_exists( $template ) ) {
    include_once $template;
} else {
    echo '<!-- code of conduct template missing -->';
}
