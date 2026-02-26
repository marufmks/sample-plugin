# AGENTS.md - Agent Guidelines for Sample Plugin

This file provides guidelines and commands for agentic coding agents working on this WordPress plugin.

## Project Overview

- **Plugin Name**: Sample Plugin
- **Namespace**: `Vendor\SamplePlugin`
- **PHP Version**: >=7.4
- **WordPress Version**: >=4.6
- **License**: GPL-2.0-or-later

## Directory Structure

```
sample-plugin/
├── src/                    # PSR-4 autoloaded source code
│   ├── Plugin.php          # Main plugin class (singleton)
│   ├── Loader.php          # Hook loader
│   ├── Functions.php       # Helper functions
│   ├── Admin/              # Admin functionality
│   ├── Core/               # Core feature classes
│   └── Traits/             # Shared traits (Singleton)
├── tests/                  # PHPUnit tests (prefix: test-)
├── bin/                    # Scripts (wp-tests installation)
├── languages/              # Translation files
└── vendor/                 # Composer dependencies
```

---

## Build / Lint / Test Commands

### Running Tests

```bash
# Run all tests
composer test
# or
phpunit

# Run a single test by name
phpunit --filter test_greet_returns_hello_message

# Run tests with coverage (if configured)
phpunit --coverage-html coverage

# Run tests in specific file
phpunit tests/test-sample.php
```

### Code Linting (PHPCS)

Note: PHPCS with WPCS is run in CI but not installed locally by default.

```bash
# Install PHPCS globally (if needed)
composer global require wp-coding-standards/wpcs
phpcs --config-set installed_paths $HOME/.composer/vendor/wp-coding-standards/wpcs

# Run linting
phpcs

# Fix auto-fixable issues
phpcbf
```

### Internationalization

```bash
# Generate POT file for translations
composer makepot
# or
wp i18n make-pot . languages/sample-plugin.pot
```

---

## Code Style Guidelines

### General Conventions

- **Coding Standard**: WordPress Coding Standards (WPCS)
- **EditorConfig**: See `.editorconfig` - tabs for indentation, UTF-8, LF line endings
- **PHP Minimum**: 7.4
- **Always guard plugin code**:
  ```php
  if ( ! defined( 'ABSPATH' ) ) {
      exit;
  }
  ```

### Naming Conventions

| Element | Convention | Example |
|---------|-----------|---------|
| Classes | PascalCase | `class Plugin {}` |
| Methods | snake_case | `function init_hooks() {}` |
| Properties | snake_case | `public $version = '0.1.0';` |
| Constants | UPPER_SNAKE_CASE | `define( 'SAMPLE_PLUGIN_VERSION', ... )` |
| Functions | snake_case with prefix | `sample_plugin_greet()` |
| Files | kebab-case | `admin-page.php` |
| Hooks/Actions | snake_case with prefix | `sample_plugin_before_init` |
| Text Domain | kebab-case | `sample-plugin` |

### Namespace & Imports

- Use PSR-4: `Vendor\SamplePlugin\{Folder\Class}`
- Use explicit imports, not global functions when possible:
  ```php
  use Vendor\SamplePlugin\Core\Greet;
  
  // Instead of: \Vendor\SamplePlugin\Core\Greet()
  $greet = new Greet();
  ```
- WordPress functions can be called directly (e.g., `\add_action()`)

### Class Structure

- Use **Singleton pattern** for main plugin classes:
  ```php
  use Vendor\SamplePlugin\Traits\Singleton;
  
  class Admin {
      use Singleton;
      
      public function __construct() {
          $this->init_hooks();
      }
  }
  ```
- Main plugin class should be `final` and use singleton:
  ```php
  final class Plugin {
      private static $instance = null;
      
      public static function instance() { ... }
  }
  ```

### DocBlocks

All classes, methods, and functions should have DocBlocks:

```php
/**
 * Short description.
 *
 * @since 0.1.0
 *
 * @param string $param Description.
 * @return string Description.
 */
public function greet( $param ) { ... }
```

### Hooks & Actions

- Use array syntax for hooks:
  ```php
  \add_action( 'plugins_loaded', array( $this, 'init_plugin' ) );
  \add_filter( 'the_content', array( __CLASS__, 'filter_content' ) );
  ```
- Prefix all custom hooks with `sample_plugin_`

### Output Escaping

Always escape output appropriate to context:

```php
// HTML content
echo esc_html__( 'Message', 'sample-plugin' );
echo esc_attr( $variable );

// HTML with markup
echo wp_kses_post( $html );

// URLs
echo esc_url( $url );

// JavaScript
wp_add_inline_script( ..., wp_json_encode( $data ) );
```

### Database & Options

- Use `$wpdb` prepared statements for raw queries:
  ```php
  $results = $wpdb->get_results( $wpdb->prepare(
      "SELECT * FROM {$wpdb->prefix}table WHERE id = %d",
      $id
  ) );
  ```
- Use WordPress Options API for settings:
  ```php
  get_option( 'sample_plugin_settings' );
  update_option( 'sample_plugin_settings', $value );
  ```

### Error Handling

- Use WP_Error for errors:
  ```php
  if ( ! $condition ) {
      return new \WP_Error( 'code', 'Message', array( 'status' => 400 ) );
  }
  ```
- Throw exceptions only for truly exceptional cases

### Internationalization (i18n)

- Wrap all user-facing strings in translation functions:
  ```php
  __( 'Hello World', 'sample-plugin' );
  _e( 'Hello World', 'sample-plugin' );
  esc_html__( 'Hello World', 'sample-plugin' );
  ```
- Use appropriate context: `_x( 'Edit', 'verb', 'sample-plugin' )`

---

## CI/CD

- **CircleCI** runs: PHPCS linting, PHPUnit tests (PHP 5.6-7.4), WordPress latest/trunk
- Tests run against both single and multisite WordPress installations

---

## Common Tasks

### Adding a New Admin Page

```php
// In Admin class
public function add_menu_page() {
    \add_menu_page(
        __( 'Page Title', 'sample-plugin' ),
        __( 'Menu Title', 'sample-plugin' ),
        'manage_options',
        'sample-plugin-page',
        array( $this, 'render_page' )
    );
}
```

### Adding a New Class

1. Create file in appropriate `src/` subfolder
2. Use Singleton trait if it's instantiated once
3. Add DocBlock with `@since` version
4. Import namespace in files that use it

### Running Tests Locally

```bashPress test library
# Install Word
bash bin/install-wp-tests.sh wordpress_test root '' localhost latest

# Run tests
composer test
```
