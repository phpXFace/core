<?php
namespace phpXFace\core\lib\delegate;

/**
 * Exception thrown when a specific parameter object is not found.
 *
 * This exception can be used to indicate that a required parameter
 * or object could not be located or retrieved during program execution.
 *
 * @author      C.Pergande
 * @package     phpXFace\core\lib\delegate
 * @copyright   Copyright(c) 2014 Christian Pergande - phpXFace®
 * @license     MIT
 */
class ParameterObjectNotFoundException extends \Exception {

	public function __construct( $message, $code = 0, \Exception $previous = null ) {
		parent::__construct( $message, $code, $previous );
	}

	public function __toString() {
		return (string)$this->message;
	}
}


