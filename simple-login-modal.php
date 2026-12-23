<?php
/**
 * Plugin Name: Simple Login Modal
 * Description: Show a login dialog with a standard login link fallback.
 * Version: 1.0.1
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Author: Carlos Martínez Romero
 * Author URI: https://carlosmr.com
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: simple-login-modal
 * Domain Path: /languages
 */

namespace CarlosMR\cmr_modal_login;

defined( 'ABSPATH' ) || exit;

add_action( 'init', static function () {
    // WordPress 6.8+ discovers Domain Path. Older standalone ZIPs need an es_ES fallback.
    if ( version_compare( get_bloginfo( 'version' ), '6.8', '>=' ) || 'es_ES' !== determine_locale() ) return;
    if ( is_textdomain_loaded( 'simple-login-modal' ) || is_readable( WP_LANG_DIR . '/plugins/simple-login-modal-es_ES.mo' ) ) return;
    load_textdomain( 'simple-login-modal', __DIR__ . '/languages/simple-login-modal-es_ES.mo' );
}, 0 );

add_shortcode( 'cmr_login', static function ( $atts ) {
    if ( is_user_logged_in() ) return '';
    $id = wp_unique_id( 'cmr-login-' );
    $url = is_singular() ? get_permalink( get_queried_object_id() ) : home_url( '/' );
    $label = $atts['label'] ?? __('Sign in', 'simple-login-modal');
    wp_enqueue_script( 'cmr-modal-login', plugins_url( 'dialog.js', __FILE__ ), array(), '1.0.1', true );
    $form = wp_login_form( array(
        'echo' => false, 'redirect' => $url, 'form_id' => $id . '-form',
        'id_username' => $id . '-user', 'id_password' => $id . '-password',
        'id_remember' => $id . '-remember', 'id_submit' => $id . '-submit',
    ) );
    return '<a data-cmr-dialog="' . esc_attr( $id ) . '" href="' . esc_url( wp_login_url( $url ) ) . '">' . esc_html( $label ) . '</a>'
        . '<dialog class="cmr-login" id="' . esc_attr( $id ) . '" aria-label="' . esc_attr( $label ) . '" style="box-sizing:border-box;width:min(24rem,90vw);overflow-wrap:anywhere;border:0;border-radius:12px;padding:1.5rem">'
        . '<form method="dialog"><button style="float:right" aria-label="' . esc_attr( __('Close', 'simple-login-modal') ) . '">×</button></form><h2>' . esc_html( $label ) . '</h2>'
        . $form . '<p><a href="' . esc_url( wp_lostpassword_url( $url ) ) . '">' . esc_html( __('Forgot password?', 'simple-login-modal') ) . '</a></p>'
        . '<a href="' . esc_url( wp_login_url( $url ) ) . '">' . esc_html( __('Open login page', 'simple-login-modal') ) . '</a></dialog>';
} );
