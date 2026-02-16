<?php
/**
 * Class SampleTest
 *
 * @package Sample_Plugin
 */

/**
 * Sample test case.
 */
class SampleTest extends WP_UnitTestCase {

	public function test_sample() {
		$this->assertTrue( true );
	}

	public function test_greet_returns_hello_message() {
		$result = sample_plugin_greet( 'World' );
		$this->assertEquals( 'Hello, World!', $result );
	}

	public function test_greet_with_different_name() {
		$result = sample_plugin_greet( 'John' );
		$this->assertEquals( 'Hello, John!', $result );
	}

	public function test_format_price() {
		$result = sample_plugin_format_price( 10 );
		$this->assertEquals( '$10.00', $result );
	}

	public function test_format_price_with_decimal() {
		$result = sample_plugin_format_price( 9.99 );
		$this->assertEquals( '$9.99', $result );
	}

	public function test_format_price_with_large_number() {
		$result = sample_plugin_format_price( 1000 );
		$this->assertEquals( '$1,000.00', $result );
	}
}
