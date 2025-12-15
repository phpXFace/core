<?php
namespace phpXFace\core\lib\bootstrap;

use phpXFace\core\lib\di\Injector;

/**
 * Represents an abstract class to be used as a base for application bootstrapping.
 * It provides methods for initializing the application and retrieving configuration paths or class namespaces.
 *
 * @author      C.Pergande
 * @package     phpXFace\core\lib\bootstrap
 * @copyright   Copyright(c) 2014 Christian Pergande - phpXFace®
 * @license     MIT
 */
abstract class BootstrapAbstract extends Injector {

	/**
	 * Init function to be called on application bootstrap invocation
	 *
	 * @return void
	 */
	abstract public function init();

	/**
	 * Getting the application config path
	 *
	 * @return string
	 */
	abstract public function loadProjectPropertyPath(): string;

	/**
	 * Getting the application config path
	 *
	 * @return string
	 */
	public function getPropertyPath(): string {
		return $this->loadProjectPropertyPath();
	}

	/**
	 * Get the implementing class namespace
	 *
	 * @return string
	 */
	public function getNamespace(): string {
		return get_class( $this );
	}
}
