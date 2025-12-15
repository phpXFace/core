<?php
namespace phpXFace\core\lib\xml;

use phpXFace\core\lib\collection\HashMap;
use phpXFace\core\lib\collection\Map;
use SimpleXMLElement;

/**
 * Class PropertyMapperBuilder
 *
 * Implements the IPropertyMapperBuilder interface to facilitate creating property mappings
 * from a SimpleXMLElement. This class utilizes a namespace for XML attribute resolution
 * and processes XML attributes to build a mapping of properties.
 *
 * @author      C.Pergande
 * @package     phpXFace\core\lib\xml
 * @copyright   Copyright(c) 2014 Christian Pergande - phpXFace®
 * @license     MIT
 */
class PropertyMapperBuilder implements IPropertyMapperBuilder {

	/**
	 * @var SimpleXMLElement
	 */
	private $node = null;

	/**
	 * @var string
	 */
	private $namespace = null;

	/**
	 * @var Map
	 */
	private $hashMap = null;

	public function getProperties() {
		$this->hashMap = new HashMap();
		if ( is_null( $this->node ) ) {
			throw \InvalidArgumentException( "Variabel 'node' does not contain a SimpleXMLElement." );
		}
		$properties = $this->getNode()->attributes( $this->getNamespace(), true );
		if ( $properties ) {
			foreach ( $properties as $property => $value ) {
				$attributes = ( $property === 'class' ) ? \explode( " ", (string)$value ) : array( (string)$value );
				$this->hashMap->put( $property, $attributes );
			}
		}

		return $this->hashMap;
	}

	public function setNamespace(string $namespace ): PropertyMapperBuilder {
		$this->namespace = $namespace;
		return $this;
	}

	public function setNode( SimpleXMLElement $node ): PropertyMapperBuilder {
		$this->node = $node;
		return $this;
	}

	/**
	 * Returns a SimpleXml node
	 *
	 * @return SimpleXMLElement
	 */
	protected function getNode(): ?SimpleXMLElement {
		return $this->node;
	}

	/**
	 * Get namespace
	 *
	 * @return string
	 */
	protected function getNamespace(): ?string {
		return $this->namespace;
	}
}


