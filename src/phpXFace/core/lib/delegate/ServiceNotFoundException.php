<?php
namespace phpXFace\core\lib\delegate;

/**
 * Exception thrown when a requested service cannot be found.
 *
 * @author      C.Pergande
 * @package     phpXFace\core\lib\delegate
 * @copyright   Copyright(c) 2014 Christian Pergande - phpXFace®
 * @license     MIT
 */
class ServiceNotFoundException extends \Exception {

	public function __construct( $message, $code = 0, \Exception $previous = null ) {
		parent::__construct( $message, $code, $previous );
	}

	public function __toString() {
		return (string)$this->message;
	}
}


