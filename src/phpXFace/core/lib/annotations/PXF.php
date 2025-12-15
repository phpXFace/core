<?php
namespace phpXFace\core\lib\annotations;

/**
 * @Annotation
 * @Target("PROPERTY")
 */
class PXF {

	/**
	 * Component Element Id
	 *
	 * @var string
	 */
	public $id = null;

	/**
	 * Assigns the annotation value
	 *
	 * @param array $options
	 */
	public function __construct( $options ) {
		if( isset( $options[ 'value' ] ) ) {
			$this->id = $options[ 'value' ];
		}
	}

	/**
	 * Get the component element id
	 *
	 * @return string
	 */
	public function getId() {
		return $this->id;
	}

}


