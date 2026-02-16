<?php
/**
 * Plugin Name:     Sample Plugin
 * Plugin URI:      PLUGIN SITE HERE
 * Description:     PLUGIN DESCRIPTION HERE
 * Author:          YOUR NAME HERE
 * Author URI:      YOUR SITE HERE
 * Text Domain:     sample-plugin
 * Domain Path:     /languages
 * Version:         0.1.0
 *
 * @package         Sample_Plugin
 */

function sample_plugin_greet( $name ) {
	return 'Hello, ' . $name . '!';
}

function sample_plugin_format_price( $price ) {
	return '$' . number_format( $price, 2 );
}
