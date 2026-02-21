<?php
/**
 * Greet Class
 *
 * @package Vendor\SamplePlugin
 */

namespace Vendor\SamplePlugin\Core;

/**
 * Greet Class
 *
 * @since 0.1.0
 */
class Greet {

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
		\add_filter( 'sample_plugin_greet', array( $this, 'greet' ) );
	}

	/**
	 * Greet someone.
	 *
	 * @since 0.1.0
	 *
	 * @param string $name Name to greet.
	 * @return string
	 */
	public function greet( $name ) {
		return 'Hello, ' . $name . '!';
	}
}
