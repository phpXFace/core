<?php
namespace phpXFace\core\lib\delegate;

/**
 * Exception thrown to indicate that a requested service or functionality
 * has not been implemented in the current context.
 *
 * This exception extends the base Exception class and can optionally include a
 * custom error message, an error code, and a reference to a previous exception
 * for causal chaining.
 *
 * @author      C.Pergande
 * @package     phpXFace\core\lib\delegate
 * @copyright   Copyright(c) 2014 Christian Pergande - phpXFace®
 * @license     MIT
 */
class PXFServiceNotImplementedException extends \Exception {

	public function __construct( $message, $code = 0, \Exception $previous = null ) {
		parent::__construct( $message, $code, $previous );
	}

	public function __toString() {
		return (string)$this->message;
	}
}


