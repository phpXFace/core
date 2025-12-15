<?php
namespace phpXFace\core\lib\annotations;

/**
 * @Annotation
 * @Target("METHOD")
 */
class PXF_Event{

	const TYPE = '';

	/**
	 * Component Element Id
	 *
	 * @var string
	 */
	public $event = null;

	/**
	 * Assigns the annotation value
	 *
	 * @param array $options
	 */
	public function __construct( $options ) {
		if( isset( $options[ 'value' ] ) ) {
			$this->event = $options[ 'value' ];
		}
	}

	/**
	 * Get the event id
	 *
	 * @return string
	 */
	public function getEvent() {
		return $this->event;
	}

	public function getType(){
		return self::TYPE;
	}

}


