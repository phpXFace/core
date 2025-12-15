<?php
namespace phpXFace\core\lib\resources;

use phpXFace\core\lib\cache\Cache;
use phpXFace\core\lib\cache\ICache;
use phpXFace\core\lib\collection\HashMap;
use phpXFace\core\lib\collection\Map;

/**
 * A class that manages resources and provides caching capabilities.
 * This class supports adding, retrieving, and managing resources categorized
 * by type, and utilizes a caching mechanism for improved performance.
 *
 * @author      C.Pergande
 * @package     phpXFace\core\lib\resources
 * @copyright   Copyright(c) 2014 Christian Pergande - phpXFace®
 * @license     MIT
 */
class Resources implements IResources {

	const RESOURCES = 'resource';

	/**
	 * @var Map
	 */
	private $resources = null;

	/**
	 * @var ICache
	 */
	private $cache = null;

	public function __construct() {
		$this->cache = new Cache( ICache::APCU_CACHE );
		if ( $this->cache->contains( 'resources' ) ) {
			$this->resources = $this->cache->fetch( 'resources' );
		} else {
			$this->resources = new HashMap();
		}
	}

	public function emptyCache( $resource = null ){
		is_null( $resource ) ? $this->cache->delete( 'resources' ) : $this->cache->delete( $resource );
	}

	public function add(string $resourceType, string $resourceName, $resourceValue ) {
		if ( !$this->contains( $resourceType ) ) {
			$this->resources->put( $resourceType, new HashMap() );
		}
		$path = $this->resources->get( $resourceType );
		$path->put( $resourceName, $resourceValue );
		$this->saveCache();
	}

	public function addAll(string $resourceType, Map $resources ) {
		if ( !$this->contains( $resourceType ) ) {
			$this->resources->put( $resourceType, new HashMap() );
		}
		$map1 = $this->resources->get( $resourceType )->toArray();
		$map2 = $resources->toArray();
		$this->resources->put( $resourceType, new HashMap( array_merge( $map1, $map2 ) ) );
		$this->saveCache();
	}

	public function get( $resourceType ): Map {
		return $this->resources->get( $resourceType );
	}

	public function getAll(): Map {
		return $this->resources;
	}

	public function contains(string $resourceType ): bool {
		return $this->resources->containsKey( $resourceType );
	}

	public function saveCache() {
		$this->cache->save( 'resources', $this->resources );
	}

} 
