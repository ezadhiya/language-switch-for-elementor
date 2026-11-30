<?php
/**
 * Plugin Name:       Language Switch for Elementor
 * Plugin URI:        https://github.com/ezadhiya/language-switch-for-elementor
 * Description:       An Elementor widget for switching page language (EN / 中文 / any other) by showing and hiding sections based on CSS classes. Remembers the visitor's choice, supports ?lang= links, and fires an lsfe:change event for integrations.
 * Version:           1.0.1
 * Author:            Ezadhiya
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       lsfe
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Elementor requires at least: 3.5.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'LSFE_VERSION', '1.0.1' );
define( 'LSFE_PATH', plugin_dir_path( __FILE__ ) );
define( 'LSFE_URL', plugin_dir_url( __FILE__ ) );
define( 'LSFE_MIN_ELEMENTOR', '3.5.0' );

add_action( 'plugins_loaded', 'lsfe_init' );

/**
 * Boot the plugin only when Elementor is active and recent enough.
 */
function lsfe_init() {
	if ( ! did_action( 'elementor/loaded' ) ) {
		add_action( 'admin_notices', 'lsfe_notice_missing_elementor' );
		return;
	}
	if ( ! defined( 'ELEMENTOR_VERSION' ) || version_compare( ELEMENTOR_VERSION, LSFE_MIN_ELEMENTOR, '<' ) ) {
		add_action( 'admin_notices', 'lsfe_notice_old_elementor' );
		return;
	}

	add_action( 'elementor/frontend/after_register_scripts', 'lsfe_register_scripts' );
	add_action( 'elementor/frontend/after_register_styles', 'lsfe_register_styles' );
	add_action( 'elementor/widgets/register', 'lsfe_register_widget' );
}

function lsfe_register_scripts() {
	// Core (also inlined by the widget so other-language content never flashes on load)
	wp_register_script( 'lsfe-core', LSFE_URL . 'assets/js/lsfe-core.js', array(), LSFE_VERSION, true );
	// Button interaction
	wp_register_script( 'lsfe-language-switch', LSFE_URL . 'assets/js/language-switch.js', array( 'lsfe-core', 'jquery' ), LSFE_VERSION, true );
}

function lsfe_register_styles() {
	wp_register_style( 'lsfe-language-switch', LSFE_URL . 'assets/css/language-switch.css', array(), LSFE_VERSION );
}

/**
 * @param \Elementor\Widgets_Manager $widgets_manager
 */
function lsfe_register_widget( $widgets_manager ) {
	require_once LSFE_PATH . 'includes/class-language-switch-widget.php';
	$widgets_manager->register( new \LSFE\Language_Switch_Widget() );
}

function lsfe_notice_missing_elementor() {
	if ( ! current_user_can( 'activate_plugins' ) ) {
		return;
	}
	echo '<div class="notice notice-warning"><p>'
		. esc_html__( 'Language Switch for Elementor requires Elementor to be installed and active.', 'lsfe' )
		. '</p></div>';
}

function lsfe_notice_old_elementor() {
	if ( ! current_user_can( 'activate_plugins' ) ) {
		return;
	}
	echo '<div class="notice notice-warning"><p>'
		/* translators: %s: minimum Elementor version */
		. esc_html( sprintf( __( 'Language Switch for Elementor requires Elementor version %s or newer.', 'lsfe' ), LSFE_MIN_ELEMENTOR ) )
		. '</p></div>';
}
