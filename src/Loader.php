<?php
/**
 * Loader Class - Handles hook registration
 *
 * @package Vendor\SamplePlugin
 */

namespace Vendor\SamplePlugin;

/**
 * Loader Class
 *
 * @since 0.1.0
 */
class Loader {

	/**
	 * Stored actions.
	 *
	 * @since 0.1.0
	 * @var array
	 */
	protected $actions = array();

	/**
	 * Stored filters.
	 *
	 * @since 0.1.0
	 * @var array
	 */
	protected $filters = array();

	/**
	 * Add an action.
	 *
	 * @since 0.1.0
	 *
	 * @param string $hook          Hook name.
	 * @param object $component     Component instance.
	 * @param string $callback      Callback method.
	 * @param int    $priority      Priority. Default 10.
	 * @param int    $accepted_args Accepted args. Default 1.
	 * @return $this
	 */
	public function add_action( $hook, $component, $callback, $priority = 10, $accepted_args = 1 ) {
		$this->actions = $this->add( $this->actions, $hook, $component, $callback, $priority, $accepted_args );
		return $this;
	}

	/**
	 * Add a filter.
	 *
	 * @since 0.1.0
	 *
	 * @param string $hook          Hook name.
	 * @param object $component     Component instance.
	 * @param string $callback      Callback method.
	 * @param int    $priority      Priority. Default 10.
	 * @param int    $accepted_args Accepted args. Default 1.
	 * @return $this
	 */
	public function add_filter( $hook, $component, $callback, $priority = 10, $accepted_args = 1 ) {
		$this->filters = $this->add( $this->filters, $hook, $component, $callback, $priority, $accepted_args );
		return $this;
	}

	/**
	 * Add a hook.
	 *
	 * @since 0.1.0
	 *
	 * @param array  $hooks         Hooks array.
	 * @param string $hook          Hook name.
	 * @param object $component     Component instance.
	 * @param string $callback      Callback method.
	 * @param int    $priority      Priority.
	 * @param int    $accepted_args Accepted args.
	 * @return array
	 */
	private function add( $hooks, $hook, $component, $callback, $priority, $accepted_args ) {
		$hooks[] = array(
			'hook'          => $hook,
			'component'     => $component,
			'callback'      => $callback,
			'priority'      => $priority,
			'accepted_args' => $accepted_args,
		);
		return $hooks;
	}

	/**
	 * Register hooks.
	 *
	 * @since 0.1.0
	 */
	public function run() {
		foreach ( $this->filters as $hook ) {
			\add_filter(
				$hook['hook'],
				array( $hook['component'], $hook['callback'] ),
				$hook['priority'],
				$hook['accepted_args']
			);
		}

		foreach ( $this->actions as $hook ) {
			\add_action(
				$hook['hook'],
				array( $hook['component'], $hook['callback'] ),
				$hook['priority'],
				$hook['accepted_args']
			);
		}
	}
}
