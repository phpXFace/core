<?php
namespace phpXFace\core\lib\annotations;

/**
 * @Annotation
 * @Target("METHOD")
 */
class PXF_GET{

	const TYPE = 'GET:';

	/**
	 * @var string
	 */
	public $get = null;

	/**
	 * Assigns the annotation value
	 *
	 * @param array $options
	 */
	public function __construct( $options ) {
		if( isset( $options[ 'value' ] ) ) {
			$this->get = $options[ 'value' ];
		}
	}

	/**
	 * @return string
	 */
	public function getEvent() {
		return $this->get;
	}

	public function getType(){
		return self::TYPE;
	}

} 
