<?php
namespace phpXFace\core\lib\delegate;

/**
 * Represents a controller interface in the PXF framework.
 * Ensures implementation of the necessary initialization method.
 *
 * @author      C.Pergande
 * @package     phpXFace\core\lib\delegate
 * @copyright   Copyright(c) 2014 Christian Pergande - phpXFace®
 * @license     MIT
 */
interface PXFController {

	/**
	 * Will be invoked if all selected components are
	 * injected into the controller for further use.
	 */
	public function init();
}


