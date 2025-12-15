<?php
namespace phpXFace\core\lib\marshaller;

use phpXFace\core\ui\viewport\common\IComponent;
use SimpleXMLElement;
use SimpleXMLIterator;

/**
 * Interface for marshalling XML data into PHP objects and handling view/controller locations.
 *
 * @author      C.Pergande
 * @package     phpXFace\core\lib\marshaller
 * @copyright   Copyright(c) 2014 Christian Pergande - phpXFace®
 * @license     MIT
 */
interface IXmlMarshaller {

	/**
	 * Turns a simpleXmlElement object to a class object
	 *
	 * @param SimpleXMLElement $xmlIterator
	 * @return IComponent
	 */
	public function xmlToObject( SimpleXMLElement $xmlIterator ): IComponent;

    /**
     * Get the location of the controller in this processed phpXFace file.
     *
     * @return string
     */
	public function getControllerLocation(): string;

	/**
	 * Get the location of the view xml
	 *
	 * @return string
	 */
	public function getViewLocation(): string;

	/**
	 * Set the location of the view xml
	 *
	 * @param string $viewLocation
	 * @return void
	 */
	public function setViewLocation( string $viewLocation );
}


