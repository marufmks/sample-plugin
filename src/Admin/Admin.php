<?php
/**
 * Admin class for Sample Plugin.
 *
 * @package Vendor\SamplePlugin
 */

namespace Vendor\SamplePlugin\Admin;

use Vendor\SamplePlugin\Traits\Singleton;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Class Admin
 *
 * @since 0.1.0
 */
class Admin {
    use Singleton;

    /**
     * Constructor.
     *
     * @since 0.1.0
     */
    public function __construct() {
        $this->init_hooks();
    }

    /**
     * Register hooks for the admin area.
     *
     * @since 0.1.0
     */
    private function init_hooks() {
        \add_action( 'admin_menu', array( $this, 'add_menu_page' ) );
    }

    /**
     * Add a top-level menu page for the plugin.
     *
     * @since 0.1.0
     */
    public function add_menu_page() {
        \add_menu_page(
            __( 'Sample Plugin', 'sample-plugin' ),
            __( 'Sample Plugin', 'sample-plugin' ),
            'manage_options',
            'sample-plugin',
            array( $this, 'render_admin_page' )
        );
    }

    /**
     * Output the contents of the admin page.
     *
     * @since 0.1.0
     */
    public function render_admin_page() {
        echo '<div class="wrap">';
        echo '<h1>' . esc_html__( 'Sample Plugin Settings', 'sample-plugin' ) . '</h1>';
        echo '<p>' . esc_html__( 'Welcome to the admin page!', 'sample-plugin' ) . '</p>';
        echo '</div>';
    }
}
