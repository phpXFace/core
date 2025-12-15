<?php
namespace phpXFace\core\lib\di;

use phpXFace\core\lib\marshaller\ComponentReferenceNotFoundException;

/**
 * Abstract class responsible for Dependency Injection (DI) handling.
 * Provides methods to facilitate object instantiation and management using the DI container.
 *
 * @author      C.Pergande
 * @package     phpXFace\core\lib\di
 * @copyright   Copyright(c) 2014 Christian Pergande - phpXFace®
 * @license     MIT
 */
abstract class Injector {

	/**
	 * @throws DicNotFoundException
	 * @throws ComponentReferenceNotFoundException
	 * @throws EnvNotFoundException
	 */
	public function __construct() {
		$injectionSingleton = InjectionSingelton::getInstance();
		$injectionSingleton->invokeDI( $this );
	}

	/**
	 * Get an instance of a class object
	 *
	 * @param $identifier Object namespace
	 * @return Object
	 * @throws DicNotFoundException
	 */
	public function getClassInstance(object $identifier): object {
		$injectionSingleton = InjectionSingelton::getInstance();
		return $injectionSingleton->getClassInstance( $identifier );
	}
}


