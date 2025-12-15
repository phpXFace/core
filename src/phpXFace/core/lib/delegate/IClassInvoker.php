<?php
namespace phpXFace\core\lib\delegate;

/**
 * Interface defining methods for handling class invocations and related operations.
 *
 * @author      C.Pergande
 * @package     phpXFace\core\lib\delegate
 * @copyright   Copyright(c) 2014 Christian Pergande - phpXFace®
 * @license     MIT
 */
interface IClassInvoker {

	/**
	 * Validate class invokable
	 *
	 * @param string $class
	 */
	public function isInvokable(string $class );

	/**
	 * Creates a new instance of a given $class
	 *
	 * @param string $class
	 */
	public function invoke(string $class );

	/**
	 * Check whether the given class object implements
	 * the given interface
	 *
	 * @param PXFController|PXFService $class
	 * @param string $interface
	 */
	public function implementsInterface( $class, string $interface );

	/**
	 * Returns a cloned class object
	 *
	 * @param string $class
	 * @return mixed
	 */
	public function invokeFromPrototype( string $class );
}


