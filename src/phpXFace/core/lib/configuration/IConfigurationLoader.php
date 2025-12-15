<?php

namespace phpXFace\core\lib\configuration;

use phpXFace\core\lib\collection\IList;
use phpXFace\core\lib\collection\Map;

/**
 * Interface for defining methods related to configuration loading, processing,
 * and management.
 *
 * @author      C.Pergande
 * @package     phpXFace\core\lib\configuration
 * @copyright   Copyright(c) 2014 Christian Pergande - phpXFace®
 * @license     MIT
 */
interface IConfigurationLoader {

	/**
	 * Processing all config files within a config folder and collecting
	 * all sections and allocate them to the corresponding property map.
	 *
	 * Sections with 'application_property_map' are protected but accessible
	 * on other applications by switching to the specific context.
	 *
	 * Sections with 'system_property_map' can override or extend the phpxface properties.
	 *
	 * @param string $configDir
	 * @param string $namespace
	 * @return boolean true if read from cache
	 */
	public function processConfigs(string $configDir, string $namespace ): bool;

	/**
	 * Register scope specific config
	 *
	 * @param string $resourceType IResources
	 * @param string $scope
	 * @param Map $values
	 */
	public function registerScopeConfig(string $resourceType, string $scope, Map $values );

	/**
	 * Register Config
	 *
	 * @param string $resourceType IResources
	 * @param $values
	 */
	public function registerConfig(string $resourceType, $values );

	/**
	 * Registering the config dir path for caching purpose.
	 *
	 * @param string $configDir
	 * @return void
	 */
	public function registerConfigDir(string $configDir );

	/**
	 * Check if config dir path is already registered.
	 *
	 * @param string $configDir
	 * @return boolean true if config dir is already registered
	 */
	public function isConfigPathRegistered(string $configDir ): bool;

	/**
	 * Get a config by application namespace.
	 *
	 * @param string $namespace
	 * @return Map
	 */
	public function getConfigByNamespace(string $namespace ): Map;

	/**
	 * Registering a config application namespace.
	 *
	 * @param string $namespace
	 * @return void
	 */
	public function registerConfigNamespace(string $namespace );

	/**
	 * Get all config file locations from a given config directory path
	 *
	 * @param string $dir
	 * @return IList
	 */
	public function getAllConfigFilesFromDirectory(string $dir ): IList;

	/**
	 * Returns a map of sections and config properties of a given config file location.
	 *
	 * @param string $propertyFileLocation
	 * @return Map
	 */
	public function parseConfig(string $propertyFileLocation ): Map;
}


