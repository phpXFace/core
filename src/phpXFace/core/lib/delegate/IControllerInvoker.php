<?php
namespace phpXFace\core\lib\delegate;

/**
 * Interface for invoking controllers.
 *
 * @author      C.Pergande
 * @package     phpXFace\core\lib\delegate
 * @copyright   Copyright(c) 2014 Christian Pergande - phpXFace®
 * @license     MIT
 */
interface IControllerInvoker {

	/**
	 * Invokes the controller
	 *
	 * @param string $controllerName
	 * @return PXFController
	 * @throws ControllerNotFoundException
	 * @throws PXFControllerNotImplementedException
	 */
	public function invoke( string $controllerName ): PXFController;
}


