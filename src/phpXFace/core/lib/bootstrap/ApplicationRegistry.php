<?php
namespace phpXFace\core\lib\bootstrap;

use phpXFace\core\lib\annotations\PXF_DI as PXF_DI;
use phpXFace\core\lib\collection\HashMap;
use phpXFace\core\lib\collection\Map;
use phpXFace\core\lib\di\Injector;
use phpXFace\core\lib\resources\IResources;

/**
 * Handles the registration and retrieval of application configurations.
 * This class interfaces with resources to store and manage application-specific data.
 *
 * @author      C.Pergande
 * @package     phpXFace\core\lib\bootstrap
 * @copyright   Copyright(c) 2014 Christian Pergande - phpXFace®
 * @license     MIT
 */
class ApplicationRegistry extends Injector implements IApplicationRegistry {

	/**
	 * @PXF_DI("\phpXFace\core\lib\resources\Resources")
	 * @var IResources
	 */
	private $resources = null;

	public function registerApplications( $applicationConfig ) {
		if ( !$this->resources->contains( IResources::RESOURCE_TYPE_APPLICATION ) ) {
			$this->resources->addAll( IResources::RESOURCE_TYPE_APPLICATION, new HashMap() );
		}
		$applications = $this->resources->get( IResources::RESOURCE_TYPE_APPLICATION );
		foreach ( $applicationConfig as $applicationNamespace => $applicationProperties ) {
			if ( !$applications->containsKey( $applicationNamespace ) ) {
				$applications->put( $applicationNamespace, $applicationProperties );
			}
		}
	}

    /**
     * Returns all registered applications.
     *
     * @return Map
     * @throws ApplicationRegistryResourceEmptyException
     */
	public function getAll(): Map
    {
		if ( !$this->resources->contains( IResources::RESOURCE_TYPE_APPLICATION ) ) {
			throw new ApplicationRegistryResourceEmptyException( "There are no applications registered. You need to run 'registerApplications' first." );
		}
		return $this->resources->get( IResources::RESOURCE_TYPE_APPLICATION );
	}
} 
