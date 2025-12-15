<?php
namespace phpXFace\core\lib\bootstrap;

/**
 * Exception thrown when a resource in the application registry is empty or invalid.
 *
 * This exception is typically used to indicate that a required resource
 * retrieved from the application registry is either empty or does not contain
 * the expected valid data during operation.
 *
 * @author      C.Pergande
 * @package     phpXFace\core\lib\bootstrap
 * @copyright   Copyright(c) 2014 Christian Pergande - phpXFace®
 * @license     MIT
 */
class ApplicationRegistryResourceEmptyException extends \Exception {

	public function __construct( $message, $code = 0, \Exception $previous = null ) {
		parent::__construct( $message, $code, $previous );
	}

	public function __toString() {
		return (string)$this->message;
	}

} 
