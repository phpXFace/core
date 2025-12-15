<?php
namespace phpXFace\core\lib\eventdispatcher;

/**
 * Interface representing an event dispatcher that allows for attaching, triggering, and managing events.
 *
 * @author      C.Pergande
 * @package     phpXFace\core\lib\eventdispatcher
 * @copyright   Copyright(c) 2014 Christian Pergande - phpXFace®
 * @license     MIT
 */
interface IEventDispatcher {

	/**
	 * Attach n event to the listener
	 *
	 * @param string $eventName
	 * @param IEvent $event
	 * @return void
	 */
	public function attach( string $eventName, IEvent &$event );

	/**
	 * Triggers an event
	 *
	 * @param $eventName
	 * @param null $data
	 * @return mixed
	 */
	public function trigger( $eventName, $data = null );

	/**
	 * Check if listener has event registered
	 *
	 * @param string $eventName
	 * @return boolean
	 */
	public function hasEvent( string $eventName ): bool;

	/**
	 * Get a registered event
	 *
	 * @param string $eventName
	 * @return Event
	 */
	public function getEvent( string $eventName ): Event;
}


