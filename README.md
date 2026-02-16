# Sample Plugin

A WordPress plugin template with built-in PHPUnit testing support.

## Description

Sample Plugin is a starter WordPress plugin that demonstrates best practices for plugin development including proper testing setup with PHPUnit.

## Features

- Simple greeting function: `sample_plugin_greet( $name )`
- Price formatting function: `sample_plugin_format_price( $price )`
- Full PHPUnit test suite setup
- WordPress coding standards compatible

## Installation

1. Download the plugin and upload to `/wp-content/plugins/sample-plugin/`
2. Activate the plugin through the WordPress Plugins menu
3. Use the plugin functions in your theme or plugins

## Usage

### Greet Function

```php
echo sample_plugin_greet( 'World' );
// Output: Hello, World!
```

### Price Formatting

```php
echo sample_plugin_format_price( 9.99 );
// Output: $9.99

echo sample_plugin_format_price( 1000 );
// Output: $1,000.00
```

## Requirements

- PHP 7.4 or higher
- WordPress 5.5 or higher
- MySQL 5.6 or higher
- PHPUnit 9.x (for testing)

## Development

### Install Dependencies

```bash
composer install
```

### Running Tests

This plugin uses PHPUnit for testing with the WordPress test suite.

#### Prerequisites

Before running tests, you need:
1. MySQL database server running
2. WordPress test environment installed

#### Install Test Environment

```bash
# Database: wordpress_test, User: root, Password: root, Host: 127.0.0.1
bash bin/install-wp-tests.sh wordpress_test root root 127.0.0.1 latest true
```

Create the test database if it doesn't exist:

```bash
mysql -h 127.0.0.1 -u root -proot -e "CREATE DATABASE IF NOT EXISTS wordpress_test"
```

#### Run All Tests

```bash
composer test
```

Or:

```bash
./vendor/bin/phpunit
```

#### Run Specific Test File

```bash
# Run tests by class name
./vendor/bin/phpunit --filter SampleTest
```

#### Run Single Test Method

```bash
# Run a specific test
./vendor/bin/phpunit --filter test_greet_returns_hello_message

# Run tests matching a pattern
./vendor/bin/phpunit --filter greet
```

#### Other Useful Commands

```bash
# Run tests with code coverage (requires xdebug)
./vendor/bin/phpunit --coverage-html coverage

# Run tests verbosely
./vendor/bin/phpunit -v

# Run tests in a specific group
./vendor/bin/phpunit --group ajax
```

## License

GPLv2 or later. See [License URI](https://www.gnu.org/licenses/gpl-2.0.html) for details.

## Changelog

### 0.1.0
- Initial release
- Added sample greeting function
- Added price formatting function
- Added PHPUnit test suite
