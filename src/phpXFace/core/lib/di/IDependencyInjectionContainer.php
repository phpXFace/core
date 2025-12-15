<?php
namespace phpXFace\core\lib\di;

/**
 * Interface representing a Dependency Injection Container.
 * Provides methods for managing and retrieving object instances.
 *
 * @author      C.Pergande
 * @package     phpXFace\core\lib\di
 * @copyright   Copyright(c) 2014 Christian Pergande - phpXFace®
 * @license     MIT
 */
interface IDependencyInjectionContainer {

	/**
	 * Get an instance of an object in the container by the given class namespace
	 *
	 * @param string $di name of the class to be injected
	 * @return object class instance
	 * @throws DicNotFoundException
	 */
	public function get(string $di ): object;

	/**
	 * Check if the object exists in the container
	 *
	 * @return boolean false if container does not exists
	 */
	public function containerExists( $di ): bool;

	/**
	 * Clear the container collection
	 */
	public function clear();
}


