<?php
namespace phpXFace\core\lib\http;

use phpXFace\core\lib\collection\HashMap;
use phpXFace\core\lib\collection\Map;

/**
 * An abstract class providing utility methods to convert class properties into different formats
 * such as JSON, array, or a map.
 *
 * @author      C.Pergande
 * @package     phpXFace\core\lib\http
 * @copyright   Copyright(c) 2014 Christian Pergande - phpXFace®
 * @license     MIT
 */
abstract class AbstractParameters {

	/**
	 * Get parameters in JSON string
	 *
	 * @return string
	 */
	public function toJson(): string {
		$map = new HashMap( $this->getRefClassProperties() );
		return $map->toJson();
	}

	/**
	 * Get parameters in an array
	 *
	 * @return array
	 */
	public function toArray(): array {
		$map = new HashMap( $this->getRefClassProperties() );
		return $map->toArray();
	}

	/**
	 * Get parameters in a map
	 *
	 * @return Map
	 */
	public function toMap() {
		return new HashMap( $this->getRefClassProperties() );
	}

	/**
	 * Get the class variables in an array
	 *
	 * @return array
	 */
	private function getRefClassProperties(): array {
		$refClass = new \ReflectionClass( $this );
		$reClassProperties = array();
		foreach( $refClass->getProperties() as $refProperty ) {
			$refProperty->setAccessible( true );
			$reClassProperties[ $refProperty->getName() ] = $refProperty->getValue( $this );
		}
		return $reClassProperties;
	}

} 
