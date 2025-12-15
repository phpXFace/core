<?php
namespace phpXFace\core\lib\annotations;

/**
 * @Annotation
 * @Target("METHOD")
 */
class PXF_SCOPE{

	/**
	 * @var string
	 */
	public $scope = null;

	/**
	 * Assigns the annotation value
	 *
	 * @param array $options
	 */
	public function __construct( $options ) {
		if( isset( $options[ 'value' ] ) ) {
			$this->scope = $options[ 'value' ];
		}
	}

	/**
	 * @return string
	 */
	public function getScopeName() {
		return $this->scope;
	}
} 
