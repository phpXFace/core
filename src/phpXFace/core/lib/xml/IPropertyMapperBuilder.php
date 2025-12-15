<?php
namespace phpXFace\core\lib\xml;

use InvalidArgumentException;
use phpXFace\core\lib\collection\Map;
use SimpleXMLElement;

/**
 * Interface for building property mappers.
 *
 * @author      C.Pergande
 * @package     phpXFace\core\lib\xml
 * @copyright   Copyright(c) 2014 Christian Pergande - phpXFace®
 * @license     MIT
 */
interface IPropertyMapperBuilder {

	/**
	 * Returns a collection of key value pair
	 *
	 * @return Map <property,value>
	 * @throws InvalidArgumentException if Variable 'node' does not contain a SimpleXMLElement
	 */
	public function getProperties();

	/**
	 * Set the SimpleXMLElement node
	 *
	 * @param \SimpleXMLElement $node
	 */
	public function setNode( SimpleXMLElement $node );

	/**
	 * Set namespace
	 *
	 * @param string $namespace
	 */
	public function setNamespace( string $namespace );
}


