<?php

use HelloTheme\Theme;
use HelloTheme\Modules\AdminHome\Components\Settings_Controller;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

add_action( 'init', 'hello_elementor_tweak_settings', 0 );

/**
 * Get the theme Settings_Controller.
 *
 * Returns null when the AdminHome module is disabled through the
 * `hello-plus-theme/modules/admin-home/is-active` filter, so callers
 * can bail out instead of causing a fatal error.
 *
 * @return Settings_Controller|null
 */
function hello_elementor_get_settings_controller() {
	$admin_home = Theme::instance()->get_module( 'AdminHome' );

	if ( ! $admin_home ) {
		return null;
	}

	return $admin_home->get_component( 'Settings_Controller' );
}

function hello_elementor_tweak_settings() {
	$settings_controller = hello_elementor_get_settings_controller();

	if ( ! $settings_controller ) {
		return;
	}

	$settings_controller->legacy_register_settings();
}
/**
 * Register a new setting.
 *
 * @deprecated 3.4.0
 */
function hello_elementor_register_settings( $settings_group, $settings ) {
	$settings_controller = hello_elementor_get_settings_controller();

	if ( ! $settings_controller ) {
		return;
	}

	$settings_controller->register_settings( $settings_group, $settings );
}

/**
 * Run a tweek only if the user requested it.
 *
 * @deprecated 3.4.0
 */
function hello_elementor_do_tweak( $setting, $tweak_callback ) {
	$settings_controller = hello_elementor_get_settings_controller();

	if ( ! $settings_controller ) {
		return;
	}

	$settings_controller->apply_setting( $setting, $tweak_callback );
}

/**
 * Render theme tweaks.
 *
 * @deprecated 3.4.0
 */
function hello_elementor_render_tweaks( $settings_group, $settings ) {
	$settings_controller = hello_elementor_get_settings_controller();

	if ( ! $settings_controller ) {
		return;
	}

	$settings_controller->apply_settings( $settings_group, $settings );
}
