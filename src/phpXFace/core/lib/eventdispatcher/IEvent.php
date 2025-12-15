<?php
namespace phpXFace\core\lib\eventdispatcher;

use phpXFace\core\lib\http\AbstractParameters;

/**
 * Interface definition for an event handler.
 *
 * @author      C.Pergande
 * @package     phpXFace\core\lib\eventdispatcher
 * @copyright   Copyright(c) 2014 Christian Pergande - phpXFace®
 * @license     MIT
 */
interface IEvent {

	/**
	 * Set the event name
	 *
	 * @param string $eventName
	 * @return void
	 */
	public function setEventName( string $eventName );

	/**
	 * Set the controller instance
	 *
	 * @param $controller
	 * @return void
	 */
	public function setControllerInstance( $controller );

	/**
	 * Call back method to be triggered
	 *
	 * @param string $method
	 * @return void
	 */
	public function setCallbackMethod( $method );

	/**
	 * Set the parameters object
	 *
	 * @param AbstractParameters|null $class
	 * @return void
	 */
	public function setParameterClass( AbstractParameters $class = null );

	/**
	 * Get the event name
	 *
	 * @return string
	 */
	public function getEventName(): string;

	/**
	 * Get the controller instance
	 *
	 * @TODO also applies for Services
	 * @return mixed
	 */
	public function getControllerInstance();

	/**
	 * Get the call back method
	 *
	 * @return string
	 */
	public function getCallbackMethod(): string;

	/**
	 * Get a parameter object implementing the AbstractParameters
	 *
	 * @return AbstractParameters
	 */
	public function getParameterClass(): AbstractParameters;

}


