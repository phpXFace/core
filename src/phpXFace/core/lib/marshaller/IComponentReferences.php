<?php
namespace phpXFace\core\lib\marshaller;

use Exception;
use phpXFace\core\lib\collection\Map;
use phpXFace\core\ui\viewport\common\IComponent;

/**
 * Interface for managing references to components.
 *
 * @author      C.Pergande
 * @package     phpXFace\core\lib\marshaller
 * @copyright   Copyright(c) 2014 Christian Pergande - phpXFace®
 * @license     MIT
 */
interface IComponentReferences {

	/**
	 * Add a component reference
	 *
	 * @param mixed $uid unique identifier for the component
	 * @param IComponent $component reference to a component object
	 * @throws Exception if unique identifier is already registered
	 */
	public function add( $uid, IComponent &$component );

	/**
	 * Check if uid is already registered
	 *
	 * @param mixed $uid unique identifier for the component
	 * @return boolean true if unique identifier is already registered
	 */
	public function uniqueIdentifierExists( $uid ): bool;

	/**
	 * Get all references of components and their uid
	 *
	 * @return Map
	 */
	public function getReferences(): Map;

    /**
     * Get a component object by uid
     *
     * @param $uid
     * @return IComponent
     * @throws ComponentReferenceNotFoundException Component reference could not be found
     */
	public function get( $uid ): IComponent;

	/**
	 * Clears the component references
	 */
	public function clear();
}


