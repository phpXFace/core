<?php
namespace phpXFace\core\lib\eventdispatcher;

use phpXFace\core\lib\delegate\PXFController;
use phpXFace\core\lib\http\AbstractParameters;

/**
 * Represents an event in the system, encapsulating its configuration details
 * such as the controller instance, callback method, event name, and parameter class.
 *
 * @author      C.Pergande
 * @package     phpXFace\core\lib\eventdispatcher
 * @copyright   Copyright(c) 2014 Christian Pergande - phpXFace®
 * @license     MIT
 */
class Event implements IEvent {

	/**
	 * @var PXFController
	 */
	private $controllerInstance = null;

	private $callbackMethod = null;

	private $eventName = null;

	private $parameterClass = null;

	public function setCallbackMethod( $method ) {
		$this->callbackMethod = $method;
	}

	public function setControllerInstance( $controller ) {
		$this->controllerInstance = $controller;
	}

	public function setEventName(string $eventName ) {
		$this->eventName = $eventName;
	}

	public function setParameterClass(AbstractParameters $class = null ) {
		$this->parameterClass = $class;
	}

	public function getControllerInstance(): ?PXFController {
		return $this->controllerInstance;
	}

	public function getCallbackMethod() {
		return $this->callbackMethod;
	}

	public function getEventName() {
		return $this->eventName;
	}

	public function getParameterClass() {
		return $this->parameterClass;
	}

}


