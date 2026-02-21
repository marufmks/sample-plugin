<?php
/**
 * Public Functions
 *
 * @package Vendor\SamplePlugin
 */

namespace Vendor\SamplePlugin;

/**
 * Get the plugin instance.
 *
 * @since 0.1.0
 *
 * @return Plugin
 */
function plugin() {
	return Plugin::instance();
}

/**
 * Greet someone.
 *
 * @since 0.1.0
 *
 * @param string $name Name to greet.
 * @return string
 */
function greet( $name ) {
	return \apply_filters( 'sample_plugin_greet', $name );
}

/**
 * Format a price.
 *
 * @since 0.1.0
 *
 * @param float $price Price to format.
 * @return string
 */
function format_price( $price ) {
	return \apply_filters( 'sample_plugin_format_price', $price );
}
