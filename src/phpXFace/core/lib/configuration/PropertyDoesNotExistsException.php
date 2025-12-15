<?php
namespace phpXFace\core\lib\configuration;

/**
 * Exception thrown when attempting to access a property that does not exist.
 *
 * @author      C.Pergande
 * @package     phpXFace\core\lib\configuration
 * @copyright   Copyright(c) 2014 Christian Pergande - phpXFace®
 * @license     MIT
 */
class PropertyDoesNotExistsException extends \Exception {

	public function __construct( $message, $code = 0, \Exception $previous = null ) {
		parent::__construct( $message, $code, $previous );
	}

	public function __toString() {
		return (string)$this->message;
	}
}

