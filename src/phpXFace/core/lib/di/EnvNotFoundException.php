<?php
namespace phpXFace\core\lib\di;

/**
 * Represents an exception thrown when an expected environment variable
 * or configuration is not found.
 *
 * This exception extends the base Exception class and allows for
 * the definition of a message, error code, and a previous exception for
 * more detailed exception chaining and debugging.
 *
 * @author      C.Pergande
 * @package     phpXFace\core\lib\di
 * @copyright   Copyright(c) 2014 Christian Pergande - phpXFace®
 * @license     MIT
 */
class EnvNotFoundException extends \Exception {

	public function __construct( $message, $code = 0, \Exception $previous = null ) {
		parent::__construct( $message, $code, $previous );
	}

	public function __toString() {
		return (string)$this->message;
	}
}


