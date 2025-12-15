<?php

namespace phpXFace\core\lib\marshaller;

use phpXFace\core\lib\annotations\PXF_DI as PXF_DI;
use Exception;
use phpXFace\core\lib\collection\Map;
use phpXFace\core\lib\delegate\ClassInvoker;
use phpXFace\core\lib\delegate\IClassInvoker;
use phpXFace\core\lib\di\Injector;
use phpXFace\core\lib\resources\IResources;
use phpXFace\core\lib\xml\IPropertyMapperBuilder;
use phpXFace\core\lib\xml\PropertyMapperBuilder;
use phpXFace\core\ui\viewport\common\IComponent;
use SimpleXMLElement;
use SimpleXMLIterator;

/**
 * XmlMarshaller is responsible for converting XML into the object graph representation
 * based on a component class path registry. It provides recursive mapping functionality
 * for XML nodes to PHP objects adhering to the IXmlMarshaller interface.
 *
 * @author      C.Pergande
 * @package     phpXFace\core\lib\marshaller
 * @copyright   Copyright(c) 2014 Christian Pergande - phpXFace®
 * @license     MIT
 */
class XmlMarshaller extends Injector implements IXmlMarshaller {

	const COMPOSITE_INTERFACE = "phpXFace\\core\\ui\\viewport\\common\\IComposite";
	const PHPXFACE_NAMESPACE = 'pxf';

	/**
	 * @var IClassInvoker
	 */
	private $classInvoker = null;

	/**
	 * @PXF_DI("\phpXFace\core\lib\marshaller\ComponentReferences")
	 * @var IComponentReferences
	 */
	private $componentReferences = null;

	/**
	 * @PXF_DI("\phpXFace\core\lib\xml\PropertyMapperBuilder")
	 * @var IPropertyMapperBuilder
	 */
	private $propertyMapperBuilder = null;

	/**
	 * @PXF_DI("\phpXFace\core\lib\resources\Resources")
	 * @var IResources
	 */
	private $resources = null;

	/**
	 * @var string
	 */
	private $controllerLocation = null;

	/**
	 * @var string
	 */
	private $viewLocation = null;

	public function __construct() {
		parent::__construct();
		$this->classInvoker = new ClassInvoker();
	}

	public function xmlToObject( \SimpleXMLElement $xmlIterator ): IComponent {
		return $this->recursive( $xmlIterator );
	}

	public function setViewLocation(string $viewLocation ) {
		$this->viewLocation = $viewLocation;
	}

	public function getViewLocation(): string {
		return $this->viewLocation;
	}

	public function getControllerLocation(): string {
		return $this->controllerLocation;
	}

	/**
	 * Recursively iterating through a XML and map nodes to class object
	 * utilising the classPathMap.
	 *
	 * @param SimpleXMLIterator|SimpleXMLElement|array $xmlIterator
	 * @return IComponent
	 * @throws \InvalidArgumentException
	 * @throws Exception
	 */
	protected function recursive( $xmlIterator ) {
		$component = null;
		foreach ( $xmlIterator as $nodeName => $node ) {
			if ( $this->getComponentRegister()->containsKey( $nodeName ) ) {
				$className = $this->getComponentRegister()->get( $nodeName );
				if ( $this->classInvoker->isInvokable( $className ) ) {
					if ( $nodeName === 'Viewport' ) {
						$this->registerViewport( $node );
					}
					$component = $this->classInvoker->invoke( $className );
					$this->propertyMapperBuilder( $node, $component );
					if ( $this->classInvoker->implementsInterface( $component, self::COMPOSITE_INTERFACE ) && $node->children()->count() > 0 ) {
						foreach ( $node->children() as $childNodeName => $childNode ) {
							if ( $this->getComponentRegister()->containsKey( $childNodeName ) ) {
								$child = $this->recursive( array( $childNodeName => $childNode ) );
								$component->add( $child );
							} elseif ( \method_exists( $component, 'set' . \ucfirst( $childNodeName ) ) ) {
								$this->prepareImplicitChildNode( $childNodeName, $childNode, $component, 'set' );
							} elseif ( \method_exists( $component, 'add' . \ucfirst( $childNodeName ) ) ) {
								$this->prepareImplicitChildNode( $childNodeName, $childNode, $component, 'add' );
							} elseif ( \method_exists( $component, 'setContent' ) ){
								$xml = str_replace(array("\t"), '', $childNode->asXML() );
								$component->setContent( $xml );
							}
						}
					}
				}
			}
		}
		return $component;
	}

	/**
	 * Loads the corresponding controller if applicable
	 *
	 * @param SimpleXMLElement $node
	 */
	protected function registerViewport( SimpleXMLElement $node ) {
		$propertyMapper = new PropertyMapperBuilder();
		$propertyMapper->setNode( $node );
		$properties = $propertyMapper->getProperties();
		if ( $properties->containsKey( 'controller' ) ) {
			$controller = $properties->get( 'controller' );
			$this->setControllerLocation( $controller[ 0 ] );
		}
		if ( $properties->containsKey( 'stylesheet' ) ) {
			$node->attributes()->stylesheet = $this->getViewLocation() . $node->attributes()->stylesheet;
		}

		if ( $properties->containsKey( 'javascript' ) ) {
			$javascriptFiles = explode( ',', $node->attributes()->javascript );
			foreach( $javascriptFiles as $key =>  $javascriptFile ){
				$javascriptFiles[ $key ] = $this->getViewLocation() . $javascriptFile;
			}
			$node->attributes()->javascript = implode(',', $javascriptFiles );
		}
	}

	/**
	 * Handles properties of a component
	 *
	 * @param SimpleXMLElement $node
	 * @param IComponent $component
	 * @throws Exception if Property is not implemented in component
	 * @throws \InvalidArgumentException
	 */
	protected function propertyMapperBuilder( SimpleXMLElement $node, IComponent &$component ) {
		if ( $node->attributes() ) {
			$propertyMapper = $this->propertyMapperBuilder;
			$propertyMapper->setNode( $node );
			$properties = $propertyMapper->getProperties();
			foreach ( $properties->keySet() as $propertyName ) {
				$addProperty = 'add' . \ucfirst( $propertyName );
				$setProperty = 'set' . \ucfirst( $propertyName );
				if ( $component->getProperties()->methodExists( $addProperty ) ) {
					$this->setPropertyToComponent( $properties->get( $propertyName ), $addProperty, $component );
				} elseif ( $component->getProperties()->methodExists( $setProperty ) ) {
					$this->setPropertyToComponent( $properties->get( $propertyName ), $setProperty, $component );
					if ( $propertyName === 'id' ) {
						$idProperty = $properties->get( $propertyName );
						$this->componentReferences->add( $idProperty[ 0 ], $component );
					}
				} elseif ( \method_exists( $component, $setProperty ) ) {
					$property = $properties->get( $propertyName );
					$component->$setProperty( $property[ 0 ] );
				} else {
					// Silent fail over. It literally adds any attribute to an element.
					$property = $properties->get( $propertyName );
					$component->getProperties()->addAttribute( $propertyName, $property[ 0 ] );
				}
			}
		}
	}

	/**
	 * Setting the property to the component.
	 *
	 * @param array $propertyValues
	 * @param string $propertyMethod
	 * @param IComponent $component
	 */
	protected function setPropertyToComponent( array $propertyValues, $propertyMethod, IComponent $component ) {
		foreach ( $propertyValues as $propertyValue ) {
			$component->getProperties()->$propertyMethod( $propertyValue );
		}
	}


	/**
	 * Set the location of the controller.
	 *
	 * @param string $controllerLocation
	 */
	protected function setControllerLocation( $controllerLocation ) {
		$this->controllerLocation = $controllerLocation;
	}

	/**
	 * Get the component register containing the class path's for components.
	 *
	 * @return Map|Boolean
	 */
	private function getComponentRegister() {
		if ( $this->resources->contains( IResources::RESOURCE_TYPE_COMPONENT ) ) {
			return $this->resources->get( IResources::RESOURCE_TYPE_COMPONENT );
		}
		return false;
	}

	/**
	 * @param $childNodeName
	 * @param $childNode
	 * @param $component
	 * @param $signature
	 * @throws \Exception
	 * @throws \InvalidArgumentException
	 */
	private function prepareImplicitChildNode( $childNodeName, $childNode, &$component, $signature ) {
		$method = $signature . \ucfirst( $childNodeName );
		foreach( $childNode->children() as $name => $value ) {
			$child = $this->recursive( array( $name => $value ) );
			if( $childNode->attributes() ) {
				$component->$method( $child, (array)$childNode->attributes() );
			} else {
				$component->$method( $child );
			}
		}
	}
}


