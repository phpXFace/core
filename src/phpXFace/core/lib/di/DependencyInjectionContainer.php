<?php
namespace phpXFace\core\lib\di;

use phpXFace\core\lib\collection\HashMap;
use phpXFace\core\lib\collection\Map;
use phpXFace\core\lib\delegate\ClassInvoker;

/**
 * A final class implementing the IDependencyInjectionContainer interface.
 * Provides functionality for managing and retrieving dependencies in a
 * dependency injection container.
 *
 * @author      C.Pergande
 * @package     phpXFace\core\lib\di
 * @copyright   Copyright(c) 2014 Christian Pergande - phpXFace®
 * @license     MIT
 */
final class DependencyInjectionContainer implements IDependencyInjectionContainer {

	/**
	 * Hash map of dependencies
	 *
	 * @var Map
	 */
	private static $container = null;

	/**
	 * Instance of this class
	 *
	 * @var IDependencyInjectionContainer
	 */
	private static $instance = null;

	private function __construct() { }

	private function __clone() { }

	/**
	 * Get an instance of this class object
	 *
	 * @return IDependencyInjectionContainer
	 */
	public static function getInstance() {
		if( !isset( static::$instance ) ) {
			static::$instance = new DependencyInjectionContainer();
			static::$container = new HashMap();
		}
		return static::$instance;
	}

	public function clear() {
		static::$container->removeAll();
	}

	public function get(string $di ) {
		if( !$this->containerExists( $di ) ) {
			$this->add( $di );
		}
		return static::$container->get( $di );
	}

	public function containerExists( $di ): bool {
		return static::$container->containsKey( $di );
	}

	/**
	 * Add a class object to the dependency container
	 *
	 * @param string $di
	 * @throws DicNotFoundException
	 */
	private function add(string $di) {
		$classInvoker = new ClassInvoker();
		if( $classInvoker->isInvokable( $di ) ) {
			$instance = $classInvoker->invoke( $di );
			static::$container->put( $di, $instance );
		} else {
			throw new DicNotFoundException( "Object {$di} could not be found in DI container." );
		}
	}
}


