<?php
namespace phpXFace\core\lib\eventdispatcher;

use phpXFace\core\lib\collection\HashMap;
use phpXFace\core\lib\collection\Map;
use phpXFace\core\lib\delegate\ParameterObjectInvoker;

/**
 * Class responsible for managing event listening and dispatching.
 * This is a singleton class that allows attaching, triggering, and retrieving events.
 *
 * @author      C.Pergande
 * @package     phpXFace\core\lib\eventdispatcher
 * @copyright   Copyright(c) 2014 Christian Pergande - phpXFace®
 * @license     MIT
 */
final class EventDispatcher implements IEventDispatcher {

	/**
	 * @var Map
	 */
	private static $listeners = null;

	/**
	 * @var IEventDispatcher
	 */
	private static $instance = null;

	private function __construct() { }

	private function __clone() { }

	/**
	 * @return IEventDispatcher
	 */
	public static function getInstance(): ?IEventDispatcher {
		if( !isset( static::$instance ) ) {
			static::$instance = new EventDispatcher();
			static::$listeners = new HashMap();
		}
		return static::$instance;
	}

	public function attach(string $eventName, IEvent &$event ) {
		if( !$this->hasEvent( $eventName ) ) {
			static::$listeners->put( $eventName, $event );
		}
	}

	public function trigger( $eventName, $data = null ) {
		if( static::$listeners->containsKey( $eventName ) ) {
			$event = static::$listeners->get( $eventName );
			/**@var $event IEvent */
			$controller = $event->getControllerInstance();
			$method = $event->getCallbackMethod();
			$parameterObjectTypeName = null;
			if( $event->getParameterClass() ) {
				$parameterObjectTypeName = $event->getParameterClass()->getName();
			}
			if( is_null( $parameterObjectTypeName ) ) {
				$controller->$method();
			} else {
				$parameterObjectInvoker = new ParameterObjectInvoker();
				$parameterObjectInvoker->setParameterValues( $data );
				$parameterObject = $parameterObjectInvoker->invoke( $parameterObjectTypeName );
				$controller->$method( $parameterObject );
			}

		}
	}

	public function hasEvent(string $eventName ): bool {
		return static::$listeners->containsKey( $eventName );
	}

	public function getEvent(string $eventName ) {
		$event = null;
		if( static::$listeners->containsKey( $eventName ) ) {
			$event = static::$listeners->get( $eventName );
		}
		return $event;
	}
}


