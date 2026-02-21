<?php
/**
 * Formatter Class
 *
 * @package Vendor\SamplePlugin
 */

namespace Vendor\SamplePlugin\Core;

/**
 * Formatter Class
 *
 * @since 0.1.0
 */
class Formatter {

	/**
	 * Constructor.
	 *
	 * @since 0.1.0
	 */
	public function __construct() {
		$this->init_hooks();
	}

	/**
	 * Initialize hooks.
	 *
	 * @since 0.1.0
	 */
	private function init_hooks() {
		\add_filter( 'sample_plugin_format_price', array( $this, 'format_price' ) );
	}

	/**
	 * Format a price.
	 *
	 * @since 0.1.0
	 *
	 * @param float $price Price to format.
	 * @return string
	 */
	public function format_price( $price ) {
		return '$' . number_format( $price, 2 );
	}
}
