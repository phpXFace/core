<?php
namespace phpXFace\core\lib\delegate;

use phpXFace\core\lib\collection\HashMap;
use phpXFace\core\lib\collection\Map;
use ReflectionClass;
use ReflectionProperty;

/**
 * Provides functionality to dynamically instantiate and configure objects based
 * on a parameter object type name and a set of parameter values.
 *
 * This class extends the behavior of `ClassInvoker` and implements the
 * `IParameterObjectInvoker` interface to allow dynamic object creation and
 * property setting using reflection.
 *
 * @author      C.Pergande
 * @package     phpXFace\core\lib\delegate
 * @copyright   Copyright(c) 2014 Christian Pergande - phpXFace®
 * @license     MIT
 */
class ParameterObjectInvoker extends ClassInvoker implements IParameterObjectInvoker {

	/**
	 * @var Map
	 */
	private $parameterValues = null;

	public function __construct() {
		parent::__construct();
		$this->parameterValues = new HashMap();
	}

	public function invoke(string $parameterObjectTypeName ) {
		if( !$this->isInvokable( $parameterObjectTypeName ) ) {
			throw new ParameterObjectNotFoundException( "Parameter object type '{$parameterObjectTypeName}' does not exists." );
		}
		$reflClass = new ReflectionClass( $parameterObjectTypeName );
		$instance = $reflClass->newInstanceArgs();
		$this->setProperties( $reflClass, $instance );

		return $instance;
	}

	public function setParameterValues( Map $parameterValues ) {
		$this->parameterValues = $parameterValues;
	}

	protected function setProperties( \ReflectionClass $reflClass, $instance ) {
		foreach( $reflClass->getProperties() as $property ) {
			/* @var $property ReflectionProperty */
			if( $this->parameterValues->containsKey( $property->getName() ) ) {
				$property->setAccessible( true );
				$property->setValue( $instance, $this->parameterValues->get( $property->getName() ) );
			}
		}
	}

}


