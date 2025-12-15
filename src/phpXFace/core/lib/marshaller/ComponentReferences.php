<?php
namespace phpXFace\core\lib\marshaller;

use phpXFace\core\lib\collection\HashMap;
use phpXFace\core\lib\collection\Map;
use phpXFace\core\ui\viewport\common\IComponent;

/**
 * Manages a collection of component references mapped to unique identifiers.
 * Implements the IComponentReferences interface, offering functionality to add,
 * retrieve, and verify component references.
 *
 * @author      C.Pergande
 * @package     phpXFace\core\lib\marshaller
 * @copyright   Copyright(c) 2014 Christian Pergande - phpXFace®
 * @license     MIT
 */
class ComponentReferences implements IComponentReferences {

	/**
	 * Hash map of component references to their id's
	 *
	 * @var Map
	 */
	private $references = null;

	public function __construct() {
		$this->references = new HashMap();
	}

	/**
	 *
	 * @todo Still need to figure out on duplicate uid's if processes are
	 * mixed in terms of loading a view from cache conflicting with new
	 * rendered (not-yet cached) views.
	 */
	public function add( $uid, IComponent &$component ) {
		if ( $this->uniqueIdentifierExists( $uid ) ) {
			$this->references->put( $uid, $component );
			//throw new Exception( "The identifier '{$uid}' is already registered." );
		} else {
			$this->references->put( $uid, $component );
		}
	}

	public function clear() {
		$this->references->removeAll();
	}

	public function getReferences() {
		return $this->references;
	}

	public function get( $uid ) {
		if( !$this->uniqueIdentifierExists( $uid ) ){
			throw new ComponentReferenceNotFoundException( 'Component reference of uuid ' . $uid . ' could not be found' );
		}
		return $this->references->get( $uid );
	}

	public function uniqueIdentifierExists( $uid ): bool {
		$exists = false;
		if ( $this->references->containsKey( $uid ) ) {
			$exists = true;
		}
		return $exists;
	}
}


