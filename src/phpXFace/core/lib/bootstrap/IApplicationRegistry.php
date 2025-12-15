<?php
namespace phpXFace\core\lib\bootstrap;

use phpXFace\core\lib\collection\Map;

/**
 * Interface representing a registry for managing application registrations.
 *
 * @author      C.Pergande
 * @package     phpXFace\core\lib\bootstrap
 * @copyright   Copyright(c) 2014 Christian Pergande - phpXFace®
 * @license     MIT
 */
interface IApplicationRegistry {

	/**
	 * Register all applications in the given application collection.
	 *
	 * @return void
	 */
	public function registerApplications( $applicationConfigPath );

	/**
	 * Get a collection of all registered applications.
	 *
	 * @throws ApplicationRegistryResourceEmptyException if there are no applications registered
	 * @return Map
	 */
	public function getAll(): Map;
} 
