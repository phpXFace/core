<?php
namespace phpXFace\core\lib\annotations;

/**
 * @Annotation
 * @Target("METHOD")
 */
class PXF_PUT{

	const TYPE = 'PUT:';

	/**
	 * @var string
	 */
	public $put = null;

	/**
	 * Assigns the annotation value
	 *
	 * @param array $options
	 */
	public function __construct( $options ) {
		if( isset( $options[ 'value' ] ) ) {
			$this->put = $options[ 'value' ];
		}
	}

	/**
	 * @return string
	 */
	public function getEvent() {
		return $this->put;
	}

	public function getType(){
		return self::TYPE;
	}
} 
