<?php
namespace phpXFace\core\lib\annotations;

/**
 * @Annotation
 * @Target("PROPERTY")
 */
class PXF_DI {

	/**
	 * Name of the di class
	 *
	 * @var string
	 */
	public $diClassName = null;

	/**
	 * Assigns the annotation value
	 *
	 * @param array $options
	 */
	public function __construct( $options ) {
		if( isset( $options[ 'value' ] ) ) {
			$this->diClassName = $options[ 'value' ];
		}
	}

	/**
	 * Get the event id
	 *
	 * @return string
	 */
	public function getDiClassName() {
		return $this->diClassName;
	}
}


