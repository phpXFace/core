<?php
namespace phpXFace\core\lib\resources;

use phpXFace\core\lib\collection\Map;

/**
 * Interface defining a contract for managing resources in the system.
 *
 * @author      C.Pergande
 * @package     phpXFace\core\lib\resources
 * @copyright   Copyright(c) 2014 Christian Pergande - phpXFace®
 * @license     MIT
 */
interface IResources {

	/**
	 * Resource type for components
	 */
	const RESOURCE_TYPE_COMPONENT = 'component';

	/**
	 * Resource type for applications
	 */
	const RESOURCE_TYPE_APPLICATION = 'application';

	/**
	 * Resource Type for routes
	 */
	const RESOURCE_TYPE_ROUTES = 'routes';

	/**
	 * Resource Type for routes
	 */
	const RESOURCE_TYPE_SERVICES = 'services';

	/**
	 * Resource Type for configs
	 */
	const RESOURCE_TYPE_PROJECT = 'project';

	/**
	 * Holds config directory reference for registered configs
	 */
	const RESOURCE_TYPE_CONFIG_DIR = 'configDir';

	/**
	 * Holds all stylesheet paths
	 */
	const RESOURCE_TYPE_STYLESHEET = 'stylesheets';

	/**
	 * Holds all javascript file  paths
	 */
	const RESOURCE_TYPE_JAVASCRIPT = 'javascript';

	/**
	 * Add a resource to a specific resource type
	 *
	 * @param string $resourceType
	 * @param string $resourceName
	 * @param mixed $resourceValue
	 *
	 * @return void
	 */
	public function add( string $resourceType, string $resourceName, $resourceValue );

	/**
	 * Add a collection of resources to a resource type
	 *
	 * @param string $resourceType
	 * @param Map $resources
	 *
	 * @return void
	 */
	public function addAll( string $resourceType, Map $resources );

	/**
	 * Get the collection of a specific resource type
	 *
	 * @param $resourceType
	 * @return Map
	 */
	public function get( $resourceType ): Map;

	/**
	 * Get all resource types
	 *
	 * @return Map
	 */
	public function getAll(): Map;

	/**
	 * Check whether a resource type exists
	 *
	 * @param string $resourceType
	 * @return boolean
	 */
	public function contains( string $resourceType ): bool;

	/**
	 * Save cache
	 *
	 * @return void
	 */
	public function saveCache();

	/**
	 * Empty resource cache
	 *
	 * @return void
	 */
	public function emptyCache();
}
