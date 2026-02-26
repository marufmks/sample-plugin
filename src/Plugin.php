<?php
/**
 * Main Plugin Class
 *
 * @package Vendor\SamplePlugin
 */

namespace Vendor\SamplePlugin;

use Vendor\SamplePlugin\Core\Greet;
use Vendor\SamplePlugin\Core\Formatter;

/**
 * Main Plugin Class
 *
 * @since 0.1.0
 */
final class Plugin {

	/**
	 * Instance of the plugin.
	 *
	 * @since 0.1.0
	 * @var Plugin
	 */
	private static $instance = null;

	/**
	 * Plugin version.
	 *
	 * @since 0.1.0
	 * @var string
	 */
	public $version = '0.1.0';

	/**
	 * Plugin basename.
	 *
	 * @since 0.1.0
	 * @var string
	 */
	public $basename = '';

	/**
	 * Plugin path.
	 *
	 * @since 0.1.0
	 * @var string
	 */
	public $path = '';

	/**
	 * Plugin URL.
	 *
	 * @since 0.1.0
	 * @var string
	 */
	public $url = '';

	/**
	 * Loader instance.
	 *
	 * @since 0.1.0
	 * @var Loader
	 */
	public $loader;

	/**
	 * Main Plugin Instance.
	 *
	 * @since 0.1.0
	 * @static
	 *
	 * @return Plugin - Main instance.
	 */
	public static function instance() {
		if ( is_null( self::$instance ) ) {
			self::$instance = new self();
			self::$instance->init();
		}
		return self::$instance;
	}

	/**
	 * Constructor.
	 *
	 * @since 0.1.0
	 */
	public function __construct() {
		$this->basename = \plugin_basename( __FILE__ );
		$this->path     = \plugin_dir_path( __FILE__ );
		$this->url      = \plugin_dir_url( __FILE__ );
	}

	/**
	 * Initialize the plugin.
	 *
	 * @since 0.1.0
	 */
	private function init() {
		$this->loader = new Loader();

		$this->define_constants();
		$this->init_hooks();
		$this->load_classes();
	}

	/**
	 * Define plugin constants.
	 *
	 * @since 0.1.0
	 */
	private function define_constants() {
		$this->define( 'SAMPLE_PLUGIN_VERSION', $this->version );
		$this->define( 'SAMPLE_PLUGIN_PATH', $this->path );
		$this->define( 'SAMPLE_PLUGIN_URL', $this->url );
		$this->define( 'SAMPLE_PLUGIN_BASENAME', $this->basename );
	}

	/**
	 * Define constant if not already defined.
	 *
	 * @since 0.1.0
	 *
	 * @param string $name  Constant name.
	 * @param mixed  $value Constant value.
	 */
	private function define( $name, $value ) {
		if ( ! defined( $name ) ) {
			define( $name, $value );
		}
	}

	/**
	 * Initialize hooks.
	 *
	 * @since 0.1.0
	 */
	private function init_hooks() {
		\register_activation_hook( __FILE__, array( $this, 'activate' ) );
		\register_deactivation_hook( __FILE__, array( $this, 'deactivate' ) );
		\register_uninstall_hook( __FILE__, array( __CLASS__, 'uninstall' ) );

		\add_action( 'plugins_loaded', array( $this, 'init_plugin' ) );
	}

	/**
	 * Load classes.
	 *
	 * @since 0.1.0
	 */
	private function load_classes() {
		new Greet();
		new Formatter();
		// initialize admin integration in the admin area
		// always initialize the admin helper; the class itself will only register
		// an admin_menu hook (which has no effect on front-end requests).
		new \Vendor\SamplePlugin\Admin\Admin();
	}

	/**
	 * Init plugin.
	 *
	 * @since 0.1.0
	 */
	public function init_plugin() {
		\do_action( 'sample_plugin_before_init' );

		$this->loader->run();

		\do_action( 'sample_plugin_after_init' );
	}

	/**
	 * Plugin activation.
	 *
	 * @since 0.1.0
	 */
	public function activate() {
		\flush_rewrite_rules();
	}

	/**
	 * Plugin deactivation.
	 *
	 * @since 0.1.0
	 */
	public function deactivate() {
		\flush_rewrite_rules();
	}

	/**
	 * Plugin uninstall.
	 *
	 * @since 0.1.0
	 */
	public static function uninstall() {
		\delete_option( 'sample_plugin_settings' );
	}
}
