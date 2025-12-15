<?php
namespace phpXFace\core\lib\annotations;

/**
 * @Annotation
 * @Target("METHOD")
 */
class PXF_DELETE{

	const TYPE = 'DELETE:';

	/**
	 * @var string
	 */
	public $delete = null;

	/**
	 * Assigns the annotation value
	 *
	 * @param array $options
	 */
	public function __construct( $options ) {
		if( isset( $options[ 'value' ] ) ) {
			$this->delete = $options[ 'value' ];
		}
	}

	/**
	 * @return string
	 */
	public function getEvent() {
		return $this->delete;
	}

	public function getType(){
		return self::TYPE;
	}
} 
