<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
// Proxy to existing template in templates/
if ( ! defined( 'WPFAEVENT_PLUGIN_DIR' ) ) { define( 'WPFAEVENT_PLUGIN_DIR', plugin_dir_path( __FILE__ ) . '../../' ); }
$template = WPFAEVENT_PLUGIN_DIR . 'templates/fossasia-landing-template.php';
if ( file_exists( $template ) ) {
    include_once $template;
} else {
    echo '<!-- fossasia landing template missing -->';
}
