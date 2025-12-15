<?php
namespace phpXFace\core\lib\configuration;

use phpXFace\core\lib\annotations\PXF_DI as PXF_DI;
use phpXFace\core\lib\collection\ArrayList;
use phpXFace\core\lib\collection\HashMap;
use phpXFace\core\lib\collection\Map;
use phpXFace\core\lib\di\Injector;
use phpXFace\core\lib\resources\IResources;

/**
 * Class ConfigurationLoader
 *
 * The ConfigurationLoader class is responsible for managing application and system configurations.
 * It provides methods to process, register, and retrieve configurations from various files and namespaces.
 * This class acts as a bridge between configuration files and the internal resource management structure.
 *
 * @author      C.Pergande
 * @package     phpXFace\core\lib\configuration
 * @copyright   Copyright(c) 2014 Christian Pergande - phpXFace®
 * @license     MIT
 */
class ConfigurationLoader extends Injector implements IConfigurationLoader {

	const SYSTEM_PROPERTY_MAP       = 'system_property_map';
	const APPLICATION_PROPERTY_MAP  = 'application_property_map';
	const ROUTES_PROPERTY_MAP       = 'routes';
	const SERVICES_PROPERTY_MAP     = 'services';
	const COMPONENTS_PROPERTY_MAP   = 'components';
	const STYLESHEET_PROPERTY_MAP   = 'stylesheets';
	const JAVASCRIPT_PROPERTY_MAP   = 'javascript';

	/**
	 * @PXF_DI("\phpXFace\core\lib\resources\Resources")
	 * @var IResources
	 */
	private $resources = null;

	public function processConfigs(string $configDir, string $namespace ): bool {

		if ( $this->isConfigPathRegistered( $configDir ) ) {
			return true;
		}

		$systemScope      = $this->getNamespaceScope( __NAMESPACE__ );
		$applicationScope = $this->getApplicationNamespaceScope( $namespace );
		$configFiles      = $this->getAllConfigFilesFromDirectory( $configDir );

		$propertyMap = [
			self::ROUTES_PROPERTY_MAP 		=> IResources::RESOURCE_TYPE_ROUTES,
			self::SERVICES_PROPERTY_MAP 	=> IResources::RESOURCE_TYPE_SERVICES,
			self::COMPONENTS_PROPERTY_MAP 	=> IResources::RESOURCE_TYPE_COMPONENT,
		];

		$propertyScopeMap = [
			self::SYSTEM_PROPERTY_MAP 		=> ['scope'=>$systemScope, 'propertyType' => self::SYSTEM_PROPERTY_MAP],
			self::APPLICATION_PROPERTY_MAP 	=> ['scope'=>$applicationScope, 'propertyType' => self::APPLICATION_PROPERTY_MAP],
			self::STYLESHEET_PROPERTY_MAP 	=> ['scope'=>$applicationScope, 'propertyType' => self::STYLESHEET_PROPERTY_MAP],
			self::JAVASCRIPT_PROPERTY_MAP 	=> ['scope'=>$applicationScope, 'propertyType' => self::JAVASCRIPT_PROPERTY_MAP]
		];

		$this->registerConfigDir( $configDir );

		foreach ( $configFiles as $configFile ) {
			$info = pathinfo( $configFile );
			if( $info['extension'] === 'json' ){
				$config = $this->parseConfigJson( $configFile );
			}else{
				$config = $this->parseConfig( $configFile );
			}
			foreach ( $config as $section => $value ) {
				if( isset($propertyMap[$section]) ){
					$this->registerConfig( $propertyMap[$section], $value );
				}elseif( isset($propertyScopeMap[$section]) ){
					$this->registerScopeConfig( $propertyScopeMap[$section]['propertyType'], $propertyScopeMap[$section]['scope'], $value );
				}
			}
		}
		return false;
	}

	public function registerConfig(string $resourceType, $values ){
		if ( !$this->resources->contains( $resourceType ) ) {
			$this->resources->addAll( $resourceType, new HashMap() );
		}
		$propertyMap = $this->resources->get( $resourceType );
		$propertyMap->merge( $values );
		$this->resources->saveCache();
	}

	public function registerScopeConfig(string $resourceType, string $scope, Map $values ) {
		$this->registerConfigNamespace( $scope );
		$storedConfig = $this->getConfigByNamespace( $scope );
		if ( !$storedConfig->containsKey( $resourceType ) ) {
			$storedConfig->put( $resourceType, new HashMap() );
		}
		$propertyMap = $storedConfig->get( $resourceType );
		$propertyMap->merge( $values );
		$this->resources->saveCache();
	}

	public function registerConfigDir(string $configDir ) {
		if ( !$this->resources->contains( IResources::RESOURCE_TYPE_CONFIG_DIR ) ) {
			$this->resources->addAll( IResources::RESOURCE_TYPE_CONFIG_DIR, new HashMap() );
		}
		$keyValue = base64_encode( $configDir );
		$this->resources->get( IResources::RESOURCE_TYPE_CONFIG_DIR )->put( $keyValue, $keyValue );
		$this->resources->saveCache();
	}

	public function isConfigPathRegistered(string $configDir ): bool {
		$result = false;
		if ( $this->resources->contains( IResources::RESOURCE_TYPE_CONFIG_DIR ) ) {
			$configDirMap = $this->resources->get( IResources::RESOURCE_TYPE_CONFIG_DIR );
			$keyValue = base64_encode( $configDir );
			if ( $configDirMap->containsKey( $keyValue ) ) {
				$result = true;
			}
		}
		return $result;
	}

	public function getConfigByNamespace(string $namespace ) {
		$result = null;
		if ( $this->resources->get( IResources::RESOURCE_TYPE_PROJECT )->containsKey( $namespace ) ) {
			$result = $this->resources->get( IResources::RESOURCE_TYPE_PROJECT )->get( $namespace );
		}
		return $result;
	}

	public function registerConfigNamespace(string $namespace ) {
		if ( !$this->resources->contains( IResources::RESOURCE_TYPE_PROJECT ) ) {
			$this->resources->addAll( IResources::RESOURCE_TYPE_PROJECT, new HashMap() );
		}
		if ( !$this->resources->get( IResources::RESOURCE_TYPE_PROJECT )->containsKey( $namespace ) ) {
			$this->resources->get( IResources::RESOURCE_TYPE_PROJECT )->put( $namespace, new HashMap() );
		}
	}

	public function getAllConfigFilesFromDirectory(string $dir ): ArrayList {
		$fileNames = array_filter( glob( $dir . '*' ), 'is_file' );
		$configFiles = new ArrayList();
		foreach ( $fileNames as $filename ) {
			$configFiles->add( realpath( $filename ) );
		}
		return $configFiles;
	}

	public function parseConfig(string $propertyFileLocation ): HashMap {
		$configs = parse_ini_file( $propertyFileLocation, true );
		$configMap = new HashMap();
		if ( count( $configs ) > 0 ) {
			foreach ( $configs as $key => $value ) {
				if ( is_array( $value ) ) {
					$value = new HashMap( $value );
				}
				$configMap->put( $key, $value );
			}
		}
		return $configMap;
	}

	public function parseConfigJson( $propertyFileLocation ): HashMap {
		$configs = json_decode(file_get_contents($propertyFileLocation), true);
		return new HashMap( $configs, true );
	}

	/**
	 * Get system namespace scope
	 *
	 * @param string $namespace
	 * @return string
	 */
	private function getNamespaceScope(string $namespace ): string {
		$extract = explode( '\\', $namespace );
		array_reverse( $extract );
		return $extract[ 0 ];
	}

	/**
	 * Get application namespace scope
	 *
	 * @param string $namespace
	 * @return string
	 */
	private function getApplicationNamespaceScope( $namespace ) {
		$extract = explode( '\\', $namespace );
		array_reverse( $extract );
		return $extract[ 0 ].'\\'.$extract[ 1 ];
	}
}


