<?php
namespace phpXFace\core\lib\marshaller;

/**
 * Exception thrown when a referenced component cannot be found.
 *
 * This exception is used to indicate that a specific component referenced
 * in the application logic does not exist or cannot be resolved.
 *
 * It extends the base Exception class and allows for a message, code,
 * and an optional previous exception to be specified.
 *
 * @author      C.Pergande
 * @package     phpXFace\core\lib\marshaller
 * @copyright   Copyright(c) 2014 Christian Pergande - phpXFace®
 * @license     MIT
 */
class ComponentReferenceNotFoundException extends \Exception {

	public function __construct( $message, $code = 0, \Exception $previous = null ) {
		parent::__construct( $message, $code, $previous );
	}

	public function __toString() {
		return (string)$this->message;
	}
} 
