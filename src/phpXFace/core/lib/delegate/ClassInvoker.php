<?php
namespace phpXFace\core\lib\delegate;

use phpXFace\core\lib\collection\HashMap;
use phpXFace\core\lib\collection\Map;
use phpXFace\core\lib\di\Injector;

/**
 * Provides functionality to determine if a class is invokable,
 * create instances of classes, and handle prototype-based instantiation.
 * Extends the Injector class and implements the IClassInvoker interface.
 *
 * @author      C.Pergande
 * @package     phpXFace\core\lib\delegate
 * @copyright   Copyright(c) 2014 Christian Pergande - phpXFace®
 * @license     MIT
 */
class ClassInvoker extends Injector implements IClassInvoker {

	/**
	 * @var Map
	 */
	private $prototypes = null;

	public function __construct() {
		parent::__construct();
		$this->prototypes = new HashMap();
	}

	public function isInvokable( $class ): bool {
		return class_exists( $class );
	}

	public function invoke( $class ) {
		return new $class();
	}

	public function invokeFromPrototype( $class ) {
		if( !$this->prototypes->containsKey( $class ) ) {
			$this->prototypes->put( $class, new $class() );
		}
		return clone $this->prototypes->get( $class );
	}

	public function implementsInterface( $class, $interface ): bool {
		$interfaces = \class_implements( $class );
		return isset( $interfaces[ $interface ] );
	}
}
