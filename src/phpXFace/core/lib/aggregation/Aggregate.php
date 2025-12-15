<?php
namespace phpXFace\core\lib\aggregation;

use phpXFace\core\lib\annotations\PXF_Property as PXF_Property;
use phpXFace\core\lib\cache\Cache;
use phpXFace\core\lib\cache\ICache;
use phpXFace\core\lib\delegate\ControllerInvoker;
use phpXFace\core\lib\di\Injector;
use phpXFace\core\lib\io\FileReader;
use phpXFace\core\lib\marshaller\XmlMarshaller;
use phpXFace\core\lib\marshaller\XmlReader;
use phpXFace\core\ui\viewport\common\IComponent;
use SimpleXMLIterator;

/**
 * Represents an aggregate component that provides functionality
 * for loading, caching, and processing XML-based view objects.
 *
 * @author      C.Pergande
 * @package     phpXFace\core\lib\aggregation
 * @copyright   Copyright(c) 2014 Christian Pergande - phpXFace®
 * @license     MIT
 */
class Aggregate extends Injector implements IAggregate {

	/**
	 * @PXF_Property("pxf.locations.src")
	 * @var string
	 */
	protected $srcLocation = null;

	/**
	 * @PXF_Property("pxf.cache.enabled")
	 * @var boolean
	 */
	protected $isCacheEnabled = null;

	/**
	 * @PXF_Property("pxf.cache.driver")
	 * @var string
	 */
	protected $cacheDriver = null;

	/**
	 * @var IComponent
	 */
	private $cachedViewObjectTree = null;

	/**
	 * @var ICache
	 */
	private $cache = null;

	public function __construct() {
		parent::__construct();
		$this->cache = new Cache( $this->cacheDriver );
	}

	public function load( $pxfFile ) {
		if( $this->isCacheEnabled ) {
			$this->cachedViewObjectTree = $this->getCachedViewObjectTree( $pxfFile );
			return $this->cachedViewObjectTree;
		} else {
			$marshaller = new XmlMarshaller();
			$marshaller->setViewLocation( $this->getViewLocation( $pxfFile ) );
			$components = $marshaller->xmlToObject( $this->readXml( $this->readFile( $pxfFile ) ) );
			if( null !== $marshaller->getControllerLocation() ) {
				$controllerInvoker = new ControllerInvoker();
				$controllerInvoker->invoke( $marshaller->getControllerLocation() );
			}
			return $components;
		}
	}

	public function emptyCache( $pxfFile ) {
		$this->cache->delete( $pxfFile );
	}

	/**
	 * Returns the location of the view
	 *
	 * @param string $pxfFile
	 *
	 * @return string
	 */
	protected function getViewLocation( $pxfFile ) {
		$viewLocation = explode( '/', $this->srcLocation . '/' . $pxfFile );
		array_pop( $viewLocation );
		return implode( '/', $viewLocation ) . '/';
	}

	/**
	 * Reading the given xml content and returning a SimpleXMLIterator.
	 *
	 * @param string $xml
	 *
	 * @return SimpleXMLIterator
	 */
	protected function readXml( $xml ) {
		$xmlReader = new XmlReader();
		$xmlReader->setSource( $xml );
		return $xmlReader->read();
	}

	/**
	 * Reading the file content.
	 *
	 * @param string $pxfFile
	 *
	 * @return string
	 */
	protected function readFile( $pxfFile ) {
		$fileReader = new FileReader();
		return $fileReader->getFileContent( $this->srcLocation . '/' . $pxfFile );
	}

	/**
	 * Retrieve a cached view object tree.
	 *
	 * @param string $pxfFile
	 *
	 * @return IComponent
	 */
	private function getCachedViewObjectTree( $pxfFile ) {
		if( $this->cache->contains( $pxfFile ) ) {
			return $this->cache->fetch( $pxfFile );
		} else {
			$marshaller = new XmlMarshaller();
			$marshaller->setViewLocation( $this->getViewLocation( $pxfFile ) );
			$components = $marshaller->xmlToObject( $this->readXml( $this->readFile( $pxfFile ) ) );
			$this->cache->save( $pxfFile, $components );
			unset( $components );
			return $this->cache->fetch( $pxfFile );
		}
	}

}


