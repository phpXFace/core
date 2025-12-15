<?php
namespace phpXFace\core\lib\annotations;

/**
 * @Annotation
 * @Target("PROPERTY")
 */
class PXF_ENV{

	/**
	 * @var string
	 */
	public $env = null;

	/**
	 * Assigns the annotation value
	 *
	 * @param array $options
	 */
	public function __construct( $options ) {
		if( isset( $options[ 'value' ] ) ) {
			$this->env = $options[ 'value' ];
		}
	}

	/**
	 * @return string
	 */
	public function getEnvName() {
		return $this->env;
	}
} 
