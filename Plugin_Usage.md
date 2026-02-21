# Sample Plugin - Development Guide

## Table of Contents

1. [Architecture Overview](#architecture-overview)
2. [File Structure](#file-structure)
3. [Adding New Modules](#adding-new-modules)
4. [Adding Admin Pages](#adding-admin-pages)
5. [Adding REST API Endpoints](#adding-rest-api-endpoints)
6. [Creating Custom Post Types](#creating-custom-post-types)
7. [Adding Settings/Options](#adding-settingsoptions)
8. [Adding Cron Jobs](#adding-cron-jobs)
9. [Security Best Practices](#security-best-practices)
10. [Testing](#testing)

---

## Architecture Overview

This plugin follows a **modern enterprise WordPress architecture** with:

- **PSR-4 Autoloading** - Uses Composer for class autoloading
- **Namespace** - `Vendor\SamplePlugin` prefix
- **Singleton Pattern** - Single instance of main plugin class
- **Hook Loader** - Centralized hook registration
- **Separation of Concerns** - Core logic separated from admin/public

### How It Works

1. `sample-plugin.php` is the entry point (WordPress recognizes this by plugin headers)
2. It loads Composer's autoloader and calls `Plugin::instance()`
3. `Plugin.php` initializes:
   - Defines constants
   - Registers activation/deactivation/uninstall hooks
   - Loads Core classes
   - Runs the Loader to register WordPress hooks

---

## File Structure

```
sample-plugin/
├── sample-plugin.php          # Entry point, plugin headers
├── composer.json              # Dependencies & PSR-4 config
├── vendor/                    # Composer dependencies (auto-generated)
├── src/
│   ├── Plugin.php             # Main plugin class (singleton)
│   ├── Loader.php             # Hook registration system
│   ├── Functions.php          # Public API functions
│   ├── Traits/
│   │   └── Singleton.php      # Singleton trait
│   ├── Core/                  # Feature classes
│   │   ├── Greet.php
│   │   └── Formatter.php
│   ├── Admin/                 # Admin-specific classes (create this)
│   ├── API/                   # REST API endpoints (create this)
│   ├── CPT/                   # Custom Post Types (create this)
│   └── Shortcodes/            # Shortcode handlers (create this)
└── tests/                     # PHPUnit tests
```

---

## Adding New Modules

### Step 1: Create the Class

Create a new file in `src/Core/` (or appropriate subfolder):

```php
<?php
/**
 * My Module Class
 *
 * @package Vendor\SamplePlugin
 */

namespace Vendor\SamplePlugin\Core;

/**
 * My Module Class
 *
 * @since 0.1.0
 */
class MyModule {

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
        // Add actions
        add_action( 'wp_footer', array( $this, 'footer_output' ) );
        
        // Add filters
        add_filter( 'the_content', array( $this, 'filter_content' ) );
        
        // Add shortcodes
        add_shortcode( 'my_shortcode', array( $this, 'shortcode_callback' ) );
    }

    /**
     * Example action callback.
     *
     * @since 0.1.0
     */
    public function footer_output() {
        echo '<!-- My Module Output -->';
    }

    /**
     * Example filter callback.
     *
     * @since 0.1.0
     *
     * @param string $content Post content.
     * @return string
     */
    public function filter_content( $content ) {
        return $content . '<p>Modified by MyModule!</p>';
    }

    /**
     * Example shortcode callback.
     *
     * @since 0.1.0
     *
     * @param array $atts Shortcode attributes.
     * @return string
     */
    public function shortcode_callback( $atts ) {
        $atts = shortcode_atts(
            array(
                'title' => 'Default Title',
            ),
            $atts,
            'my_shortcode'
        );

        return '<div class="my-shortcode"><h3>' . esc_html( $atts['title'] ) . '</h3></div>';
    }
}
```

### Step 2: Register the Class

Open `src/Plugin.php` and add your class in the `load_classes()` method:

```php
private function load_classes() {
    new Core\Greet();
    new Core\Formatter();
    new Core\MyModule(); // Add this line
}
```

### Step 3: Add Public API (Optional)

Add wrapper functions to `src/Functions.php`:

```php
/**
 * Do something with my module.
 *
 * @since 0.1.0
 *
 * @param mixed $input Input data.
 * @return mixed
 */
function do_my_module( $input ) {
    // Access the module instance if needed
    return \apply_filters( 'sample_plugin_my_module', $input );
}
```

---

## Adding Admin Pages

### Step 1: Create Admin Class

Create `src/Admin/Settings.php`:

```php
<?php
/**
 * Admin Settings Page
 *
 * @package Vendor\SamplePlugin
 */

namespace Vendor\SamplePlugin\Admin;

use Vendor\SamplePlugin\Traits\Singleton;

/**
 * Admin Settings Class
 *
 * @since 0.1.0
 */
class Settings {

    use Singleton;

    /**
     * Constructor.
     */
    protected function __construct() {
        $this->init_hooks();
    }

    /**
     * Initialize hooks.
     */
    private function init_hooks() {
        add_action( 'admin_menu', array( $this, 'add_menu_page' ) );
        add_action( 'admin_init', array( $this, 'register_settings' ) );
    }

    /**
     * Add menu page.
     */
    public function add_menu_page() {
        add_menu_page(
            __( 'Sample Plugin', 'sample-plugin' ),
            __( 'Sample Plugin', 'sample-plugin' ),
            'manage_options',
            'sample-plugin',
            array( $this, 'render_settings_page' ),
            'dashicons-admin-generic',
            30
        );
    }

    /**
     * Register settings.
     */
    public function register_settings() {
        register_setting(
            'sample_plugin_settings_group',
            'sample_plugin_settings',
            array(
                'type'              => 'array',
                'sanitize_callback' => array( $this, 'sanitize_settings' ),
            )
        );

        add_settings_section(
            'sample_plugin_general_section',
            __( 'General Settings', 'sample-plugin' ),
            array( $this, 'render_general_section' ),
            'sample-plugin'
        );

        add_settings_field(
            'sample_plugin_enable_feature',
            __( 'Enable Feature', 'sample-plugin' ),
            array( $this, 'render_enable_feature_field' ),
            'sample-plugin',
            'sample_plugin_general_section'
        );
    }

    /**
     * Sanitize settings.
     *
     * @param array $input Settings input.
     * @return array
     */
    public function sanitize_settings( $input ) {
        $input['enable_feature'] = ! empty( $input['enable_feature'] ) ? 1 : 0;
        return $input;
    }

    /**
     * Render general section.
     */
    public function render_general_section() {
        echo '<p>' . esc_html__( 'Configure your plugin settings here.', 'sample-plugin' ) . '</p>';
    }

    /**
     * Render enable feature field.
     */
    public function render_enable_feature_field() {
        $options = get_option( 'sample_plugin_settings', array() );
        $enabled = isset( $options['enable_feature'] ) ? $options['enable_feature'] : 0;
        ?>
        <input type="checkbox" 
               name="sample_plugin_settings[enable_feature]" 
               value="1" 
               <?php checked( $enabled, 1 ); ?> />
        <span class="description"><?php esc_html_e( 'Enable the main feature.', 'sample-plugin' ); ?></span>
        <?php
    }

    /**
     * Render settings page.
     */
    public function render_settings_page() {
        if ( ! current_user_can( 'manage_options' ) ) {
            return;
        }
        ?>
        <div class="wrap">
            <h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
            <form action="options.php" method="post">
                <?php
                settings_fields( 'sample_plugin_settings_group' );
                do_settings_sections( 'sample-plugin' );
                submit_button( __( 'Save Settings', 'sample-plugin' ) );
                ?>
            </form>
        </div>
        <?php
    }
}
```

### Step 2: Register in Plugin.php

Update `src/Plugin.php`:

```php
private function load_classes() {
    new Core\Greet();
    new Core\Formatter();
    
    // Admin only - only load in admin
    if ( is_admin() ) {
        new Admin\Settings();
    }
}
```

---

## Adding REST API Endpoints

### Create API Class

Create `src/API/Endpoints.php`:

```php
<?php
/**
 * REST API Endpoints
 *
 * @package Vendor\SamplePlugin
 */

namespace Vendor\SamplePlugin\API;

/**
 * REST API Endpoints Class
 *
 * @since 0.1.0
 */
class Endpoints {

    /**
     * Namespace.
     *
     * @var string
     */
    protected $namespace = 'sample-plugin/v1';

    /**
     * Constructor.
     */
    public function __construct() {
        $this->init_hooks();
    }

    /**
     * Initialize hooks.
     */
    private function init_hooks() {
        add_action( 'rest_api_init', array( $this, 'register_routes' ) );
    }

    /**
     * Register REST routes.
     */
    public function register_routes() {
        // GET endpoint
        register_rest_route(
            $this->namespace,
            '/data',
            array(
                'methods'             => 'GET',
                'callback'            => array( $this, 'get_data' ),
                'permission_callback' => array( $this, 'get_data_permissions' ),
            )
        );

        // POST endpoint
        register_rest_route(
            $this->namespace,
            '/data',
            array(
                'methods'             => 'POST',
                'callback'            => array( $this, 'save_data' ),
                'permission_callback' => array( $this, 'save_data_permissions' ),
                'args'                => array(
                    'title' => array(
                        'required'          => true,
                        'sanitize_callback' => 'sanitize_text_field',
                    ),
                ),
            )
        );
    }

    /**
     * Get data permissions.
     *
     * @return bool
     */
    public function get_data_permissions() {
        return current_user_can( 'read' );
    }

    /**
     * Save data permissions.
     *
     * @return bool
     */
    public function save_data_permissions() {
        return current_user_can( 'manage_options' );
    }

    /**
     * Get data callback.
     *
     * @param WP_REST_Request $request Request object.
     * @return WP_REST_Response
     */
    public function get_data( $request ) {
        $data = array(
            'message' => 'Hello from API!',
            'status'  => 'success',
        );

        return rest_ensure_response( $data );
    }

    /**
     * Save data callback.
     *
     * @param WP_REST_Request $request Request object.
     * @return WP_REST_Response
     */
    public function save_data( $request ) {
        $title = $request->get_param( 'title' );

        // Process data...

        return rest_ensure_response(
            array(
                'message' => 'Data saved successfully!',
                'title'   => $title,
            )
        );
    }
}
```

### Register in Plugin.php

```php
private function load_classes() {
    new Core\Greet();
    new Core\Formatter();
    new API\Endpoints();
}
```

### Usage

```javascript
// JavaScript fetch
fetch('/wp-json/sample-plugin/v1/data')
    .then(res => res.json())
    .then(data => console.log(data));
```

---

## Creating Custom Post Types

### Create CPT Class

Create `src/CPT/Book.php`:

```php
<?php
/**
 * Custom Post Type: Book
 *
 * @package Vendor\SamplePlugin
 */

namespace Vendor\SamplePlugin\CPT;

/**
 * Book CPT Class
 *
 * @since 0.1.0
 */
class Book {

    /**
     * Post type slug.
     *
     * @var string
     */
    private $post_type = 'book';

    /**
     * Constructor.
     */
    public function __construct() {
        $this->init_hooks();
    }

    /**
     * Initialize hooks.
     */
    private function init_hooks() {
        add_action( 'init', array( $this, 'register_post_type' ) );
        add_action( 'rest_api_init', array( $this, 'register_rest_fields' ) );
    }

    /**
     * Register post type.
     */
    public function register_post_type() {
        $labels = array(
            'name'          => __( 'Books', 'sample-plugin' ),
            'singular_name' => __( 'Book', 'sample-plugin' ),
            'add_new'       => __( 'Add New', 'sample-plugin' ),
            'add_new_item' => __( 'Add New Book', 'sample-plugin' ),
        );

        $args = array(
            'label'         => __( 'Books', 'sample-plugin' ),
            'labels'        => $labels,
            'public'        => true,
            'show_in_rest'  => true,
            'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
            'menu_icon'     => 'dashicons-book',
            'has_archive'   => true,
            'rewrite'       => array( 'slug' => 'books' ),
        );

        register_post_type( $this->post_type, $args );
    }

    /**
     * Register REST fields.
     */
    public function register_rest_fields() {
        register_rest_field(
            $this->post_type,
            'book_rating',
            array(
                'get_callback'    => array( $this, 'get_rating' ),
                'update_callback' => array( $this, 'update_rating' ),
                'schema'         => array(
                    'type'        => 'integer',
                    'description' => 'Book rating',
                    'context'     => array( 'view', 'edit' ),
                ),
            )
        );
    }

    /**
     * Get rating.
     *
     * @param array $object Post object.
     * @return int
     */
    public function get_rating( $object ) {
        return get_post_meta( $object['id'], 'book_rating', true );
    }

    /**
     * Update rating.
     *
     * @param int   $value Rating value.
     * @param object $object Post object.
     */
    public function update_rating( $value, $object ) {
        update_post_meta( $object->ID, 'book_rating', absint( $value ) );
    }
}
```

### Register in Plugin.php

```php
private function load_classes() {
    new Core\Greet();
    new Core\Formatter();
    new CPT\Book();
}
```

---

## Adding Settings/Options

### Using the Options Class Pattern

Create `src/Core/Options.php`:

```php
<?php
/**
 * Plugin Options
 *
 * @package Vendor\SamplePlugin
 */

namespace Vendor\SamplePlugin\Core;

/**
 * Options Class
 *
 * @since 0.1.0
 */
class Options {

    /**
     * Option key.
     *
     * @var string
     */
    private $option_key = 'sample_plugin_settings';

    /**
     * Default options.
     *
     * @var array
     */
    private $defaults = array(
        'enable_feature' => false,
        'api_key'       => '',
        'max_items'     => 10,
    );

    /**
     * Get option value.
     *
     * @since 0.1.0
     *
     * @param string $key     Option key.
     * @param mixed  $default Default value.
     * @return mixed
     */
    public function get( $key, $default = null ) {
        $options = get_option( $this->option_key, array() );
        return isset( $options[ $key ] ) ? $options[ $key ] : ( $default ?: $this->defaults[ $key ] );
    }

    /**
     * Update option value.
     *
     * @since 0.1.0
     *
     * @param string $key   Option key.
     * @param mixed  $value Option value.
     * @return bool
     */
    public function update( $key, $value ) {
        $options         = get_option( $this->option_key, array() );
        $options[ $key ] = $value;
        return update_option( $this->option_key, $options );
    }

    /**
     * Delete all options.
     *
     * @since 0.1.0
     *
     * @return bool
     */
    public function delete_all() {
        return delete_option( $this->option_key );
    }
}
```

### Usage

```php
$options = new \Vendor\SamplePlugin\Core\Options();

// Get value
$api_key = $options->get( 'api_key', '' );

// Update value
$options->update( 'api_key', 'your-api-key' );
```

---

## Adding Cron Jobs

### Create Scheduled Task

```php
<?php
/**
 * Cron Jobs
 *
 * @package Vendor\SamplePlugin
 */

namespace Vendor\SamplePlugin\Core;

/**
 * Cron Jobs Class
 *
 * @since 0.1.0
 */
class Cron {

    /**
     * Hook name.
     *
     * @var string
     */
    private $hook = 'sample_plugin_daily_cron';

    /**
     * Constructor.
     */
    public function __construct() {
        $this->init_hooks();
    }

    /**
     * Initialize hooks.
     */
    private function init_hooks() {
        add_action( $this->hook, array( $this, 'daily_task' ) );
        add_action( 'admin_init', array( $this, 'schedule_events' ) );
    }

    /**
     * Schedule events.
     */
    public function schedule_events() {
        if ( ! wp_next_scheduled( $this->hook ) ) {
            wp_schedule_event( time(), 'daily', $this->hook );
        }
    }

    /**
     * Daily task.
     */
    public function daily_task() {
        // Your task logic here
        error_log( 'Sample Plugin: Daily cron run' );
    }

    /**
     * Unschedule events (call on deactivate).
     */
    public static function unschedule_events() {
        wp_clear_scheduled_hook( 'sample_plugin_daily_cron' );
    }
}
```

### Update Plugin.php to unschedule on deactivate

```php
// In Plugin.php
public function deactivate() {
    \Vendor\SamplePlugin\Core\Cron::unschedule_events();
    \flush_rewrite_rules();
}
```

---

## Security Best Practices

### 1. Always Sanitize Input

```php
// Text fields
$name = sanitize_text_field( $_POST['name'] );

// Textarea
$content = sanitize_textarea_field( $_POST['content'] );

// Email
$email = sanitize_email( $_POST['email'] );

// URLs
$url = esc_url_raw( $_POST['url'] );

// Numbers
$number = absint( $_POST['number'] );

// HTML (careful!)
$html = wp_kses_post( $_POST['html'] );
```

### 2. Always Escape Output

```php
// Text
echo esc_html( $text );

// Attributes
echo esc_attr( $attr );

// URLs
echo esc_url( $url );

// JavaScript
wp_add_inline_script( $handle, $data );

// HTML content
echo wp_kses_post( $html );
```

### 3. Use Nonces for Forms

```php
// Create nonce field
wp_nonce_field( 'sample_plugin_action', 'sample_plugin_nonce' );

// Verify nonce
if ( ! isset( $_POST['sample_plugin_nonce'] ) || 
     ! wp_verify_nonce( $_POST['sample_plugin_nonce'], 'sample_plugin_action' ) ) {
    return;
}
```

### 4. Check Capabilities

```php
// Check user capability
if ( ! current_user_can( 'manage_options' ) ) {
    return;
}
```

### 5. Use $wpdb->prepare for SQL

```php
global $wpdb;

$wpdb->prepare(
    "SELECT * FROM {$wpdb->posts} WHERE ID = %d",
    $post_id
);
```

---

## Testing

### Running Tests

```bash
# Run PHPUnit tests
composer test
```

### Writing Tests

Create tests in the `tests/` directory:

```php
<?php
/**
 * Sample Plugin Test
 *
 * @package Vendor\SamplePlugin\Tests
 */

namespace Vendor\SamplePlugin\Tests;

use PHPUnit\Framework\TestCase;

/**
 * Sample Test Class
 *
 * @since 0.1.0
 */
class SampleTest extends TestCase {

    /**
     * Test greet function.
     */
    public function test_greet() {
        $result = \Vendor\SamplePlugin\greet( 'World' );
        $this->assertEquals( 'Hello, World!', $result );
    }

    /**
     * Test format price.
     */
    public function test_format_price() {
        $result = \Vendor\SamplePlugin\format_price( 99.99 );
        $this->assertEquals( '$99.99', $result );
    }
}
```

---

## Quick Reference

### Common Hooks

| Hook | When |
|------|------|
| `plugins_loaded` | After plugins are loaded |
| `init` | After WordPress is initialized |
| `admin_init` | In admin area only |
| `wp_loaded` | After WordPress is fully loaded |
| `wp_enqueue_scripts` | For frontend scripts |
| `admin_enqueue_scripts` | For admin scripts |
| `rest_api_init` | For REST API |

### Common Functions

| Function | Purpose |
|----------|---------|
| `plugin_dir_path()` | Get plugin directory path |
| `plugin_dir_url()` | Get plugin URL |
| `esc_html()` | Escape HTML |
| `esc_attr()` | Escape attribute |
| `esc_url()` | Escape URL |
| `sanitize_text_field()` | Sanitize text input |
| `wp_nonce_field()` | Create nonce field |
| `wp_verify_nonce()` | Verify nonce |
| `current_user_can()` | Check capability |

---

## Next Steps

1. **Replace "Vendor"** - Update namespace to your organization name
2. **Update composer.json** - Change the name field
3. **Add more modules** - Follow the patterns above
4. **Add tests** - Expand the test coverage
5. **Add i18n support** - Use `composer makepot` for translations

---

## Common Issues

### Classes Not Loading

1. Run `composer dump-autoload` after adding new classes
2. Check namespace matches PSR-4 path

### Hooks Not Firing

1. Ensure class is instantiated in `load_classes()`
2. Check priority (default is 10)

### Permalinks Not Working

1. Visit Settings > Permalinks to flush rules
2. Or call `flush_rewrite_rules()` on activation
