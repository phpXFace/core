<?php
namespace phpXFace\core\lib\annotations;

/**
 * @Annotation
 * @Target("METHOD")
 */
class PXF_POST{

	const TYPE = 'POST:';

	/**
	 * @var string
	 */
	public $post = null;

	/**
	 * Assigns the annotation value
	 *
	 * @param array $options
	 */
	public function __construct( $options ) {
		if( isset( $options[ 'value' ] ) ) {
			$this->post = $options[ 'value' ];
		}
	}

	/**
	 * @return string
	 */
	public function getEvent() {
		return $this->post;
	}

	public function getType(){
		return self::TYPE;
	}
} 
