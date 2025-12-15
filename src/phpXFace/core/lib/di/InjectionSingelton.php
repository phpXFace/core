<?php
namespace phpXFace\core\lib\di;

use Doctrine\Common\Annotations\AnnotationReader;
use Doctrine\Common\Annotations\CachedReader;
use Doctrine\Common\Cache\ApcuCache;
use phpXFace\core\lib\annotations\PXF;
use phpXFace\core\lib\annotations\PXF_DELETE;
use phpXFace\core\lib\annotations\PXF_DI;
use phpXFace\core\lib\annotations\PXF_ENV;
use phpXFace\core\lib\annotations\PXF_Event;
use phpXFace\core\lib\annotations\PXF_GET;
use phpXFace\core\lib\annotations\PXF_POST;
use phpXFace\core\lib\annotations\PXF_Property;
use phpXFace\core\lib\annotations\PXF_PUT;
use phpXFace\core\lib\delegate\PXFController;
use phpXFace\core\lib\delegate\PXFService;
use phpXFace\core\lib\eventdispatcher\Event;
use phpXFace\core\lib\eventdispatcher\EventDispatcher;
use phpXFace\core\lib\marshaller\ComponentReferenceNotFoundException;
use phpXFace\core\lib\marshaller\IComponentReferences;
use phpXFace\core\lib\resources\IResources;

/**
 * The InjectionSingelton class provides a singleton implementation for managing dependency injection
 * and event registration in the application. It utilizes annotations to automate the injection of
 * dependencies, property value assignment, environment variable retrieval, and component registration.
 *
 * This class encapsulates the logic for creating and managing dependencies, enabling a centralized
 * approach for dependency management, property injection, and event registration for annotated methods.
 *
 * @author      C.Pergande
 * @package     phpXFace\core\lib\di
 * @copyright   Copyright(c) 2014 Christian Pergande - phpXFace®
 * @license     MIT
 */
final class InjectionSingelton {

	/**
	 * @var InjectionSingelton
	 */
	private static $instance = null;

	/**
	 * @var AnnotationReader
	 */
	private static $annotationReader = null;

	/**
	 * @var IComponentReferences
	 */
	private static $componentReferences = null;

	/**
	 * @var IResources
	 */
	private $resources = null;


	private function __construct() { }

	private function __clone() { }

	/**
	 * @return InjectionSingelton
	 */
	public static function getInstance(): ?InjectionSingelton {
		if( !isset( static::$instance ) ) {
			static::$instance = new InjectionSingelton();
			static::$annotationReader = new CachedReader( new AnnotationReader(), new ApcuCache(), $debug = false );
		}
		return static::$instance;
	}

	/**
	 * @return AnnotationReader
	 */
	public function getAnnotationReader(): ?AnnotationReader {
		return static::$annotationReader;
	}

	/**
	 * Returns a class instance of the given class identifier.
	 *
	 * @param string $identifier
	 * @return object
     * @throws DicNotFoundException
	 */
	public function getClassInstance(string $identifier ): object {
		$diContainer = DependencyInjectionContainer::getInstance();
		return $diContainer->get( $identifier );
	}

	/**
	 * Invokes the object
	 * @param $that
	 * @throws DicNotFoundException
	 * @throws EnvNotFoundException
	 * @throws ComponentReferenceNotFoundException|ReflectionException
     */
	public function invokeDI( &$that ) {
		$reflClass = new \ReflectionClass( $that );
		$this->inject( $reflClass, $that );

		if( $that instanceof PXFController || $that instanceof PXFService ) {
			$this->eventRegister( $reflClass, $that );
		}
	}

	/**
	 * @param \ReflectionClass $reflClass
	 * @param $instance
	 * @throws DicNotFoundException
	 * @throws EnvNotFoundException
	 * @throws ComponentReferenceNotFoundException
	 */
	private function inject( \ReflectionClass $reflClass, $instance ) {
		foreach( $reflClass->getProperties() as $property ) {
			/* @var $property \ReflectionProperty */
			$annotations = static::$annotationReader->getPropertyAnnotations( $property );
			foreach( $annotations as $annotation ) {
				if( $annotation instanceof PXF_DI ) {
					$this->setDiProperty( $property, $instance, $annotation );
				} elseif( $annotation instanceof PXF_Property ) {
					$this->setProperty( $property, $instance, $annotation );
				} elseif( $annotation instanceof PXF_ENV ) {
					$this->getEnv( $property, $instance, $annotation );
				} elseif( $annotation instanceof PXF ) {
					$this->setPxf( $property, $instance, $annotation );
				}
			}
		}
	}

	/**
	 * @param \ReflectionProperty $property
	 * @param $instance
	 * @param $propertyAnnotations
	 * @throws DicNotFoundException
	 */
	private function setDiProperty( \ReflectionProperty $property, $instance, $propertyAnnotations ) {
		$identifier = $propertyAnnotations->getDiClassName();
		$diContainer = DependencyInjectionContainer::getInstance();
		$property->setAccessible( true );
		$property->setValue( $instance, $diContainer->get( $identifier ) );
	}

	/**
	 * @param \ReflectionProperty $property
	 * @param $instance
	 * @param $propertyAnnotations
	 * @throws DicNotFoundException
	 */
	private function setProperty( \ReflectionProperty $property, $instance, $propertyAnnotations ) {
		$value = null;
		$identifier = $propertyAnnotations->getPropertyName();
		$property->setAccessible( true );
		$namespaceScope = $this->getNamespaceScope( __NAMESPACE__ );

		if( is_null( $this->resources ) ) {
			$diContainer = DependencyInjectionContainer::getInstance();
			$this->resources = $diContainer->get( '\phpXFace\core\lib\resources\Resources' );
		}
		if( $this->resources->get( IResources::RESOURCE_TYPE_PROJECT )->containsKey( $namespaceScope ) ) {
			$value = $this->extractProperty( $namespaceScope, $identifier, 'system_property_map' );
		}
		if( is_null( $value ) ) {
			$namespaceScope = $this->getApplicationNamespaceScope( get_class( $instance ) );
			$value = $this->extractProperty( $namespaceScope, $identifier, 'application_property_map' );
		}
		if( is_null( $value ) ) {
			$contextAnnotations = static::$annotationReader->getPropertyAnnotation( $property, "phpXFace\\core\\lib\\annotations\\PXF_Context" );
			if( $contextAnnotations ) {
				$contextName = $contextAnnotations->getContextName();
				$value = $this->extractProperty( $contextName, $identifier, 'application_property_map' );
			}
		}
		$property->setValue( $instance, $value );
	}

	/**
	 * @param \ReflectionProperty $property
	 * @param $instance
	 * @param $propertyAnnotations
	 * @throws EnvNotFoundException
	 */
	private function getEnv( \ReflectionProperty $property, $instance, $propertyAnnotations ) {
		$identifier = $propertyAnnotations->getEnvName();
		$property->setAccessible( true );
        $value = getenv( $identifier );
		if(preg_match('/\S/', $value) === 1){
            $property->setValue( $instance, $value );
		}
	}

	/**
	 * @param $namespaceScope
	 * @param $identifier
	 * @param $propertyType
	 * @return null|string
	 */
	private function extractProperty( $namespaceScope, $identifier, $propertyType ) {
		$value = null;
		if( $this->resources->get( IResources::RESOURCE_TYPE_PROJECT )->containsKey( $namespaceScope ) ) {
			$resource = $this->resources->get( IResources::RESOURCE_TYPE_PROJECT )->get( $namespaceScope );
			if( $resource->containsKey( $propertyType ) && $resource->get( $propertyType )->containsKey( $identifier ) ) {
				$value = $resource->get( $propertyType )->get( $identifier );
			}
		}
		return $value;
	}

	/**
	 * @param \ReflectionProperty $property
	 * @param PXFController $instance
	 * @param $propertyAnnotations
	 * @throws DicNotFoundException
	 * @throws ComponentReferenceNotFoundException
	 */
	protected function setPxf( \ReflectionProperty $property, PXFController $instance, $propertyAnnotations ) {
		$identifier = $propertyAnnotations->getId();
		if( is_null( static::$componentReferences ) ) {
			$diContainer = DependencyInjectionContainer::getInstance();
			static::$componentReferences = $diContainer->get( '\phpXFace\core\lib\marshaller\ComponentReferences' );
		}
		if( static::$componentReferences->uniqueIdentifierExists( $identifier ) ) {
			$property->setAccessible( true );
			$property->setValue( $instance, static::$componentReferences->get( $identifier ) );
		}
	}

	/**
	 * Register event
	 *
	 * @param \ReflectionClass $refClass
	 * @param $instance
	 */
	protected function eventRegister( \ReflectionClass $refClass, $instance ) {
		foreach( $refClass->getMethods() as $method ) {
			/* @var $method \ReflectionMethod */
			$methodAnnotations = static::$annotationReader->getMethodAnnotations( $method );
			foreach( $methodAnnotations as $methodAnnotation){
				if( $methodAnnotation && (
						   $methodAnnotation instanceof PXF_GET
						|| $methodAnnotation instanceof PXF_POST
						|| $methodAnnotation instanceof PXF_PUT
						|| $methodAnnotation instanceof PXF_DELETE
						|| $methodAnnotation instanceof PXF_Event
					) ) {
					$parameters = $method->getParameters();
					$event = new Event();
					$event->setControllerInstance( $instance );
					$event->setCallbackMethod( $method->getName() );
					if( count( $parameters ) > 0 ) {
						$event->setParameterClass( $parameters[ 0 ]->getClass() );
					}
					$eventDispatcher = EventDispatcher::getInstance();
					$eventDispatcher->attach( $methodAnnotation->getType() . $methodAnnotation->getEvent(), $event );
				}
			}
		}
	}

	private function getNamespaceScope( $namespace ) {
		$extract = explode( '\\', $namespace );
		array_reverse( $extract );
		return $extract[ 0 ];
	}

	private function getApplicationNamespaceScope( $namespace ) {
		$extract = explode( '\\', $namespace );
		array_reverse( $extract );
		return $extract[ 0 ].'\\'.$extract[ 1 ];
	}


}

