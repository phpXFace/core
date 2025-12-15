<?php
namespace phpXFace\core\lib\delegate;

use phpXFace\core\lib\marshaller\IComponentReferences;
use phpXFace\core\lib\request\IRequestHandler;
use ReflectionClass;

/**
 * Handles the invocation of service classes for the application.
 * Provides functionality to validate and instantiate the service,
 * ensuring it adheres to required interfaces and conventions.
 *
 * @author      C.Pergande
 * @package     phpXFace\core\lib\delegate
 * @copyright   Copyright(c) 2014 Christian Pergande - phpXFace®
 * @license     MIT
 */
class ServiceInvoker extends ClassInvoker implements IControllerInvoker {

	/**
	 * @var PXFService
	 */
	private $service = null;

	/**
	 * @var ReflectionClass
	 */
	private $reflClass = null;

    /**
     * @param $serviceName
     * @return PXFController
     * @throws PXFServiceNotImplementedException
     * @throws ServiceNotFoundException
     * @throws ReflectionException
     */
    public function invoke( $serviceName ): PXFController
    {
		if( !$this->isInvokable( $serviceName ) ) {
			throw new ServiceNotFoundException( "Service '{$serviceName}' does not exists." );
		}
		$this->reflClass = new ReflectionClass( $serviceName );
		/* @var $instance PXFService */
		$instance = $this->reflClass->newInstanceArgs();
		if( !$this->implementsInterface( $instance, "phpXFace\\core\\lib\\delegate\\PXFService" ) ) {
			throw new PXFServiceNotImplementedException( "Service '{$serviceName}' does not implement the PXFService." );
		}

		$this->setService( $instance );
		return $instance;
	}

	/**
	 * @return ReflectionClass
	 */
	public function getServiceReflection(): ?ReflectionClass {
		return $this->reflClass;
	}

	/**
	 * Set controller instance
	 *
	 * @param PXFService $service
	 */
	private function setService( PXFService $service ) {
		$this->service = $service;
	}
}


