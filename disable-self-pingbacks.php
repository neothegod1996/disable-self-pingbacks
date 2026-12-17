<?php
/**
 * Plugin Name: Disable Self Pingbacks
 * Plugin URI: https://carlosmr.com
 * Description: Prevent pingbacks to URLs belonging to this WordPress site.
 * Version: 0.1.0
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Author: Carlos Martínez Romero
 * Author URI: https://carlosmr.com
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: disable-self-pingbacks
 * Domain Path: /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'init', 'cmr_dsp_load_textdomain', 0 );

function cmr_dsp_load_textdomain() {
    load_plugin_textdomain( 'disable-self-pingbacks', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
}

add_action( 'pre_ping', 'cmr_dsp_filter_links', 10, 1 );

function cmr_dsp_filter_links( &$links ) {
    if ( ! is_array( $links ) ) {
        return;
    }
    $home = wp_parse_url( home_url( '/' ) );
    if ( ! is_array( $home ) || empty( $home['host'] ) ) {
        return;
    }
    $home_path = isset( $home['path'] ) ? trailingslashit( $home['path'] ) : '/';
    foreach ( $links as $key => $link ) {
        $parts = is_string( $link ) ? wp_parse_url( $link ) : false;
        if ( ! is_array( $parts ) || empty( $parts['host'] ) || empty( $parts['scheme'] ) || ! in_array( strtolower( $parts['scheme'] ), array( 'http', 'https' ), true ) ) {
            continue;
        }
        if ( strtolower( $parts['host'] ) !== strtolower( $home['host'] ) ) {
            continue;
        }
        $port = isset( $parts['port'] ) ? (int) $parts['port'] : ( 'https' === strtolower( $parts['scheme'] ) ? 443 : 80 );
        $home_port = isset( $home['port'] ) ? (int) $home['port'] : ( 'https' === strtolower( $home['scheme'] ) ? 443 : 80 );
        if ( $port !== $home_port ) {
            continue;
        }
        $path = isset( $parts['path'] ) ? $parts['path'] : '/';
        if ( '/' === $home_path || untrailingslashit( $home_path ) === $path || 0 === strpos( $path, $home_path ) ) {
            unset( $links[ $key ] );
        }
    }
}
