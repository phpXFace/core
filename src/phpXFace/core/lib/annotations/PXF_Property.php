<?php
namespace phpXFace\core\lib\annotations;

/**
 * @Annotation
 * @Target("PROPERTY")
 */
class PXF_Property {

	/**
	 * Name of the property
	 *
	 * @var string
	 */
	public $property = null;

	/**
	 * Assigns the annotation value
	 *
	 * @param array $options
	 */
	public function __construct( $options ) {
		if( isset( $options[ 'value' ] ) ) {
			$this->property = $options[ 'value' ];
		}
	}

	/**
	 * @return string
	 */
	public function getPropertyName() {
		return $this->property;
	}
} 
