<?php
namespace phpXFace\core\lib\annotations;

/**
 * @Annotation
 * @Target("PROPERTY")
 */
class PXF_Context {

	/**
	 * Name of the property
	 *
	 * @var string
	 */
	public $context = null;

	/**
	 * Assigns the annotation value
	 *
	 * @param array $options
	 */
	public function __construct( $options ) {
		if( isset( $options[ 'value' ] ) ) {
			$this->context = $options[ 'value' ];
		}
	}

	/**
	 * @return string
	 */
	public function getContextName() {
		return $this->context;
	}
} 
