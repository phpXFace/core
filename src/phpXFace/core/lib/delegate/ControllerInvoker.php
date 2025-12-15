<?php
namespace phpXFace\core\lib\delegate;

use ReflectionClass;

/**
 * Handles the invocation of controllers and ensures they conform to required interfaces.
 *
 * @author      C.Pergande
 * @package     phpXFace\core\lib\delegate
 * @copyright   Copyright(c) 2014 Christian Pergande - phpXFace®
 * @license     MIT
 */
class ControllerInvoker extends ClassInvoker implements IControllerInvoker {

	/**
	 * @var PXFController
	 */
	private $controller = null;

    /**
     * @param string $controllerName
     * @return PXFController
     * @throws ControllerNotFoundException
     * @throws PXFControllerNotImplementedException
     * @throws ReflectionException
     */
    public function invoke(string $controllerName): PXFController {
		if( !$this->isInvokable( $controllerName ) ) {
			throw new ControllerNotFoundException( "Controller '{$controllerName}' does not exists." );
		}
		$reflClass = new ReflectionClass( $controllerName );
		$instance = $reflClass->newInstanceArgs();
		/** @var $instance PXFController */
		if( !$this->implementsInterface( $instance, "phpXFace\\core\\lib\\delegate\\PXFController" ) ) {
			throw new PXFControllerNotImplementedException( "Controller '{$controllerName}' does not implement the PXFController." );
		}

		$instance->init();
		$this->setController( $instance );

		return $instance;
	}

	/**
	 * Set controller instance
	 *
	 * @param PXFController $controller
	 */
	private function setController( PXFController $controller ) {
		$this->controller = $controller;
	}
}


