<?php
namespace phpXFace\core\lib\cache;

use Doctrine\Common\Cache\ApcCache;
use Doctrine\Common\Cache\ApcuCache;
use Doctrine\Common\Cache\ArrayCache;
use Exception;

/**
 * Class Cache
 *
 * Provides caching functionality by utilizing different cache providers,
 * such as APC, APCu, or an in-memory array cache. The selected cache
 * provider can be switched dynamically based on the provided name.
 * This class enables retrieval, storage, and deletion of cached items,
 * as well as obtaining cache statistics.
 *
 * @author      C.Pergande
 * @package     phpXFace\core\lib\cache
 * @copyright   Copyright(c) 2014 Christian Pergande - phpXFace®
 * @license     MIT
 */
class Cache implements ICache {

	const PXF_CACHE_NAMESPACE = "phpXFace";

	/**
	 * @var \Doctrine\Common\Cache\Cache
	 */
	private $cacheProvider = null;

    /**
     * @throws Exception
     */
    public function __construct($cacheProviderName ) {
		$this->setCacheProvider( $cacheProviderName );
	}

	public function fetch( $id ) {
		return $this->cacheProvider->fetch( $id );
	}

	public function save( $id, $value, $lifeTime = 0 ) {
		$this->cacheProvider->save( $id, $value, $lifeTime );
	}

	public function contains( $id ) {
		return $this->cacheProvider->contains( $id );
	}

	public function getStats() {
		return $this->cacheProvider->getStats();
	}

	public function delete( $id ) {
		$this->cacheProvider->delete( $id );
	}

	/**
	 * Set the cache provider
	 *
	 * @param $cacheProviderName
	 *
	 * @throws Exception if APC extension not loaded
	 */
	private function setCacheProvider( $cacheProviderName ) {
		switch( $cacheProviderName ) {
			case ICache::APC_CACHE:
				$this->setApcCache();
				break;
            case ICache::APCU_CACHE:
                $this->setApcuCache();
                break;
			case ICache::ARRAY_CACHE:
				$this->setArrayCache();
				break;
		}
	}

	/**
	 * Set APC cache provider
	 *
	 * @throws Exception if APC extension not loaded
	 */
	private function setApcCache() {
		if( \extension_loaded( "apc" ) ) {
			$apc = new ApcCache();
			$apc->setNamespace( self::PXF_CACHE_NAMESPACE );
			$this->cacheProvider = $apc;
		} else {
			throw new Exception( 'APC extension not loaded.' );
		}
	}
    
    /**
     * Set APC cache provider
     *
     * @throws Exception if APC extension not loaded
     */
    private function setApcuCache() {
        if( \extension_loaded( "apcu" ) ) {
            $apc = new ApcuCache();
            $apc->setNamespace( self::PXF_CACHE_NAMESPACE );
            $this->cacheProvider = $apc;
        } else {
            throw new Exception( 'APCU extension not loaded.' );
        }
    }

	/**
	 * Set the array cache provider
	 */
	private function setArrayCache() {
		$array = new ArrayCache();
		$array->setNamespace( self::PXF_CACHE_NAMESPACE );
		$this->cacheProvider = $array;
	}


} 
