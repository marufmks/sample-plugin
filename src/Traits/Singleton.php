<?php
/**
 * Singleton Trait
 *
 * @package Vendor\SamplePlugin
 */

namespace Vendor\SamplePlugin\Traits;

/**
 * Singleton Trait
 *
 * @since 0.1.0
 */
trait Singleton {

	/**
	 * Instance of the class.
	 *
	 * @since 0.1.0
	 * @var object
	 */
	private static $instance = false;

	/**
	 * Prevent object cloning.
	 *
	 * @since 0.1.0
	 */
	private function __clone() {}

	/**
	 * Prevent unserializing of the class.
	 *
	 * @since 0.1.0
	 */
	public function __wakeup() {
		$this->__clone();
	}

	/**
	 * Get instance of the class.
	 *
	 * @since 0.1.0
	 *
	 * @return object
	 */
	public static function instance() {
		if ( false === self::$instance ) {
			self::$instance = new static();
		}
		return self::$instance;
	}
}
