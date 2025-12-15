<?php
namespace phpXFace\core\lib\delegate;

/**
 * Exception that is thrown when a requested controller action or method
 * has not been implemented in the specified controller.
 *
 * This exception extends the base \Exception class and provides no additional
 * functionality beyond a specialized use case for identifying unimplemented
 * controller methods or actions.
 *
 * @author      C.Pergande
 * @package     phpXFace\core\lib\delegate
 * @copyright   Copyright(c) 2014 Christian Pergande - phpXFace®
 * @license     MIT
 */
class PXFControllerNotImplementedException extends \Exception {

	public function __construct( $message, $code = 0, \Exception $previous = null ) {
		parent::__construct( $message, $code, $previous );
	}

	public function __toString() {
		return (string)$this->message;
	}
}


