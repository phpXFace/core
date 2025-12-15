<?php
namespace phpXFace\core\lib\io;

/**
 * Represents an exception that is thrown when a requested file is not found.
 *
 * This exception extends the base Exception class to provide more context
 * when operations related to file handling fail due to missing files. It allows
 * for specifying a custom error message, error code, and an optional previous
 * exception for exception chaining.
 *
 * @author      C.Pergande
 * @package     phpXFace\core\lib\io
 * @copyright   Copyright(c) 2014 Christian Pergande - phpXFace®
 * @license     MIT
 */
class FileNotFoundException extends \Exception {

	public function __construct( $message, $code = 0, \Exception $previous = null ) {
		parent::__construct( $message, $code, $previous );
	}

	public function __toString() {
		return (string)$this->message;
	}
}


